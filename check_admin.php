<?php
// Included at the top of admin pages
require 'check.php';

if ($_SESSION['user_type'] != 'admin') {
    die('Access denied: admins only');
}
