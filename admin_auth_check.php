<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['email']) || !isset($_SESSION['is_admin'])) {
    header("Location: form.php");
    exit();
}

// Check if this admin's session exists in admin_sessions table
$adminCheck = $conn->query("SELECT * FROM admin_sessions WHERE admin_email = '{$_SESSION['email']}'");
if (!$adminCheck || $adminCheck->num_rows === 0) {
    // Admin session not found, clear session and redirect to login
    session_unset();
    session_destroy();
    header("Location: form.php");
    exit();
}

// Update last activity
$conn->query("UPDATE admin_sessions SET last_activity = NOW() WHERE admin_email = '{$_SESSION['email']}'");
?>
