<?php
session_start();
include '../config.php';

$action = $_REQUEST['action'];

if($action == 'add') {
    $kd_barang = $_POST['kd_barang'];
    $nama_barang = $_POST['nama_barang'];
    $jenis_barang = $_POST['jenis_barang'];
    $stok = $_POST['stok'];
    
    // Upload foto
    $foto = 'no-image.png';
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "../uploads/barang/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        // Validasi file
        $allowed_types = array('jpg', 'jpeg', 'png');
        $file_extension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $file_size = $_FILES['foto']['size'];
        
        if(in_array($file_extension, $allowed_types) && $file_size <= 2097152) {
            $foto = time() . '_' . uniqid() . '.' . $file_extension;
            $target_file = $target_dir . $foto;
            
            if(!move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
                $foto = 'no-image.png';
            }
        }
    }
    
    $query = "INSERT INTO barang (kd_barang, nama_barang, jenis_barang, stok, foto) 
              VALUES ('$kd_barang', '$nama_barang', '$jenis_barang', '$stok', '$foto')";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Data barang berhasil ditambahkan!';
    } else {
        $_SESSION['error'] = 'Gagal menambahkan data barang!';
    }
}
else if($action == 'edit') {
    $old_kd_barang = $_POST['old_kd_barang'];
    $kd_barang = $_POST['kd_barang'];
    $nama_barang = $_POST['nama_barang'];
    $jenis_barang = $_POST['jenis_barang'];
    $stok = $_POST['stok'];
    $old_foto = $_POST['old_foto'];
    
    // Upload foto baru jika ada
    $foto = $old_foto;
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "../uploads/barang/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        // Validasi file
        $allowed_types = array('jpg', 'jpeg', 'png');
        $file_extension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $file_size = $_FILES['foto']['size'];
        
        if(in_array($file_extension, $allowed_types) && $file_size <= 2097152) {
            $foto = time() . '_' . uniqid() . '.' . $file_extension;
            $target_file = $target_dir . $foto;
            
            if(move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
                // Hapus foto lama
                if($old_foto != 'no-image.png' && file_exists($target_dir . $old_foto)) {
                    unlink($target_dir . $old_foto);
                }
            } else {
                $foto = $old_foto;
            }
        }
    }
    
    $query = "UPDATE barang SET 
              kd_barang='$kd_barang',
              nama_barang='$nama_barang', 
              jenis_barang='$jenis_barang', 
              stok='$stok',
              foto='$foto'
              WHERE kd_barang='$old_kd_barang'";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Data barang berhasil diupdate!';
    } else {
        $_SESSION['error'] = 'Gagal mengupdate data barang!';
    }
}
else if($action == 'delete') {
    $kd_barang = $_GET['kd_barang'];
    
    // Ambil foto untuk dihapus
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT foto FROM barang WHERE kd_barang='$kd_barang'"));
    
    $query = "DELETE FROM barang WHERE kd_barang='$kd_barang'";
    
    if(mysqli_query($conn, $query)) {
        // Hapus foto
        if($data['foto'] != 'no-image.png' && file_exists('../uploads/barang/' . $data['foto'])) {
            unlink('../uploads/barang/' . $data['foto']);
        }
        $_SESSION['message'] = 'Data barang berhasil dihapus!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus data barang!';
    }
}

header('Location: ../index.php?page=barang');
?>