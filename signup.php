<?php

require "config.php";

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($email === '' || $password === '') {
    die("Email or password empty");
}
$check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
if (!$check) {
    die("Check query failed: " . mysqli_error($conn));
}
if (mysqli_num_rows($check) > 0) {
    die("User already exists");
}

$query = "INSERT INTO users (email, password, role)
          VALUES ('$email', '$password', 'HR')";

if (!mysqli_query($conn, $query)) {
    die("Insert failed: " . mysqli_error($conn));
}

echo "Signup successful. <a href='login.html'>Login</a>";
?>