<?php
session_start();

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

$user_benar = "admin";
$pass_benar = "unsubmasagi";

if ($username == $user_benar && $password == $pass_benar) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;
    header("Location: dashboard.php");
    exit;
} else {
    echo "<script>
        alert('UPSS!! ADA YANG SALAH!');
        window.location='index.php';
    </script>";
}
