<?php
include 'db_connect.php';

/**
 * Handle POST request from the Add Biller Modal in settings.php
 * Uses the global $tbl_prefix defined in db_connect.php
 */

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect and sanitize input data
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password']; // Will be hashed below
    
    // Create users table if not exists (Safeguard)
    $t_users = $tbl_prefix . 'users';
    $conn->query("CREATE TABLE IF NOT EXISTS $t_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        fullname VARCHAR(255) NOT NULL,
        username VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(50) DEFAULT 'biller',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Hash the password for security
    $hashed_pw = password_hash($password, PASSWORD_DEFAULT);

    // Insert Query
    $sql = "INSERT INTO $t_users (fullname, username, password, role) 
            VALUES ('$fullname', '$username', '$hashed_pw', 'biller')";

    if ($conn->query($sql)) {
        // Redirect back to settings.php with success
        header("Location: settings.php?status=user_added");
        exit();
    } else {
        // Handle duplicate username or other SQL errors
        $error = urlencode($conn->error);
        header("Location: settings.php?status=error&msg=$error");
        exit();
    }
} else {
    // If accessed directly without POST
    header("Location: settings.php");
    exit();
}
?>