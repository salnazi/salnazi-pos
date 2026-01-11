<?php 
include 'db_connect.php';
include 'header.php';

$t_users = $tbl_prefix . 'users';

// Ensure table exists (Safe fallback)
$conn->query("CREATE TABLE IF NOT EXISTS $t_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(255) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) DEFAULT 'biller',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Pagination Logic
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch Total for Pagination
$count_res = $conn->query("SELECT COUNT(*) as total FROM $t_users");
$total_rows = $count_res->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $limit);

// Fetch Biller Records
$res = $conn->query("SELECT * FROM $t_users ORDER BY fullname ASC LIMIT $offset, $limit");
?>

<div class="glass-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold m-0 text-primary">Biller Accounts</h4>
            <p class="text-muted small m-0">Manage staff access and permissions</p>
        </div>
        <button class="btn btn-primary btn-m3 shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addBillerModal">
            <span class="material-icons-outlined me-2">person_add</span> Add New Biller
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Joined Date</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($res->num_rows > 0): ?>
                    <?php while($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <span class="material-icons-outlined">person</span>
                                </div>
                                <strong><?= htmlspecialchars($row['fullname']) ?></strong>
                            </div>
                        </td>
                        <td><code class="text-dark"><?= htmlspecialchars($row['username']) ?></code></td>
                        <td>
                            <span class="badge rounded-pill bg-info-subtle text-info border border-info-subtle px-3">
                                <?= strtoupper($row['role']) ?>
                            </span>
                        </td>
                        <td class="small text-muted"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-danger border-0" 
                                    onclick="confirmDelete('delete_biller.php?id=<?= $row['id'] ?>')">
                                <span class="material-icons-outlined fs-6">delete</span>
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">No billers found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($total_pages > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link border-0 rounded-circle mx-1" href="?page=<?= $page - 1 ?>">
                    <span class="material-icons-outlined">chevron_left</span>
                </a>
            </li>
            <?php for($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                <a class="page-link border-0 rounded-circle mx-1 px-3" href="?page=<?= $i ?>"><?= $i ?></a>
            </li>
            <?php endfor; ?>
            <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                <a class="page-link border-0 rounded-circle mx-1" href="?page=<?= $page + 1 ?>">
                    <span class="material-icons-outlined">chevron_right</span>
                </a>
            </li>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<div class="modal fade" id="addBillerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Create Biller Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="save_biller.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Full Name</label>
                        <input type="text" name="fullname" class="form-control" placeholder="Enter staff name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Login Username</label>
                        <input type="text" name="username" class="form-control" placeholder="e.g. john_pos" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Access Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light btn-m3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-m3 px-4">Save Biller</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>