<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('e')) {
    function e($str) { 
        return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); 
    }
}

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'cookiebloomstore_db';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME); 
if ($mysqli->connect_errno) {
    die("Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error);
}

// Auto-redirect untuk admin
if(isset($_SESSION['user'])) {
    // Pastikan key 'role' wujud dalam session
    if(!isset($_SESSION['user']['role'])) {
        $_SESSION['user']['role'] = $_SESSION['user']['is_admin'] ? 'admin' : 'customer';
    }
    
    $is_admin = ($_SESSION['user']['is_admin'] == 1);
    
    if($is_admin) {
        $current_page = basename($_SERVER['PHP_SELF']);
        
        // Jika admin cuba akses halaman customer, redirect ke dashboard admin
        if(strpos($_SERVER['PHP_SELF'], 'admin/') === false && $current_page !== 'admin_login.php') {
            header('Location: admin/admin_dashboard.php');
            exit;
        }
    }
}
?>