<?php
// Database connection. Every file that needs the database includes this file.
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli('localhost', 'root', '', 'electricity_db');

if ($conn->connect_error) {
    die('Connection failed. Start MySQL and import database.sql');
}

// Website settings: site name, footer and price per unit
$settings = $conn->query("SELECT site_name, footer_text, price FROM settings WHERE id = 1")->fetch_assoc();

// Clean an input before using it in SQL
function clean($conn, $name) {
    return $conn->real_escape_string(trim($_POST[$name] ?? ''));
}

// Run an INSERT, UPDATE or DELETE and return the answer for the page
function save($conn, $sql, $message) {
    if ($conn->query($sql)) {
        return ['status' => true, 'message' => $message];
    }
    return ['status' => false, 'message' => 'Could not save. Check your data'];
}
