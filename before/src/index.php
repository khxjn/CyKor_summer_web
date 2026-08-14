<?php session_start(); ?>
<!doctype html>
<meta charset="utf-8">
<h1>Main</h1>
<?php if (isset($_SESSION['username'])): ?>
<a href="friends.php">Friends</a>
<a href="chat.php">Chat</a>
<a href="logout.php">Logout</a>
<?php else: ?>
<a href="login.php">Login</a>
<a href="register.php">Register</a>
<?php endif; ?>
