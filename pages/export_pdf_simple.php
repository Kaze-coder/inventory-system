<?php
include '../config.php';

// Query data
$query = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY tanggal DESC");
$grand_total = 0;
mysqli_data_seek($query, 0);
while($row = mysqli_fetch_assoc($query)) {
    $grand_total += $row['total_harga'];
}

// Set header untuk PDF (HTML to PDF dengan print)
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi PDF</title>
    <style>
        @page {
            margin: 20mm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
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
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #4F46E5;
            color: white;
            font-weight: bold;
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
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <button onclick="window.print()" class="no-print" style="padding: 10px 20px; background: #4F46E5; color: white; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 20px;">Print / Save as PDF</button>
    <button onclick="window.close()" class="no-print" style="padding: 10px 20px; background: #666; color: white; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 20px;">Tutup</button>
    
    <div class="header">
        <h1>LAPORAN TRANSAKSI</h1>
        <p>Sistem Inventory</p>
        <p>Tanggal Cetak: <?= date('d F Y, H:i') ?> WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th style="width: 12%;">ID Transaksi</th>
                <th class="text-center" style="width: 12%;">Tanggal</th>
                <th style="width: 18%;">Customer</th>
                <th style="width: 18%;">Barang</th>
                <th class="text-center" style="width: 8%;">Qty</th>
                <th class="text-right" style="width: 13%;">Harga</th>
                <th class="text-right" style="width: 14%;">Total</th>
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
        <h3>Ringkasan Laporan</h3>
        <table style="width: 50%; border: none;">
            <tr>
                <td style="border: none;"><strong>Total Transaksi:</strong></td>
                <td style="border: none;" class="text-right"><strong><?= mysqli_num_rows($query) ?> transaksi</strong></td>
            </tr>
            <tr>
                <td style="border: none;"><strong>Total Pendapatan:</strong></td>
                <td style="border: none;" class="text-right"><strong>Rp <?= number_format($grand_total, 0, ',', '.') ?></strong></td>
            </tr>
        </table>
    </div>

    <script>
        // Auto print ketika halaman dibuka
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>