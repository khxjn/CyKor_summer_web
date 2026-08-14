<?php
session_start();
if (isset($_SESSION['username']) && empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!doctype html>
<meta charset="utf-8">
<h1>Main</h1>
<?php if (isset($_SESSION['username'])): ?>
<a href="friends.php">Friends</a>
<a href="chat.php">Chat</a>
<form method="post" action="logout.php">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit">Logout</button>
</form>
<?php else: ?>
<a href="login.php">Login</a>
<a href="register.php">Register</a>
<?php endif; ?>
