<?php

session_start();
require_once 'config.php';

if (isset($_POST['register'])){
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $conn->real_escape_string($_POST['role']);

    $checkEmail = $conn->query("SELECT email FROM users WHERE email = '$email'");
    if ($checkEmail && $checkEmail->num_rows > 0) {
        $_SESSION['register_error'] = 'Email is already registered!';
        $_SESSION['active_form'] = 'register';
        header("Location: form.php");
        exit();
    }

    // Check if trying to register as admin and another admin already exists

    $stmt = $conn->prepare("INSERT INTO users (id, name, email, password, role) values ('1', 'admin', 'admin@123', 'admin@123', 'admin')");
    $stmt->blind_param("ssss", $name, $email, $password, $role);

    if (!$stmt->execute()) {
        // Registeration successful      
        $_SESSION['success'] = "Registration complete!";
        header("Location: login.php");
        exit();
    } else {
        //Handle error
        $_SESSION['register_error'] = "Database error: " . $stmt->error;
        header("Location: form.php");
        exit();
    

    // if (strtolower($role) === 'admin') {
    //     $adminExists = $conn->query("SELECT id FROM users WHERE LOWER(role) = 'admin'");
    //     if ($adminExists && $adminExists->num_rows > 0) {
    //         $_SESSION['register_error'] = 'You are not allowed to register as admin. An admin already exists!';
    //         $_SESSION['active_form'] = 'register';
    //         header("Location: form.php");
    //         exit();
    //     }
    // }

    $inserted = $conn->query("INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')");
    if ($inserted) {
        $r = strtolower($role);
        // For trainers, require them to log in first, then redirect to trainer page
            if ($r === 'trainer') {
            $_SESSION['active_form'] = 'login';
            $_SESSION['post_login_redirect'] = 'trainer.html';
            $_SESSION['login_error'] = 'Registration successful. Please log in to continue.';
            header("Location: form.php");
            exit();
        }

        // For regular users, require them to log in first and show success message
        if ($r === 'user') {
            $_SESSION['active_form'] = 'login';
            $_SESSION['login_error'] = 'Registration successful. Please log in.';
            header("Location: form.php");
            exit();
        }

        // For admins, require login first and redirect to admin dashboard after login
        if ($r === 'admin') {
            $_SESSION['active_form'] = 'login';
            $_SESSION['post_login_redirect'] = 'admin_dashboard.php';
            $_SESSION['login_error'] = 'Registration successful. Please log in to continue.';
            header("Location: form.php");
            exit();
        }

        // fallback: if some other role appears, send to login
        $_SESSION['active_form'] = 'login';
        $_SESSION['login_error'] = 'Registration successful. Please log in.';
        header("Location: form.php");
        exit();
    } else {
        $_SESSION['register_error'] = 'Registration failed. Please try again.';
        $_SESSION['active_form'] = 'register';
        header("Location: form.php");
        exit();
    }
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            // Check if admin role and another admin is already logged in
            if (strtolower($user['role']) === 'admin') {
                $adminCheck = $conn->query("SELECT * FROM admin_sessions");
                if ($adminCheck && $adminCheck->num_rows > 0) {
                    $_SESSION['login_error'] = 'Another admin is already logged in. Only one admin can be logged in at a time.';
                    $_SESSION['active_form'] = 'login';
                    header("Location: form.php");
                    exit();
                }
            }
            
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['user_id'] = $user['id'];

            // If there is a post-registration redirect, honor it first
            if (!empty($_SESSION['post_login_redirect'])) {
                $redirect = $_SESSION['post_login_redirect'];
                unset($_SESSION['post_login_redirect']);
                header("Location: $redirect");
                exit();
            }

            if (strtolower($user['role']) === 'admin') {
                // Record admin login session
                $_SESSION['is_admin'] = true;
                $conn->query("INSERT INTO admin_sessions (admin_id, admin_name, admin_email) VALUES ({$user['id']}, '{$user['name']}', '{$user['email']}')");
                header("Location: admin_dashboard.php");
            } elseif (strtolower($user['role']) === 'trainer') {
                header("Location: trainer.html");
            } else {
                // regular (unregistered) users go to unregister_user.html after login
                header("Location: unregister_user.html");
            }
            exit();
        }
    }

    $_SESSION['login_error'] = 'Incorrect email or password';
    $_SESSION['active_form'] = 'login';
    header("Location: form.php");
    exit();
}   

}
?>
