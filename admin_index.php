<?php
require '../config.php'; 
require_once 'db_connect.php'; // Pastikan db_connect.php ini betul-betul diperlukan di sini atau sudah ada di config.php

// Perlindungan Akses Admin
if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../admin_login.php');
    exit;
}

$admin_name = e($_SESSION['user']['name']);
// Tambah Query statistik ringkas jika anda mahu memaparkannya di dashboard
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../style.css"> 
    <style>
        .admin-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .admin-card {
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            background-color: #ffffff;
            transition: transform 0.2s;
        }
        .admin-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        .admin-card h2 {
            color: #483D8B;
            margin-top: 0;
            font-size: 1.8em;
        }
        .admin-card a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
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
    <a class="brand" href="admin_index.php">Admin Panel</a>
    <nav>
        <a href="admin_index.php">Dashboard</a>
        <a href="manage_products.php">Manage Products</a>
        <a href="manage_orders.php">Manage Orders</a>
        <a href="manage_customers.php">Manage Customers</a>
        <a href="admin_settings.php">Account Settings</a>
        
        <span>Welcome, **<?= $admin_name ?>**</span> | 
        <a href="../logout.php">Logout</a>
    </nav>
</header>


<main class="container">
    <h1>Welcome, <?= $admin_name ?></h1>
    <p>You can manage products and view store overview here</p>

    <h3 style="display: block; color: var(--color-text-dark); margin-top: 30px; border-bottom: 2px solid var(--color-lavender); padding-bottom: 5px; font-size: 1.5em; font-weight: 700;">Manage</h3>

    <div class="admin-grid">
        <div class="admin-card">
            <h2>🍪 Manage Products</h2>
            <p>Tambah produk, ubah harga, stok, atau padam produk sedia ada.</p>
            <a href="manage_products.php">Go to Products →</a>
        </div>
        
        <div class="admin-card">
            <h2>📦 Manage Orders</h2>
            <p>Lihat semua pesanan, kemaskini status pesanan (Pending, Shipped, Completed).</p>
            <a href="manage_orders.php">Go to Orders →</a>
        </div>

        <div class="admin-card">
            <h2>👥 Manage Customers</h2>
            <p>Semak senarai pengguna berdaftar, kemaskini butiran atau tukar peranan (role).</p>
            <a href="manage_customers.php">Go to Customers →</a>
        </div>
    </div>
</main>
</body>
</html>