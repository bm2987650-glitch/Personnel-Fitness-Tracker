<?php

session_start();
require_once 'config.php';

if (!isset($_SESSION['email']) || !isset($_SESSION['is_admin'])){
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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <link rel="stylesheet" href="form.css">
</head>
<body style="backgroud:#fff">
    <div class="box">
        <h1>Welcome, <span> <?= $_SESSION['name']; ?> </span></h1>
        <p>This is an  <span>Admin</span>Page</p>
        <button onclick="window.location.href='logout.php'">Logout</button>
    <script src="logout_confirm.js"></script>
    </div>
</body>
</html>