<?php

session_start();

$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];

$activeForm = $_SESSION['active_form'] ?? 'register';

session_unset();

function showError($error) {
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

function isActiveForm($formName, $activeForm) {
    return $formName === $activeForm ? 'active' : '';
}

?>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
    <link rel="stylesheet" href="form.css">
</head>
<body>
    <section class="container <?= isActiveForm('register', $activeForm); ?>" id="register-form">
        <header>Registration Form</header>
        <form action="login_register.php" class="form" method="post">
         
        <?= showError($errors['register']); ?>

            <div class="input-box">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter full name" required/>
            </div>

            <div class="input-box">
                <label>Email Address</label>
                <input type="text" name="email" placeholder="Enter email address" required/>
            </div>

    

                </div>
            </div>


            <div class="input-box">
                <label>Password</label>
                <input type="text" name="password" placeholder="Enter password" required/>
            </div>

            <!-- <div class="input-box">
                <label>Confirm Password</label>
                <input type="text" placeholder="Enter confirm password" required/>
            </div> -->


             <div class="input-box">
                <label>Enter Role</label>
            </div>

            <div class="select-box">
                <select name="role" required>
                    <option value="">--Select Role--</option>
                    <option value="Admin">Admin</option>
                    <option value="Trainer">Trainer</option>
                    <option value="User">User</option>
                </select> 
            </div>        

            <p class="account">Already have An Account <a href="#" onclick="showForm('login-form')">Log In</a></p>

            <button type="submit" name="register">Submit</button>

        </form>        
    </section>



<!-- SignIn Section Start -->
    <section class="container <?= isActiveForm('login', $activeForm); ?>" id="login-form">
        <header>Login In</header>
        <form action="login_register.php" class="form" method="post">

         <?= showError($errors['login']); ?>

            <div class="input-box">
                <label>Email Address</label>
                <input type="text" name="email" placeholder="Enter email address" required/>
            </div>
            <div class="input-box">
                <label>Password</label>
                <input type="text" name="password" placeholder="Enter password" required/>
            </div>


            <p class="account">Don't have An Account <a href="#" onclick="showForm('register-form')">Register</a></p>

            <button type="submit" name="login" >Submit</button>

        </form>
    </section>

    <script src="form.js"></script>
</body>
</html>