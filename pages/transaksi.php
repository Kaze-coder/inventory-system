<?php
$query = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY id_transaksi DESC");
$customer_list = mysqli_query($conn, "SELECT * FROM customer");
$barang_list = mysqli_query($conn, "SELECT * FROM barang");
?>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

<style>
    
    @keyframes countUp {
        from {
            opacity: 0;
            transform: scale(0.8);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    .animate-card {
        animation: fadeInUp 0.6s ease-out forwards;
    }
    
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
    
    /* DataTables Styling */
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
    
    #tableTransaksi thead th {
        background-color: #f9fafb !important;
        color: #6b7280 !important;
        font-weight: 500 !important;
        font-size: 0.75rem !important;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #e5e7eb !important;
        padding: 1rem 1.5rem !important;
    }
    
    #tableTransaksi tbody td {
        padding: 1rem 1.5rem !important;
        vertical-align: middle !important;
        color: #374151 !important;
        font-size: 0.875rem;
        border-bottom: 1px solid #f3f4f6 !important;
    }
    
    #tableTransaksi tbody tr {
        background-color: white !important;
        transition: background-color 0.15s ease;
    }
    
    #tableTransaksi tbody tr:hover {
        background-color: #f9fafb !important;
    }
    
    .page-item.active .page-link {
        background-color: #4f46e5 !important;
        border-color: #4f46e5 !important;
        color: white !important;
    }
    
    .page-link {
        color: #6b7280 !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 0.375rem !important;
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
        margin: 0 0.125rem;
    }
    
    .page-link:hover {
        background-color: #f9fafb !important;
        color: #374151 !important;
    }
    
    .dataTables_info {
        color: #6b7280 !important;
        font-size: 0.875rem;
    }
    
    /* Button Hover Effects */
    .btn-add {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .btn-add:hover {
        transform: translateY(-2px);
    }
    
    .btn-action {
        transition: all 0.2s ease;
    }
    
    .btn-action:hover {
        transform: scale(1.1);
    }
    
    /* Modal Animation */
    .modal.show {
        animation: fadeInUp 0.3s ease-out;
    }
</style>

<div class="animate-fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-4 animate-card">
        <div>
            <h5 class="fw-semibold text-dark mb-1" style="font-size: 1.125rem;">Transaksi & Laporan</h5>
            <p class="text-muted small mb-0">Transaction management and reports</p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.open('pages/export_pdf_simple.php', '_blank')" class="btn btn-danger btn-add shadow-sm d-flex align-items-center gap-2" style="padding: 0.625rem 1rem;">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                <span style="font-size: 0.875rem; font-weight: 500;">Print / PDF</span>
            </button>
            <button onclick="window.location.href='pages/export_excel.php'" class="btn btn-success btn-add shadow-sm d-flex align-items-center gap-2" style="padding: 0.625rem 1rem;">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span style="font-size: 0.875rem; font-weight: 500;">Excel</span>
            </button>
            <button onclick="openModal()" class="btn btn-primary btn-add shadow-sm d-flex align-items-center gap-2" style="padding: 0.625rem 1.25rem;">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span style="font-size: 0.875rem; font-weight: 500;">Tambah Transaksi</span>
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <?php
        $total_transaksi = mysqli_num_rows($query);
        $total_pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_harga) as total FROM transaksi"))['total'] ?? 0;
        $total_barang_terjual = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah_beli) as total FROM transaksi"))['total'] ?? 0;
        ?>
        <div class="col-12 col-md-4 animate-card" style="animation-delay: 0.1s;">
            <div class="card border-0 shadow-sm stats-card h-100" style="border: 1px solid #e5e7eb;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 500;">Total Transaksi</p>
                            <h3 class="stats-value fw-bold mb-0" style="font-size: 2rem; color: #111827;"><?= $total_transaksi ?></h3>
                        </div>
                        <div class="rounded-3 p-3" style="background-color: #dbeafe;">
                            <svg width="28" height="28" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-12 col-md-4 animate-card" style="animation-delay: 0.2s;">
            <div class="card border-0 shadow-sm stats-card h-100" style="border: 1px solid #e5e7eb;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 500;">Pendapatan</p>
                            <h3 class="stats-value fw-bold mb-0" style="font-size: 1.25rem; color: #111827;">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h3>
                        </div>
                        <div class="rounded-3 p-3" style="background-color: #dcfce7;">
                            <svg width="28" height="28" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-12 col-md-4 animate-card" style="animation-delay: 0.3s;">
            <div class="card border-0 shadow-sm stats-card h-100" style="border: 1px solid #e5e7eb;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 500;">Items Sold</p>
                            <h3 class="stats-value fw-bold mb-0" style="font-size: 2rem; color: #111827;"><?= $total_barang_terjual ?></h3>
                        </div>
                        <div class="rounded-3 p-3" style="background-color: #f3e8ff;">
                            <svg width="28" height="28" fill="none" stroke="#9333ea" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card border-0 shadow-sm animate-card" style="border: 1px solid #e5e7eb; animation-delay: 0.4s;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0" id="tableTransaksi" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Customer</th>
                            <th>Barang</th>
                            <th class="text-center">Qty</th>
                            <th>Harga</th>
                            <th>Total</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        mysqli_data_seek($query, 0);
                        while($row = mysqli_fetch_assoc($query)) { 
                        ?>
                        <tr>
                            <td class="fw-medium text-muted"><?= $no++ ?></td>
                            <td>
                                <span class="fw-semibold text-primary"><?= $row['id_transaksi'] ?></span>
                            </td>
                            <td class="text-muted"><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                            <td class="fw-medium text-dark"><?= $row['nama_customer'] ?></td>
                            <td class="text-muted"><?= $row['nama_barang'] ?></td>
                            <td class="text-center">
                                <span class="badge bg-primary rounded-pill" style="font-weight: 600; padding: 0.375rem 0.75rem;">
                                    <?= $row['jumlah_beli'] ?>
                                </span>
                            </td>
                            <td class="text-muted">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td>
                                <span class="fw-semibold text-success">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></span>
                            </td>
                            <td class="text-center">
                                <button onclick="confirmDelete('process/transaksi_process.php?action=delete&id_transaksi=<?= $row['id_transaksi'] ?>')" class="btn btn-sm btn-outline-danger btn-action" style="padding: 0.375rem 0.5rem;">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modal" tabindex="-1" style="display: none;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border: 1px solid #e5e7eb;">
            <div class="modal-header border-bottom" style="background-color: #f9fafb;">
                <h5 class="modal-title fw-semibold" style="color: #111827; font-size: 1rem;">Tambah Transaksi</h5>
                <button type="button" class="btn-close" onclick="closeModal()"></button>
            </div>
            <form action="process/transaksi_process.php" method="POST">
                <div class="modal-body" style="padding: 1.5rem;">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">Tanggal</label>
                        <input type="date" name="tanggal" required class="form-control" style="font-size: 0.875rem;" value="<?= date('Y-m-d') ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">Customer</label>
                        <select name="id_customer" id="idCustomer" required onchange="updateNamaCustomer()" class="form-select" style="font-size: 0.875rem;">
                            <option value="">-- Pilih Customer --</option>
                            <?php 
                            mysqli_data_seek($customer_list, 0);
                            while($cst = mysqli_fetch_assoc($customer_list)) { 
                            ?>
                            <option value="<?= $cst['id_customer'] ?>" data-nama="<?= $cst['nama_customer'] ?>"><?= $cst['id_customer'] ?> - <?= $cst['nama_customer'] ?></option>
                            <?php } ?>
                        </select>
                        <input type="hidden" name="nama_customer" id="namaCustomer">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">Nama Barang</label>
                        <select name="nama_barang" id="namaBarang" required class="form-select" style="font-size: 0.875rem;">
                            <option value="">-- Pilih Barang --</option>
                            <?php 
                            mysqli_data_seek($barang_list, 0);
                            while($brg = mysqli_fetch_assoc($barang_list)) { 
                            ?>
                            <option value="<?= $brg['nama_barang'] ?>"><?= $brg['nama_barang'] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">Jumlah Beli</label>
                        <input type="number" name="jumlah_beli" id="jumlahBeli" required onchange="hitungTotal()" class="form-control" min="1" placeholder="0" style="font-size: 0.875rem;">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">Harga Satuan</label>
                        <input type="number" name="harga" id="harga" required onchange="hitungTotal()" class="form-control" min="0" placeholder="0" style="font-size: 0.875rem;">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">Total Harga</label>
                        <input type="text" id="totalHarga" readonly class="form-control fw-bold" style="background-color: #f0fdf4; color: #15803d; font-size: 1rem;">
                    </div>
                </div>
                <div class="modal-footer border-top" style="padding: 1rem 1.5rem; background-color: #f9fafb;">
                    <button type="button" class="btn btn-light" onclick="closeModal()" style="font-size: 0.875rem; padding: 0.5rem 1rem;">Batal</button>
                    <button type="submit" class="btn btn-primary" style="font-size: 0.875rem; padding: 0.5rem 1rem;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
// DataTables Initialization
$(document).ready(function() {
    $('#tableTransaksi').DataTable({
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
        order: [[2, 'desc']], // Sort by tanggal
        columnDefs: [
            { orderable: false, targets: [8] }
        ]
    });
});

function openModal() {
    document.getElementById('modal').style.display = 'block';
    document.getElementById('modal').classList.add('show');
    document.body.classList.add('modal-open');
    
    if (!document.querySelector('.modal-backdrop')) {
        const backdrop = document.createElement('div');
        backdrop.className = 'modal-backdrop fade show';
        document.body.appendChild(backdrop);
    }
}

function closeModal() {
    document.getElementById('modal').style.display = 'none';
    document.getElementById('modal').classList.remove('show');
    document.body.classList.remove('modal-open');
    
    const backdrop = document.querySelector('.modal-backdrop');
    if (backdrop) {
        backdrop.remove();
    }
}

function updateNamaCustomer() {
    var select = document.getElementById('idCustomer');
    var selectedOption = select.options[select.selectedIndex];
    document.getElementById('namaCustomer').value = selectedOption.getAttribute('data-nama') || '';
}

function hitungTotal() {
    var jumlah = document.getElementById('jumlahBeli').value || 0;
    var harga = document.getElementById('harga').value || 0;
    var total = jumlah * harga;
    document.getElementById('totalHarga').value = 'Rp ' + total.toLocaleString('id-ID');
}
</script>