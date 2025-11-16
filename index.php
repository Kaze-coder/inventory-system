<?php
session_start();
include 'config.php';

// Cek login
if(!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Get user info
$user_foto = isset($_SESSION['foto']) ? $_SESSION['foto'] : 'default-avatar.png';
$user_nama = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'User';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Inventory</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        @keyframes tooltipSlide {
            from {
                opacity: 0;
                transform: translateY(-50%) translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(-50%) translateX(0);
            }
        }
        
        .animate-fadeIn {
            animation: fadeIn 0.5s ease-out;
        }
        
        .animate-slideIn {
            animation: slideIn 0.3s ease-out;
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .btn-transition {
            transition: all 0.3s ease;
        }
        
        .btn-transition:hover {
            transform: scale(1.05);
        }
        
        /* Sidebar Modern - Dark Gray Theme */
        .sidebar {
            width: 250px;
            background: #1f2937;
            box-shadow: 2px 0 10px rgba(0,0,0,0.3);
            animation: slideIn 0.3s ease-out;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            overflow-x: visible;
            overflow-y: auto;
            color: white;
            transition: all 0.3s ease;
            z-index: 999;
        }
        
        .sidebar.collapsed {
            width: 70px;
        }
        
        .sidebar.collapsed .sidebar-header h1 {
            font-size: 1.25rem;
            text-align: center;
            margin: 0.5rem 0;
            padding: 0;
        }
        
        .sidebar.collapsed .sidebar-header p {
            display: none;
        }
        
        .sidebar.collapsed .sidebar-link {
            justify-content: center;
            padding: 0.75rem 0.5rem;
        }
        
        .sidebar.collapsed .sidebar-link svg {
            margin-right: 0;
        }
        
        .sidebar.collapsed .sidebar-link span {
            display: none;
        }
        
        .sidebar.collapsed .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.15);
        }
        
        .sidebar.collapsed .sidebar-section-title {
            display: none;
        }
        
        .sidebar-header {
            padding: 1.5rem;
            background: linear-gradient(135deg, #374151 0%, #1f2937 100%);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            text-align: center;
        }
        
        .sidebar-header h1 {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0 0 0.25rem 0;
            color: white;
            transition: all 0.3s ease;
        }
        
        .sidebar-header p {
            font-size: 0.75rem;
            color: #9ca3af;
            margin: 0;
            transition: all 0.3s ease;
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
            position: relative;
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
        
        /* Tooltip untuk collapsed sidebar */
        .tooltip-custom {
            display: none;
            position: fixed;
            background: #2d3748;
            color: white;
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            white-space: nowrap;
            z-index: 99999;
            pointer-events: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
            border: 1px solid #4b5563;
            animation: tooltipSlide 0.2s ease;
        }
        
        .tooltip-custom.show {
            display: block;
        }
        
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            background: #f9fafb;
            width: calc(100% - 250px);
            transition: all 0.3s ease;
        }
        
        .main-content.collapsed {
            margin-left: 70px;
            width: calc(100% - 70px);
        }
        
        .top-header {
            background: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .content-wrapper {
            padding: 2rem;
            width: 100%;
            max-width: 100%;
        }
        
        .profile-img {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border: 2px solid #3b82f6;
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
        
        .toggle-sidebar-btn {
            background: none;
            border: none;
            color: #374151;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.5rem;
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.375rem;
        }
        
        .toggle-sidebar-btn:hover {
            color: #1f2937;
            background: #f3f4f6;
        }
        
        .toggle-sidebar-btn svg {
            transition: all 0.3s ease;
        }
        
        .toggle-sidebar-btn.collapsed svg {
            transform: rotate(180deg);
        }
        
        .alert-success-custom {
            background: #d1fae5;
            border-left: 4px solid #10b981;
            color: #065f46;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            animation: fadeIn 0.5s ease-out;
        }
        
        .alert-error-custom {
            background: #fee2e2;
            border-left: 4px solid #ef4444;
            color: #991b1b;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            animation: fadeIn 0.5s ease-out;
        }
        
        .sidebar nav {
            overflow: visible;
            position: relative;
        }
    </style>
</head>
<body>
    <!-- Tooltip element -->
    <div id="customTooltip" class="tooltip-custom"></div>
    
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h1>INVENTORY</h1>
                <p>Management System</p>
            </div>
            <nav class="mt-3">
                <a href="?page=dashboard" class="sidebar-link <?= $page == 'dashboard' ? 'active' : '' ?>" data-tooltip="Dashboard">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span>Dashboard</span>
                </a>
                
                <div class="sidebar-section-title">Master Data</div>
                
                <a href="?page=barang" class="sidebar-link <?= $page == 'barang' ? 'active' : '' ?>" data-tooltip="Data Barang">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <span>Data Barang</span>
                </a>
                <a href="?page=customer" class="sidebar-link <?= $page == 'customer' ? 'active' : '' ?>" data-tooltip="Data Customer">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span>Data Customer</span>
                </a>
                <a href="?page=supplier" class="sidebar-link <?= $page == 'supplier' ? 'active' : '' ?>" data-tooltip="Data Supplier">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <span>Data Supplier</span>
                </a>
                <a href="?page=barang_masuk" class="sidebar-link <?= $page == 'barang_masuk' ? 'active' : '' ?>" data-tooltip="Barang Masuk">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                    </svg>
                    <span>Barang Masuk</span>
                </a>
                <a href="?page=barang_keluar" class="sidebar-link <?= $page == 'barang_keluar' ? 'active' : '' ?>" data-tooltip="Barang Keluar">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16V8m0 0L13 4m4 4l4 4M7 8v12m0 0l-4-4m4 4l4-4"></path>
                    </svg>
                    <span>Barang Keluar</span>
                </a>
                
                <div class="sidebar-section-title">Transaksi</div>
                
                <a href="?page=transaksi" class="sidebar-link <?= $page == 'transaksi' ? 'active' : '' ?>" data-tooltip="Transaksi & Laporan">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                    <span>Transaksi & Laporan</span>
                </a>
                
                <a href="auth/logout.php" class="sidebar-link sidebar-logout" data-tooltip="Logout">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span>Logout</span>
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header dengan Profile -->
            <div class="top-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <button id="toggleSidebarBtn" class="toggle-sidebar-btn" title="Tutup Sidebar">
                        <svg id="toggleIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <h2 class="h4 fw-semibold text-dark mb-0">
                        <?php 
                        switch($page) {
                            case 'dashboard': echo 'Dashboard'; break;
                            case 'barang': echo 'Data Barang'; break;
                            case 'customer': echo 'Data Customer'; break;
                            case 'supplier': echo 'Data Supplier'; break;
                            case 'barang_masuk': echo 'Barang Masuk'; break;
                            case 'barang_keluar': echo 'Barang Keluar'; break;
                            case 'transaksi': echo 'Transaksi & Laporan'; break;
                        }
                        ?>
                    </h2>
                </div>
                
                <!-- Profile Dropdown -->
                <div class="position-relative">
                    <button onclick="toggleDropdown()" class="btn btn-light d-flex align-items-center gap-3 border-0">
                        <div class="text-end">
                            <p class="small fw-semibold text-dark mb-0"><?= $user_nama ?></p>
                            <p class="small text-muted mb-0">Administrator</p>
                        </div>
                        <img src="uploads/profile/<?= $user_foto ?>" alt="Profile" class="rounded-circle profile-img" onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($user_nama) ?>&background=3b82f6&color=fff'">
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div id="profileDropdown" class="dropdown-menu-custom">
                        <a href="pages/profile.php" class="dropdown-item-custom">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Profile
                        </a>
                        <hr class="my-2">
                        <a href="auth/logout.php" class="dropdown-item-custom text-danger">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Logout
                        </a>
                    </div>
                </div>
            </div>

            <div class="content-wrapper">
                <?php
                if(isset($_SESSION['message'])) {
                    echo '<div class="alert-success-custom">
                            <p class="fw-bold mb-1">Sukses!</p>
                            <p class="mb-0">'.$_SESSION['message'].'</p>
                          </div>';
                    unset($_SESSION['message']);
                }
                
                if(isset($_SESSION['error'])) {
                    echo '<div class="alert-error-custom">
                            <p class="fw-bold mb-1">Error!</p>
                            <p class="mb-0">'.$_SESSION['error'].'</p>
                          </div>';
                    unset($_SESSION['error']);
                }
                
                switch($page) {
                    case 'dashboard':
                        include 'pages/dashboard.php';
                        break;
                    case 'barang':
                        include 'pages/barang.php';
                        break;
                    case 'customer':
                        include 'pages/customer.php';
                        break;
                    case 'supplier':
                        include 'pages/supplier.php';
                        break;
                    case 'barang_masuk':
                        include 'pages/barang_masuk.php';
                        break;
                    case 'barang_keluar':
                        include 'pages/barang_keluar.php';
                        break;
                    case 'transaksi':
                        include 'pages/transaksi.php';
                        break;
                    default:
                        include 'pages/dashboard.php';
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Tooltip element
        const tooltip = document.getElementById('customTooltip');
        
        // Initialize sidebar state from localStorage
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarState = localStorage.getItem('sidebarCollapsed');
            const toggleBtn = document.getElementById('toggleSidebarBtn');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (sidebarState === 'true') {
                const sidebar = document.querySelector('.sidebar');
                const mainContent = document.querySelector('.main-content');
                const sidebarHeader = document.querySelector('.sidebar-header h1');
                sidebar.classList.add('collapsed');
                mainContent.classList.add('collapsed');
                sidebarHeader.textContent = 'IMS';
                
                // Update icon ke arrow kiri ← (sidebar dari kiri mau dibuka)
                toggleBtn.classList.add('collapsed');
                toggleIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>';
                toggleBtn.setAttribute('title', 'Buka Sidebar');
            }
            
            // Setup tooltip handlers
            setupTooltips();
        });
        
        function setupTooltips() {
            const sidebar = document.querySelector('.sidebar');
            const sidebarLinks = document.querySelectorAll('.sidebar-link');
            
            sidebarLinks.forEach(link => {
                link.addEventListener('mouseenter', function(e) {
                    if (sidebar.classList.contains('collapsed')) {
                        const tooltipText = this.getAttribute('data-tooltip');
                        if (tooltipText) {
                            const rect = this.getBoundingClientRect();
                            
                            tooltip.textContent = tooltipText;
                            tooltip.style.left = (rect.right + 12) + 'px';
                            tooltip.style.top = (rect.top + rect.height / 2) + 'px';
                            tooltip.style.transform = 'translateY(-50%)';
                            tooltip.classList.add('show');
                        }
                    }
                });
                
                link.addEventListener('mouseleave', function() {
                    tooltip.classList.remove('show');
                });
            });
        }
        
        function confirmDelete(url) {
            if (confirm('Yakin mau hapus data ini?')) {
                window.location.href = url;
            }
        }
        
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const mainContent = document.querySelector('.main-content');
            const sidebarHeader = document.querySelector('.sidebar-header h1');
            const toggleBtn = document.getElementById('toggleSidebarBtn');
            const toggleIcon = document.getElementById('toggleIcon');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('collapsed');
            toggleBtn.classList.toggle('collapsed');
            
            // Hide tooltip when toggling
            tooltip.classList.remove('show');
            
            // Change header text and icon when collapsed
            if (sidebar.classList.contains('collapsed')) {
                sidebarHeader.textContent = 'IMS';
                // Icon arrow kiri ← (sidebar dari kiri mau dibuka)
                toggleIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>';
                toggleBtn.setAttribute('title', 'Buka Sidebar');
            } else {
                sidebarHeader.textContent = 'INVENTORY';
                // Icon hamburger ☰ (tutup sidebar)
                toggleIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>';
                toggleBtn.setAttribute('title', 'Tutup Sidebar');
            }
            
            // Save state to localStorage
            const isCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem('sidebarCollapsed', isCollapsed);
        }
        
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
        
        // Toggle sidebar button
        document.getElementById('toggleSidebarBtn').addEventListener('click', toggleSidebar);
        
        // Auto hide alerts after 3 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert-success-custom, .alert-error-custom');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 3000);
    </script>
</body>
</html>