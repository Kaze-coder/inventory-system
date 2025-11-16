<?php
session_start();
include '../config.php';

$action = $_REQUEST['action'];

if($action == 'add') {
    $tanggal = $_POST['tanggal'];
    $nama_barang = $_POST['nama_barang'];
    $jumlah_beli = $_POST['jumlah_beli'];
    $harga = $_POST['harga'];
    $id_customer = $_POST['id_customer'];
    $nama_customer = $_POST['nama_customer'];
    $total_harga = $jumlah_beli * $harga;
    
    // Cek stok barang dulu
    $check_stock = mysqli_query($conn, "SELECT stok FROM barang WHERE nama_barang='$nama_barang'");
    $barang_data = mysqli_fetch_assoc($check_stock);
    
    if(!$barang_data) {
        $_SESSION['error'] = 'Barang tidak ditemukan!';
        header('Location: ../index.php?page=transaksi');
        exit;
    }
    
    $stok_tersedia = $barang_data['stok'];
    
    // Validasi stok cukup atau tidak
    if($stok_tersedia < $jumlah_beli) {
        $_SESSION['error'] = 'Stok tidak cukup! Stok tersedia: ' . $stok_tersedia;
        header('Location: ../index.php?page=transaksi');
        exit;
    }
    
    // Generate ID
    $last_id = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_transaksi FROM transaksi ORDER BY id_transaksi DESC LIMIT 1"));
    if($last_id) {
        $num = intval(substr($last_id['id_transaksi'], 3)) + 1;
    } else {
        $num = 1;
    }
    $id_transaksi = 'TRX' . str_pad($num, 3, '0', STR_PAD_LEFT);
    
    // Insert transaksi
    $query = "INSERT INTO transaksi (id_transaksi, tanggal, nama_barang, jumlah_beli, harga, total_harga, id_customer, nama_customer) 
              VALUES ('$id_transaksi', '$tanggal', '$nama_barang', '$jumlah_beli', '$harga', '$total_harga', '$id_customer', '$nama_customer')";
    
    if(mysqli_query($conn, $query)) {
        // Update stok barang (kurangi stok)
        $stok_baru = $stok_tersedia - $jumlah_beli;
        $update_stock = "UPDATE barang SET stok = $stok_baru WHERE nama_barang='$nama_barang'";
        
        if(mysqli_query($conn, $update_stock)) {
            $_SESSION['message'] = 'Transaksi berhasil ditambahkan! Stok barang telah dikurangi.';
        } else {
            $_SESSION['error'] = 'Transaksi berhasil, tapi gagal update stok barang!';
        }
    } else {
        $_SESSION['error'] = 'Gagal menambahkan transaksi!';
    }
}
else if($action == 'delete') {
    $id_transaksi = $_GET['id_transaksi'];
    
    // Ambil data transaksi dulu sebelum dihapus (untuk kembalikan stok)
    $get_transaksi = mysqli_query($conn, "SELECT nama_barang, jumlah_beli FROM transaksi WHERE id_transaksi='$id_transaksi'");
    $transaksi_data = mysqli_fetch_assoc($get_transaksi);
    
    if($transaksi_data) {
        $nama_barang = $transaksi_data['nama_barang'];
        $jumlah_beli = $transaksi_data['jumlah_beli'];
        
        // Delete transaksi
        $query = "DELETE FROM transaksi WHERE id_transaksi='$id_transaksi'";
        
        if(mysqli_query($conn, $query)) {
            // Kembalikan stok barang
            $update_stock = "UPDATE barang SET stok = stok + $jumlah_beli WHERE nama_barang='$nama_barang'";
            
            if(mysqli_query($conn, $update_stock)) {
                $_SESSION['message'] = 'Transaksi berhasil dihapus dan stok barang dikembalikan!';
            } else {
                $_SESSION['error'] = 'Transaksi dihapus, tapi gagal mengembalikan stok!';
            }
        } else {
            $_SESSION['error'] = 'Gagal menghapus transaksi!';
        }
    } else {
        $_SESSION['error'] = 'Data transaksi tidak ditemukan!';
    }
}

header('Location: ../index.php?page=transaksi');
?>