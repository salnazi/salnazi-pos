<?php
/**
 * save_sale.php
 * Path: /11Project/JA_Projects/newpos/save_sale.php
 * Logic: Handles transaction saving, stock deduction, and error rollback.
 */

// Force JSON response for AJAX compatibility
header('Content-Type: application/json');

include 'db_connect.php';

// Get JSON input from the fetch request in main.js
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || empty($input['items'])) {
    echo json_encode(['success' => false, 'message' => 'No order data received']);
    exit;
}

// Transaction safety: Atomicity (All steps must succeed or all will fail)
$conn->begin_transaction();

try {
    // 1. Insert Master Sale Record
    // Uses $t_sales global variable from db_connect
    $stmt = $conn->prepare("INSERT INTO $t_sales (total_amount, tax_amount, grand_total, date_created) VALUES (?, ?, ?, NOW())");
    if (!$stmt) throw new Exception("Sale prepare failed: " . $conn->error);

    $stmt->bind_param("ddd", $input['subtotal'], $input['tax'], $input['total']);
    
    if (!$stmt->execute()) {
        throw new Exception("Sale execute failed: " . $stmt->error);
    }
    
    $sale_id = $conn->insert_id;

    // 2. Prepare statements for Items and Stock Deduction
    // $t_items: Individual lines for the receipt
    // $t_products: The main inventory table
    $stmt_item = $conn->prepare("INSERT INTO $t_items (sale_id, product_name, price, qty, total) VALUES (?, ?, ?, ?, ?)");
    
    // We deduct stock based on NAME (as per your code logic)
    $stmt_stock = $conn->prepare("UPDATE $t_products SET stock = stock - ? WHERE name = ? AND stock >= ?");

    if (!$stmt_item || !$stmt_stock) throw new Exception("Prepare failed: " . $conn->error);
    
    foreach ($input['items'] as $item) {
        $name       = $item['name'];
        $price      = (float)$item['price'];
        $qty        = (int)$item['qty'];
        $line_total = $price * $qty;

        // A. Insert into $t_items
        $stmt_item->bind_param("isdid", $sale_id, $name, $price, $qty, $line_total);
        if (!$stmt_item->execute()) {
            throw new Exception("Failed to record item: " . $name);
        }

        // B. Deduct stock and check if sufficient stock exists
        // The "stock >= ?" condition prevents negative inventory
        $stmt_stock->bind_param("isi", $qty, $name, $qty);
        $stmt_stock->execute();
        
        if ($stmt_stock->affected_rows === 0) {
            throw new Exception("Insufficient stock or product not found: " . $name);
        }
    }

    // 3. Everything succeeded - Commit to Database
    $conn->commit();
    echo json_encode(['success' => true, 'invoice_id' => $sale_id]);

} catch (Exception $e) {
    // Rollback: Undo every insert/update if a single item fails
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>