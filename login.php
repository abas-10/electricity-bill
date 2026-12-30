<?php
require 'session.php';
require 'config.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$username = $_COOKIE['username'] ?? ''; // saved by "Remember me"
$title = 'Login';
require 'head.php';
?>
<body class="center">
<form id="loginForm" class="card small">
    <a class="brand" href="index.php"><?= htmlspecialchars($settings['site_name']) ?></a>
    <h1>Login</h1>
    <?php if (isset($_GET['expired'])) { ?>
        <p class="notice">Your session has expired. Please login again.</p>
    <?php } ?>
    <label for="username">Username</label>
    <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" required>
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>
    <label class="check"><input type="checkbox" name="remember" <?= $username != '' ? 'checked' : '' ?>> Remember me</label>
    <button type="submit">Login</button>
    <p id="msg"></p>
    <p class="links"><a href="register.php">Sign up</a> <a href="forgot.php">Forgot password?</a></p>
</form>

<script src="js/script.js"></script>
<script>
$('#loginForm').submit(function (e) {
    e.preventDefault();
    $.post('auth.php', $(this).serialize() + '&action=login', function (res) {
        if (res.status) window.location = 'dashboard.php';
        else showMessage(res);
    }, 'json');
});
</script>
</body>
</html>
