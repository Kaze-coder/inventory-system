<?php
session_start();
if(isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

// Check if custom background exists
$custom_bg = '../uploads/backgrounds/login-bg.jpg';
$has_custom_bg = file_exists($custom_bg);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            padding: 2rem 0;
            <?php if($has_custom_bg): ?>
            background: url('<?= $custom_bg ?>') center/cover no-repeat fixed;
            <?php else: ?>
            background: linear-gradient(135deg, #232526 0%, #414345 100%);
            <?php endif; ?>
        }
        
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(3px);
        }
        
        .register-container {
            position: relative;
            z-index: 1;
            animation: fadeIn 0.8s ease-out;
        }
        
        .register-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 1.5rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 3rem;
            width: 100%;
            max-width: 500px;
        }
        
        .settings-btn {
            position: fixed;
            top: 2rem;
            right: 2rem;
            z-index: 1000;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .settings-btn:hover {
            transform: rotate(90deg) scale(1.1);
            box-shadow: 0 12px 48px rgba(0, 0, 0, 0.3);
        }
        
        .settings-modal {
            position: fixed;
            top: 0;
            right: -400px;
            height: 100vh;
            width: 400px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: -10px 0 50px rgba(0, 0, 0, 0.3);
            z-index: 1001;
            transition: right 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 2rem;
            overflow-y: auto;
        }
        
        .settings-modal.show {
            right: 0;
            animation: slideInRight 0.4s ease-out;
        }
        
        .settings-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }
        
        .settings-backdrop.show {
            opacity: 1;
            pointer-events: all;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-register {
            background: linear-gradient(135deg, #000000 0%, #555555 100%);
            border: none;
            padding: 0.875rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }
        
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6b7280;
        }
        
        .password-toggle:hover {
            color: #374151;
        }
        
        .preview-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 0.5rem;
            border: 2px solid #e5e7eb;
        }
        
        .photo-preview {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 0.5rem;
            border: 2px solid #e5e7eb;
        }
        
        @media (max-width: 768px) {
            .settings-modal {
                width: 100%;
                right: -100%;
            }
            
            .register-card {
                padding: 2rem;
                margin: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Settings Button -->
    <div class="settings-btn" onclick="toggleSettings()">
        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
        </svg>
    </div>

    <!-- Settings Modal -->
    <div class="settings-backdrop" id="settingsBackdrop" onclick="toggleSettings()"></div>
    <div class="settings-modal" id="settingsModal">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Background Settings</h5>
            <button class="btn-close" onclick="toggleSettings()"></button>
        </div>
        
        <div class="mb-4">
            <p class="text-muted small mb-3">Customize your background</p>
            
            <?php if($has_custom_bg): ?>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Current Background</label>
                <img src="<?= $custom_bg ?>?v=<?= time() ?>" alt="Current BG" class="preview-image">
            </div>
            <?php endif; ?>
            
            <form action="upload_background.php" method="POST" enctype="multipart/form-data" id="bgForm">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Upload New Background</label>
                    <input type="file" name="background" accept="image/*" class="form-control" id="bgInput" onchange="previewBackground(event)">
                    <small class="text-muted">JPG, PNG (Max 5MB)</small>
                </div>
                
                <div class="mb-3" id="previewContainer" style="display: none;">
                    <label class="form-label small fw-semibold">Preview</label>
                    <img id="previewImg" class="preview-image" alt="Preview">
                </div>
                
                <button type="submit" class="btn btn-primary w-100 mb-2">
                    <svg width="16" height="16" fill="none" stroke="currentColor" class="d-inline me-2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                    </svg>
                    Upload Background
                </button>
            </form>
            
            <?php if($has_custom_bg): ?>
            <button onclick="resetBackground()" class="btn btn-outline-danger w-100">
                <svg width="16" height="16" fill="none" stroke="currentColor" class="d-inline me-2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Reset to Default
            </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Register Container -->
    <div class="register-container">
        <div class="register-card">
            <div class="text-center mb-4">
                <h2 class="fw-bold mb-2" style="color: #111827;">Create Account</h2>
                <p class="text-muted mb-0">Sign up to get started</p>
            </div>

            <?php if(isset($_SESSION['error_register'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> <?= $_SESSION['error_register'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error_register']); endif; ?>

            <form action="register_process.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Full Name</label>
                    <input type="text" name="nama" required class="form-control" placeholder="Enter your full name" autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Username</label>
                    <input type="text" name="username" required class="form-control" placeholder="Choose a username">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email</label>
                    <input type="email" name="email" required class="form-control" placeholder="your@email.com">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Password</label>
                    <div class="position-relative">
                        <input type="password" name="password" id="password" required class="form-control" placeholder="Create a strong password">
                        <span class="password-toggle" onclick="togglePassword()">
                            <svg width="20" height="20" fill="none" stroke="currentColor" id="eyeIcon" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </span>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Profile Photo (Optional)</label>
                    <input type="file" name="foto" accept="image/*" class="form-control" id="photoInput" onchange="previewPhoto(event)">
                    <small class="text-muted">JPG, PNG (Max 2MB)</small>
                    
                    <div class="mt-2" id="photoPreviewContainer" style="display: none;">
                        <img id="photoPreview" class="photo-preview" alt="Photo Preview">
                    </div>
                </div>

                <button type="submit" class="btn btn-register w-100 text-white mb-3">
                    Create Account
                </button>
            </form>

            <div class="text-center">
                <p class="text-muted small mb-0">
                    Already have an account? 
                    <a href="login.php" class="text-decoration-none fw-semibold" style="color: #667eea;">Sign in here</a>
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSettings() {
            const modal = document.getElementById('settingsModal');
            const backdrop = document.getElementById('settingsBackdrop');
            modal.classList.toggle('show');
            backdrop.classList.toggle('show');
        }

        function togglePassword() {
            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (password.type === 'password') {
                password.type = 'text';
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>';
            } else {
                password.type = 'password';
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
            }
        }

        function previewBackground(event) {
            const file = event.target.files[0];
            if (file) {
                if (file.size > 5242880) {
                    alert('File size too large! Maximum 5MB');
                    event.target.value = '';
                    return;
                }
                
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                if (!validTypes.includes(file.type)) {
                    alert('Invalid file type! Only JPG, PNG allowed');
                    event.target.value = '';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('previewContainer').style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        }

        function previewPhoto(event) {
            const file = event.target.files[0];
            if (file) {
                if (file.size > 2097152) {
                    alert('File size too large! Maximum 2MB');
                    event.target.value = '';
                    return;
                }
                
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                if (!validTypes.includes(file.type)) {
                    alert('Invalid file type! Only JPG, PNG allowed');
                    event.target.value = '';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('photoPreview').src = e.target.result;
                    document.getElementById('photoPreviewContainer').style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        }

        function resetBackground() {
            if (confirm('Reset background to default gradient?')) {
                window.location.href = 'reset_background.php';
            }
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('settingsModal');
                if (modal.classList.contains('show')) {
                    toggleSettings();
                }
            }
        });
    </script>
</body>
</html>