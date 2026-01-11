<?php
/**
 * header.php
 * Path: /11Project/JA_Projects/newpos/header.php
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db_connect.php';

// Fetch Shop Name from settings
$shop_query = $conn->query("SELECT company_name FROM $t_settings WHERE id = 1");
$shop_name = ($shop_query && $shop_query->num_rows > 0) ? $shop_query->fetch_assoc()['company_name'] : "SMALL SHOP POS";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($shop_name) ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Material+Icons+Outlined&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --m3-primary: #0061a4;
            --m3-surface: #f3f4f9;
            --m3-surface-variant: #dfe2eb;
            --m3-on-surface: #1a1c1e;
            --glass-bg: rgba(255, 255, 255, 0.85);
            --sidebar-width-collapsed: 75px;
            --sidebar-width-expanded: 240px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--m3-surface);
            color: var(--m3-on-surface);
            height: 100vh;
            margin: 0;
            display: flex; 
            overflow: hidden;
        }

        /* Sidebar Container */
        .sidebar {
            width: var(--sidebar-width-collapsed);
            min-width: var(--sidebar-width-collapsed);
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid rgba(0,0,0,0.1);
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            z-index: 1050;
            overflow: hidden;
        }

        .sidebar:hover {
            width: var(--sidebar-width-expanded);
            min-width: var(--sidebar-width-expanded);
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 1px;
            color: #444;
            border-radius: 16px;
            margin: 4px 10px;
            transition: background 0.2s ease;
            white-space: nowrap;
            text-decoration: none;
        }

        .nav-link:hover {
            background: var(--m3-surface-variant);
            color: var(--m3-primary);
        }

        .nav-link.active {
            background: #d1e4ff;
            color: var(--m3-primary);
            font-weight: 600;
        }

        .nav-link .material-icons-outlined {
            min-width: 48px;
            font-size: 24px;
            display: flex;
            justify-content: center;
        }

        .nav-text {
            opacity: 0;
            transition: opacity 0.2s;
            font-size: 14px;
            margin-left: 4px;
        }

        .sidebar:hover .nav-text {
            opacity: 1;
        }

        /* Main Container */
        .main-container {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0; 
        }

        /* Top Bar */
        .top-bar {
            height: 64px;
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            padding: 0 24px;
            justify-content: space-between;
        }

        .top-user-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .top-action-btn {
            color: #555;
            text-decoration: none;
            padding: 8px;
            border-radius: 50%;
            display: flex;
            transition: background 0.2s;
        }

        .top-action-btn:hover {
            background: var(--m3-surface-variant);
            color: var(--m3-primary);
        }

        .top-profile-card {
            display: flex;
            align-items: center;
            background: #fff;
            padding: 4px 12px 4px 6px;
            border-radius: 100px;
            border: 1px solid var(--m3-surface-variant);
            gap: 10px;
        }

        .avatar-circle {
            width: 32px;
            height: 32px;
            background: var(--m3-primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .main-content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        /* Helper for scannability on small screens */
        .tracking-tight { letter-spacing: -0.5px; }
    </style>
</head>
<body>

    <aside class="sidebar shadow-sm">
        <div class="text-center py-4">
            <a href="index.php" class="text-primary text-decoration-none">
                <span class="material-icons-outlined fs-2">point_of_sale</span>
            </a>
        </div>

        <div class="nav flex-column h-100">
            <a href="index.php" class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : '' ?>">
                <span class="material-icons-outlined">add_shopping_cart</span>
                <span class="nav-text">Add Sales (POS)</span>
            </a>
            
            <a href="add_product.php" class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'add_product.php') ? 'active' : '' ?>">
                <span class="material-icons-outlined">inventory_2</span>
                <span class="nav-text">Products</span>
            </a>
            
            <a href="sales_report.php" class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'sales_report.php') ? 'active' : '' ?>">
                <span class="material-icons-outlined">receipt_long</span>
                <span class="nav-text">Sales Report</span>
            </a>
            
            <a href="billers.php" class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'billers.php') ? 'active' : '' ?>">
                <span class="material-icons-outlined">people_alt</span>
                <span class="nav-text">Billers</span>
            </a>
        </div>
    </aside>

    <div class="main-container">
        <header class="top-bar">
            <div class="fw-bold h5 mb-0 text-primary">
                <span class="tracking-tight"><?= htmlspecialchars($shop_name) ?></span>
            </div>

            <div class="top-user-actions">
                <a href="settings.php" class="top-action-btn" title="Settings">
                    <span class="material-icons-outlined">settings</span>
                </a>

                <a href="logout.php" class="top-action-btn text-danger" title="Logout">
                    <span class="material-icons-outlined">logout</span>
                </a>

                <div class="top-profile-card">
                    <div class="avatar-circle">
                        <span class="material-icons-outlined" style="font-size: 18px;">person</span>
                    </div>
                    <div class="d-flex flex-column">
                        <span class="fw-bold" style="font-size: 12px; line-height: 1;">Administrator</span>
                        <span class="text-muted" style="font-size: 9px; text-transform: uppercase;">Active</span>
                    </div>
                </div>
            </div>
        </header>

        <main class="main-content">