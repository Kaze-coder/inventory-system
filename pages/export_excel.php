<?php
include '../config.php';

// Set header untuk Excel
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="Laporan_Transaksi_' . date('d-m-Y') . '.xls"');
header('Pragma: no-cache');
header('Expires: 0');

// Query data
$query = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY tanggal DESC");
$total_transaksi = mysqli_num_rows($query);
$grand_total = 0;

// Hitung grand total
mysqli_data_seek($query, 0);
while($row = mysqli_fetch_assoc($query)) {
    $grand_total += $row['total_harga'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4F46E5;
            color: white;
            font-weight: bold;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .summary {
            margin-top: 20px;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN TRANSAKSI</h2>
        <p>Sistem Inventory</p>
        <p>Tanggal Cetak: <?= date('d F Y') ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>ID Transaksi</th>
                <th class="text-center">Tanggal</th>
                <th>Customer</th>
                <th>Barang</th>
                <th class="text-center">Jumlah</th>
                <th class="text-right">Harga Satuan</th>
                <th class="text-right">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php
            mysqli_data_seek($query, 0);
            $no = 1;
            while($row = mysqli_fetch_assoc($query)) {
            ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= $row['id_transaksi'] ?></td>
                <td class="text-center"><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                <td><?= $row['nama_customer'] ?></td>
                <td><?= $row['nama_barang'] ?></td>
                <td class="text-center"><?= $row['jumlah_beli'] ?></td>
                <td class="text-right">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                <td class="text-right">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="summary">
        <table style="width: 50%; margin-left: auto; margin-top: 20px;">
            <tr>
                <td><strong>Total Transaksi</strong></td>
                <td class="text-right"><strong><?= $total_transaksi ?> transaksi</strong></td>
            </tr>
            <tr>
                <td><strong>Total Pendapatan</strong></td>
                <td class="text-right"><strong>Rp <?= number_format($grand_total, 0, ',', '.') ?></strong></td>
            </tr>
        </table>
    </div>
</body>
</html>