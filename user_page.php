<?php

session_start();
if (!isset($_SESSION['email'])){
    header("Location: form.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Page</title>
    <link rel="stylesheet" href="form.css">
</head>
<body style="backgroud:#fff">
    <div class="box">
        <h1>Welcome, <span> <?= $_SESSION['name']; ?> </span></h1>
        <p>This is an  <span>User</span>Page</p>
        <button onclick="window.location.href='logout.php'">Logout</button>
    <script src="logout_confirm.js"></script>
    </div>
</body>
</html>