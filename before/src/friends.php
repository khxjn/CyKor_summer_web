<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
require 'db.php';
$username = $_SESSION['username'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $friend = $_POST['friend'];
    mysqli_query($conn, "INSERT INTO friends SELECT '$username', username FROM users WHERE username='$friend'");
}
$friends = mysqli_query($conn, "SELECT friend_username FROM friends WHERE username='$username'");
?>
<!doctype html>
<meta charset="utf-8">
<h1>Friends</h1>
<form method="post">
    <input name="friend" placeholder="Username">
    <button>Add</button>
</form>
<?php while ($friend = mysqli_fetch_assoc($friends)): ?>
<div><?= htmlspecialchars($friend['friend_username']) ?></div>
<?php endwhile; ?>
<a href="index.php">Main</a>
