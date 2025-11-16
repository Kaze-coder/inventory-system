<?php
session_start();
include '../config.php';

$user_id = $_SESSION['user_id'];
$nama = $_POST['nama'];
$username = $_POST['username'];
$email = $_POST['email'];

// Cek username/email duplikat (kecuali milik sendiri)
$cek = mysqli_query($conn, "SELECT * FROM users WHERE (username='$username' OR email='$email') AND id != '$user_id'");
if(mysqli_num_rows($cek) > 0) {
    $_SESSION['error'] = 'Username atau Email sudah digunakan user lain!';
    header('Location: profile.php');
    exit;
}

// Ambil foto lama
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT foto FROM users WHERE id='$user_id'"));
$foto = $user['foto'];

// Upload foto baru jika ada
if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    $target_dir = "../uploads/profile/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    $new_foto = time() . '_' . uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $new_foto;
    
    if(move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
        // Hapus foto lama
        if($foto != 'default-avatar.png' && file_exists($target_dir . $foto)) {
            unlink($target_dir . $foto);
        }
        $foto = $new_foto;
    }
}

// Update password jika diisi
if(!empty($_POST['password_baru'])) {
    $password = password_hash($_POST['password_baru'], PASSWORD_DEFAULT);
    $query = "UPDATE users SET nama='$nama', username='$username', email='$email', password='$password', foto='$foto' WHERE id='$user_id'";
} else {
    $query = "UPDATE users SET nama='$nama', username='$username', email='$email', foto='$foto' WHERE id='$user_id'";
}

if(mysqli_query($conn, $query)) {
    $_SESSION['nama'] = $nama;
    $_SESSION['username'] = $username;
    $_SESSION['foto'] = $foto;
    $_SESSION['message_profile'] = 'Profile berhasil diupdate!';
} else {
    $_SESSION['error'] = 'Gagal update profile!';
}

header('Location: profile.php');
?>