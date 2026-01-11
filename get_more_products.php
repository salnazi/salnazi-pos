<?php
include 'db_connect.php';

$t_products = $tbl_prefix . 'products';
$limit = 12;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch next batch
$sql = "SELECT * FROM $t_products LIMIT $offset, $limit";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($item = $result->fetch_assoc()) {
        ?>
        <div class="col-6 col-sm-4 col-md-3 col-xl-2 product-item" data-name="<?= strtolower(htmlspecialchars($item['name'])) ?>">
            <div class="card h-100 border-0 shadow-sm pos-product-card p-3 text-center" 
                 onclick="addToCart(<?= $item['id'] ?>, '<?= addslashes($item['name']) ?>', <?= $item['price'] ?>)"
                 style="background: #f8f9fa; cursor: pointer;">
                <div class="bg-white rounded-circle d-inline-flex p-3 mb-2 mx-auto shadow-sm">
                    <span class="material-icons-outlined text-primary">inventory_2</span>
                </div>
                <div class="small fw-bold text-dark text-truncate w-100"><?= htmlspecialchars($item['name']) ?></div>
                <div class="badge bg-primary-subtle text-primary rounded-pill">$<?= number_format($item['price'], 2) ?></div>
            </div>
        </div>
        <?php
    }
} else {
    echo "DONE"; // Tells JS there are no more products
}
?>