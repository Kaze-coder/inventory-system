<?php
session_start();
include '../config.php';

$action = $_REQUEST['action'];

if($action == 'add') {
    $id_customer = $_POST['id_customer'];
    $nama_customer = $_POST['nama_customer'];
    $alamat = $_POST['alamat'];
    $no_telp = $_POST['no_telp'];
    
    $query = "INSERT INTO customer (id_customer, nama_customer, alamat, no_telp) 
              VALUES ('$id_customer', '$nama_customer', '$alamat', '$no_telp')";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Data customer berhasil ditambahkan!';
    } else {
        $_SESSION['error'] = 'Gagal menambahkan data customer!';
    }
}
else if($action == 'edit') {
    $old_id_customer = $_POST['old_id_customer'];
    $id_customer = $_POST['id_customer'];
    $nama_customer = $_POST['nama_customer'];
    $alamat = $_POST['alamat'];
    $no_telp = $_POST['no_telp'];
    
    $query = "UPDATE customer SET 
              id_customer='$id_customer',
              nama_customer='$nama_customer', 
              alamat='$alamat', 
              no_telp='$no_telp' 
              WHERE id_customer='$old_id_customer'";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Data customer berhasil diupdate!';
    } else {
        $_SESSION['error'] = 'Gagal mengupdate data customer!';
    }
}
else if($action == 'delete') {
    $id_customer = $_GET['id_customer'];
    
    $query = "DELETE FROM customer WHERE id_customer='$id_customer'";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Data customer berhasil dihapus!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus data customer!';
    }
}

header('Location: ../index.php?page=customer');
?>