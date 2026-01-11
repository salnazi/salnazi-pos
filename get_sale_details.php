<?php
include 'db_connect.php';

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = (int)$_GET['id'];

// 1. Fetch the main sale record to get totals
$sale_query = $conn->query("SELECT * FROM $t_sales WHERE id = $id");
$sale = $sale_query->fetch_assoc();

if (!$sale) {
    die("Transaction not found.");
}

// 2. Fetch the items for this sale
$items_res = $conn->query("SELECT * FROM $t_items WHERE sale_id = $id");

// Header Info
echo '<div class="bg-light p-3 rounded-4 mb-3 small">';
echo '<div class="d-flex justify-content-between mb-1"><span>Invoice:</span><b class="text-primary">#' . $id . '</b></div>';
echo '<div class="d-flex justify-content-between"><span>Date:</span><span class="text-muted">' . date('M d, Y h:i A', strtotime($sale['created_at'])) . '</span></div>';
echo '</div>';

// Items Table
echo '<table class="table table-sm table-borderless align-middle small mb-0">';
echo '<thead class="text-muted border-bottom"><tr><th>Product</th><th class="text-center">Qty</th><th class="text-end">Total</th></tr></thead>';
echo '<tbody>';

while($item = $items_res->fetch_assoc()) {
    echo '<tr>';
    echo '<td class="py-2">' . htmlspecialchars($item['product_name']) . '</td>';
    echo '<td class="text-center">' . $item['qty'] . '</td>';
    echo '<td class="text-end fw-bold">₹' . number_format($item['total'], 2) . '</td>';
    echo '</tr>';
}

echo '</tbody>';

// 3. Financial Footer (The Overall Total section)
echo '<tfoot class="border-top">';
echo '<tr>';
echo '<td colspan="2" class="text-end text-muted pt-3">Subtotal</td>';
echo '<td class="text-end fw-bold pt-3">₹' . number_format($sale['total_amount'], 2) . '</td>';
echo '</tr>';

echo '<tr>';
echo '<td colspan="2" class="text-end text-muted">Tax</td>';
echo '<td class="text-end fw-bold">₹' . number_format($sale['tax_amount'], 2) . '</td>';
echo '</tr>';

echo '<tr class="h5">';
echo '<td colspan="2" class="text-end fw-bold text-primary py-3">OVERALL TOTAL</td>';
echo '<td class="text-end fw-bold text-primary py-3">₹' . number_format($sale['grand_total'], 2) . '</td>';
echo '</tr>';
echo '</tfoot>';
echo '</table>';
?>