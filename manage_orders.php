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
    <title>Manage Orders</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .admin-table th, .admin-table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        .admin-table th { background-color: #f2f2f2; }
        .status-badge { padding: 5px 10px; border-radius: 15px; font-size: 0.8em; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-processing { background: #cce7ff; color: #004085; }
        .status-completed { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; font-size: 12px; }
        .btn-update { background: #27ae60; color: white; }
        .status-select { padding: 4px 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 12px; }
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
    <h1>Manage Orders</h1>
    <p><a href="admin_dashboard.php">← Back to Dashboard</a></p>
    
    <div class="admin-card">
        <h2>Order List</h2>
        <p>Here you can view and manage customer orders.</p>
        
        <table class="admin-table">
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Products</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <tr>
                <td>1</td>
                <td>ayiep</td>
                <td>Biscoff Lava Cookies, Chocolate Chip Cookies</td>
                <td>2024-01-15 10:30:00</td>
                <td>RM 33.50</td>
                <td>
                    <select class="status-select" id="status_1">
                        <option value="Pending">Pending</option>
                        <option value="Processing">Processing</option>
                        <option value="Completed" selected>Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </td>
                <td><button class="btn btn-update" onclick="updateOrderStatus(1)">Update</button></td>
            </tr>
            <tr>
                <td>2</td>
                <td>yina</td>
                <td>Matcha Cookies (2x)</td>
                <td>2024-01-16 11:45:00</td>
                <td>RM 35.00</td>
                <td>
                    <select class="status-select" id="status_2">
                        <option value="Pending">Pending</option>
                        <option value="Processing" selected>Processing</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </td>
                <td><button class="btn btn-update" onclick="updateOrderStatus(2)">Update</button></td>
            </tr>
            <tr>
                <td>3</td>
                <td>mika</td>
                <td>Raspberry White Chocolate Cookies, Red Velvet Cookies</td>
                <td>2024-01-17 14:20:00</td>
                <td>RM 35.90</td>
                <td>
                    <select class="status-select" id="status_3">
                        <option value="Pending" selected>Pending</option>
                        <option value="Processing">Processing</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </td>
                <td><button class="btn btn-update" onclick="updateOrderStatus(3)">Update</button></td>
            </tr>
        </table>
    </div>
</main>

<script>
function updateOrderStatus(orderId) {
    const statusSelect = document.getElementById('status_' + orderId);
    const newStatus = statusSelect.value;
    
    if (confirm('Update order #' + orderId + ' status to: ' + newStatus + '?')) {
        alert('✅ Status order #' + orderId + ' updated to: ' + newStatus + '\n\n(In real system, this would update database)');
        // Untuk real system: window.location.href = 'update_status.php?order_id=' + orderId + '&status=' + newStatus;
        
        // Update badge color (optional visual feedback)
        const statusCell = statusSelect.parentElement;
        statusCell.innerHTML = '<span class="status-badge status-' + newStatus.toLowerCase() + '">' + newStatus + '</span>' +
                              '<select class="status-select" id="status_' + orderId + '" style="display:none">' +
                              '<option value="Pending">Pending</option>' +
                              '<option value="Processing">Processing</option>' +
                              '<option value="Completed">Completed</option>' +
                              '<option value="Cancelled">Cancelled</option>' +
                              '</select>';
    }
}
</script>

</body>
</html>