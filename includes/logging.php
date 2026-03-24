<?php
require_once __DIR__ . '/../config/database.php';

class Logger {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function log($user_id, $action, $description) {
        try {
            $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
            
            $stmt = $this->db->prepare("
                INSERT INTO audit_logs (user_id, action, description, ip_address, user_agent) 
                VALUES (?, ?, ?, ?, ?)
            ");
            
            return $stmt->execute([$user_id, $action, $description, $ip_address, $user_agent]);
        } catch (Exception $e) {
            error_log("Audit log failed: User $user_id - $action - $description");
            return false;
        }
    }
    
    public function getLogs($user_id = null, $limit = 100) {
        try {
            $sql = "SELECT * FROM audit_logs";
            $params = [];
            
            if ($user_id) {
                $sql .= " WHERE user_id = ?";
                $params[] = $user_id;
            }
            
            $sql .= " ORDER BY created_at DESC LIMIT ?";
            $params[] = $limit;
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Get logs failed: " . $e->getMessage());
            return [];
        }
    }
}
?>