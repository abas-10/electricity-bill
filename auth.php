<?php
// Register, login, forgot password and logout
require 'session.php';
require 'config.php';
require 'functions/users.php';
header('Content-Type: application/json');

// People who register are always normal, active users.
// Only an admin can create another admin (Users page).
function register($conn) {
    return insertUser($conn, 'user', 'active');
}

function login($conn) {
    $username = clean($conn, 'username');
    $password = clean($conn, 'password');

    if ($username == '' || $password == '') {
        return ['status' => false, 'message' => 'Enter your username and password'];
    }

    $result = $conn->query("SELECT id, first_name, last_name, username, picture, user_type, status
                            FROM users
                            WHERE username = '$username' AND password = PASSWORD('$password')");
    if ($result->num_rows == 0) {
        return ['status' => false, 'message' => 'Invalid username or password'];
    }
    $user = $result->fetch_assoc();
    if ($user['status'] != 'active') {
        return ['status' => false, 'message' => 'Your account is not active'];
    }

    // Save the user in the session
    session_regenerate_id(true); // new session id after login
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['fullname'] = $user['first_name'] . ' ' . $user['last_name'];
    $_SESSION['picture'] = $user['picture'];
    $_SESSION['user_type'] = $user['user_type'];
    $_SESSION['last_activity'] = time();

    // Remember me: keep only the username, for 30 days
    if (isset($_POST['remember'])) {
        setcookie('username', $user['username'],
            ['expires' => time() + 60 * 60 * 24 * 30, 'path' => '/', 'httponly' => true]);
    } else {
        setcookie('username', '', time() - 3600, '/');
    }
    return ['status' => true, 'message' => 'Login successful'];
}

// A normal user can choose a new password if username, email and phone are all correct
function forgot($conn) {
    $username = clean($conn, 'username');
    $email = clean($conn, 'email');
    $phone = clean($conn, 'phone');
    $password = clean($conn, 'password');

    if ($username == '' || $email == '' || $phone == '') {
        return ['status' => false, 'message' => 'All fields are required'];
    }
    if (strlen($password) < 6) {
        return ['status' => false, 'message' => 'Password must have at least 6 characters'];
    }

    $result = $conn->query("SELECT id FROM users WHERE username = '$username' AND email = '$email'
                            AND phone = '$phone' AND user_type = 'user'");
    if ($result->num_rows == 0) {
        return ['status' => false, 'message' => 'These details are not correct'];
    }
    $user = $result->fetch_assoc();
    $id = $user['id'];
    return save($conn, "UPDATE users SET password = PASSWORD('$password') WHERE id = $id", 'Password changed');
}

function logout($conn) {
    endSession();
    setcookie('username', '', time() - 3600, '/'); // also remove the remember me cookie
    return ['status' => true, 'message' => 'Logged out'];
}

$action = $_POST['action'] ?? '';
$allowed = ['register', 'login', 'forgot', 'logout'];

if (in_array($action, $allowed)) {
    $response = $action($conn);
} else {
    $response = ['status' => false, 'message' => 'Invalid action'];
}

echo json_encode($response);
$conn->close();
