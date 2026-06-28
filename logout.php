<?php

session_start();
require_once 'config.php';

// If admin is logging out, clear the admin session
if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) {
    $conn->query("DELETE FROM admin_sessions WHERE admin_email = '{$_SESSION['email']}'");
}

session_unset();
session_destroy();

// Optional redirect target after logout
if (isset($_GET['next']) && $_GET['next'] === 'register') {
	header("Location: form.php#register");
	exit();
}

header("Location: login.php");
exit();

?>