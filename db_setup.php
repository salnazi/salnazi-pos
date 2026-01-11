<?php
include 'db_connect.php';

/**
 * Database Setup Script
 * logic: Uses global table variables from db_connect.php.
 * instruction: Always drop and create.
 */

echo "<div style='font-family:sans-serif; padding:20px; line-height:1.6;'>";
echo "<h2><span style='color:#0d6efd;'>Material POS</span> | Database Reset</h2><hr>";

// Disable foreign key checks to allow clean dropping of related tables
$conn->query("SET FOREIGN_KEY_CHECKS = 0");

$tables = [$t_items, $t_sales, $t_products, $t_settings, $t_users];

foreach ($tables as $table) {
    if ($conn->query("DROP TABLE IF EXISTS $table")) {
        echo "🗑️ Dropped: <code>$table</code><br>";
    }
}

// Re-enable foreign key checks for creation
$conn->query("SET FOREIGN_KEY_CHECKS = 1");
echo "<br>";

// 1. Master Sales Table
$q1 = "CREATE TABLE $t_sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    total_amount DECIMAL(10,2) DEFAULT 0.00,
    tax_amount DECIMAL(10,2) DEFAULT 0.00,
    grand_total DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB";

// 2. Sales Items (Line Items)
$q2 = "CREATE TABLE $t_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    qty INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_sale FOREIGN KEY (sale_id) REFERENCES $t_sales(id) ON DELETE CASCADE
) ENGINE=InnoDB";

// 3. Products Catalog
$q3 = "CREATE TABLE $t_products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(100),
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB";

// 4. Global Settings
$q4 = "CREATE TABLE $t_settings (
    id INT PRIMARY KEY,
    company_name VARCHAR(255),
    tax_percent DECIMAL(5,2),
    address TEXT
) ENGINE=InnoDB";

// 5. User Accounts
$q5 = "CREATE TABLE $t_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(255),
    username VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role VARCHAR(50) DEFAULT 'biller',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB";

$creations = [
    "Sales Master" => $q1,
    "Sales Items"  => $q2,
    "Products"      => $q3,
    "Settings"      => $q4,
    "Users"         => $q5
];

foreach ($creations as $label => $sql) {
    if ($conn->query($sql)) {
        echo "✅ Created: <b>$label</b><br>";
    } else {
        echo "❌ Error creating $label: " . $conn->error . "<br>";
    }
}

// Seed Initial Data
echo "<h3>Initial Seeding...</h3>";

// Default Settings
$conn->query("INSERT INTO $t_settings (id, company_name, tax_percent, address) VALUES (1, 'Small Shop POS', 7.50, 'Main Street Plaza, Suite 100')");

// Default Admin (Password: admin)
$admin_pass = password_hash('admin', PASSWORD_DEFAULT);
$conn->query("INSERT INTO $t_users (fullname, username, password, role) VALUES ('System Admin', 'admin', '$admin_pass', 'admin')");

// Default Products for testing
$conn->query("INSERT INTO $t_products (name, price, category, stock) VALUES 
('Classic Burger', 12.00, 'Food', 50),
('Iced Tea', 3.50, 'Beverage', 100),
('French Fries', 5.50, 'Sides', 40),
('Apple Pie', 4.00, 'Dessert', 30)");

echo "<br><div style='padding:15px; background:#d1e7dd; color:#0f5132; border-radius:8px;'>";
echo "<b>Success!</b> Database initialized with prefix <u>$tbl_prefix</u>. Ready for sales.";
echo "</div></div>";
?>