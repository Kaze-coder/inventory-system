<?php
$total_barang = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM barang"));
$total_customer = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM customer"));
$total_supplier = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM supplier"));
$total_transaksi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM transaksi"));

$total_stok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(stok) as total FROM barang"))['total'] ?? 0;
$total_barang_masuk = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM barang_masuk"));
$total_barang_keluar = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM barang_keluar"));

// Data untuk chart - ambil 5 barang dengan stok tertinggi
$chart_query = mysqli_query($conn, "SELECT nama_barang, stok FROM barang ORDER BY stok DESC LIMIT 5");
$chart_labels = [];
$chart_data = [];
while($row = mysqli_fetch_assoc($chart_query)) {
    $chart_labels[] = $row['nama_barang'];
    $chart_data[] = $row['stok'];
}
?>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

<style>
    
    .animate-card {
        animation: fadeInUp 0.6s ease-out forwards;
    }
    
    .animate-card:nth-child(1) { animation-delay: 0.1s; }
    .animate-card:nth-child(2) { animation-delay: 0.2s; }
    .animate-card:nth-child(3) { animation-delay: 0.3s; }
    .animate-card:nth-child(4) { animation-delay: 0.4s; }
    
    .stats-value {
        animation: countUp 0.6s ease-out;
    }
    
    /* Card Hover Effect */
    .stats-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .stats-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -10px rgba(0, 0, 0, 0.1);
    }
    
    /* Clean Professional Styling */
    body {
        background-color: #f8f9fa;
    }
    
    /* DataTables Wrapper */
    .dataTables_wrapper {
        background: white;
        border-radius: 0.5rem;
        padding: 0;
    }
    
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        padding: 1.5rem 1.5rem 1rem 1.5rem;
    }
    
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        padding: 1rem 1.5rem 1.5rem 1.5rem;
    }
    
    .dataTables_wrapper .dataTables_length select {
        padding: 0.5rem 2rem 0.5rem 0.75rem;
        border: 1px solid #e5e7eb;
        border-radius: 0.375rem;
        font-size: 0.875rem;
        color: #6b7280;
        background-color: white;
        cursor: pointer;
    }
    
    .dataTables_wrapper .dataTables_filter input {
        padding: 0.5rem 0.75rem;
        border: 1px solid #e5e7eb;
        border-radius: 0.375rem;
        font-size: 0.875rem;
        margin-left: 0.5rem;
        min-width: 250px;
    }
    
    .dataTables_wrapper .dataTables_length label,
    .dataTables_wrapper .dataTables_filter label {
        font-size: 0.875rem;
        color: #6b7280;
        font-weight: 400;
    }
    
    /* Table Styling */
    #tableDashboard {
        border-collapse: separate;
        border-spacing: 0;
    }
    
    #tableDashboard thead th {
        background-color: #f9fafb !important;
        color: #6b7280 !important;
        font-weight: 500 !important;
        font-size: 0.75rem !important;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #e5e7eb !important;
        padding: 1rem 1.5rem !important;
        border-top: none !important;
    }
    
    #tableDashboard tbody td {
        padding: 1rem 1.5rem !important;
        vertical-align: middle !important;
        color: #374151 !important;
        font-size: 0.875rem;
        border-bottom: 1px solid #f3f4f6 !important;
    }
    
    #tableDashboard tbody tr {
        background-color: white !important;
        transition: background-color 0.15s ease;
    }
    
    #tableDashboard tbody tr:hover {
        background-color: #f9fafb !important;
    }
    
    /* Pagination */
    .dataTables_paginate .pagination {
        gap: 0.25rem;
    }
    
    .page-item.active .page-link {
        background-color: #4f46e5 !important;
        border-color: #4f46e5 !important;
        color: white !important;
        font-weight: 500;
    }
    
    .page-link {
        color: #6b7280 !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 0.375rem !important;
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
        margin: 0 0.125rem;
        transition: all 0.2s ease;
    }
    
    .page-link:hover {
        background-color: #f9fafb !important;
        color: #374151 !important;
        border-color: #e5e7eb !important;
    }
    
    .dataTables_info {
        color: #6b7280 !important;
        font-size: 0.875rem;
    }
    
    /* Card Styling */
    .stats-card {
        background: white;
        border-radius: 0.75rem;
        padding: 1.5rem;
        border: 1px solid #e5e7eb;
        height: 100%;
    }
    
    .stats-card .icon-wrapper {
        width: 48px;
        height: 48px;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s ease;
    }
    
    .stats-card:hover .icon-wrapper {
        transform: scale(1.1) rotate(5deg);
    }
    
    .stats-card .stats-label {
        font-size: 0.75rem;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }
    
    .stats-card .stats-value {
        font-size: 2rem;
        font-weight: 700;
        color: #111827;
        line-height: 1;
    }
    
    .stats-card .stats-change {
        font-size: 0.875rem;
        color: #6b7280;
        margin-top: 0.5rem;
    }
    
    .section-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #111827;
        margin-bottom: 0.25rem;
    }
    
    .section-subtitle {
        font-size: 0.875rem;
        color: #6b7280;
    }
