<?php 
/**
 * add_product.php
 * Path: /11Project/JA_Projects/newpos/add_product.php
 * Updated with Rupee Currency Support
 */
include 'db_connect.php';

// 1. IN-PAGE DELETION LOGIC
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $t_products = $tbl_prefix . 'products';
    $stmt = $conn->prepare("DELETE FROM $t_products WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: add_product.php?status=deleted");
        exit();
    }
}

include 'header.php';
$t_products = $tbl_prefix . 'products';

// Pagination setup
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;
$total_res = $conn->query("SELECT COUNT(*) as cnt FROM $t_products");
$total_count = ($total_res) ? $total_res->fetch_assoc()['cnt'] : 0;
$total_pages = ceil($total_count / $limit);
?>

<div class="glass-card p-4 shadow-sm" style="border-radius: 24px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold m-0 text-primary">Product Inventory</h4>
            <p class="text-muted small m-0">Manage items, pricing, and stock levels</p>
        </div>
        <button class="btn btn-primary btn-m3 shadow-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <span class="material-icons-outlined align-middle">add</span> Add Product
        </button>
    </div>

    <?php if(isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
        <div class="alert alert-warning border-0 rounded-pill small py-2 shadow-sm mb-4">
            <span class="material-icons-outlined align-middle fs-6 me-1">delete_sweep</span> 
            Product successfully removed.
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr class="small text-uppercase text-muted">
                    <th class="ps-3">Item Name</th>
                    <th>Category</th>
                    <th class="text-center">Stock Qty</th>
                    <th>Price</th>
                    <th class="text-end pe-3">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = $conn->query("SELECT * FROM $t_products ORDER BY id DESC LIMIT $start, $limit");
                if ($res && $res->num_rows > 0):
                    while($row = $res->fetch_assoc()): 
                        $stock_class = ($row['stock'] <= 5) ? 'text-danger fw-bold' : 'text-dark';
                ?>
                <tr>
                    <td class="ps-3"><strong><?= htmlspecialchars($row['name']) ?></strong></td>
                    <td><span class="badge bg-light text-dark border rounded-pill px-3"><?= htmlspecialchars($row['category']) ?></span></td>
                    <td class="text-center <?= $stock_class ?>"><?= number_format($row['stock']) ?></td>
                    <td><span class="fw-bold text-primary">₹<?= number_format($row['price'], 2) ?></span></td>
                    <td class="text-end pe-3">
                        <button type="button" 
                                class="btn btn-sm btn-light border-0 rounded-circle shadow-sm" 
                                onclick="openDeleteModal(<?= $row['id'] ?>, '<?= addslashes($row['name']) ?>')">
                            <span class="material-icons-outlined fs-6 text-danger">delete</span>
                        </button>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="5" class="text-center py-5 text-muted">No products found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($total_pages > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link rounded-pill me-2 border-0 bg-light px-3" href="?page=<?= $page-1 ?>">Previous</a>
            </li>
            <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                <a class="page-link rounded-pill ms-2 border-0 bg-light px-3" href="?page=<?= $page+1 ?>">Next</a>
            </li>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 28px;">
            <form action="save_product.php" method="POST">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Item Name</label>
                        <input type="text" name="name" class="form-control rounded-pill px-3 bg-light border-0" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Price (₹)</label>
                            <input type="number" step="0.01" name="price" class="form-control rounded-pill px-3 bg-light border-0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Initial Stock</label>
                            <input type="number" name="stock" class="form-control rounded-pill px-3 bg-light border-0" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-muted">Category</label>
                        <input type="text" name="category" class="form-control rounded-pill px-3 bg-light border-0" placeholder="General">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary btn-m3 w-100 py-3 rounded-pill fw-bold shadow">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 28px; background: #fff;">
            <div class="modal-body text-center p-4">
                <div class="text-danger mb-3">
                    <span class="material-icons-outlined" style="font-size: 48px;">delete_forever</span>
                </div>
                <h5 class="fw-bold">Delete Product?</h5>
                <p class="text-muted small">Remove <b id="delItemName"></b>? This cannot be undone.</p>
                
                <div class="d-grid gap-2 mt-4">
                    <a id="confirmDeleteBtn" href="#" class="btn btn-danger rounded-pill py-2 fw-bold">Delete Now</a>
                    <button type="button" class="btn btn-light rounded-pill py-2" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function openDeleteModal(id, name) {
    document.getElementById('delItemName').innerText = name;
    document.getElementById('confirmDeleteBtn').href = 'add_product.php?action=delete&id=' + id;
    var deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
    deleteModal.show();
}
</script>

<?php include 'footer.php'; ?>