<?php
require_once 'includes/session.php';
require_once 'includes/logging.php';

$session = new SessionManager();
$logger = new Logger();

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $logger->log($user_id, "LOGOUT", "User logged out successfully");
}

$session->destroySession();

header('Location: login.php?message=logged_out');
exit;