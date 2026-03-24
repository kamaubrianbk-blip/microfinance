<?php
require_once __DIR__ . '/../config/database.php';
require_once 'validation.php';
require_once 'logging.php';
require_once 'config/email.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/../PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer-master/src/SMTP.php';

class Auth {
    private $db;
    private $validation;
    private $logger;

    private const PUBLIC_ALLOWED_ROLE = 'client';
    private const ADMIN_ALLOWED_ROLES = ['admin', 'loan_officer', 'client', 'collection_agent'];

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->validation = new Validation();
        $this->logger = new Logger();
    }

    public function register($username, $email, $password, $phone) {
        $role = self::PUBLIC_ALLOWED_ROLE;

        if (!$this->validation->validateEmail($email)) {
            throw new Exception("Invalid email format");
        }
        if (!$this->validation->validatePassword($password)) {
            throw new Exception("Password must be 8+ characters with uppercase, lowercase, number and special character");
        }

        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        if ($stmt->fetch()) {
            throw new Exception("User already exists");
        }

        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (username, email, password_hash, phone, role) VALUES (?, ?, ?, ?, ?)");

        if ($stmt->execute([$username, $email, $password_hash, $phone, $role])) {
            $user_id = $this->db->lastInsertId();
            $this->logger->log($user_id, "USER_REGISTER", "New user: $username with role: $role");
            return ['user_id' => $user_id, 'redirect' => '.../login.php'];
        }

        throw new Exception("Registration failed");
    }

    public function adminRegister($username, $email, $password, $phone, $role) {
        if (!in_array($role, self::ADMIN_ALLOWED_ROLES)) {
            throw new Exception("Invalid role assigned");
        }
        if (!$this->validation->validateEmail($email)) {
            throw new Exception("Invalid email format");
        }
        if (!$this->validation->validatePassword($password)) {
            throw new Exception("Password must be 8+ characters with uppercase, lowercase, number and special character");
        }

        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        if ($stmt->fetch()) {
            throw new Exception("User already exists");
        }

        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (username, email, password_hash, phone, role) VALUES (?, ?, ?, ?, ?)");

        if ($stmt->execute([$username, $email, $password_hash, $phone, $role])) {
            $user_id = $this->db->lastInsertId();
            $this->logger->log($user_id, "ADMIN_USER_REGISTER", "Admin created user: $username with role: $role");
            return ['user_id' => $user_id, 'redirect' => '.../login.php'];
        }

        throw new Exception("Registration failed");
    }

    public function login($username, $password) {
        $stmt = $this->db->prepare("SELECT account_locked_until FROM users WHERE username = ? AND account_locked_until > NOW()");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            throw new Exception("Account temporarily locked due to failed attempts");
        }

        $stmt = $this->db->prepare("SELECT id, username, email, password_hash, role FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $this->handleFailedLogin($username);
            throw new Exception("Invalid credentials");
        }

        $this->resetFailedAttempts($username);
        $this->logger->log($user['id'], "LOGIN_SUCCESS", "User logged in");
        return $user;
    }

    public static function getDashboardByRole($role) {
        $dashboards = [
            'admin'            => '../admin/dashboard.php',
            'loan_officer'     => '../loan_officer/dashboard.php',
            'collection_agent' => '../collection_agent/dashboard.php',
            'client'           => '../client/dashboard.php',
        ];
        return $dashboards[$role] ?? '.../login.php';
    }

    private function handleFailedLogin($username) {
        $stmt = $this->db->prepare("
            UPDATE users SET failed_login_attempts = failed_login_attempts + 1,
            account_locked_until = CASE WHEN failed_login_attempts + 1 >= 5 THEN DATE_ADD(NOW(), INTERVAL 30 MINUTE) ELSE NULL END
            WHERE username = ?
        ");
        $stmt->execute([$username]);
    }

    private function resetFailedAttempts($username) {
        $stmt = $this->db->prepare("UPDATE users SET failed_login_attempts = 0, account_locked_until = NULL WHERE username = ?");
        $stmt->execute([$username]);
    }

    public function generateEmailOTP($user_id) {
        $otp_code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $stmt = $this->db->prepare("INSERT INTO email_otps (user_id, otp_code, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE))");

        if ($stmt->execute([$user_id, $otp_code])) {
            return $otp_code;
        }
        throw new Exception("Failed to generate OTP");
    }

    public function sendEmailOTP($email, $otp, $username) {
        try {
            $mail = new PHPMailer(true);

            $mail->isSMTP();
            $mail->Host = EmailConfig::SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = EmailConfig::SMTP_USERNAME;
            $mail->Password = EmailConfig::SMTP_PASSWORD;
            $mail->SMTPSecure = EmailConfig::SMTP_SECURE;
            $mail->Port = EmailConfig::SMTP_PORT;

            $mail->setFrom(EmailConfig::FROM_EMAIL, EmailConfig::FROM_NAME);
            $mail->addAddress($email, $username);
            $mail->addReplyTo(EmailConfig::REPLY_TO);

            $mail->isHTML(true);
            $mail->Subject = EmailConfig::OTP_SUBJECT;
            $mail->Body = $this->getEmailTemplate($otp, $username);

            if ($mail->send()) {
                $this->logger->log(0, "EMAIL_SENT", "OTP sent to $email");
                return true;
            }
        } catch (Exception $e) {
            error_log("Email error: " . $e->getMessage());
        }

        error_log("OTP for $email: $otp");
        return true;
    }

    private function getEmailTemplate($otp, $username) {
        return "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e0e0e0; border-radius: 12px; overflow: hidden;'>
                <div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 25px; text-align: center;'>
                    <h1 style='margin: 0; font-size: 24px;'>MicroFinance App</h1>
                </div>
                <div style='padding: 25px; background: #ffffff;'>
                    <h2 style='color: #333; margin-bottom: 15px;'>Hello $username,</h2>
                    <p style='color: #666; margin-bottom: 20px;'>Your verification code is:</p>
                    <div style='font-size: 32px; font-weight: bold; text-align: center; color: #667eea; margin: 25px 0; padding: 20px; background: #f8f9fa; border-radius: 8px; letter-spacing: 5px;'>$otp</div>
                    <p style='color: #888; font-size: 14px;'>This code expires in 10 minutes.</p>
                    <div style='background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 5px; padding: 12px; margin-top: 20px;'>
                        <strong>Security Tip:</strong> Never share this code with anyone.
                    </div>
                </div>
            </div>
        ";
    }

    public function verifyEmailOTP($user_id, $otp_code) {
        $stmt = $this->db->prepare("SELECT id FROM email_otps WHERE user_id = ? AND otp_code = ? AND expires_at > NOW() AND used = FALSE");
        $stmt->execute([$user_id, $otp_code]);

        if ($otp_record = $stmt->fetch()) {
            $stmt = $this->db->prepare("UPDATE email_otps SET used = TRUE WHERE id = ?");
            $stmt->execute([$otp_record['id']]);
            return true;
        }
        return false;
    }

    public function getUserById($user_id) {
        $stmt = $this->db->prepare("SELECT id, username, email, role, phone FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    }
}
?>
