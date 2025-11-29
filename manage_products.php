<?php
require '../config.php';

if (empty($_SESSION['user']) || !$_SESSION['user']['is_admin']) {
    header('Location: ../admin_login.php');
    exit;
}

$message = '';
$error = '';

// HANDLE ADD PRODUCT
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name']; 
    $price = floatval($_POST['price']); 
    $stock = intval($_POST['stock']);
    
    $image = 'uploads.png';
    if(!empty($_FILES['image']['name'])){
        $t = $_FILES['image'];
        $target = '../uploads/'.basename($t['name']);
        move_uploaded_file($t['tmp_name'],$target);
        $image = 'uploads/'.basename($t['name']);
    }
    
    $stmt = $mysqli->prepare("INSERT INTO products (name,price,stock,image) VALUES (?,?,?,?)");
    $stmt->bind_param('sdis',$name,$price,$stock,$image);
    if($stmt->execute()){ 
        $message = "✅ Product added successfully!";
    } else {
        $error = "❌ Error saving product";
    }
}

// HANDLE DELETE PRODUCT
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    
    $stmt = $mysqli->prepare("DELETE FROM products WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $message = "✅ Product deleted successfully!";
        } else {
            $error = "❌ Error deleting product: " . $stmt->error;
        }
        $stmt->close();
    }
}

// GET ALL PRODUCTS
$result = $mysqli->query("SELECT * FROM products ORDER BY id DESC");
$products = [];
if ($result) {
    $products = $result->fetch_all(MYSQLI_ASSOC);
}

$admin_name = e($_SESSION['user']['name']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Manage Products</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .admin-table th, .admin-table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        .admin-table th { background-color: #f2f2f2; }
        .product-form { background: #f9f9f9; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .btn-group { display: flex; gap: 10px; }
        .btn { padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-primary { background: #FFC0CB; color: #483D8B; font-weight: bold; }
        .btn-secondary { background: #2196F3; color: white; }
        .btn-danger { background: #f44336; color: white; }
        .message { padding: 10px; margin: 10px 0; border-radius: 4px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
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
    <h1>Manage Products</h1>
    <p><a href="admin_dashboard.php">← Back to Dashboard</a></p>

    <?php if ($message): ?>
        <div class="message success"><?= $message ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="message error"><?= $error ?></div>
    <?php endif; ?>

    <!-- ADD PRODUCT FORM -->
    <h2>Add New Product</h2>
    <div class="product-form">
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Name <input name="name" required></label>
            </div>
            <div class="form-group">
                <label>Price <input name="price" type="number" step="0.01" required></label>
            </div>
            <div class="form-group">
                <label>Stock <input name="stock" type="number" required></label>
            </div>
            <div class="form-group">
                <label>Image <input type="file" name="image" accept="image/*"></label>
            </div>
            <button type="submit" name="add_product" class="btn btn-primary">Add Product</button>
        </form>
    </div>

    <!-- PRODUCTS LIST -->
    <h2>Product List (<?= count($products) ?> products)</h2>
    <?php if (empty($products)): ?>
        <p>No products found.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= e($product['id']) ?></td>
                    <td><?= e($product['name']) ?></td>
                    <td>RM <?= number_format($product['price'], 2) ?></td>
                    <td><?= e($product['stock']) ?></td>
                    <td>
                        <div class="btn-group">
                            <a href="edit_product.php?id=<?= e($product['id']) ?>" class="btn btn-secondary">Edit</a>
                            <a href="?delete_id=<?= e($product['id']) ?>" class="btn btn-danger" 
                               onclick="return confirm('Delete this product?')">Delete</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>
</body>
</html>