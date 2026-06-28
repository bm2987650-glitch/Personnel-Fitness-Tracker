<?php
session_start();

$login_error = $_SESSION['login_error'] ?? '';
session_unset();
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="form.css">
    <style>
        /* ensure container visible on this standalone page */
        .container { display: block; max-width: 480px; }
    </style>
</head>
<body>
    <section class="container active" id="login-form">
        <header>Login</header>
        <form action="login_unreg.php" class="form" method="post">

            <?php if (!empty($login_error)) echo "<p class='error-message'>".htmlspecialchars($login_error)."</p>"; ?>

            <div class="input-box">
                <label>Email Address</label>
                <input type="text" name="email" placeholder="Enter email address" required/>
            </div>
            <div class="input-box">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password" required/>
            </div>

            <button type="submit" name="login">Submit</button>

        </form>
    </section>
</body>
</html>
