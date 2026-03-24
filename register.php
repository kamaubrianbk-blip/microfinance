<?php
require_once 'includes/auth.php';
require_once 'includes/validation.php';

header('Content-Type: text/html; charset=utf-8');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $validation = new Validation();

        $username  = $validation->sanitizeInput($_POST['username']);
        $email     = $validation->sanitizeInput($_POST['email']);
        $password  = $_POST['password'];
        $phone     = $validation->sanitizeInput($_POST['phone']);
        $firstName = $validation->sanitizeInput($_POST['first_name']);
        $lastName  = $validation->sanitizeInput($_POST['last_name']);

        $auth   = new Auth();
        $result = $auth->register($username, $email, $password, $phone);

        header("Location: login.php");
        exit();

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
    <title>Create Account - Uni Microfinance</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="color: #00529b; margin-bottom: 0.5rem;">Uni Microfinance</h1>
            <p style="color: #718096;">Join our microfinance community</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name" required placeholder="User">
                </div>

                <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name" required placeholder="Name">
                </div>
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required
                       pattern="[a-zA-Z0-9_]{3,50}"
                       title="3-50 characters (letters, numbers, underscore)"
                       placeholder="Choose a username"
                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required
                       placeholder="your@email.com"
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" required
                       pattern="\+?[1-9]\d{1,14}"
                       title="Valid international phone number"
                       placeholder="+1234567890"
                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required
                       pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$"
                       title="8+ characters with uppercase, lowercase, number and special character"
                       placeholder="Create a strong password">
                <div id="password-strength"></div>
            </div>

            <button type="submit" class="btn" style="margin-top: 1rem;">
                Create Account
            </button>
        </form>

        <div style="text-align: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
            <p style="color: #718096;">
                Already have an account?
                <a href="login.php" style="color: #00529b; text-decoration: none; font-weight: 600;">Sign in</a>
            </p>
        </div>
    </div>

    <script src="assets/js/auth.js"></script>
</body>
</html>