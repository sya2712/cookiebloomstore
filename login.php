<?php
require 'config.php';

// Periksa jika user sudah login
if(isset($_SESSION['user'])) {
    // Redirect berdasarkan role
    if(isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin') {
        header('Location: admin/admin_dashboard.php');
    } else {
        header('Location: index.php');
    }
    exit;
}

$msg = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email']; 
    $pass = $_POST['password'];
    $hash = hash('sha256', $pass);
    
    // Query untuk semua user (bukan admin saja)
    $stmt = $mysqli->prepare("SELECT id, name, email, is_admin, role FROM users WHERE email = ? AND password = ? LIMIT 1");
    $stmt->bind_param('ss', $email, $hash);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if($user) {
        // Pastikan role ada dalam array user
        $_SESSION['user'] = array(
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'is_admin' => $user['is_admin'],
            'role' => isset($user['role']) ? $user['role'] : ($user['is_admin'] ? 'admin' : 'customer')
        );
        
        // Redirect berdasarkan role
        if($_SESSION['user']['role'] === 'admin' || $_SESSION['user']['is_admin']) {
            header('Location: admin/admin_dashboard.php');
        } else {
            header('Location: index.php');
        }
        exit;
    } else {
        $msg = 'Invalid email or password';
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <h1>Login</h1>
        <?php if($msg): ?>
            <p class='error'><?= e($msg) ?></p>
        <?php endif; ?>
        
        <form method="post">
            <label>Email: <input type="email" name="email" required></label>
            <label>Password: <input type="password" name="password" required></label>
            <button class="btn">Login</button>
        </form>
        
        <p style="margin-top: 20px;">
            <a href="register.php">Create Account</a> | 
            <a href="index.php">Back to Store</a>
        </p>
    </main>
</body>
</html>