<?php
include 'db_connect.php';

if (!isset($_GET['id'])) {
    die("Invalid Invoice ID");
}

$id = (int)$_GET['id'];

// 1. Fetch Sale & Settings (Using company_name and address from your db_setup)
$sale = $conn->query("SELECT * FROM $t_sales WHERE id = $id")->fetch_assoc();
$settings = $conn->query("SELECT * FROM $t_settings WHERE id = 1")->fetch_assoc();

if (!$sale) {
    die("Transaction not found.");
}

// 2. Fetch Items
$items_res = $conn->query("SELECT * FROM $t_items WHERE sale_id = $id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt #<?= $id ?></title>
    <style>
        /* Thermal Printer Styling (80mm/58mm) */
        body { 
            font-family: 'Courier New', Courier, monospace; 
            width: 300px; 
            margin: 0 auto; 
            padding: 10px; 
            font-size: 13px;
            color: #000;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .dashed-line { border-top: 1px dashed #000; margin: 10px 0; }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 11px; text-transform: uppercase; }
        
        .receipt-header h2 { margin: 0; text-transform: uppercase; }
        .receipt-header p { margin: 2px 0; font-size: 11px; }
        
        .totals-table td { padding: 2px 0; }
        .grand-total { font-size: 18px; }

        @media print {
            @page { margin: 0; }
            body { margin: 0.5cm; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print(); window.onafterprint = function(){ window.close(); }">

    <div class="receipt-header text-center">
        <h2><?= htmlspecialchars($settings['company_name'] ?? 'POS SYSTEM') ?></h2>
        <p><?= nl2br(htmlspecialchars($settings['address'] ?? 'Store Address')) ?></p>
        
        <div class="dashed-line"></div>
        <p class="fw-bold">INVOICE: #<?= $id ?></p>
        <p>Date: <?= date('M d, Y h:i A', strtotime($sale['created_at'])) ?></p>
    </div>

    <div class="dashed-line"></div>

    <table>
        <thead>
            <tr>
                <th style="width: 50%;">Item</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php while($item = $items_res->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($item['product_name']) ?></td>
                <td class="text-center"><?= $item['qty'] ?></td>
                <td class="text-right">₹<?= number_format($item['total'], 2) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="dashed-line"></div>

    <table class="totals-table">
        <tr>
            <td class="text-right">Subtotal:</td>
            <td class="text-right fw-bold" style="width: 35%;">₹<?= number_format($sale['total_amount'], 2) ?></td>
        </tr>
        <tr>
            <td class="text-right">Tax (<?= $settings['tax_percent'] ?>%):</td>
            <td class="text-right fw-bold">₹<?= number_format($sale['tax_amount'], 2) ?></td>
        </tr>
        <tr class="grand-total">
            <td class="text-right fw-bold">TOTAL:</td>
            <td class="text-right fw-bold">₹<?= number_format($sale['grand_total'], 2) ?></td>
        </tr>
    </table>

    <div class="dashed-line"></div>
    
    <div class="text-center">
        <p class="fw-bold">THANK YOU FOR YOUR VISIT!</p>
        <p style="font-size: 10px;">Powered by Salnazi POS</p>
    </div>

    <div class="no-print text-center" style="margin-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">Print Receipt</button>
    </div>

</body>
</html>