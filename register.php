<?php
require '../cookiebloomstore/config.php';
$msg = '';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = $_POST['name']; 
    $email = $_POST['email']; 
    $pass = $_POST['password'];

    if($name && $email && $pass){
        
        // 1. SEMAK DUPLIKASI EMEL
        $check_stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
        $check_stmt->bind_param('s', $email);
        $check_stmt->execute();
        $check_stmt->store_result();
        
        if ($check_stmt->num_rows > 0) {
            // Jika emel sudah wujud
            $msg = "Emel ini ('" . e($email) . "') sudah didaftarkan. Sila gunakan emel lain atau log masuk.";
        } else {
            // Emel belum wujud, teruskan pendaftaran
            
            // 2. HASH KATA LALUAN (PENTING: Guna password_hash() untuk keselamatan)
            $password_hash = password_hash($pass, PASSWORD_DEFAULT); 
            
            // 3. MASUKKAN DATA
            $stmt = $mysqli->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
            $stmt->bind_param('sss', $name, $email, $password_hash);
            
            if($stmt->execute()){
                header('Location: login.php'); exit;
            } else { 
                // Jika ada ralat lain (bukan duplikasi), paparkan mesej am
                $msg = "Pendaftaran gagal disebabkan ralat server. Sila cuba lagi."; 
            }
        }
        $check_stmt->close();
    } else {
        $msg = 'Please fill all fields.';
    }
}
?>
<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Register</title>
        <link rel="stylesheet" href="../cookiebloomstore/style.css">
    </head>
<body>
<header class="site-header"><a class="brand" href="../cookiebloomstore/index.php">cookiebloomstore</a></header>
<main class="container">
    <h1>Register</h1>
    <?php if($msg) echo "<p class='error'>".e($msg)."</p>"; ?>
    <form method="post">
        <label>Name <input name="name" required></label>
        <label>Email <input name="email" type="email" required></label>
        <label>Password <input name="password" type="password" required></label>
        <button class="btn">Register</button>
    </form>
</main>
</body>
</html>