</style>

<div class="animate-fadeIn">
    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-6 col-lg-3 animate-card">
            <div class="stats-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stats-label">Total Barang</div>
                        <div class="stats-value"><?= $total_barang ?></div>
                        <div class="stats-change">Items registered</div>
                    </div>
                    <div class="icon-wrapper" style="background-color: #dbeafe;">
                        <svg width="24" height="24" fill="none" stroke="#3b82f6" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-12 col-md-6 col-lg-3 animate-card">
            <div class="stats-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stats-label">Total Customer</div>
                        <div class="stats-value"><?= $total_customer ?></div>
                        <div class="stats-change">Active customers</div>
                    </div>
                    <div class="icon-wrapper" style="background-color: #dcfce7;">
                        <svg width="24" height="24" fill="none" stroke="#10b981" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-12 col-md-6 col-lg-3 animate-card">
            <div class="stats-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stats-label">Total Supplier</div>
                        <div class="stats-value"><?= $total_supplier ?></div>
                        <div class="stats-change">Active suppliers</div>
                    </div>
                    <div class="icon-wrapper" style="background-color: #f3e8ff;">
                        <svg width="24" height="24" fill="none" stroke="#a855f7" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-12 col-md-6 col-lg-3 animate-card">
            <div class="stats-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stats-label">Total Transaksi</div>
                        <div class="stats-value"><?= $total_transaksi ?></div>
                        <div class="stats-change">Transactions</div>
                    </div>
                    <div class="icon-wrapper" style="background-color: #fed7aa;">
                        <svg width="24" height="24" fill="none" stroke="#f97316" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart & Stats Section -->
    <div class="row g-4 mb-4">
        <!-- Bar Chart -->
        <div class="col-lg-8 animate-card" style="animation-delay: 0.5s;">
            <div class="card border-0 shadow-sm h-100" style="border: 1px solid #e5e7eb;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="mb-3">
                        <h5 class="section-title">Stok Barang</h5>
                        <p class="section-subtitle mb-0">Data Barang Terbanyak</p>
                    </div>
                    <div style="position: relative; flex: 1; min-height: 300px;">
                        <canvas id="stockChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik Stok -->
        <div class="col-lg-4 animate-card" style="animation-delay: 0.6s;">
            <div class="card border-0 shadow-sm h-100" style="border: 1px solid #e5e7eb;">
                <div class="card-body p-4 d-flex flex-column">
                    <h5 class="section-title mb-4">Statistik Stok</h5>
                    <div class="d-flex flex-column gap-3 flex-grow-1 justify-content-center">
                        <div class="stats-card" style="background: #eff6ff; border-color: #dbeafe;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stats-label" style="color: #1e40af;">Total Stok</div>
                                    <div class="stats-value" style="color: #1e40af; font-size: 1.75rem;"><?= $total_stok ?></div>
                                </div>
                                <div class="icon-wrapper" style="background-color: #dbeafe; width: 40px; height: 40px;">
                                    <svg width="20" height="20" fill="#3b82f6" viewBox="0 0 20 20">
                                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        
                        <div class="stats-card" style="background: #f0fdf4; border-color: #dcfce7;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stats-label" style="color: #15803d;">Barang Masuk</div>
                                    <div class="stats-value" style="color: #15803d; font-size: 1.75rem;"><?= $total_barang_masuk ?></div>
                                </div>
                                <div class="icon-wrapper" style="background-color: #dcfce7; width: 40px; height: 40px;">
                                    <svg width="20" height="20" fill="#10b981" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        
                        <div class="stats-card" style="background: #fef2f2; border-color: #fee2e2;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stats-label" style="color: #b91c1c;">Barang Keluar</div>
                                    <div class="stats-value" style="color: #b91c1c; font-size: 1.75rem;"><?= $total_barang_keluar ?></div>
                                </div>
                                <div class="icon-wrapper" style="background-color: #fee2e2; width: 40px; height: 40px;">
                                    <svg width="20" height="20" fill="#dc2626" viewBox="0 0 20 20" transform="rotate(180)">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Barang Table -->
    <div class="card border-0 shadow-sm animate-card" style="border: 1px solid #e5e7eb; animation-delay: 0.7s;">
        <div class="card-body p-0">
            <div class="p-4 border-bottom">
                <h5 class="section-title">Daftar Barang</h5>
                <p class="section-subtitle mb-0">Inventory list</p>
            </div>
            
            <div class="table-responsive">
                <table class="table mb-0" id="tableDashboard" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Jenis</th>
                            <th class="text-center">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $latest_barang = mysqli_query($conn, "SELECT * FROM barang ORDER BY kd_barang DESC");
                        $no = 1;
                        while($row = mysqli_fetch_assoc($latest_barang)) {
                        ?>
                        <tr>
                            <td class="fw-medium text-muted"><?= $no++ ?></td>
                            <td>
                                <img src="uploads/barang/<?= $row['foto'] ?>" alt="<?= $row['nama_barang'] ?>" 
                                     class="rounded object-fit-cover border" 
                                     style="width: 40px; height: 40px;"
                                     onerror="this.src='https://via.placeholder.com/40x40?text=No+Image'">
                            </td>
                            <td>
                                <span class="fw-semibold text-primary"><?= $row['kd_barang'] ?></span>
                            </td>
                            <td class="fw-medium text-dark"><?= $row['nama_barang'] ?></td>
                            <td>
                                <span class="badge bg-light text-dark border" style="font-weight: 500; font-size: 0.75rem;">
                                    <?= $row['jenis_barang'] ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill <?= $row['stok'] > 10 ? 'bg-success' : ($row['stok'] > 0 ? 'bg-warning text-dark' : 'bg-danger') ?>" style="font-weight: 600; padding: 0.375rem 0.75rem;">
                                    <?= $row['stok'] ?>
                                </span>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
// DataTables Initialization
$(document).ready(function() {
    $('#tableDashboard').DataTable({
        language: {
            search: "Search:",
            lengthMenu: "_MENU_ entries per page",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            infoEmpty: "Showing 0 to 0 of 0 entries",
            infoFiltered: "(filtered from _MAX_ total entries)",
            paginate: {
                first: "«",
                last: "»",
                next: "›",
                previous: "‹"
            }
        },
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        ordering: true,
        order: [[2, 'desc']],
        columnDefs: [
            { orderable: false, targets: [1] },
            { className: 'text-center', targets: [5] }
        ]
    });
});

// Bar Chart Configuration
const ctx = document.getElementById('stockChart').getContext('2d');

const chartLabels = <?= json_encode($chart_labels) ?>;
const chartData = <?= json_encode($chart_data) ?>;

const stockChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: chartLabels,
        datasets: [{
            label: 'Stock Level',
            data: chartData,
            backgroundColor: '#dbeafe',
            borderColor: '#3b82f6',
            borderWidth: 1,
            borderRadius: 6,
            hoverBackgroundColor: '#bfdbfe',
            hoverBorderColor: '#2563eb'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                cornerRadius: 6,
                titleFont: { size: 13, weight: '600' },
                bodyFont: { size: 12 },
                callbacks: {
                    label: function(context) {
                        return 'Stock: ' + context.parsed.y + ' units';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: '#f3f4f6',
                    drawBorder: false
                },
                ticks: {
                    font: { size: 11 },
                    color: '#9ca3af',
                    padding: 8
                }
            },
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    font: { size: 11 },
                    color: '#9ca3af',
                    padding: 8
                }
            }
        },
        animation: {
            duration: 1000,
            easing: 'easeInOutQuart'
        }
    }
});
</script>