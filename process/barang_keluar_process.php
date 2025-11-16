<?php
session_start();
include '../config.php';

$action = $_REQUEST['action'];

if($action == 'add') {
    $tanggal = $_POST['tanggal'];
    $kd_barang = $_POST['kd_barang'];
    $nama_barang = $_POST['nama_barang'];
    $id_supplier = $_POST['id_supplier'];
    $nama_supplier = $_POST['nama_supplier'];
    $jumlah_brg_keluar = $_POST['jumlah_brg_keluar'];
    
    // Cek stok
    $stok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT stok FROM barang WHERE kd_barang='$kd_barang'"));
    
    if($stok['stok'] < $jumlah_brg_keluar) {
        $_SESSION['error'] = 'Stok tidak cukup! Stok tersedia: '.$stok['stok'];
        header('Location: ../index.php?page=barang_keluar');
        exit;
    }
    
    $stok_akhir = $stok['stok'] - $jumlah_brg_keluar;
    
    // Generate ID
    $last_id = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_brg_keluar FROM barang_keluar ORDER BY id_brg_keluar DESC LIMIT 1"));
    if($last_id) {
        $num = intval(substr($last_id['id_brg_keluar'], 2)) + 1;
    } else {
        $num = 1;
    }
    $id_brg_keluar = 'BK' . str_pad($num, 3, '0', STR_PAD_LEFT);
    
    $query = "INSERT INTO barang_keluar (id_brg_keluar, tanggal, kd_barang, nama_barang, id_supplier, nama_supplier, jumlah_brg_keluar, stok_akhir) 
              VALUES ('$id_brg_keluar', '$tanggal', '$kd_barang', '$nama_barang', '$id_supplier', '$nama_supplier', '$jumlah_brg_keluar', '$stok_akhir')";
    
    if(mysqli_query($conn, $query)) {
        // Update stok barang
        mysqli_query($conn, "UPDATE barang SET stok = stok - $jumlah_brg_keluar WHERE kd_barang = '$kd_barang'");
        $_SESSION['message'] = 'Data barang keluar berhasil ditambahkan dan stok diupdate!';
    } else {
        $_SESSION['error'] = 'Gagal menambahkan data barang keluar!';
    }
}
else if($action == 'delete') {
    $id_brg_keluar = $_GET['id_brg_keluar'];
    
    // Ambil data barang keluar untuk update stok
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM barang_keluar WHERE id_brg_keluar='$id_brg_keluar'"));
    
    $query = "DELETE FROM barang_keluar WHERE id_brg_keluar='$id_brg_keluar'";
    
    if(mysqli_query($conn, $query)) {
        // Tambah kembali stok barang
        mysqli_query($conn, "UPDATE barang SET stok = stok + ".$data['jumlah_brg_keluar']." WHERE kd_barang = '".$data['kd_barang']."'");
        $_SESSION['message'] = 'Data barang keluar berhasil dihapus dan stok diupdate!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus data barang keluar!';
    }
}

header('Location: ../index.php?page=barang_keluar');
?>