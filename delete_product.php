<?php
/**
 * delete_product.php
 * Path: /11Project/JA_Projects/newpos/delete_product.php
 * Logic: Deletes a product from the catalog based on ID.
 */

include 'db_connect.php';

// Check if ID is provided and is a valid number
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    
    $id = (int)$_GET['id'];
    
    // Prepare the delete statement using the global table variable
    // $t_products is defined in db_connect.php
    $stmt = $conn->prepare("DELETE FROM $t_products WHERE id = ?");
    
    if ($stmt) {
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            // Success: Redirect back to inventory with a success flag
            header("Location: add_product.php?status=deleted");
            exit();
        } else {
            // SQL Execution Error
            die("Error executing delete: " . $stmt->error);
        }
    } else {
        // Preparation Error
        die("Error preparing statement: " . $conn->error);
    }

} else {
    // No ID provided or invalid access
    header("Location: add_product.php");
    exit();
}
?>