<?php
require_once __DIR__ . '/../config/auth.php';

// Logging out changes state, so it is only allowed through a POST form with a valid CSRF token.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . (empty($_SESSION['user_id']) ? 'login.php' : '../dashboard/index.php'));
    exit;
}

verify_csrf();
$userId = (int)($_SESSION['user_id'] ?? 0);
if ($userId) audit($conn, $userId, 'LOGOUT', 'users', $userId, 'User logged out');

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'] ?? '', $params['secure'], $params['httponly']);
}
session_destroy();
header('Location: login.php');
exit;
