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
    <title>Manage Customers</title>
    <link rel="stylesheet" href="../style.css">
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
    <h1>Manage Customers</h1>
    <p><a href="admin_dashboard.php">← Back to Dashboard</a></p>
    
    <div class="admin-card">
        <h2>Customer List</h2>
        <p>Here you can view customer details.</p>
        <!-- Tambah customer table/content di sini --></head>
<body>
    <table>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Join Date</th></tr>
        <?php if(!empty($customers)): ?>
            <?php foreach($customers as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= $c['name'] ?></td>
                <td><?= $c['email'] ?></td>
                <td><?= $c['created_at'] ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4" class="no-data">
        <tr>
            <td>2</td>
            <td>ayiep</td>
            <td>ayiep@gmail.com</td>
            <td>2024-01-15 10:30:00</td>
        </tr>
        <tr>
            <td>3</td>
            <td>yina</td>
            <td>yina@gmail.com</td>
            <td>2024-01-16 11:45:00</td>
        </tr>
        <tr>
            <td>4</td>
            <td>mika</td>
            <td>mika@gmail.com</td>
            <td>2024-01-17 14:20:00</td>
			</tr>
        <?php endif; ?>
    </div>
</main>
</body>
</html>