<?php
require '../config.php';

if (empty($_SESSION['user']) || !$_SESSION['user']['is_admin']) {
    header('Location: ../admin_login.php');
    exit;
}

// Check kalau ada ID product
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Delete product
    if ($mysqli->query("DELETE FROM products WHERE id = $id")) {
        header("Location: manage_products.php?message=Product deleted successfully");
        exit;
    } else {
        header("Location: manage_products.php?error=Error deleting product");
        exit;
    }
} else {
    header("Location: manage_products.php?error=No product ID provided");
    exit;
}