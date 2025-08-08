<?php
session_start();

require 'koneksi.php';

// Restrict access to admin role
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header('Location:login/login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
</head>

<body>
    <h1>Welcome to the Admin Page!</h1>
    <p>This content is only accessible by users with the 'admin' role.</p>
    <a href="login/logout.php">Logout</a>
</body>

</html>