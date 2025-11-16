<?php
$query = mysqli_query($conn, "SELECT * FROM customer ORDER BY id_customer DESC");

// Function untuk generate ID customer otomatis
function generateIdCustomer($conn) {
    $query = mysqli_query($conn, "SELECT id_customer FROM customer ORDER BY id_customer DESC LIMIT 1");
    $last_data = mysqli_fetch_assoc($query);
    
    if($last_data) {
        $last_code = $last_data['id_customer'];
        $number = intval(substr($last_code, 3)); // Ambil angka dari CST001
        $new_number = $number + 1;
    } else {
        $new_number = 1;
    }
    
    return 'CST' . str_pad($new_number, 3, '0', STR_PAD_LEFT);
}

$next_id = generateIdCustomer($conn);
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
    
    #tableCustomer thead th {
        background-color: #f9fafb !important;
        color: #6b7280 !important;
        font-weight: 500 !important;
        font-size: 0.75rem !important;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #e5e7eb !important;
        padding: 1rem 1.5rem !important;
    }
    
    #tableCustomer tbody td {
        padding: 1rem 1.5rem !important;
        vertical-align: middle !important;
        color: #374151 !important;
        font-size: 0.875rem;
        border-bottom: 1px solid #f3f4f6 !important;
    }
    
    #tableCustomer tbody tr {
        background-color: white !important;
        transition: background-color 0.15s ease;
    }
    
    #tableCustomer tbody tr:hover {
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
        box-shadow: 0 8px 16px -4px rgba(79, 70, 229, 0.3);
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
            <h5 class="fw-semibold text-dark mb-1" style="font-size: 1.125rem;">Data Customer</h5>
            <p class="text-muted small mb-0">Manage customer information</p>
        </div>
        <button onclick="openModal()" class="btn btn-primary btn-add shadow-sm d-flex align-items-center gap-2" style="padding: 0.625rem 1.25rem;">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span style="font-size: 0.875rem; font-weight: 500;">Tambah Customer</span>
        </button>
    </div>

    <div class="card border-0 shadow-sm animate-card" style="border: 1px solid #e5e7eb; animation-delay: 0.1s;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0" id="tableCustomer" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Customer</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>No Telp</th>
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
                                <span class="fw-semibold text-primary"><?= $row['id_customer'] ?></span>
                            </td>
                            <td class="fw-medium text-dark"><?= $row['nama_customer'] ?></td>
                            <td class="text-muted"><?= $row['alamat'] ?></td>
                            <td>
                                <span class="badge bg-light text-dark border" style="font-weight: 500; font-size: 0.75rem;">
                                    <?= $row['no_telp'] ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <button onclick="editData('<?= $row['id_customer'] ?>', '<?= addslashes($row['nama_customer']) ?>', '<?= addslashes($row['alamat']) ?>', '<?= $row['no_telp'] ?>')" class="btn btn-sm btn-outline-primary btn-action me-1" style="padding: 0.375rem 0.5rem;">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button onclick="confirmDelete('process/customer_process.php?action=delete&id_customer=<?= $row['id_customer'] ?>')" class="btn btn-sm btn-outline-danger btn-action" style="padding: 0.375rem 0.5rem;">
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
                <h5 class="modal-title fw-semibold" id="modalTitle" style="color: #111827; font-size: 1rem;">Tambah Customer</h5>
                <button type="button" class="btn-close" onclick="closeModal()"></button>
            </div>
            <form action="process/customer_process.php" method="POST">
                <div class="modal-body" style="padding: 1.5rem;">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="old_id_customer" id="oldIdCustomer">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">
                            ID Customer
                        </label>
                        <div class="position-relative">
                            <input type="text" name="id_customer" id="idCustomer" required readonly class="form-control" placeholder="Auto Generate" style="font-size: 0.875rem; background-color: #f3f4f6; cursor: not-allowed; padding-right: 80px;" value="<?= $next_id ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">Nama Customer</label>
                        <input type="text" name="nama_customer" id="namaCustomer" required class="form-control" placeholder="Masukkan nama customer" style="font-size: 0.875rem;">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">Alamat</label>
                        <textarea name="alamat" id="alamat" required class="form-control" rows="3" placeholder="Masukkan alamat lengkap" style="font-size: 0.875rem;"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">No Telp</label>
                        <input type="text" name="no_telp" id="noTelp" required class="form-control" placeholder="Contoh: 08123456789" style="font-size: 0.875rem;">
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

<!-- Hidden input for next ID -->
<input type="hidden" id="nextIdCustomer" value="<?= $next_id ?>">

<!-- DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
// DataTables Initialization
$(document).ready(function() {
    $('#tableCustomer').DataTable({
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
        order: [[1, 'desc']],
        columnDefs: [
            { orderable: false, targets: [5] }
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
    
    document.getElementById('modalTitle').textContent = 'Tambah Customer';
    document.getElementById('formAction').value = 'add';
    
    // Auto-generate ID customer
    const nextId = document.getElementById('nextIdCustomer').value;
    document.getElementById('idCustomer').value = nextId;
    document.getElementById('idCustomer').readOnly = true;
    
    document.getElementById('namaCustomer').value = '';
    document.getElementById('alamat').value = '';
    document.getElementById('noTelp').value = '';
}

function editData(id, nama, alamat, telp) {
    document.getElementById('modal').style.display = 'block';
    document.getElementById('modal').classList.add('show');
    document.body.classList.add('modal-open');
    
    if (!document.querySelector('.modal-backdrop')) {
        const backdrop = document.createElement('div');
        backdrop.className = 'modal-backdrop fade show';
        document.body.appendChild(backdrop);
    }
    
    document.getElementById('modalTitle').textContent = 'Edit Customer';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('oldIdCustomer').value = id;
    document.getElementById('idCustomer').value = id;
    document.getElementById('namaCustomer').value = nama;
    document.getElementById('alamat').value = alamat;
    document.getElementById('noTelp').value = telp;
    document.getElementById('idCustomer').readOnly = true;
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
</script>