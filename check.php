<?php
// Included at the top of every dashboard page
require 'session.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (!isLoggedIn()) {
    endSession();
    header('Location: login.php?expired=1');
    exit;
}
$_SESSION['last_activity'] = time(); // update on every request

require 'config.php';
