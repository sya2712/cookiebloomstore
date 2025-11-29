<?php
require 'config.php';

// Check if user is logged in
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// *** LOGIK REDIRECT PENTING: ALIHKAN ADMIN KE DASHBOARD ADMIN ***
// Jika role adalah 'admin', hantar mereka ke admin/index.php
if (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin') {
    // Admin tidak patut melihat fungsi pelanggan.
    header('Location: admin/index.php');
    exit;
}
// ***************************************************************

// Jika bukan admin (yakni customer), kod di bawah akan diproses...
$customer_name = isset($_SESSION['user']['name']) ? $_SESSION['user']['name'] : 'Customer';

// Ambil jumlah item dalam cart
$cart_item_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>My Account Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Gaya tambahan yang konsisten untuk kad */
        .quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .action-card {
            padding: 20px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            background-color: #f9f9f9;
        }
        .action-card h3 {
            color: #7B68EE; /* Warna konsisten untuk tajuk */
            margin-top: 0;
            margin-bottom: 10px;
        }
        .action-card a {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<header class="site-header">
    <a class="brand" href="index.php">cookiebloomstore</a>
    <nav>
        <a href="index.php">Browse Products</a>
        <a href="about us .php">About Us</a>
        <a href="cart.php">Cart (<?= e($cart_item_count) ?>)</a>
        
        <span>Welcome, **<?= e($customer_name) ?>**</span> 
        | 
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="container">
    <h1>My Account Dashboard</h1>
    
    <p>Welcome back,<?= e($customer_name) ?>. From your account dashboard, you can easily view your recent activities and manage your personal details.</p>
    
    <hr>
    
    <h2>Quick Actions</h2>
    
    <div class="quick-actions-grid">
        <div class="action-card">
            <h3>🛒 Shopping Cart & Checkout</h3>
            <p>You currently have **<?= e($cart_item_count) ?>** items in your Cart.</p>
            <a href="checkout.php">Proceed to Checkout →</a>
        </div>
        
        <div class="action-card">
            <h3>📜 Order History</h3>
            <p>View the details of all your past and pending orders.</p>
            <a href="order history.php">View My Orders →</a>
        </div>
        
        <div class="action-card">
            <h3>👤 Account Settings</h3>
            <p>Update your name, email, shipping address, or password.</p>
            <a href="account_settings.php">Manage Details →</a>
        </div>
    </div>
    
    <hr>
    
    <h2>Public Access</h2>
    <p>
        <a href="index.php">Browse All Products</a> |
        <a href="about us .php">Read About Us & FAQ</a>
    </p>

</main>
<footer>&copy; <?= date('Y') ?> cookiebloomstore</footer>
</body>
</html>