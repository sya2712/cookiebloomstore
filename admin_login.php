<?php
require 'config.php';

// Jika sudah login sebagai admin, redirect ke dashboard admin
if(isset($_SESSION['user']) && 
   (($_SESSION['user']['is_admin']) || 
    (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin'))) {
    header('Location: admin_dashboard.php');
    exit;
}

$msg = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email']; 
    $pass = $_POST['password'];
    $hash = hash('sha256', $pass);
    
    // Query untuk cek admin SAHAJA
    $stmt = $mysqli->prepare("SELECT id, name, email, is_admin, role FROM users WHERE email = ? AND password = ? AND (is_admin = 1 OR role = 'admin') LIMIT 1");
    $stmt->bind_param('ss', $email, $hash);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if($user) {
        // Pastikan session user mempunyai semua key yang diperlukan
        $_SESSION['user'] = array(
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'is_admin' => $user['is_admin'],
            'role' => isset($user['role']) ? $user['role'] : 'admin'
        );
        
        header('Location: admin_dashboard.php');
        exit;
    } else {
        $msg = 'Invalid admin credentials or access denied';
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <main class="container">
        <h1>Admin Login</h1>
        <?php if($msg): ?>
            <p class='error'><?= e($msg) ?></p>
        <?php endif; ?>
        
        <form method="post">
            <label>Email: <input type="email" name="email" required></label>
            <label>Password: <input type="password" name="password" required></label>
            <button class="btn">Login</button>
        </form>
        
        <p style="margin-top: 20px;">
            <a href="../index.php">← Back to Store</a>
        </p>
    </main>
</body>
</html>