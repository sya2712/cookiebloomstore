<?php
// Mesti ada session_start() dalam config.php
require 'config.php';

// Check if user is logged in
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// *** LOGIK REDIRECT PENTING: ALIHKAN ADMIN KE DASHBOARD ADMIN ***
if (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin') {
    // Admin tidak patut berada di dashboard pelanggan, jadi alihkan mereka.
    header('Location: admin/index.php');
    exit;
}
// ***************************************************************

// Jika bukan admin, teruskan sebagai pelanggan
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
</head>
<body>

<header class="site-header">
    <a class="brand" href="index.php">cookiebloomstore</a>
    <nav>
        <a href="index.php">Browse Products</a>
        <a href="about us .php">About Us</a>
        <a href="cart.php">Cart (<?= e($cart_item_count) ?>)</a>
        
        <span>Welcome, <?= e($customer_name) ?></span> 
        | 
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="container">
    <h1>My Account Dashboard</h1>
    
    <p>Welcome back, <?= e($customer_name) ?>. From your account dashboard, you can easily view your recent activities and manage your personal details.</p>
    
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