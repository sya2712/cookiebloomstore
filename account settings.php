<?php
require 'config.php'; 

// 1. Semak sama ada pengguna telah log masuk
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user']['id'];
$customer_name = e($_SESSION['user']['name']);
$cart_item_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;

$message = '';
$error = '';

// Default data untuk mengelakkan ralat paparan jika query gagal
$user_data = ['name' => 'N/A', 'email' => 'N/A']; 

// 2. AMBIL MAKLUMAT PENGGUNA DARI DB
$stmt = $mysqli->prepare("SELECT name, email FROM users WHERE id = ?");

if ($stmt === false) {
    $error = 'SQL Prepare Gagal (SELECT): ' . htmlspecialchars($mysqli->error);
} else {
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $fetched_data = $result->fetch_assoc();
    $stmt->close();

    if ($fetched_data) {
        $user_data = $fetched_data;
    }
}

// 3. KENDALIKAN BORANG SUBMISSION (LOGIK UPDATE)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $new_name = trim($_POST['name']);
    $new_email = trim($_POST['email']);
    
    if (empty($new_name) || empty($new_email)) {
        $error = "Nama dan Emel tidak boleh dibiarkan kosong.";
    } else {
        $stmt_update = $mysqli->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
        
        if ($stmt_update === false) {
             $error = '❌ SQL Prepare Gagal (UPDATE): ' . htmlspecialchars($mysqli->error);
        } else {
            $stmt_update->bind_param('ssi', $new_name, $new_email, $user_id);
            
            if ($stmt_update->execute()) {
                // Kemaskini sesi dan data yang dipaparkan selepas update DB berjaya
                $_SESSION['user']['name'] = $new_name;
                $user_data['name'] = $new_name;
                $user_data['email'] = $new_email;
                $message = "✅ Maklumat akaun berjaya dikemaskini!";
            } else {
                $error = "❌ GAGAL EXECUTE UPDATE: " . $stmt_update->error;
            }
            $stmt_update->close();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Account Settings</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <a class="brand" href="index.php">cookiebloomstore</a>
    <nav>
        <a href="index.php">Products</a>
        <a href="about us .php">About Us</a>
        <a href="cart.php">Cart (<?= e($cart_item_count) ?>)</a>
        <span>Welcome, **<?= $customer_name ?>**</span> | 
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="container">
    <h1>Account Settings</h1>

    <?php if (!empty($message)): ?>
        <div style="color: green; font-weight: bold; background: #e6ffe6; padding: 10px; border: 1px solid green; border-radius: 5px; margin-bottom: 15px;"><?= $message ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div style="color: red; font-weight: bold; background: #ffe6e6; padding: 10px; border: 1px solid red; border-radius: 5px; margin-bottom: 15px;"><?= $error ?></div>
    <?php endif; ?>

    <p><a href="customer dashboard.php" class="btn secondary">← Back to Dashboard</a></p>

    <div class="form-container" style="max-width: 500px; margin-top: 20px; padding: 20px; border: 1px solid #ccc; border-radius: 5px;">
        <h2>Update Profile Details</h2>
        <form method="POST">
            
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?= e($user_data['name']) ?>" required> 

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?= e($user_data['email']) ?>" required>
            
            <button type="submit" class="btn primary" style="margin-top: 15px;">Save Changes</button>
        </form>
    </div>

    <p style="margin-top: 20px;"><a href="change_password.php">Change Password →</a></p>


</main>
</body>
</html>