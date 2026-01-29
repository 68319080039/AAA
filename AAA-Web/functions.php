<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Log activity to database (Accounting)
 */
function logActivity($pdo, $action, $details = null)
{
    if (!isset($_SESSION['user']))
        return;

    $userId = $_SESSION['user']['id'];
    $ip = $_SERVER['REMOTE_ADDR'];

    $stmt = $pdo->prepare("INSERT INTO logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
    $stmt->execute([$userId, $action, $details, $ip]);
}

/**
 * Check if user is logged in
 */
function requireLogin()
{
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }
}

/**
 * Check if user is admin
 */
function requireAdmin()
{
    requireLogin();
    if (strtolower(trim($_SESSION['user']['role'])) !== 'admin') {
        echo "<h1>403 Forbidden</h1><p>You do not have permission to access this page.</p><a href='dashboard.php'>Go Back</a>";
        exit;
    }
}

/**
 * Redirect if already logged in
 */
function redirectIfLoggedIn()
{
    if (isset($_SESSION['user'])) {
        header("Location: dashboard.php");
        exit;
    }
}
?>