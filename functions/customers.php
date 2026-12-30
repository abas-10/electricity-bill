<?php
// Functions for the customers table

// Users who do not have a meter yet
function getNewUsers($conn) {
    $rows = $conn->query("SELECT users.id, CONCAT(first_name, ' ', last_name) AS fullname
                          FROM users
                          LEFT JOIN customers ON customers.user_id = users.id
                          WHERE users.user_type = 'user' AND customers.id IS NULL
                          ORDER BY first_name")->fetch_all(MYSQLI_ASSOC);
    return ['status' => true, 'data' => $rows];
}

function getCustomers($conn) {
    $rows = $conn->query("SELECT customers.id, CONCAT(first_name, ' ', last_name) AS fullname,
                                 phone, meter_no, address, last_reading
                          FROM customers
                          JOIN users ON users.id = customers.user_id
                          ORDER BY first_name")->fetch_all(MYSQLI_ASSOC);
    return ['status' => true, 'data' => $rows];
}

function addCustomer($conn) {
    $user_id = (int) ($_POST['user_id'] ?? 0);
    $meter_no = clean($conn, 'meter_no');
    $address = clean($conn, 'address');
    $reading = (int) ($_POST['last_reading'] ?? 0);

    if ($meter_no == '' || $address == '' || $reading < 0) {
        return ['status' => false, 'message' => 'Fill in all fields correctly'];
    }
    $check = $conn->query("SELECT id FROM users WHERE id = $user_id AND user_type = 'user'");
    if ($check->num_rows == 0) {
        return ['status' => false, 'message' => 'Choose a user'];
    }
    $check = $conn->query("SELECT id FROM customers WHERE meter_no = '$meter_no' OR user_id = $user_id");
    if ($check->num_rows > 0) {
        return ['status' => false, 'message' => 'This meter or user is already added'];
    }
    return save($conn, "INSERT INTO customers (user_id, meter_no, address, last_reading)
                        VALUES ($user_id, '$meter_no', '$address', $reading)", 'Customer added');
}

function updateCustomer($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    $meter_no = clean($conn, 'meter_no');
    $address = clean($conn, 'address');

    if ($meter_no == '' || $address == '') {
        return ['status' => false, 'message' => 'Fill in all fields correctly'];
    }
    $check = $conn->query("SELECT id FROM customers WHERE meter_no = '$meter_no' AND id != $id");
    if ($check->num_rows > 0) {
        return ['status' => false, 'message' => 'This meter is already added'];
    }
    return save($conn, "UPDATE customers SET meter_no = '$meter_no', address = '$address'
                        WHERE id = $id", 'Customer updated');
}

function deleteCustomer($conn) {
    $id = (int) ($_POST['id'] ?? 0);

    $check = $conn->query("SELECT id FROM bills WHERE customer_id = $id LIMIT 1");
    if ($check->num_rows > 0) {
        return ['status' => false, 'message' => 'This customer has bills and cannot be deleted'];
    }
    return save($conn, "DELETE FROM customers WHERE id = $id", 'Customer deleted');
}
