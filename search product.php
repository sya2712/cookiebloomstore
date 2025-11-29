<?php
require 'config.php'; 

// Menentukan $cart_item_count
$cart_item_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;

// 1. Ambil terma carian
$search_term = isset($_GET['q']) ? trim($_GET['q']) : ''; 
$search_executed = !empty($search_term);

// 2. Bina Kueri SQL (TAMBAH 'stock' di sini)
$sql = "SELECT id, name, price, stock, image FROM products"; // <<-- TAMBAH 'stock'
$where_clause = "";
$params = [];
$types = '';

if ($search_executed) {
    $where_clause = " WHERE name LIKE ?";
    $search_param = '%' . $search_term . '%'; 
    $params[] = $search_param;
    $types = 's';
}

$sql .= $where_clause . " ORDER BY name ASC";

// 3. Sediakan (Prepare) dan Laksanakan (Execute) Kueri
if (!$stmt = $mysqli->prepare($sql)) {
    die("SQL Preparation Error: (" . $mysqli->errno . ") " . $mysqli->error);
}

if ($search_executed) {
    $stmt->bind_param($types, $params[0]);
}

$stmt->execute();
$result = $stmt->get_result();
$products = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$mysqli->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Product Search</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

<header class="site-header">
    <a class="brand" href="index.php">cookiebloomstore</a>
    
    <form method="GET" action="search product.php" class="search-form" style="display:flex;">
        <input type="text" name="q" placeholder="Cari Cookies..." value="<?= htmlspecialchars($search_term) ?>" style="padding: 8px; border-radius: 5px 0 0 5px; border: 1px solid var(--color-lavender); border-right: none;">
        <button type="submit" class="btn" style="margin-top: 0; padding: 8px 15px; border-radius: 0 5px 5px 0;">Cari</button>
    </form>
    <nav>
        <a href="index.php">Products</a>
        <a href="about us .php">About Us</a> 
        <a href="cart.php">Cart (<?= e($cart_item_count) ?>)</a> <a href="login.php">Login</a>
    </nav>
</header>
    
<main class="container">
    <h1>Product Catalog</h1>
    
    <?php if ($search_executed): ?>
        <h2>Hasil Carian untuk "<?= htmlspecialchars($search_term) ?>"</h2>
    <?php endif; ?>

    <?php if (empty($products)): ?>
        <p class="text-center">Tiada produk ditemui.</p>
    <?php else: ?>
        
        <div class="product-grid"> 
            <?php foreach ($products as $product): ?>
            <div class="product-card">
                <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                
                <p class="price">RM <?= number_format($product['price'], 2) ?></p>
                
                <p>Stock: <?= htmlspecialchars($product['stock'] ?? 'N/A') ?></p>
                
                <?php if (!empty($product['stock']) && $product['stock'] > 0): ?>
                    <form method="post" action="cart.php?action=add">
                        <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
                        <input type="number" name="qty" value="1" min="1" max="<?= htmlspecialchars($product['stock']) ?>" style="width: 50px; padding: 5px; border: 1px solid #ccc;">
                        <button type="submit" class="btn">Add to Cart</button>
                    </form>
                <?php else: ?>
                    <p style="color: red; font-weight: bold;">OUT OF STOCK</p>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</main>

</body>
</html>