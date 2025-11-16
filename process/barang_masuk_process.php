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
    $jumlah_barang = $_POST['jumlah_barang'];
    
    // Generate ID
    $last_id = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_brg_msk FROM barang_masuk ORDER BY id_brg_msk DESC LIMIT 1"));
    if($last_id) {
        $num = intval(substr($last_id['id_brg_msk'], 2)) + 1;
    } else {
        $num = 1;
    }
    $id_brg_msk = 'BM' . str_pad($num, 3, '0', STR_PAD_LEFT);
    
    $query = "INSERT INTO barang_masuk (id_brg_msk, tanggal, kd_barang, nama_barang, id_supplier, nama_supplier, jumlah_barang) 
              VALUES ('$id_brg_msk', '$tanggal', '$kd_barang', '$nama_barang', '$id_supplier', '$nama_supplier', '$jumlah_barang')";
    
    if(mysqli_query($conn, $query)) {
        // Update stok barang
        mysqli_query($conn, "UPDATE barang SET stok = stok + $jumlah_barang WHERE kd_barang = '$kd_barang'");
        $_SESSION['message'] = 'Data barang masuk berhasil ditambahkan dan stok diupdate!';
    } else {
        $_SESSION['error'] = 'Gagal menambahkan data barang masuk!';
    }
}
else if($action == 'delete') {
    $id_brg_msk = $_GET['id_brg_msk'];
    
    // Ambil data barang masuk untuk update stok
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM barang_masuk WHERE id_brg_msk='$id_brg_msk'"));
    
    $query = "DELETE FROM barang_masuk WHERE id_brg_msk='$id_brg_msk'";
    
    if(mysqli_query($conn, $query)) {
        // Kurangi stok barang
        mysqli_query($conn, "UPDATE barang SET stok = stok - ".$data['jumlah_barang']." WHERE kd_barang = '".$data['kd_barang']."'");
        $_SESSION['message'] = 'Data barang masuk berhasil dihapus dan stok diupdate!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus data barang masuk!';
    }
}

header('Location: ../index.php?page=barang_masuk');
?>