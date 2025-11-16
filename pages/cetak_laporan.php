<?php
include '../config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #4F46E5;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .summary {
            margin-top: 30px;
            padding: 20px;
            background: #f0f0f0;
            border-radius: 8px;
        }
        .summary h3 {
            margin-top: 0;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <button onclick="window.print()" class="no-print" style="padding: 10px 20px; background: #4F46E5; color: white; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 20px;">Cetak Laporan</button>
    
    <div class="header">
        <h1>LAPORAN TRANSAKSI</h1>
        <p>Sistem Inventory</p>
        <p>Tanggal Cetak: <?= date('d F Y') ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Transaksi</th>
                <th>Tanggal</th>
                <th>Customer</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY tanggal DESC");
            $no = 1;
            $grand_total = 0;
            while($row = mysqli_fetch_assoc($query)) {
                $grand_total += $row['total_harga'];
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['id_transaksi'] ?></td>
                <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                <td><?= $row['nama_customer'] ?></td>
                <td><?= $row['nama_barang'] ?></td>
                <td><?= $row['jumlah_beli'] ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="summary">
        <h3>Ringkasan Laporan</h3>
        <p><strong>Total Transaksi:</strong> <?= mysqli_num_rows($query) ?> transaksi</p>
        <p><strong>Total Pendapatan:</strong> Rp <?= number_format($grand_total, 0, ',', '.') ?></p>
    </div>
</body>
</html>