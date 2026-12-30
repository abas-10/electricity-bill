<?php
require 'config.php';
$title = 'Forgot password';
require 'head.php';
?>
<body class="center">
<form id="forgotForm" class="card small">
    <a class="brand" href="index.php"><?= htmlspecialchars($settings['site_name']) ?></a>
    <h1>Forgot password</h1>
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required>
    <label for="email">Email you registered with</label>
    <input type="email" id="email" name="email" required>
    <label for="phone">Phone you registered with</label>
    <input type="text" id="phone" name="phone" required>
    <label for="password">New password</label>
    <input type="password" id="password" name="password" minlength="6" required>
    <button type="submit">Change password</button>
    <p id="msg"></p>
    <p><a href="login.php">Back to login</a></p>
</form>

<script src="js/script.js"></script>
<script>
$('#forgotForm').submit(function (e) {
    e.preventDefault();
    $.post('auth.php', $(this).serialize() + '&action=forgot', function (res) {
        showMessage(res);
        if (res.status) $('#forgotForm')[0].reset();
    }, 'json');
});
</script>
</body>
</html>
