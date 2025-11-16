<?php
$query = mysqli_query($conn, "SELECT * FROM barang_keluar ORDER BY id_brg_keluar DESC");
$barang_list = mysqli_query($conn, "SELECT * FROM barang");
$supplier_list = mysqli_query($conn, "SELECT * FROM supplier");
?>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

<style>
    
    .animate-card {
        animation: fadeInUp 0.6s ease-out forwards;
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
    
    #tableBarangKeluar thead th {
        background-color: #f9fafb !important;
        color: #6b7280 !important;
        font-weight: 500 !important;
        font-size: 0.75rem !important;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #e5e7eb !important;
        padding: 1rem 1.5rem !important;
    }
    
    #tableBarangKeluar tbody td {
        padding: 1rem 1.5rem !important;
        vertical-align: middle !important;
        color: #374151 !important;
        font-size: 0.875rem;
        border-bottom: 1px solid #f3f4f6 !important;
    }
    
    #tableBarangKeluar tbody tr {
        background-color: white !important;
        transition: background-color 0.15s ease;
    }
    
    #tableBarangKeluar tbody tr:hover {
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
        box-shadow: 0 8px 16px -4px rgba(239, 68, 68, 0.3);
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
            <h5 class="fw-semibold text-dark mb-1" style="font-size: 1.125rem;">Barang Keluar</h5>
            <p class="text-muted small mb-0">Outgoing inventory transactions</p>
        </div>
        <button onclick="openModal()" class="btn btn-danger btn-add shadow-sm d-flex align-items-center gap-2" style="padding: 0.625rem 1.25rem;">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span style="font-size: 0.875rem; font-weight: 500;">Tambah Barang Keluar</span>
        </button>
    </div>

    <div class="card border-0 shadow-sm animate-card" style="border: 1px solid #e5e7eb; animation-delay: 0.1s;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0" id="tableBarangKeluar" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Supplier</th>
                            <th class="text-center">Keluar</th>
                            <th class="text-center">Stok Akhir</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($row = mysqli_fetch_assoc($query)) { 
                        ?>
                        <tr>
                            <td class="fw-medium text-muted"><?= $no++ ?></td>
                            <td>
                                <span class="fw-semibold text-primary"><?= $row['id_brg_keluar'] ?></span>
                            </td>
                            <td class="text-muted"><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                            <td>
                                <span class="badge bg-light text-dark border" style="font-weight: 500; font-size: 0.75rem;">
                                    <?= $row['kd_barang'] ?>
                                </span>
                            </td>
                            <td class="fw-medium text-dark"><?= $row['nama_barang'] ?></td>
                            <td class="text-muted"><?= $row['nama_supplier'] ?></td>
                            <td class="text-center">
                                <span class="badge bg-danger rounded-pill" style="font-weight: 600; padding: 0.375rem 0.75rem;">
                                    -<?= $row['jumlah_brg_keluar'] ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary rounded-pill" style="font-weight: 600; padding: 0.375rem 0.75rem;">
                                    <?= $row['stok_akhir'] ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <button onclick="confirmDelete('process/barang_keluar_process.php?action=delete&id_brg_keluar=<?= $row['id_brg_keluar'] ?>')" class="btn btn-sm btn-outline-danger btn-action" style="padding: 0.375rem 0.5rem;">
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
                <h5 class="modal-title fw-semibold" style="color: #111827; font-size: 1rem;">Tambah Barang Keluar</h5>
                <button type="button" class="btn-close" onclick="closeModal()"></button>
            </div>
            <form action="process/barang_keluar_process.php" method="POST">
                <div class="modal-body" style="padding: 1.5rem;">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">Tanggal</label>
                        <input type="date" name="tanggal" required class="form-control" style="font-size: 0.875rem;" value="<?= date('Y-m-d') ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">Barang</label>
                        <select name="kd_barang" id="kdBarang" required onchange="updateNamaBarang()" class="form-select" style="font-size: 0.875rem;">
                            <option value="">-- Pilih Barang --</option>
                            <?php 
                            mysqli_data_seek($barang_list, 0);
                            while($brg = mysqli_fetch_assoc($barang_list)) { 
                            ?>
                            <option value="<?= $brg['kd_barang'] ?>" data-nama="<?= $brg['nama_barang'] ?>" data-stok="<?= $brg['stok'] ?>"><?= $brg['kd_barang'] ?> - <?= $brg['nama_barang'] ?> (Stok: <?= $brg['stok'] ?>)</option>
                            <?php } ?>
                        </select>
                        <input type="hidden" name="nama_barang" id="namaBarang">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">Supplier</label>
                        <select name="id_supplier" id="idSupplier" required onchange="updateNamaSupplier()" class="form-select" style="font-size: 0.875rem;">
                            <option value="">-- Pilih Supplier --</option>
                            <?php 
                            mysqli_data_seek($supplier_list, 0);
                            while($sup = mysqli_fetch_assoc($supplier_list)) { 
                            ?>
                            <option value="<?= $sup['kd_supplier'] ?>" data-nama="<?= $sup['nm_supplier'] ?>"><?= $sup['kd_supplier'] ?> - <?= $sup['nm_supplier'] ?></option>
                            <?php } ?>
                        </select>
                        <input type="hidden" name="nama_supplier" id="namaSupplier">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">Jumlah Barang Keluar</label>
                        <input type="number" name="jumlah_brg_keluar" id="jumlahKeluar" required class="form-control" min="1" placeholder="0" style="font-size: 0.875rem;">
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <small class="text-muted" style="font-size: 0.75rem;">Stok tersedia: <span id="stokInfo" class="fw-bold text-primary">0</span></small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top" style="padding: 1rem 1.5rem; background-color: #f9fafb;">
                    <button type="button" class="btn btn-light" onclick="closeModal()" style="font-size: 0.875rem; padding: 0.5rem 1rem;">Batal</button>
                    <button type="submit" class="btn btn-danger" style="font-size: 0.875rem; padding: 0.5rem 1rem;">Simpan</button>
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
    $('#tableBarangKeluar').DataTable({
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

function updateNamaBarang() {
    var select = document.getElementById('kdBarang');
    var selectedOption = select.options[select.selectedIndex];
    document.getElementById('namaBarang').value = selectedOption.getAttribute('data-nama') || '';
    var stok = selectedOption.getAttribute('data-stok') || '0';
    document.getElementById('stokInfo').textContent = stok;
    
    // Update max value untuk input jumlah
    var jumlahInput = document.getElementById('jumlahKeluar');
    jumlahInput.max = stok;
}

function updateNamaSupplier() {
    var select = document.getElementById('idSupplier');
    var selectedOption = select.options[select.selectedIndex];
    document.getElementById('namaSupplier').value = selectedOption.getAttribute('data-nama') || '';
}
</script>