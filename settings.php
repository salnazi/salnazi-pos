<?php 
include 'db_connect.php';
include 'header.php';

// Handle Settings Update
if (isset($_POST['update_settings'])) {
    $name = $conn->real_escape_string($_POST['company_name']);
    $tax = (float)$_POST['tax_percent'];
    $addr = $conn->real_escape_string($_POST['address']);
    
    $conn->query("UPDATE $t_settings SET company_name='$name', tax_percent='$tax', address='$addr' WHERE id=1");
    echo "<script>alert('Settings updated successfully!'); window.location='settings.php';</script>";
}

// Fetch current settings
$settings = $conn->query("SELECT * FROM $t_settings WHERE id = 1")->fetch_assoc();
?>

<div class="row g-4">
    <div class="col-md-8">
        <div class="glass-card p-4 shadow-sm h-100" style="border-radius: 24px;">
            <div class="d-flex align-items-center mb-4">
                <span class="material-icons-outlined text-primary me-2">storefront</span>
                <h4 class="fw-bold m-0">Store Configuration</h4>
            </div>

            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="small fw-bold text-muted mb-1 ms-1">Business Name</label>
                        <input type="text" name="company_name" class="form-control rounded-pill px-3 shadow-sm border-0 bg-light" 
                               value="<?= htmlspecialchars($settings['company_name'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="small fw-bold text-muted mb-1 ms-1">Tax Percentage (%)</label>
                        <div class="input-group">
                            <input type="number" step="0.01" name="tax_percent" class="form-control rounded-pill px-3 shadow-sm border-0 bg-light" 
                                   value="<?= $settings['tax_percent'] ?? 0 ?>" required>
                            <span class="input-group-text bg-transparent border-0">%</span>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="small fw-bold text-muted mb-1 ms-1">Store Address</label>
                        <textarea name="address" class="form-control shadow-sm border-0 bg-light" rows="3" 
                                  style="border-radius: 16px;"><?= htmlspecialchars($settings['address'] ?? '') ?></textarea>
                    </div>
                    <div class="col-12 text-end mt-4">
                        <button type="submit" name="update_settings" class="btn btn-primary rounded-pill px-5 shadow fw-bold">
                            SAVE CONFIGURATION
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="glass-card p-4 shadow-sm h-100 bg-primary text-white" style="border-radius: 24px;">
            <h5 class="fw-bold mb-3">System Info</h5>
            <div class="d-flex justify-content-between mb-2 small opacity-75">
                <span>Database Prefix:</span>
                <code><?= $tbl_prefix ?></code>
            </div>
            <div class="d-flex justify-content-between mb-2 small opacity-75">
                <span>Database Name:</span>
                <span><?= $dbname ?></span>
            </div>
            <hr class="opacity-25">
            <div class="mt-4">
                <p class="small mb-4 opacity-75">Use the database setup tool to completely wipe and reset the system if needed.</p>
                <a href="db_setup.php" class="btn btn-light btn-sm w-100 rounded-pill fw-bold text-primary py-2" 
                   onclick="return confirm('WARNING: This will delete ALL data. Proceed?')">
                    RE-INITIALIZE DATABASE
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="glass-card p-4 shadow-sm" style="border-radius: 24px;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center">
                    <span class="material-icons-outlined text-primary me-2">admin_panel_settings</span>
                    <h5 class="fw-bold m-0">Administrator Access</h5>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr class="text-muted small">
                            <th>Name</th>
                            <th>Username</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $users = $conn->query("SELECT * FROM $t_users WHERE role='admin'");
                        while($u = $users->fetch_assoc()): ?>
                        <tr>
                            <td><b class="text-dark"><?= htmlspecialchars($u['fullname']) ?></b></td>
                            <td><code><?= htmlspecialchars($u['username']) ?></code></td>
                            <td><span class="badge bg-primary-subtle text-primary rounded-pill px-3">ADMIN</span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <p class="small text-muted mt-2 mb-0"><span class="material-icons-outlined fs-6 align-middle me-1">info</span> 
                To manage Biller accounts, use the <b>Billers</b> menu in the navigation.
            </p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>