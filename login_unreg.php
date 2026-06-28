<?php
// Simple handler for the standalone unregistered-user login form.
session_start();

// Accept posted email/password (no registration required) and redirect to unregister_user.html
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    // password is ignored for this unregistered flow; keep for compatibility
    $password = $_POST['password'] ?? '';

    if (empty($email)) {
        $_SESSION['login_error'] = 'Please provide an email address.';
        header('Location: login.php');
        exit();
    }

    // Set a minimal session for the unregistered user
    $_SESSION['email'] = $email;
    // create a simple display name from email local-part
    $local = strstr($email, '@', true);
    $_SESSION['name'] = $local ? $local : $email;

    // Redirect to the unregistered-user interface
    header('Location: unregister_user.html');
    exit();
}

// If accessed directly, redirect back to login page
header('Location: login.php');
exit();
