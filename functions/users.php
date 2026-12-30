<?php
// Functions for the users table

// Validate the user form. Returns an error message, or '' if all is correct.
function checkUser($conn, $id) {
    $username = clean($conn, 'username');
    $email = clean($conn, 'email');
    $password = clean($conn, 'password');

    if (clean($conn, 'first_name') == '' || clean($conn, 'last_name') == '') {
        return 'Enter the first name and last name';
    }
    if (!in_array(clean($conn, 'sex'), ['male', 'female'])) {
        return 'Choose the sex';
    }
    if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
        return 'Username: at least 3 letters, numbers or _';
    }
    // When editing, an empty password means: keep the old one
    if (strlen($password) < 6 && !($id > 0 && $password == '')) {
        return 'Password must have at least 6 characters';
    }
    if (!preg_match('/^\+?[0-9]{7,15}$/', clean($conn, 'phone'))) {
        return 'Phone must have 7 to 15 numbers';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Enter a correct email';
    }

    $check = $conn->query("SELECT id FROM users
                           WHERE (username = '$username' OR email = '$email') AND id != $id");
    if ($check->num_rows > 0) {
        return 'Username or email already exists';
    }
    return '';
}

// Save the uploaded picture. Returns the file name, '' if no picture was chosen,
// or false if the picture is not correct.
function savePicture() {
    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] == UPLOAD_ERR_NO_FILE) {
        return '';
    }
    $file = $_FILES['photo'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if ($file['error'] != 0 || $file['size'] > 2 * 1024 * 1024
        || !in_array($ext, ['jpg', 'jpeg', 'png']) || !getimagesize($file['tmp_name'])) {
        return false;
    }

    $name = uniqid() . '.' . $ext; // a new name, so pictures never replace each other
    if (!@move_uploaded_file($file['tmp_name'], 'uploads/' . $name)) {
        return false;
    }
    return $name;
}

// Insert a user. Used by the register page and by the admin.
function insertUser($conn, $user_type, $status) {
    $error = checkUser($conn, 0);
    if ($error != '') {
        return ['status' => false, 'message' => $error];
    }

    $picture = savePicture();
    if ($picture === false) {
        return ['status' => false, 'message' => 'Picture not saved: use JPG or PNG, up to 2 MB'];
    }
    if ($picture == '') {
        $picture = 'default.svg';
    }

    $first_name = clean($conn, 'first_name');
    $last_name = clean($conn, 'last_name');
    $sex = clean($conn, 'sex');
    $username = clean($conn, 'username');
    $password = clean($conn, 'password');
    $phone = clean($conn, 'phone');
    $email = clean($conn, 'email');

    return save($conn, "INSERT INTO users (first_name, last_name, sex, username, password,
                                           phone, email, picture, user_type, status)
                        VALUES ('$first_name', '$last_name', '$sex', '$username', PASSWORD('$password'),
                                '$phone', '$email', '$picture', '$user_type', '$status')", 'Account created');
}

function getUsers($conn) {
    $rows = $conn->query("SELECT id, first_name, last_name, sex, username, phone, email,
                                 picture, user_type, status
                          FROM users ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
    return ['status' => true, 'data' => $rows];
}

function addUser($conn) {
    $user_type = clean($conn, 'user_type') == 'admin' ? 'admin' : 'user';
    $status = clean($conn, 'status') == 'active' ? 'active' : 'not active';
    return insertUser($conn, $user_type, $status);
}

function updateUser($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    $user_type = clean($conn, 'user_type') == 'admin' ? 'admin' : 'user';
    $status = clean($conn, 'status') == 'active' ? 'active' : 'not active';

    $error = checkUser($conn, $id);
    if ($error != '') {
        return ['status' => false, 'message' => $error];
    }
    if ($id == $_SESSION['user_id'] && ($user_type != 'admin' || $status != 'active')) {
        return ['status' => false, 'message' => 'You cannot remove your own admin access'];
    }

    $picture = savePicture();
    if ($picture === false) {
        return ['status' => false, 'message' => 'Picture not saved: use JPG or PNG, up to 2 MB'];
    }

    $first_name = clean($conn, 'first_name');
    $last_name = clean($conn, 'last_name');
    $sex = clean($conn, 'sex');
    $username = clean($conn, 'username');
    $password = clean($conn, 'password');
    $phone = clean($conn, 'phone');
    $email = clean($conn, 'email');

    $sql = "UPDATE users SET first_name = '$first_name', last_name = '$last_name', sex = '$sex',
                             username = '$username', phone = '$phone', email = '$email',
                             user_type = '$user_type', status = '$status'";
    if ($password != '') {
        $sql .= ", password = PASSWORD('$password')";
    }
    if ($picture != '') {
        $sql .= ", picture = '$picture'";
    }
    return save($conn, $sql . " WHERE id = $id", 'User updated');
}

function deleteUser($conn) {
    $id = (int) ($_POST['id'] ?? 0);

    if ($id == $_SESSION['user_id']) {
        return ['status' => false, 'message' => 'You cannot delete your own account'];
    }
    $check = $conn->query("SELECT id FROM customers WHERE user_id = $id");
    if ($check->num_rows > 0) {
        return ['status' => false, 'message' => 'This user has a meter. Set the user to not active instead'];
    }
    return save($conn, "DELETE FROM users WHERE id = $id", 'User deleted');
}
