<?php
$query = mysqli_query($conn, "SELECT * FROM barang ORDER BY kd_barang DESC");

// Function untuk generate kode barang otomatis
function generateKodeBarang($conn) {
    $query = mysqli_query($conn, "SELECT kd_barang FROM barang ORDER BY kd_barang DESC LIMIT 1");
    $last_data = mysqli_fetch_assoc($query);
    
    if($last_data) {
        $last_code = $last_data['kd_barang'];
        $number = intval(substr($last_code, 3)); // Ambil angka dari BRG001
        $new_number = $number + 1;
    } else {
        $new_number = 1;
    }
    
    return 'BRG' . str_pad($new_number, 3, '0', STR_PAD_LEFT);
}

$next_kode = generateKodeBarang($conn);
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
    
    #tableBarang thead th {
        background-color: #f9fafb !important;
        color: #6b7280 !important;
        font-weight: 500 !important;
        font-size: 0.75rem !important;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #e5e7eb !important;
        padding: 1rem 1.5rem !important;
    }
    
    #tableBarang tbody td {
        padding: 1rem 1.5rem !important;
        vertical-align: middle !important;
        color: #374151 !important;
        font-size: 0.875rem;
        border-bottom: 1px solid #f3f4f6 !important;
    }
    
    #tableBarang tbody tr {
        background-color: white !important;
        transition: background-color 0.15s ease;
    }
    
    #tableBarang tbody tr:hover {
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
    
    /* Image Hover */
    .img-product {
        transition: transform 0.3s ease;
        cursor: pointer;
    }
    
    .img-product:hover {
        transform: scale(1.15);
    }
    
    /* Modal Animation */
    .modal.show {
        animation: fadeInUp 0.3s ease-out;
    }
    
    
</style>

<div class="animate-fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-4 animate-card">
        <div>
            <h5 class="fw-semibold text-dark mb-1" style="font-size: 1.125rem;">Data Barang</h5>
            <p class="text-muted small mb-0">Manage inventory items</p>
        </div>
        <button onclick="openModal()" class="btn btn-primary btn-add shadow-sm d-flex align-items-center gap-2" style="padding: 0.625rem 1.25rem;">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span style="font-size: 0.875rem; font-weight: 500;">Tambah Barang</span>
        </button>
    </div>

    <div class="card border-0 shadow-sm animate-card" style="border: 1px solid #e5e7eb; animation-delay: 0.1s;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0" id="tableBarang" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Jenis</th>
                            <th class="text-center">Stok</th>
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
                                <img src="uploads/barang/<?= $row['foto'] ?>" alt="<?= $row['nama_barang'] ?>" 
                                     class="rounded border img-product" 
                                     style="width: 40px; height: 40px; object-fit: cover;"
                                     onclick="showImageModal('uploads/barang/<?= $row['foto'] ?>', '<?= $row['nama_barang'] ?>')"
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
                            <td class="text-center">
                                <button onclick="editData('<?= $row['kd_barang'] ?>', '<?= addslashes($row['nama_barang']) ?>', '<?= addslashes($row['jenis_barang']) ?>', '<?= $row['stok'] ?>', '<?= $row['foto'] ?>')" class="btn btn-sm btn-outline-primary btn-action me-1" style="padding: 0.375rem 0.5rem;">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button onclick="confirmDelete('process/barang_process.php?action=delete&kd_barang=<?= $row['kd_barang'] ?>')" class="btn btn-sm btn-outline-danger btn-action" style="padding: 0.375rem 0.5rem;">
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

