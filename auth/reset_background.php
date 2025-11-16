<?php
// reset_background.php
session_start();

// Get the correct path
$current_dir = dirname(__FILE__);
$bg_file = $current_dir . '/../uploads/backgrounds/login-bg.jpg';

// Normalize path
$bg_file = realpath($bg_file);

if ($bg_file && file_exists($bg_file)) {
    if (unlink($bg_file)) {
        $_SESSION['success_bg'] = 'Background reset to default!';
    } else {
        $_SESSION['error_bg'] = 'Failed to reset background. Check file permissions.';
    }
} else {
    $_SESSION['error_bg'] = 'No custom background found';
}

header('Location: login.php');
exit;
?>