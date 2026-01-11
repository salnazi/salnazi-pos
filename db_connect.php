<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'jasquare_ai';

// Initialize connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/**
 * Global Table Configuration
 * Prefixing ensures no conflict with other apps in the same database.
 */
$tbl_prefix = 'newpos_'; 

// Global table variables used across the entire application
$t_sales    = $tbl_prefix . 'sales';
$t_items    = $tbl_prefix . 'sales_items';
$t_products = $tbl_prefix . 'products';
$t_settings = $tbl_prefix . 'settings';
$t_users    = $tbl_prefix . 'users';

// Set charset to utf8mb4 for better compatibility (emojis, special characters)
$conn->set_charset("utf8mb4");
?>