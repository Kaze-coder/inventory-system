<?php
session_start();
include '../config.php';

$nama = $_POST['nama'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Cek username sudah ada
$cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' OR email='$email'");
if(mysqli_num_rows($cek) > 0) {
    $_SESSION['error_register'] = 'Username atau Email sudah digunakan!';
    header('Location: register.php');
    exit;
}

// Upload foto
$foto = 'default-avatar.png';
if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    $target_dir = "../uploads/profile/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    $foto = time() . '_' . uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $foto;
    
    move_uploaded_file($_FILES['foto']['tmp_name'], $target_file);
}

$query = "INSERT INTO users (nama, username, email, password, foto) VALUES ('$nama', '$username', '$email', '$password', '$foto')";

if(mysqli_query($conn, $query)) {
    $_SESSION['success_register'] = 'Registrasi berhasil! Silakan login.';
    header('Location: login.php');
} else {
    $_SESSION['error_register'] = 'Gagal registrasi!';
    header('Location: register.php');
}
?>