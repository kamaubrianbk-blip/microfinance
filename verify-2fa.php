<?php
require_once 'includes/auth.php';
require_once 'includes/session.php';

header('Content-Type: text/html; charset=utf-8');

session_start();
if (!isset($_SESSION['pending_user_id'])) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : '';
unset($_SESSION['success_message']);

$user_id = $_SESSION['pending_user_id'];
$username = $_SESSION['pending_username'];
$email = $_SESSION['pending_email'] ?? '';
$auth = new Auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $validation = new Validation();
        $otp_code = $validation->sanitizeInput($_POST['otp_code']);
        
        if (!$validation->validateOTP($otp_code)) {
            throw new Exception("Please enter a valid 6-digit code");
        }
        
        if ($auth->verifyEmailOTP($user_id, $otp_code)) {
            $session = new SessionManager();
            if ($session->createSession($user_id)) {
                unset($_SESSION['pending_user_id']);
                unset($_SESSION['pending_username']);
                unset($_SESSION['pending_email']);
                unset($_SESSION['pending_2fa_type']);
                
                header('Location: dashboard.php');
                exit;
            } else {
                throw new Exception("Session creation failed");
            }
        } else {
            throw new Exception("Invalid or expired verification code");
        }
        
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Identity - MicroFinance App</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="color: #667eea; margin-bottom: 0.5rem;">Verify Your Identity</h1>
            <p style="color: #718096;">Enter the code sent to your email</p>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span style="font-size: 1.2rem;">✅</span>
                    <span><?php echo $success; ?></span>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span style="font-size: 1.2rem;">⚠️</span>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            </div>
        <?php endif; ?>
        
        <div style="background: #f7fafc; padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center;">
            <p style="margin: 0; color: #4a5568;">
                Code sent to: <strong><?php echo htmlspecialchars($email); ?></strong>
            </p>
            <p style="margin: 0.5rem 0 0 0; color: #718096; font-size: 0.9rem;">
                This code will expire in 10 minutes
            </p>
        </div>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="otp_code">Verification Code</label>
                <input type="text" id="otp_code" name="otp_code" 
                       class="otp-input" maxlength="6" required 
                       pattern="\d{6}" title="6-digit verification code"
                       placeholder="000000"
                       autocomplete="one-time-code">
            </div>
            
            <button type="submit" class="btn" style="margin-top: 1rem;">
                Verify & Continue
            </button>
        </form>
        
        <div style="text-align: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
            <p style="color: #718096; font-size: 0.9rem;">
                Didn't receive the code? 
                <a href="login.php" style="color: #667eea; text-decoration: none;">
                    Try again
                </a>
            </p>
            <p style="color: #a0aec0; font-size: 0.8rem; margin-top: 0.5rem;">
                Check your spam folder if you can't find the email
            </p>
        </div>
    </div>
    
    <script src="assets/js/auth.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const otpInput = document.getElementById('otp_code');
            if (otpInput) {
                otpInput.focus();
                
                otpInput.addEventListener('input', function(e) {
                    if (this.value.length === 6) {
                        this.form.submit();
                    }
                });
            }
        });
    </script>
</body>
</html>