<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'db.php';
    $username = $_POST['username'];
    $password = $_POST['password'];
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, 'INSERT INTO users (username, password) VALUES (?, ?)');
    mysqli_stmt_bind_param($stmt, 'ss', $username, $passwordHash);
    mysqli_stmt_execute($stmt);
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<meta charset="utf-8">
<h1>Register</h1>
<form method="post">
    <input name="username" placeholder="Username">
    <input name="password" type="password" placeholder="Password">
    <button>Register</button>
</form>
<a href="index.php">Main</a>
