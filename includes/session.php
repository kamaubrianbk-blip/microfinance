<?php
require_once __DIR__ . '/../config/database.php';

class SessionManager {
    private $db;
    
    public function __construct() {
        try {
            $database = new Database();
            $this->db = $database->getConnection();
            
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'domain' => $_SERVER['HTTP_HOST'],
                'secure' => isset($_SERVER['HTTPS']),
                'httponly' => true,
                'samesite' => 'Strict'
            ]);
            
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
        } catch (Exception $e) {
            error_log("SessionManager Error: " . $e->getMessage());
        }
    }
    
    public function createSession($user_id) {
        if (!$this->db) {
            return false;
        }
        
        try {
            $session_token = bin2hex(random_bytes(64));
            $ip_address = $_SERVER['REMOTE_ADDR'];
            $user_agent = $_SERVER['HTTP_USER_AGENT'];
            
            $stmt = $this->db->prepare("
                INSERT INTO sessions (user_id, session_token, ip_address, user_agent, expires_at) 
                VALUES (?, ?, ?, ?, DATE_ADD(NOW(), INTERVAL 2 HOUR))
            ");
            
            if ($stmt->execute([$user_id, $session_token, $ip_address, $user_agent])) {
                $_SESSION['user_id'] = $user_id;
                $_SESSION['session_token'] = $session_token;
                $_SESSION['ip_address'] = $ip_address;
                $_SESSION['user_agent'] = $user_agent;
                $_SESSION['last_activity'] = time();
                return true;
            }
        } catch (Exception $e) {
            error_log("Session creation error: " . $e->getMessage());
        }
        
        return false;
    }
    
    public function validateSession() {
        if (!$this->db) {
            return false;
        }
        
        if (!isset($_SESSION['user_id'], $_SESSION['session_token'], $_SESSION['ip_address'], $_SESSION['user_agent'])) {
            return false;
        }
        
        if (time() - $_SESSION['last_activity'] > 1800) {
            $this->destroySession();
            return false;
        }
        
        try {
            $stmt = $this->db->prepare("
                SELECT user_id FROM sessions 
                WHERE session_token = ? AND user_id = ? AND ip_address = ? 
                AND user_agent = ? AND expires_at > NOW()
            ");
            $stmt->execute([
                $_SESSION['session_token'],
                $_SESSION['user_id'],
                $_SESSION['ip_address'],
                $_SESSION['user_agent']
            ]);
            
            if ($stmt->fetch()) {
                $_SESSION['last_activity'] = time();
                return true;
            }
        } catch (Exception $e) {
            error_log("Session validation error: " . $e->getMessage());
        }
        
        $this->destroySession();
        return false;
    }
    
    public function destroySession() {
        if (isset($_SESSION['session_token']) && $this->db) {
            try {
                $stmt = $this->db->prepare("DELETE FROM sessions WHERE session_token = ?");
                $stmt->execute([$_SESSION['session_token']]);
            } catch (Exception $e) {
                error_log("Session destruction error: " . $e->getMessage());
            }
        }
        
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
    }
    
    public function getUserRole() {
        if (!$this->validateSession() || !$this->db) {
            return null;
        }
        
        try {
            $stmt = $this->db->prepare("SELECT role FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();
            
            return $user ? $user['role'] : null;
        } catch (Exception $e) {
            error_log("Get user role error: " . $e->getMessage());
            return null;
        }
    }
}
?>