<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'db.php';
    $username = $_POST['username'];
    $password = $_POST['password'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    if (mysqli_num_rows($result)) {
        $_SESSION['username'] = $username;
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<meta charset="utf-8">
<h1>Login</h1>
<form method="post">
    <input name="username" placeholder="Username">
    <input name="password" type="password" placeholder="Password">
    <button>Login</button>
</form>
<a href="index.php">Main</a>
