<?php
require '../config.php';

if (empty($_SESSION['user']) || !$_SESSION['user']['is_admin']) {
    header('Location: ../admin_login.php');
    exit;
}

$admin_name = e($_SESSION['user']['name']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Report</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .admin-table th, .admin-table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        .admin-table th { background-color: #f2f2f2; }
        .summary-card { background: #f9f9f9; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .summary-item { display: inline-block; margin-right: 30px; font-size: 16px; }
        .total-amount { color: #27ae60; font-weight: bold; font-size: 18px; }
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
    <h1>Sales Report</h1>
    <p><a href="admin_dashboard.php">← Back to Dashboard</a></p>
    
    <div class="admin-card">
        <h2>Sales Summary</h2>
        <p>Overview of your cookie sales performance.</p>
        
        <div class="summary-card">
            <div class="summary-item">
                <strong>Total Sales:</strong> <span class="total-amount">RM 104.40</span>
            </div>
            <div class="summary-item">
                <strong>Total Orders:</strong> 3 orders
            </div>
            <div class="summary-item">
                <strong>Completed Orders:</strong> 1 order
            </div>
        </div>

        <h3>Sales Details</h3>
        <table class="admin-table">
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Products</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>
            <tr>
                <td>1</td>
                <td>ayiep</td>
                <td>Biscoff Lava Cookies, Chocolate Chip Cookies</td>
                <td>2024-01-15</td>
                <td>RM 33.50</td>
                <td>Completed</td>
            </tr>
            <tr>
                <td>2</td>
                <td>yina</td>
                <td>Matcha Cookies (2x)</td>
                <td>2024-01-16</td>
                <td>RM 35.00</td>
                <td>Processing</td>
            </tr>
            <tr>
                <td>3</td>
                <td>mika</td>
                <td>Raspberry White Chocolate Cookies, Red Velvet Cookies</td>
                <td>2024-01-17</td>
                <td>RM 35.90</td>
                <td>Pending</td>
            </tr>
        </table>

        <h3>Product Sales</h3>
        <table class="admin-table">
            <tr>
                <th>Product</th>
                <th>Quantity Sold</th>
                <th>Total Revenue</th>
            </tr>
            <tr>
                <td>Biscoff Lava Cookies</td>
                <td>1</td>
                <td>RM 18.50</td>
            </tr>
            <tr>
                <td>Chocolate Chip Cookies</td>
                <td>1</td>
                <td>RM 15.00</td>
            </tr>
            <tr>
                <td>Matcha Cookies</td>
                <td>2</td>
                <td>RM 35.00</td>
            </tr>
            <tr>
                <td>Raspberry White Chocolate Cookies</td>
                <td>1</td>
                <td>RM 19.90</td>
            </tr>
            <tr>
                <td>Red Velvet Cookies</td>
                <td>1</td>
                <td>RM 16.00</td>
            </tr>
        </table>
    </div>
</main>
</body>
</html>