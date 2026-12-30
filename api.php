<?php
// Receives an action from the dashboard pages and returns JSON
require 'session.php';
require 'config.php';
require 'functions/users.php';
require 'functions/customers.php';
require 'functions/bills.php';
require 'functions/pages.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

// What each user type is allowed to do
$allowed = ['getMyBills'];
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin') {
    $allowed = [
        'getUsers', 'addUser', 'updateUser', 'deleteUser',
        'getNewUsers', 'getCustomers', 'addCustomer', 'updateCustomer', 'deleteCustomer',
        'getBills', 'addBill', 'updateBill', 'payBill', 'deleteBill', 'getTotals',
        'getPages', 'addPage', 'updatePage', 'deletePage', 'updateSettings'
    ];
}

if (!isLoggedIn()) {
    $response = ['status' => false, 'message' => 'Please login again', 'expired' => true, 'data' => []];
} elseif (in_array($action, $allowed)) {
    $_SESSION['last_activity'] = time();
    $response = $action($conn);
} else {
    $response = ['status' => false, 'message' => 'Access denied', 'data' => []];
}

echo json_encode($response);
$conn->close();
