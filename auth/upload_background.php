<?php
// upload_background.php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['background'])) {
    $file = $_FILES['background'];
    
    // Validate file
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
    $max_size = 5242880; // 5MB
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['error_bg'] = 'Upload error! Please try again';
        header('Location: login.php');
        exit;
    }
    
    if (!in_array($file['type'], $allowed_types)) {
        $_SESSION['error_bg'] = 'Invalid file type! Only JPG, PNG allowed';
        header('Location: login.php');
        exit;
    }
    
    if ($file['size'] > $max_size) {
        $_SESSION['error_bg'] = 'File size too large! Maximum 5MB';
        header('Location: login.php');
        exit;
    }
    
    // Get correct path
    $current_dir = dirname(__FILE__);
    $upload_dir = $current_dir . '/../uploads/backgrounds/';
    
    // Create directory if not exists
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
        chmod($upload_dir, 0777);
    }
    
    // Move uploaded file
    $target_file = $upload_dir . 'login-bg.jpg';
    
    // Delete old background if exists
    if (file_exists($target_file)) {
        @unlink($target_file);
    }
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        chmod($target_file, 0644);
        $_SESSION['success_bg'] = 'Background uploaded successfully!';
    } else {
        $_SESSION['error_bg'] = 'Failed to upload. Check folder permissions (uploads/backgrounds)';
    }
} else {
    $_SESSION['error_bg'] = 'No file uploaded';
}

header('Location: login.php');
exit;
?>