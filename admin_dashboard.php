<?php
require '../config.php'; 

// Perlindungan Akses Admin
if (empty($_SESSION['user']) || (!$_SESSION['user']['is_admin'] && $_SESSION['user']['role'] !== 'admin')) {
    header('Location: ../admin_login.php');
    exit;
}

// Dapatkan statistics
$result_products = $mysqli->query("SELECT COUNT(*) as total FROM products");
$total_products = $result_products->fetch_assoc()['total'];

$result_orders = $mysqli->query("SELECT COUNT(*) as pending FROM orders WHERE status_order = 'Pending'");
$pending_orders = $result_orders->fetch_assoc()['pending'];

$result_customers = $mysqli->query("SELECT COUNT(*) as total FROM users WHERE role = 'customer' OR is_admin = 0");
$total_customers = $result_customers->fetch_assoc()['total'];

$admin_name = e($_SESSION['user']['name']);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .action-card {
            padding: 20px;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            background: #f9f9f9;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .action-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .action-card h3 {
            color: #483D8B;
            margin-top: 0;
            font-size: 1.3em;
        }
        .action-card a {
            display: inline-block;
            padding: 8px 16px;
            background-color: #FFC0CB;
            color: #483D8B;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<header class="site-header">
    <a class="brand" href="admin_dashboard.php">Admin Panel</a>
    <nav>
        <a href="manage_products.php">Manage Products</a>
        <a href="manage_orders.php">Manage Orders</a>
        <a href="manage_customers.php">Manage Customers</a>
        <a href="report_sale.php">Sales Report</a>
        
        <span>Welcome, <?= $admin_name ?> (Admin)</span> | 
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<main class="container">
    <h1>Admin Dashboard</h1>
    <p>Welcome to Admin Panel. Manage your store efficiently.</p>

    <h2>Admin Quick Actions</h2>
    
    <div class="quick-actions-grid">
        <div class="action-card">
            <h3>🍪 Product Management</h3>
            <p>Total Products: <strong><?= e($total_products) ?></strong></p>
            <a href="manage_products.php">Manage Products →</a>
        </div>
        
        <div class="action-card">
            <h3>📦 Order Management</h3>
            <p>Pending Orders: <strong><?= e($pending_orders) ?></strong></p>
            <a href="manage_orders.php">Manage Orders →</a>
        </div>
        
        <div class="action-card">
            <h3>👥 Customer Management</h3>
            <p>Total Customers: <strong><?= e($total_customers) ?></strong></p>
            <a href="manage_customers.php">Manage Customers →</a>
        </div>
    </div>
    
    <hr>

    <!-- Rest of your admin content... -->
</main>
</body>
</html>