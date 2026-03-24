<?php
require_once 'includes/auth.php';

header('Content-Type: text/html; charset=utf-8');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $validation = new Validation();
        $username = $validation->sanitizeInput($_POST['username']);
        $password = $_POST['password'];
        
        $auth = new Auth();
        $user = $auth->login($username, $password);
        
        $otp_code = $auth->generateEmailOTP($user['id']);
        
        session_start();
        $_SESSION['pending_user_id'] = $user['id'];
        $_SESSION['pending_username'] = $user['username'];
        $_SESSION['pending_email'] = $user['email'];
        $_SESSION['pending_2fa_type'] = 'email';
        $_SESSION['test_otp'] = $otp_code;
        
        $email_sent = $auth->sendEmailOTP($user['email'], $otp_code, $user['username']);
        
        if ($email_sent) {
            $_SESSION['success_message'] = "Verification code sent to your email: " . $user['email'];
        } else {
            $_SESSION['success_message'] = "Email service temporarily unavailable. Use this code: <strong>$otp_code</strong>";
        }
        
        header('Location: verify-2fa.php');
        exit;
        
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
    <title>Login - Uni Microfinance</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="color: #00529b; margin-bottom: 0.5rem;">Uni Microfinance</h1>
            <p style="color: #718096;">Sign in to your account</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span style="font-size: 1.2rem;">⚠️</span>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required 
                       placeholder="Enter your username">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required 
                       placeholder="Enter your password">
            </div>
            
            <button type="submit" class="btn" style="margin-top: 1rem;">
                Continue to Verification
            </button>
        </form>
        
        <div style="text-align: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
            <p style="color: #718096;">
                Don't have an account? 
                <a href="register.php" style="color: #00529b; text-decoration: none; font-weight: 600;">
                    Create account
                </a>
            </p>
        </div>
    </div>
</body>
</html>