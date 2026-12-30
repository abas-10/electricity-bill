<?php
require 'config.php';
$title = 'Register';
$is_admin = false; // visitors cannot choose admin
require 'head.php';
?>
<body class="center">
<form id="registerForm" class="card wide">
    <a class="brand" href="index.php"><?= htmlspecialchars($settings['site_name']) ?></a>
    <h1>Create account</h1>
    <div class="fields">
        <?php require 'user_fields.php'; ?>
        <div class="buttons">
            <button type="submit">Register</button>
            <button type="reset" class="light">Reset</button>
        </div>
    </div>
    <p id="msg"></p>
    <p>Have an account? <a href="login.php">Login</a></p>
</form>

<script src="js/script.js"></script>
<script>
$('#registerForm').submit(function (e) {
    e.preventDefault();
    sendForm(this, 'auth.php', 'register', function (res) {
        showMessage(res);
        if (res.status) {
            $('#registerForm')[0].reset();
            $('#msg').text('Account created. You can login now.');
        }
    });
});
</script>
</body>
</html>
