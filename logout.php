<?php
/**
 * FIT LAB - Logout Handler
 */
require_once 'config.php';

// Log activity before destroying session
if (isLoggedIn()) {
    logActivity($conn, $_SESSION['user_id'], 'logout', 'User logged out');
}

// Destroy session
session_unset();
session_destroy();

// Clear remember me cookie
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, "/");
}

// Redirect to login page
header("Location: login.php?success=logged_out");
exit();
?>