<?php
require 'config.php';

$cart_item_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;
$search_term = isset($_GET['q']) ? htmlspecialchars(trim($_GET['q'])) : '';

$result = $mysqli->query("SELECT id, name, price, stock, image FROM products ORDER BY name ASC");
$products = $result->fetch_all(MYSQLI_ASSOC);

$mysqli->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Our Products</title>
    <link rel="stylesheet" href="style.css">
    </head>
<body>

<header class="site-header">
    <a class="brand" href="index.php">cookiebloomstore</a>
    
    <form method="GET" action="search product.php" class="search-form" style="display:inline-flex; margin: 0 20px;">
        <input type="text" name="q" placeholder="Finds your favorite Cookies..." value="<?= $search_term ?>">
        <button type="submit" class="btn">Find</button>
    </form>
    
    <nav>
        <a href="index.php">Products</a>
        <a href="about us .php">About Us</a>
        <a href="cart.php">Cart (<?= e($cart_item_count) ?>)</a>
        
        <?php if(isset($_SESSION['user'])): ?>
            <a href="customer dashboard.php">Welcome, <?= e($_SESSION['user']['name']) ?></a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container">
    <h1>All Products</h1>
    
    <?php if (empty($products)): ?>
        <p>No products found in the catalog.</p>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
            <div class="product-card">
                <img src="images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" width="300" height="auto">
                
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                
                <p style="font-size: 1.5em; color: green;">RM <?= number_format($product['price'], 2) ?></p>
                <p>Stock: <?= htmlspecialchars($product['stock']) ?></p>
                
                <?php if ($product['stock'] > 0): ?>
                    <form method="POST" action="cart.php?action=add">
                        <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>"> 
                        <input type="number" name="qty" value="1" min="1" max="<?= htmlspecialchars($product['stock']) ?>" style="width: 50px; padding: 5px;">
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