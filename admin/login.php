<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === "admin" && $password === "12345") {

        $_SESSION['username'] = $username; // ✅ SAME KEY

        header("Location: dashboard.php"); // dashboard
        exit;

    } else {
        echo "Invalid Username or Password";
    }
}
?>D

<form method="POST" action="login.php">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <button type="submit" name="login">Login</button>
</form>
