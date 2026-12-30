<?php
// Functions for the bills table

function getBills($conn) {
    $rows = $conn->query("SELECT bills.*, CONCAT(first_name, ' ', last_name) AS fullname, meter_no
                          FROM bills
                          JOIN customers ON customers.id = bills.customer_id
                          JOIN users ON users.id = customers.user_id
                          ORDER BY bills.id DESC")->fetch_all(MYSQLI_ASSOC);
    return ['status' => true, 'data' => $rows];
}

// Only the bills of the logged-in customer
function getMyBills($conn) {
    $user_id = (int) $_SESSION['user_id'];
    $rows = $conn->query("SELECT bills.*, meter_no
                          FROM bills
                          JOIN customers ON customers.id = bills.customer_id
                          WHERE customers.user_id = $user_id
                          ORDER BY bills.id DESC")->fetch_all(MYSQLI_ASSOC);
    return ['status' => true, 'data' => $rows];
}

function addBill($conn) {
    global $settings; // from config.php
    $price = $settings['price'];

    $customer_id = (int) ($_POST['customer_id'] ?? 0);
    $month = (int) ($_POST['bill_month'] ?? 0);
    $year = (int) ($_POST['bill_year'] ?? 0);
    $current = (int) ($_POST['current_reading'] ?? 0);

    if ($month < 1 || $month > 12 || $year < 2000 || $year > 2100) {
        return ['status' => false, 'message' => 'Choose a correct month and year'];
    }
    $result = $conn->query("SELECT last_reading FROM customers WHERE id = $customer_id");
    if ($result->num_rows == 0) {
        return ['status' => false, 'message' => 'Choose a customer'];
    }
    $customer = $result->fetch_assoc();
    $previous = $customer['last_reading'];

    // Only one bill per month, and months must go forward
    $check = $conn->query("SELECT id FROM bills WHERE customer_id = $customer_id
                           AND (bill_year > $year OR (bill_year = $year AND bill_month >= $month))");
    if ($check->num_rows > 0) {
        return ['status' => false, 'message' => 'This month or a later month already has a bill'];
    }
    if ($current < $previous) {
        return ['status' => false, 'message' => "Current reading cannot be less than $previous"];
    }

    // Calculate the bill
    $units = $current - $previous;
    $total = $units * $price;

    $response = save($conn, "INSERT INTO bills (customer_id, bill_month, bill_year, previous_reading,
                                                current_reading, units, price, total)
                             VALUES ($customer_id, $month, $year, $previous,
                                     $current, $units, $price, $total)", "Bill saved. Total: $total");
    if ($response['status']) {
        $conn->query("UPDATE customers SET last_reading = $current WHERE id = $customer_id");
    }
    return $response;
}

// A bill can be changed only if it is unpaid and the last one of the customer.
// Returns the bill, or false.
function findOpenBill($conn, $id) {
    $bill = $conn->query("SELECT * FROM bills WHERE id = $id AND status = 'unpaid'")->fetch_assoc();
    if (!$bill) {
        return false;
    }
    $customer_id = $bill['customer_id'];
    $newer = $conn->query("SELECT id FROM bills WHERE customer_id = $customer_id AND id > $id");
    return $newer->num_rows > 0 ? false : $bill;
}

// Correct a wrong reading and calculate the bill again
function updateBill($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    $current = (int) ($_POST['current_reading'] ?? 0);

    $bill = findOpenBill($conn, $id);
    if (!$bill) {
        return ['status' => false, 'message' => 'Only the last unpaid bill can be changed'];
    }
    $previous = $bill['previous_reading'];
    if ($current < $previous) {
        return ['status' => false, 'message' => "Current reading cannot be less than $previous"];
    }

    $units = $current - $previous;
    $total = $units * $bill['price'];
    $customer_id = $bill['customer_id'];

    $response = save($conn, "UPDATE bills SET current_reading = $current, units = $units, total = $total
                             WHERE id = $id", "Bill updated. Total: $total");
    if ($response['status']) {
        $conn->query("UPDATE customers SET last_reading = $current WHERE id = $customer_id");
    }
    return $response;
}

function payBill($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    return save($conn, "UPDATE bills SET status = 'paid' WHERE id = $id", 'Bill marked as paid');
}

function deleteBill($conn) {
    $id = (int) ($_POST['id'] ?? 0);

    $bill = findOpenBill($conn, $id);
    if (!$bill) {
        return ['status' => false, 'message' => 'Only the last unpaid bill can be deleted'];
    }
    $previous = $bill['previous_reading'];
    $customer_id = $bill['customer_id'];

    $response = save($conn, "DELETE FROM bills WHERE id = $id", 'Bill deleted');
    if ($response['status']) {
        $conn->query("UPDATE customers SET last_reading = $previous WHERE id = $customer_id");
    }
    return $response;
}

// Numbers for the admin dashboard
function getTotals($conn) {
    $users = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc();
    $customers = $conn->query("SELECT COUNT(*) AS total FROM customers")->fetch_assoc();
    $paid = $conn->query("SELECT SUM(total) AS total FROM bills WHERE status = 'paid'")->fetch_assoc();
    $unpaid = $conn->query("SELECT SUM(total) AS total FROM bills WHERE status = 'unpaid'")->fetch_assoc();

    return ['status' => true, 'data' => [
        'users' => $users['total'],
        'customers' => $customers['total'],
        'paid' => $paid['total'] ?? '0.00',
        'unpaid' => $unpaid['total'] ?? '0.00'
    ]];
}
