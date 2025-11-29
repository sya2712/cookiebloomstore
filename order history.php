<?php
require 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user']) || empty($_SESSION['user']['id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user']['id'];

// Ambil jumlah item dalam cart (untuk header)
$cart_item_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;

// Kueri untuk mengambil semua pesanan pengguna ini
// Pastikan anda mempunyai kolum 'status_order' dalam jadual 'orders' anda.
$stmt = $mysqli->prepare("
    SELECT id, total_amount, status_order, created_at 
    FROM orders 
    WHERE user_id = ? 
    ORDER BY created_at DESC
");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$orders = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$mysqli->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Order History</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

<header class="site-header">
    <a class="brand" href="index.php">cookiebloomstore</a>
    <nav>
        <a href="index.php">Products</a>
        <a href="about us .php">About Us</a>
        <a href="cart.php">Cart (<?= e($cart_item_count) ?>)</a>
        <a href="customer dashboard.php">Welcome, <?= e($_SESSION['user']['name']) ?></a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="container">
    <h1>My Order History</h1>

    <?php if (empty($orders)): ?>
        <p>You have not placed any orders yet. <a href="index.php">Start shopping now!</a></p>
    <?php else: ?>
        <table class="data-table" border="1" cellpadding="10" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date Placed</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#<?= htmlspecialchars($order['id']) ?></td>
                    <td><?= htmlspecialchars($order['created_at']) ?></td>
                    <td>RM <?= number_format($order['total_amount'], 2) ?></td>
                    <td>
                        <?php 
                        // BARIS YANG DIBETULKAN UNTUK KESERASIAN PHP LAMA
                        echo htmlspecialchars(isset($order['status_order']) ? $order['status_order'] : 'Pending'); 
                        ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <p style="margin-top: 20px;"><a href="index.php" class="btn secondary">← Back to Shopping</a></p>

    <?php endif; ?>
</main>
</body>
</html>