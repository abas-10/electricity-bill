<?php
// Session code used by all pages
session_start();

$session_time = 5 * 60; // the session expires after 5 minutes of no activity

// True if the user is logged in and the session has not expired
function isLoggedIn() {
    global $session_time;
    return isset($_SESSION['user_id']) && time() - $_SESSION['last_activity'] <= $session_time;
}

// Remove the session data, the session cookie and the session
function endSession() {
    session_unset();
    setcookie(session_name(), '', time() - 3600, '/');
    session_destroy();
}
