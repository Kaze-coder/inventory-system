<?php
session_start();
include '../config.php';

$action = $_REQUEST['action'];

if($action == 'add') {
    $kd_supplier = $_POST['kd_supplier'];
    $nm_supplier = $_POST['nm_supplier'];
    $alamat = $_POST['alamat'];
    $no_telp = $_POST['no_telp'];
    
    $query = "INSERT INTO supplier (kd_supplier, nm_supplier, alamat, no_telp) 
              VALUES ('$kd_supplier', '$nm_supplier', '$alamat', '$no_telp')";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Data supplier berhasil ditambahkan!';
    } else {
        $_SESSION['error'] = 'Gagal menambahkan data supplier!';
    }
}
else if($action == 'edit') {
    $old_kd_supplier = $_POST['old_kd_supplier'];
    $kd_supplier = $_POST['kd_supplier'];
    $nm_supplier = $_POST['nm_supplier'];
    $alamat = $_POST['alamat'];
    $no_telp = $_POST['no_telp'];
    
    $query = "UPDATE supplier SET 
              kd_supplier='$kd_supplier',
              nm_supplier='$nm_supplier', 
              alamat='$alamat', 
              no_telp='$no_telp' 
              WHERE kd_supplier='$old_kd_supplier'";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Data supplier berhasil diupdate!';
    } else {
        $_SESSION['error'] = 'Gagal mengupdate data supplier!';
    }
}
else if($action == 'delete') {
    $kd_supplier = $_GET['kd_supplier'];
    
    $query = "DELETE FROM supplier WHERE kd_supplier='$kd_supplier'";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Data supplier berhasil dihapus!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus data supplier!';
    }
}

header('Location: ../index.php?page=supplier');
?>