-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 09, 2025 at 11:07 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_inventory`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `kd_barang` varchar(10) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `jenis_barang` varchar(50) DEFAULT NULL,
  `stok` int(11) DEFAULT 0,
  `foto` varchar(255) DEFAULT 'no-image.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`kd_barang`, `nama_barang`, `jenis_barang`, `stok`, `foto`) VALUES
('BRG001', 'Laptop ASUS', 'Elektronik', 50, '1761966862_69057b0e70d24.png'),
('BRG002', 'Mouse Logitech', 'Aksesoris', 100, '1761789783_6902c7571eb4d.jpg'),
('BRG003', 'Voucher', 'Benda', 2, '1761789384_6902c5c8dbb77.jpeg'),
('BRG004', 'Foto Profile', 'Gambar', 10, '1761790909_6902cbbd1a665.jpeg'),
('BRG005', 'Logo Inv', 'Foto', 90, '1762131929_6907ffd9e5915.png'),
('BRG006', 'PNG', 'Gambar', 1000, '1762580332_690ed76c078e3.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `barang_keluar`
--

CREATE TABLE `barang_keluar` (
  `id_brg_keluar` varchar(10) NOT NULL,
  `tanggal` date NOT NULL,
  `kd_barang` varchar(10) DEFAULT NULL,
  `nama_barang` varchar(100) DEFAULT NULL,
  `id_supplier` varchar(10) DEFAULT NULL,
  `nama_supplier` varchar(100) DEFAULT NULL,
  `jumlah_brg_keluar` int(11) NOT NULL,
  `stok_akhir` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang_keluar`
--

INSERT INTO `barang_keluar` (`id_brg_keluar`, `tanggal`, `kd_barang`, `nama_barang`, `id_supplier`, `nama_supplier`, `jumlah_brg_keluar`, `stok_akhir`) VALUES
('BK001', '2025-10-29', 'BRG001', 'Laptop ASUS', 'SUP001', 'PT Maju Jaya', 5, 45),
('BK002', '2025-10-01', 'BRG003', 'Voucher', 'SUP003', 'Bintang', 1, 2);

-- --------------------------------------------------------

--
-- Table structure for table `barang_masuk`
--

CREATE TABLE `barang_masuk` (
  `id_brg_msk` varchar(10) NOT NULL,
  `tanggal` date NOT NULL,
  `kd_barang` varchar(10) DEFAULT NULL,
  `nama_barang` varchar(100) DEFAULT NULL,
  `id_supplier` varchar(10) DEFAULT NULL,
  `nama_supplier` varchar(100) DEFAULT NULL,
  `jumlah_barang` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang_masuk`
--

INSERT INTO `barang_masuk` (`id_brg_msk`, `tanggal`, `kd_barang`, `nama_barang`, `id_supplier`, `nama_supplier`, `jumlah_barang`) VALUES
('BM001', '2025-10-29', 'BRG001', 'Laptop ASUS', 'SUP001', 'PT Maju Jaya', 20),
('BM002', '2025-10-01', 'BRG003', 'Voucher', 'SUP003', 'Bintang', 1);

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id_customer` varchar(10) NOT NULL,
  `nama_customer` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_telp` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id_customer`, `nama_customer`, `alamat`, `no_telp`) VALUES
('CST001', 'Budi Santoso', 'Bogor', '083456789012'),
('CST002', 'Siti Aminah', 'Jakarta', '084567890123'),
('CST003', 'Wandi', 'KelapaNunggal', '082153648836'),
('CST004', 'Fabiansyah', 'Kp.Wanaherang', '082116069270');

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `kd_supplier` varchar(10) NOT NULL,
  `nm_supplier` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_telp` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`kd_supplier`, `nm_supplier`, `alamat`, `no_telp`) VALUES
('SUP001', 'PT Maju Jaya', 'Jakarta Selatan', '081234567890'),
('SUP002', 'CV Berkah', 'Bogor', '082345678901'),
('SUP003', 'Bintang', 'BM3', '0837645392783');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` varchar(10) NOT NULL,
  `tanggal` date NOT NULL,
  `nama_barang` varchar(100) DEFAULT NULL,
  `jumlah_beli` int(11) NOT NULL,
  `harga` decimal(15,2) NOT NULL,
  `total_harga` decimal(15,2) NOT NULL,
  `id_customer` varchar(10) DEFAULT NULL,
  `nama_customer` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `tanggal`, `nama_barang`, `jumlah_beli`, `harga`, `total_harga`, `id_customer`, `nama_customer`) VALUES
('TRX001', '2025-10-29', 'Laptop ASUS', 2, 7000000.00, 14000000.00, 'CST001', 'Budi Santoso'),
('TRX002', '2025-10-01', 'Voucher', 2, 28000.00, 56000.00, 'CST003', 'Wandi');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT 'default-avatar.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `email`, `password`, `foto`, `created_at`) VALUES
(1, 'Administrator', 'admin', 'admin@inventory.com', '$2y$10$Hff3q7vAhWrsSFYB6C3N9ujDzKq/7PTXH8zdM5kVlq6zGWX6Y62S2', '1761790281_6902c949cc6cc.png', '2025-10-29 04:46:44'),
(2, 'Kazetry', 'kaze', 'kaze@gmail.com', '$2y$10$SBiwUzlaDylOiiZAmSsUV.t.leQ78kx2ngSBymzgUUJlOENd81VIW', '1761795172_6902dc64499d1.jpg', '2025-10-30 03:32:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`kd_barang`);

--
-- Indexes for table `barang_keluar`
--
ALTER TABLE `barang_keluar`
  ADD PRIMARY KEY (`id_brg_keluar`),
  ADD KEY `kd_barang` (`kd_barang`),
  ADD KEY `id_supplier` (`id_supplier`);

--
-- Indexes for table `barang_masuk`
--
ALTER TABLE `barang_masuk`
  ADD PRIMARY KEY (`id_brg_msk`),
  ADD KEY `kd_barang` (`kd_barang`),
  ADD KEY `id_supplier` (`id_supplier`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id_customer`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`kd_supplier`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `id_customer` (`id_customer`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang_keluar`
--
ALTER TABLE `barang_keluar`
  ADD CONSTRAINT `barang_keluar_ibfk_1` FOREIGN KEY (`kd_barang`) REFERENCES `barang` (`kd_barang`) ON DELETE SET NULL,
  ADD CONSTRAINT `barang_keluar_ibfk_2` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`kd_supplier`) ON DELETE SET NULL;

--
-- Constraints for table `barang_masuk`
--
ALTER TABLE `barang_masuk`
  ADD CONSTRAINT `barang_masuk_ibfk_1` FOREIGN KEY (`kd_barang`) REFERENCES `barang` (`kd_barang`) ON DELETE SET NULL,
  ADD CONSTRAINT `barang_masuk_ibfk_2` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`kd_supplier`) ON DELETE SET NULL;

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`id_customer`) REFERENCES `customer` (`id_customer`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
