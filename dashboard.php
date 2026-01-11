<?php 
include 'db_connect.php';
include 'header.php';

/**
 * Dashboard Logic
 * Fetching real-time stats using global table variables
 */

// 1. Today's Revenue
$today = date('Y-m-d');
$rev_query = $conn->query("SELECT SUM(grand_total) as total FROM $t_sales WHERE DATE(created_at) = '$today'");
$today_revenue = $rev_query->fetch_assoc()['total'] ?? 0;

// 2. Total Sales Count (Lifetime)
$sales_count_query = $conn->query("SELECT COUNT(*) as count FROM $t_sales");
$total_sales = $sales_count_query->fetch_assoc()['count'] ?? 0;

// 3. Product Diversity
$prod_query = $conn->query("SELECT COUNT(*) as count FROM $t_products");
$total_prods = $prod_query->fetch_assoc()['count'] ?? 0;

// 4. Low Stock Alert (Items < 10)
$stock_query = $conn->query("SELECT COUNT(*) as count FROM $t_products WHERE stock < 10");
$low_stock = $stock_query->fetch_assoc()['count'] ?? 0;

// 5. Recent Transactions
$recent_sales = $conn->query("SELECT * FROM $t_sales ORDER BY created_at DESC LIMIT 5");
?>

<div class="container-fluid">
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="glass-card p-4 h-100 border-0 shadow-sm" style="background: linear-gradient(135deg, #fff 0%, #e3f2fd 100%);">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle bg-primary text-white p-2 me-3 d-flex shadow-sm">
                        <span class="material-icons-outlined">payments</span>
                    </div>
                    <span class="small fw-bold text-muted text-uppercase tracking-wider">Today's Revenue</span>
                </div>
                <h2 class="fw-bold mb-0 text-dark">₹<?= number_format($today_revenue, 2) ?></h2>
                <div class="small text-success mt-2">
                    <span class="material-icons-outlined fs-6 align-middle">trending_up</span> Live data
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="glass-card p-4 h-100 border-0 shadow-sm">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle bg-success text-white p-2 me-3 d-flex shadow-sm">
                        <span class="material-icons-outlined">receipt_long</span>
                    </div>
                    <span class="small fw-bold text-muted text-uppercase tracking-wider">Total Sales</span>
                </div>
                <h2 class="fw-bold mb-0 text-dark"><?= number_format($total_sales) ?></h2>
                <div class="small text-muted mt-2">Transactions recorded</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="glass-card p-4 h-100 border-0 shadow-sm">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle bg-info text-white p-2 me-3 d-flex shadow-sm">
                        <span class="material-icons-outlined">inventory_2</span>
                    </div>
                    <span class="small fw-bold text-muted text-uppercase tracking-wider">Active Catalog</span>
                </div>
                <h2 class="fw-bold mb-0 text-dark"><?= $total_prods ?></h2>
                <div class="small text-muted mt-2">Unique items in stock</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="glass-card p-4 h-100 border-0 shadow-sm" style="background: linear-gradient(135deg, #fff 0%, #fff5f5 100%);">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle bg-danger text-white p-2 me-3 d-flex shadow-sm">
                        <span class="material-icons-outlined">priority_high</span>
                    </div>
                    <span class="small fw-bold text-muted text-uppercase tracking-wider">Stock Alerts</span>
                </div>
                <h2 class="fw-bold mb-0 <?= $low_stock > 0 ? 'text-danger' : 'text-dark' ?>"><?= $low_stock ?></h2>
                <div class="small text-muted mt-2">Items need refilling</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="glass-card p-4 h-100 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0 text-dark">Recent Transactions</h5>
                    <a href="sales_report.php" class="btn btn-light btn-sm rounded-pill px-3 fw-bold text-primary">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr class="small text-muted">
                                <th>Invoice</th>
                                <th>Time</th>
                                <th class="text-end">Amount</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recent_sales->num_rows > 0): ?>
                                <?php while($row = $recent_sales->fetch_assoc()): ?>
                                <tr>
                                    <td class="fw-bold text-primary">#<?= $row['id'] ?></td>
                                    <td class="small"><?= date('h:i A', strtotime($row['created_at'])) ?></td>
                                    <td class="text-end fw-bold">₹<?= number_format($row['grand_total'], 2) ?></td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3">Paid</span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center py-4 text-muted">No sales today yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="glass-card p-4 h-100 shadow-sm">
                <h5 class="fw-bold mb-4 text-dark">Quick Actions</h5>
                <div class="d-grid gap-3">
                    <a href="index.php" class="btn btn-primary btn-m3 py-3 d-flex align-items-center justify-content-center">
                        <span class="material-icons-outlined me-2">add_shopping_cart</span>
                        Start New Sale
                    </a>
                    <a href="add_product.php" class="btn btn-outline-primary btn-m3 py-3 d-flex align-items-center justify-content-center">
                        <span class="material-icons-outlined me-2">add_circle_outline</span>
                        Add New Product
                    </a>
                    <a href="settings.php" class="btn btn-light btn-m3 py-3 d-flex align-items-center justify-content-center">
                        <span class="material-icons-outlined me-2">settings_suggest</span>
                        Manage Settings
                    </a>
                </div>
                
                <hr class="my-4 opacity-10">
                
                <div class="p-3 bg-light rounded-4">
                    <div class="d-flex align-items-center text-primary mb-2">
                        <span class="material-icons-outlined fs-5 me-2">info</span>
                        <span class="small fw-bold">System Status</span>
                    </div>
                    <div class="small text-muted lh-sm">
                        Server: Online<br>
                        Time: <?= date('d M, Y H:i') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>