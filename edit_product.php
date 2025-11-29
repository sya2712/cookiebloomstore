<?php
require '../config.php';

if (empty($_SESSION['user']) || !$_SESSION['user']['is_admin']) {
    header('Location: ../admin_login.php');
    exit;
}

$message = '';
$error = '';

// Get product data untuk edit
$product = null;
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $mysqli->query("SELECT * FROM products WHERE id = $id");
    $product = $result->fetch_assoc();
    
    if (!$product) {
        $error = "Product not found!";
    }
}

// Handle update product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
    $product_id = intval($_POST['product_id']);
    $name = $_POST['name'];
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    
    // Handle image upload
    $image = $_POST['current_image'];
    if (!empty($_FILES['image']['name'])) {
        $upload = $_FILES['image'];
        $target_dir = '../uploads/';
        $target_file = $target_dir . basename($upload['name']);
        
        if (move_uploaded_file($upload['tmp_name'], $target_file)) {
            $image = 'uploads/' . basename($upload['name']);
        }
    }
    
    if (empty($name) || $price <= 0 || $stock < 0) {
        $error = "Please fill all fields correctly.";
    } else {
        $sql = "UPDATE products SET name = '$name', price = $price, stock = $stock, image = '$image' WHERE id = $product_id";
        
        if ($mysqli->query($sql)) {
            $message = "✅ Product '$name' updated successfully!";
            header("Location: manage_products.php?message=Product updated successfully");
            exit;
        } else {
            $error = "❌ Failed to update product: " . $mysqli->error;
        }
    }
}

$admin_name = e($_SESSION['user']['name']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .product-form {
            max-width: 600px;
            margin: 20px auto;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background-color: #ffffff;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #483D8B;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .btn {
            padding: 12px 30px;
            background-color: #FFC0CB;
            color: #483D8B;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-right: 10px;
            text-decoration: none;
            display: inline-block;
        }
        .message {
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            font-weight: bold;
        }
        .success {
            background-color: #e6ffe6;
            color: green;
            border: 1px solid green;
        }
        .error {
            background-color: #ffe6e6;
            color: red;
            border: 1px solid red;
        }
        .current-image {
            max-width: 100px;
            max-height: 100px;
            border-radius: 5px;
            margin: 10px 0;
        }
    </style>
</head>
<body>

<header class="site-header">
    <a class="brand" href="admin_dashboard.php">Admin Panel</a>
    <nav>
        <a href="manage_products.php">Manage Products</a>
        <a href="manage_orders.php">Manage Orders</a>
        <a href="manage_customers.php">Manage Customers</a>
        <span>Welcome, <?= $admin_name ?> (Admin)</span> | 
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<main class="container">
    <h1>Edit Product</h1>
    
    <div style="margin: 20px 0;">
        <a href="manage_products.php" class="btn">← Back to Products</a>
    </div>

    <?php if ($error && !$product): ?>
        <div class="message error"><?= $error ?></div>
        <?php exit; ?>
    <?php endif; ?>

    <?php if ($message): ?>
        <div class="message success"><?= $message ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="message error"><?= $error ?></div>
    <?php endif; ?>

    <div class="product-form">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="update_product" value="1">
            <input type="hidden" name="product_id" value="<?= e($product['id']) ?>">
            <input type="hidden" name="current_image" value="<?= e($product['image']) ?>">
            
            <div class="form-group">
                <label for="name">Product Name:</label>
                <input type="text" id="name" name="name" value="<?= e($product['name']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="price">Price (RM):</label>
                <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?= e($product['price']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="stock">Stock Quantity:</label>
                <input type="number" id="stock" name="stock" min="0" value="<?= e($product['stock']) ?>" required>
            </div>

            <div class="form-group">
                <label>Current Image:</label>
                <?php if (!empty($product['image'])): ?>
                    <img src="../<?= e($product['image']) ?>" class="current-image">
                <?php else: ?>
                    <p>No image</p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="image">New Image (optional):</label>
                <input type="file" id="image" name="image" accept="image/*">
                <small style="color: #666;">Leave empty to keep current image</small>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn">Update Product</button>
                <a href="manage_products.php" class="btn" style="background-color: #ddd; color: #333;">Cancel</a>
            </div>
        </form>
    </div>
</main>
</body>
</html>