<!-- Modal Form -->
<div class="modal fade" id="modal" tabindex="-1" style="display: none;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border: 1px solid #e5e7eb;">
            <div class="modal-header border-bottom" style="background-color: #f9fafb;">
                <h5 class="modal-title fw-semibold" id="modalTitle" style="color: #111827; font-size: 1rem;">Tambah Barang</h5>
                <button type="button" class="btn-close" onclick="closeModal()"></button>
            </div>
            <form action="process/barang_process.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body" style="padding: 1.5rem;">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="old_kd_barang" id="oldKdBarang">
                    <input type="hidden" name="old_foto" id="oldFoto">
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">Foto Barang</label>
                        <div class="d-flex align-items-center gap-3">
                            <img id="previewImage" src="https://via.placeholder.com/80x80?text=No+Image" alt="Preview" class="rounded border" style="width: 80px; height: 80px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <input type="file" name="foto" id="fotoInput" accept="image/*" onchange="previewFoto(event)" class="form-control" style="font-size: 0.875rem;">
                                <small class="text-muted" style="font-size: 0.75rem;">JPG, PNG, JPEG (Max 2MB)</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">
                            Kode Barang
                        </label>
                        <div class="position-relative">
                            <input type="text" name="kd_barang" id="kdBarang" required readonly class="form-control" placeholder="Auto Generate" style="font-size: 0.875rem; background-color: #f3f4f6; cursor: not-allowed; padding-right: 80px;" value="<?= $next_kode ?>">     
                        </div>
                        
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">Nama Barang</label>
                        <input type="text" name="nama_barang" id="namaBarang" required class="form-control" placeholder="Masukkan nama barang" style="font-size: 0.875rem;">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">Jenis Barang</label>
                        <input type="text" name="jenis_barang" id="jenisBarang" required class="form-control" placeholder="Contoh: Elektronik" style="font-size: 0.875rem;">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.875rem; color: #374151;">Stok</label>
                        <input type="number" name="stok" id="stok" required class="form-control" placeholder="0" min="0" style="font-size: 0.875rem;">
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

<!-- Modal Image Preview -->
<div class="modal fade" id="imageModal" tabindex="-1" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0 position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" style="z-index: 1; background-color: rgba(0,0,0,0.5); padding: 0.75rem; border-radius: 50%;" onclick="closeImageModal()"></button>
                <img id="modalImage" src="" alt="" class="w-100 rounded-3 shadow-lg">
                <p id="modalImageTitle" class="text-white text-center mt-3 fs-6 fw-semibold mb-0"></p>
            </div>
        </div>
    </div>
</div>

<!-- Hidden input for next code -->
<input type="hidden" id="nextKodeBarang" value="<?= $next_kode ?>">

<!-- DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
// DataTables Initialization
$(document).ready(function() {
    $('#tableBarang').DataTable({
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
            { orderable: false, targets: [1, 6] }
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
    
    document.getElementById('modalTitle').textContent = 'Tambah Barang';
    document.getElementById('formAction').value = 'add';
    
    // Auto-generate kode barang
    const nextKode = document.getElementById('nextKodeBarang').value;
    document.getElementById('kdBarang').value = nextKode;
    document.getElementById('kdBarang').readOnly = true;
    
    document.getElementById('namaBarang').value = '';
    document.getElementById('jenisBarang').value = '';
    document.getElementById('stok').value = '';
    document.getElementById('previewImage').src = 'https://via.placeholder.com/80x80?text=No+Image';
    document.getElementById('fotoInput').value = '';
    document.getElementById('oldFoto').value = '';
}

function editData(kd, nama, jenis, stok, foto) {
    document.getElementById('modal').style.display = 'block';
    document.getElementById('modal').classList.add('show');
    document.body.classList.add('modal-open');
    
    if (!document.querySelector('.modal-backdrop')) {
        const backdrop = document.createElement('div');
        backdrop.className = 'modal-backdrop fade show';
        document.body.appendChild(backdrop);
    }
    
    document.getElementById('modalTitle').textContent = 'Edit Barang';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('oldKdBarang').value = kd;
    document.getElementById('kdBarang').value = kd;
    document.getElementById('namaBarang').value = nama;
    document.getElementById('jenisBarang').value = jenis;
    document.getElementById('stok').value = stok;
    document.getElementById('kdBarang').readOnly = true;
    document.getElementById('oldFoto').value = foto;
    
    if(foto && foto != 'no-image.png') {
        document.getElementById('previewImage').src = 'uploads/barang/' + foto;
    } else {
        document.getElementById('previewImage').src = 'https://via.placeholder.com/80x80?text=No+Image';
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

function previewFoto(event) {
    const file = event.target.files[0];
    if (file) {
        if(file.size > 2097152) {
            alert('Ukuran file terlalu besar! Maksimal 2MB');
            event.target.value = '';
            return;
        }
        
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if(!validTypes.includes(file.type)) {
            alert('Format file tidak valid! Hanya JPG, JPEG, dan PNG yang diperbolehkan');
            event.target.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImage').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
}

function showImageModal(src, title) {
    document.getElementById('imageModal').style.display = 'block';
    document.getElementById('imageModal').classList.add('show');
    document.body.classList.add('modal-open');
    
    if (!document.querySelectorAll('.modal-backdrop')[1]) {
        const backdrop = document.createElement('div');
        backdrop.className = 'modal-backdrop fade show';
        document.body.appendChild(backdrop);
    }
    
    document.getElementById('modalImage').src = src;
    document.getElementById('modalImageTitle').textContent = title;
}

function closeImageModal() {
    document.getElementById('imageModal').style.display = 'none';
    document.getElementById('imageModal').classList.remove('show');
    document.body.classList.remove('modal-open');
    
    const backdrops = document.querySelectorAll('.modal-backdrop');
    backdrops.forEach(backdrop => backdrop.remove());
}
</script>