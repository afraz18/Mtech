<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($connect, $_POST['username']);
    $email = mysqli_real_escape_string($connect, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($connect, "SELECT * FROM admin_users WHERE username = '$username'");
    if (mysqli_num_rows($check) > 0) {
        header("Location: register.php?error=1");
        exit();
    }

    $query = "INSERT INTO admin_users (username, email, password, role, created_at)
              VALUES ('$username', '$email', '$password', 'admin', NOW())";

    if (mysqli_query($connect, $query)) {
        header("Location: register.php?success=1");
        exit();
    } else {
        header("Location: register.php?error=1");
        exit();
    }
} else {
    header("Location: register.php");
    exit();
}