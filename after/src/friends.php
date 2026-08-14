<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
require 'db.php';
$username = $_SESSION['username'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requestToken = $_POST['csrf_token'] ?? '';
    if (!is_string($requestToken) || !hash_equals($_SESSION['csrf_token'], $requestToken)) {
        http_response_code(403);
        exit('Invalid CSRF token');
    }
    $friend = $_POST['friend'];
    $addStmt = mysqli_prepare(
        $conn,
        'INSERT INTO friends (username, friend_username) SELECT ?, username FROM users WHERE username = ?'
    );
    mysqli_stmt_bind_param($addStmt, 'ss', $username, $friend);
    mysqli_stmt_execute($addStmt);
}
$listStmt = mysqli_prepare($conn, 'SELECT friend_username FROM friends WHERE username = ?');
mysqli_stmt_bind_param($listStmt, 's', $username);
mysqli_stmt_execute($listStmt);
$friends = mysqli_stmt_get_result($listStmt);
?>
<!doctype html>
<meta charset="utf-8">
<h1>Friends</h1>
<form method="post">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <input name="friend" placeholder="Username">
    <button>Add</button>
</form>
<?php while ($friend = mysqli_fetch_assoc($friends)): ?>
<div><?= htmlspecialchars($friend['friend_username']) ?></div>
<?php endwhile; ?>
<a href="index.php">Main</a>
