<?php
session_start();
include '../config.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

if(mysqli_num_rows($query) > 0) {
    $user = mysqli_fetch_assoc($query);
    
    if(password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['foto'] = $user['foto'];
        
        header('Location: ../index.php');
    } else {
        $_SESSION['error_login'] = 'Password salah!';
        header('Location: login.php');
    }
} else {
    $_SESSION['error_login'] = 'Username tidak ditemukan!';
    header('Location: login.php');
}
?>