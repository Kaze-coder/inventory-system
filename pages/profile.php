<?php
include '../config.php';

$user_id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-card {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        /* Sidebar Modern - Dark Gray Theme */
        .sidebar {
            width: 250px;
            background: #1f2937;
            box-shadow: 2px 0 10px rgba(0,0,0,0.3);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
            color: white;
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 1.5rem;
            background: linear-gradient(135deg, #374151 0%, #1f2937 100%);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header h1 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            color: white;
        }
        
        .sidebar-header p {
            font-size: 0.75rem;
            color: #9ca3af;
            margin: 0;
        }
        
        .sidebar-section-title {
            padding: 1rem 1.5rem 0.5rem 1.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-top: 1rem;
        }
        
        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            color: #d1d5db;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .sidebar-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .sidebar-link.active {
            background: rgba(255,255,255,0.15);
            border-left-color: #60a5fa;
            color: white;
            font-weight: 600;
        }
        
        .sidebar-link svg {
            width: 20px;
            height: 20px;
            margin-right: 0.75rem;
            flex-shrink: 0;
        }
        
        .sidebar-logout {
            margin-top: 1.5rem;
            background: #dc2626 !important;
        }
        
        .sidebar-logout:hover {
            background: #b91c1c !important;
        }
        
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            background: #f9fafb;
            width: calc(100% - 250px);
        }
        
        .top-header {
            background: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 1rem 2rem;
        }
        
        .profile-img {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border: 2px solid #3b82f6;
            cursor: pointer;
        }
        
        .dropdown-menu-custom {
            display: none;
            position: absolute;
            right: 0;
            margin-top: 0.5rem;
            min-width: 12rem;
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
            border: 1px solid #e5e7eb;
            padding: 0.5rem;
            z-index: 1050;
        }
        
        .dropdown-menu-custom.show {
            display: block;
        }
        
        .dropdown-item-custom {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 0.75rem;
            color: #374151;
            text-decoration: none;
            border-radius: 0.375rem;
            transition: all 0.15s ease;
        }
        
        .dropdown-item-custom:hover {
            background: #f3f4f6;
            color: #111827;
        }
        
        .dropdown-item-custom.text-danger:hover {
            background: #fef2f2;
            color: #dc2626;
        }
        
        .content-wrapper {
            padding: 2rem;
            max-width: 100%;
        }
        
        .profile-card {
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border: 1px solid #e5e7eb;
            padding: 1.5rem;
            text-align: center;
        }
        
        .profile-card img {
            width: 128px;
            height: 128px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #3b82f6;
            margin-bottom: 1rem;
        }
        
        .form-card {
            background: white;
            border-radius: 0.75rem;
            border: 1px solid #e5e7eb;
            padding: 2rem;
        }
        
        .form-label {
            font-weight: 600;
            font-size: 0.875rem;
            color: #374151;
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            font-size: 0.875rem;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            background: #f9fafb;
        }
        
        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            background: white;
        }
        
        .btn-primary {
            background: #3b82f6;
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        
        .btn-primary:hover {
            background: #2563eb;
        }
        
        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 0.5rem;
        }
        
        .btn-secondary:hover {
            background: #d1d5db;
            color: #1f2937;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header" style="text-align: center;">
                <h1>INVENTORY</h1>
                <p>Management System</p>
            </div>

            <nav class="mt-3">
                <a href="../index.php" class="sidebar-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <div class="sidebar-section-title">Master Data</div>

                <a href="../index.php?page=barang" class="sidebar-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <span>Data Barang</span>
                </a>

                <a href="../index.php?page=customer" class="sidebar-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span>Data Customer</span>
                </a>

                <a href="../index.php?page=supplier" class="sidebar-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <span>Data Supplier</span>
                </a>

                <a href="../index.php?page=barang_masuk" class="sidebar-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                    </svg>
                    <span>Barang Masuk</span>
                </a>

                <a href="../index.php?page=barang_keluar" class="sidebar-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16V8m0 0L13 4m4 4l4 4M7 8v12m0 0l-4-4m4 4l4-4"></path>
                    </svg>
                    <span>Barang Keluar</span>
                </a>

                <div class="sidebar-section-title">Transaksi</div>

                <a href="../index.php?page=transaksi" class="sidebar-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                    <span>Transaksi & Laporan</span>
                </a>

                <a href="../auth/logout.php" class="sidebar-link sidebar-logout">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span>Logout</span>
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="top-header d-flex justify-content-end align-items-center">
                <div class="position-relative">
                    <button onclick="toggleDropdown()" class="btn btn-light d-flex align-items-center gap-3 border-0">
                        <div class="text-end">
                            <p class="small fw-semibold text-dark mb-0"><?= $user['nama'] ?></p>
                            <p class="small text-muted mb-0">Administrator</p>
                        </div>
                        <img src="../uploads/profile/<?= $user['foto'] ?>" alt="Profile" class="rounded-circle profile-img" onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($user['nama']) ?>&background=3b82f6&color=fff'">
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div id="profileDropdown" class="dropdown-menu-custom">
                        <a href="profile.php" class="dropdown-item-custom">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Profile
                        </a>
                        <hr class="my-2">
                        <a href="../auth/logout.php" class="dropdown-item-custom text-danger">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Logout
                        </a>
                    </div>
                </div>
            </div>

            <div class="content-wrapper">
                <?php if(isset($_SESSION['message_profile'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $_SESSION['message_profile'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['message_profile']); endif; ?>

                <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $_SESSION['error'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error']); endif; ?>

                <!-- Profile Container -->
                <div class="animate-card">
                    <div class="mb-4">
                        <h2 class="h3 fw-bold" style="color: #1f2937;">PROFILE</h2>
                    </div>

                    <div class="row g-4">
                        <!-- Left Column - Profile Card -->
                        <div class="col-md-4">
                            <div class="profile-card animate-card" style="animation-delay: 0.1s;">
                                <img src="../uploads/profile/<?= $user['foto'] ?>" alt="Profile" onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($user['nama']) ?>&background=667eea&color=fff&size=128'">
                                
                                <h3 class="h5 fw-bold mb-1" style="color: #1f2937;"><?= $user['nama'] ?></h3>
                                <p class="text-primary fw-semibold mb-2">@<?= $user['username'] ?></p>
                                <p class="text-muted small mb-3"><?= $user['email'] ?></p>
                                <div class="pt-3 border-top">
                                    <p class="text-muted small mb-1">Bergabung sejak:</p>
                                    <p class="fw-semibold small mb-0"><?= date('d F Y', strtotime($user['created_at'])) ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column - Form -->
                        <div class="col-md-8">
                            <div class="form-card animate-card" style="animation-delay: 0.2s;">
                                <h3 class="h5 fw-bold mb-4 pb-3 border-bottom" style="color: #1f2937;">Personal Details</h3>
                                
                                <form action="profile_process.php" method="POST" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" name="username" value="<?= $user['username'] ?>" required class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" value="<?= $user['email'] ?>" required class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" name="nama" value="<?= $user['nama'] ?>" required class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Foto Profile</label>
                                        <input type="file" name="foto" accept="image/*" class="form-control">
                                        <small class="text-muted">Format: JPG, PNG, GIF (Max 2MB)</small>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label">
                                            Password Baru 
                                            <small class="text-muted fw-normal">(Kosongkan jika tidak ingin mengubah)</small>
                                        </label>
                                        <input type="password" name="password_baru" placeholder="Isi Jika Ingin Mengganti Password" class="form-control">
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="vertical-align: middle; margin-right: 0.25rem;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Simpan
                                        </button>
                                        <a href="../index.php" class="btn btn-secondary">Batal</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function toggleDropdown() {
            document.getElementById('profileDropdown').classList.toggle('show');
        }

        // Close dropdown when clicking outside
        window.onclick = function(event) {
            if (!event.target.closest('.position-relative')) {
                var dropdown = document.getElementById('profileDropdown');
                if (dropdown && dropdown.classList.contains('show')) {
                    dropdown.classList.remove('show');
                }
            }
        }
    </script>
</body>
</html>