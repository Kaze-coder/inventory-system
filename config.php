<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'db_inventory';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Cek session login - FIXED
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['user_id']) && basename($_SERVER['PHP_SELF']) != 'login.php' && basename($_SERVER['PHP_SELF']) != 'register.php' && basename($_SERVER['PHP_SELF']) != 'login_process.php' && basename($_SERVER['PHP_SELF']) != 'register_process.php') {
    header('Location: auth/login.php');
    exit;
}
?>