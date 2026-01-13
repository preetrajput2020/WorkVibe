<?php
session_start();
require "config.php";

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
if ($email == '' || $password == '') {
    die("Email or password missing");
}
$query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

if (mysqli_num_rows($result) == 1) {
    $_SESSION['user'] = $email;
    header("Location: dashboard.php");
    exit;
} else {
    echo "Invalid email or password";
}
