<?php
// Mesti ada require config.php untuk sesi, database, dan fungsi e()
require 'config.php'; 

// Ambil jumlah item dalam cart untuk navigation
$cart_item_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;

// Menentukan status login
$is_logged_in = isset($_SESSION['user']);
$customer_name = $is_logged_in ? e($_SESSION['user']['name']) : '';
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>About Us | CookieBloom Store</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        /* CSS Tambahan untuk About Us */
        .site-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background-color: #F8F8FF; /* Lavender Blush */
            border-bottom: 2px solid #E6E6FA; /* Light Lavender */
        }
        .site-header nav a {
            margin-left: 15px;
            text-decoration: none;
            color: #483D8B; /* Dark Slate Blue */
            font-weight: bold;
        }
        .section-box {
            background-color: #f9f9f9;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border-left: 5px solid #FFC0CB; /* Pink Border */
        }
        .faq h3 {
            color: #7B68EE; /* Medium Lavender */
            border-bottom: 1px dashed #E6E6FA;
            padding-bottom: 5px;
            margin-top: 20px;
        }
        address a {
            color: #FF69B4; /* Hot Pink */
            text-decoration: none;
        }
        .container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 0 20px;
        }
    </style>
</head>
<body>

<header class="site-header">
    <a class="brand" href="index.php">cookiebloomstore</a>
    
    <nav>
        <a href="index.php">Products</a>
        <a href="about us .php">About Us</a>
        <a href="cart.php">Cart (<?= e($cart_item_count) ?>)</a>
        
        <?php if($is_logged_in): ?>
            <a href="customer dashboard.php">Welcome, <?= $customer_name ?></a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container">
    <div class="section-box">
        <h1>About CookieBloom Store</h1>
        
        <p>Welcome to **CookieBloom Store**. We were founded in 2023 with a commitment to bake and deliver the freshest, highest-quality cookies made with premium ingredients.</p>
        
        <p>Our mission is simple: to bring joy to our customers through every delicious bite. Every cookie is baked with passion and packaged with care, ensuring a delightful experience from our kitchen to your hands.</p>
    </div>

    <div class="section-box faq">
        <h2>Help / FAQ (Frequently Asked Questions)</h2>
        
        <h3>1. Do you accept custom or bulk orders?</h3>
        <p>Yes, we accept custom and bulk orders for events and corporate gifts. Please contact our support email at least two weeks in advance for a quote.</p>
        
        <h3>2. Are your products halal?</h3>
        <p>Yes, all ingredients used in our bakery are sourced from **halal-certified suppliers**. We maintain a strict no-pork policy in our kitchen.</p>
        
        <h3>3. Is there a physical store I can visit?</h3>
        <p>Currently, we operate as an **online-only store** (e-commerce). All orders are placed and processed through our website and shipped directly to you.</p>
    </div>
    
    <div class="section-box">
        <h2>Contact Us</h2>
        <p>We are available Monday to Friday, 10:00 AM - 5:00 PM (GMT+8).</p>
        
        <address>
            Email: <a href="mailto:support@cookiebloom.com">support@cookiebloom.com</a><br>
            Phone: +60 12-345 6789<br>
            Instagram: <a href="https://www.instagram.com/cookiesbysy?igsh=ZzkybXRzYW01NDI5&utm_source=qr" target="_blank">@cookiebloomstore</a>
        </address>
    </div>
</main>

<footer style="text-align: center; padding: 10px; border-top: 1px solid #ccc; margin-top: 30px;">
    &copy; <?= date('Y') ?> cookiebloomstore
</footer>
</body>
</html>