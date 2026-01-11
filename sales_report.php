<?php 
include 'db_connect.php';
include 'header.php';

// Pagination & Filtering
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

$date_filter = "";
if (isset($_GET['start_date']) && isset($_GET['end_date']) && !empty($_GET['start_date'])) {
    $s = $conn->real_escape_string($_GET['start_date']);
    $e = $conn->real_escape_string($_GET['end_date']);
    $date_filter = "WHERE DATE(created_at) BETWEEN '$s' AND '$e'";
}

// Fetch Sales
$sales_sql = "SELECT * FROM $t_sales $date_filter ORDER BY created_at DESC LIMIT $start, $limit";
$res = $conn->query($sales_sql);

// Fetch Total for Pagination
$count_res = $conn->query("SELECT COUNT(*) as total FROM $t_sales $date_filter");
$total_rows = $count_res->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $limit);
?>

<div class="glass-card p-4 shadow-sm" style="border-radius: 24px; background: rgba(255,255,255,0.9); backdrop-filter: blur(10px);">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold m-0 text-primary">Sales Report</h4>
            <p class="text-muted small m-0">Review transactions and revenue history</p>
        </div>
        
        <form class="d-flex gap-2 align-items-end" method="GET">
            <div>
                <label class="small fw-bold text-muted ms-1">From</label>
                <input type="date" name="start_date" class="form-control form-control-sm rounded-pill px-3" value="<?= $_GET['start_date'] ?? '' ?>">
            </div>
            <div>
                <label class="small fw-bold text-muted ms-1">To</label>
                <input type="date" name="end_date" class="form-control form-control-sm rounded-pill px-3" value="<?= $_GET['end_date'] ?? '' ?>">
            </div>
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">Filter</button>
            <?php if($date_filter): ?>
                <a href="sales_report.php" class="btn btn-light btn-sm rounded-pill px-3 border">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr class="small text-uppercase text-muted">
                    <th class="ps-3">Invoice ID</th>
                    <th>Date & Time</th>
                    <th class="text-end">Subtotal</th>
                    <th class="text-end">Tax</th>
                    <th class="text-end">Grand Total</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($res->num_rows > 0): ?>
                    <?php while($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td class="ps-3 fw-bold text-primary">#<?= $row['id'] ?></td>
                        <td>
                            <div class="small fw-medium"><?= date('M d, Y', strtotime($row['created_at'])) ?></div>
                            <div class="text-muted" style="font-size: 11px;"><?= date('h:i A', strtotime($row['created_at'])) ?></div>
                        </td>
                        <td class="text-end text-muted small">₹<?= number_format($row['total_amount'], 2) ?></td>
                        <td class="text-end text-muted small">₹<?= number_format($row['tax_amount'], 2) ?></td>
                        <td class="text-end fw-bold text-dark">₹<?= number_format($row['grand_total'], 2) ?></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-light border-0 rounded-pill shadow-sm px-3" 
                                    onclick="viewDetails(<?= $row['id'] ?>)">
                                <span class="material-icons-outlined fs-6 align-middle">visibility</span> Details
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No transactions found for this period.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($total_pages > 1): ?>
    <nav class="mt-4">
        <ul class="pagination pagination-sm justify-content-center">
            <?php for($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                <a class="page-link rounded-circle mx-1 border-0 shadow-sm" href="?page=<?= $i ?>&start_date=<?= $_GET['start_date'] ?? '' ?>&end_date=<?= $_GET['end_date'] ?? '' ?>"><?= $i ?></a>
            </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 28px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold m-0">Transaction Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailsBody">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary spinner-border-sm"></div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" id="btnPrintDetails">
                    <span class="material-icons-outlined align-middle fs-6 me-1">print</span> PRINT RECEIPT
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentActiveInvoice = null;

function viewDetails(saleId) {
    currentActiveInvoice = saleId;
    const modal = new bootstrap.Modal(document.getElementById('detailsModal'));
    const body = document.getElementById('detailsBody');
    
    body.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary spinner-border-sm"></div></div>';
    modal.show();

    fetch('get_sale_details.php?id=' + saleId)
        .then(response => response.text())
        .then(html => {
            body.innerHTML = html;
        })
        .catch(err => {
            body.innerHTML = '<div class="alert alert-danger m-3">Error loading details.</div>';
        });

    // Handle Print Button
    document.getElementById('btnPrintDetails').onclick = function() {
        window.open('print_receipt.php?id=' + currentActiveInvoice, '_blank', 'width=400,height=600');
    };
}
</script>

<?php include 'footer.php'; ?>