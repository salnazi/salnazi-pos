<?php
include 'db_connect.php';

// Check if data was sent via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Sanitize and collect inputs
    $name = $conn->real_escape_string($_POST['name']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $category = !empty($_POST['category']) ? $conn->real_escape_string($_POST['category']) : 'General';

    // Prepare the SQL statement
    // Using the table variable $t_products defined in your db_connect/index
    $sql = "INSERT INTO $t_products (name, price, stock, category) VALUES ('$name', $price, $stock, '$category')";

    if ($conn->query($sql)) {
        // Redirect back to the inventory page with a success flag
        header("Location: add_product.php?msg=success");
        exit();
    } else {
        // Error handling
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    // If someone tries to access this file directly without POST
    header("Location: add_product.php");
    exit();
}
?>