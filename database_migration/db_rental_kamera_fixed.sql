-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 14, 2026 at 04:26 PM (FIXED VERSION)
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_rental_kamera_fixed`
--
CREATE DATABASE IF NOT EXISTS `db_rental_kamera_fixed` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_rental_kamera_fixed`;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`) VALUES
(1, 'DSLR'),
(2, 'Mirrorless'),
(3, 'Action Camera'),
(4, 'Lensa Wide'),
(5, 'Lensa Tele'),
(6, 'Lensa Fix');

-- --------------------------------------------------------

--
-- Table structure for table `kamera`
--

CREATE TABLE `kamera` (
  `id` int(11) NOT NULL,
  `kode_kamera` varchar(30) DEFAULT NULL,
  `nama_kamera` varchar(150) DEFAULT NULL,
  `merk` varchar(100) DEFAULT NULL,
  `kategori_id` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `harga_sewa` int(11) DEFAULT NULL,
  `kondisi` enum('baik','rusak','maintenance') DEFAULT 'baik',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kamera`
--

INSERT INTO `kamera` (`id`, `kode_kamera`, `nama_kamera`, `merk`, `kategori_id`, `stok`, `harga_sewa`, `kondisi`, `created_at`) VALUES
(1, 'CAM001', 'Canon EOS 90D', 'Canon', 1, 3, 150000, 'baik', '2026-01-25 13:40:27'),
(2, 'CAM002', 'Canon EOS 5D Mark IV', 'Canon', 1, 2, 300000, 'baik', '2026-01-25 13:40:27'),
(3, 'CAM003', 'Canon EOS R', 'Canon', 2, 3, 250000, 'baik', '2026-01-25 13:40:27'),
(4, 'CAM004', 'Nikon D7500', 'Nikon', 1, 3, 160000, 'baik', '2026-01-25 13:40:27'),
(5, 'CAM005', 'Nikon D850', 'Nikon', 1, 2, 320000, 'baik', '2026-01-25 13:40:27'),
(6, 'CAM006', 'Nikon Z6 II', 'Nikon', 2, 3, 270000, 'baik', '2026-01-25 13:40:27'),
(7, 'CAM007', 'Sony A6400', 'Sony', 2, 4, 180000, 'baik', '2026-01-25 13:40:27'),
(8, 'CAM008', 'Sony A7 III', 'Sony', 2, 3, 300000, 'baik', '2026-01-25 13:40:27'),
(9, 'CAM009', 'Sony A7S III', 'Sony', 2, 2, 400000, 'baik', '2026-01-25 13:40:27'),
(10, 'CAM010', 'Fujifilm X-T4', 'Fujifilm', 2, 3, 220000, 'baik', '2026-01-25 13:40:27'),
(11, 'CAM011', 'Fujifilm X-S10', 'Fujifilm', 2, 3, 200000, 'baik', '2026-01-25 13:40:27'),
(12, 'CAM012', 'Panasonic Lumix GH5', 'Panasonic', 2, 2, 230000, 'baik', '2026-01-25 13:40:27'),
(13, 'CAM013', 'GoPro Hero 10', 'GoPro', 3, 5, 120000, 'baik', '2026-01-25 13:40:27'),
(14, 'CAM014', 'GoPro Hero 11', 'GoPro', 3, 4, 140000, 'baik', '2026-01-25 13:40:27'),
(15, 'CAM015', 'DJI Osmo Action 4', 'DJI', 3, 4, 150000, 'baik', '2026-01-25 13:40:27'),
(16, 'KAM-999', 'Sony A6000', 'Sony', 2, 4, 130000, 'baik', '2026-01-26 02:51:49'),
(17, 'TEST-1769395993', 'Test Kamera', 'Test Merk', 1, 5, 100000, 'baik', '2026-01-26 02:53:13'),
(18, 'KAM-099', 'SONY A7III', 'SONY', 2, 3, 300000, 'baik', '2026-02-14 12:10:53');

-- --------------------------------------------------------

--
-- Table structure for table `lensa`
--

CREATE TABLE `lensa` (
  `id` int(11) NOT NULL,
  `kode_lensa` varchar(30) DEFAULT NULL,
  `nama_lensa` varchar(150) DEFAULT NULL,
  `merk` varchar(100) DEFAULT NULL,
  `kategori_id` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `harga_sewa` int(11) DEFAULT NULL,
  `kondisi` enum('baik','rusak','maintenance') DEFAULT 'baik',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lensa`
--

INSERT INTO `lensa` (`id`, `kode_lensa`, `nama_lensa`, `merk`, `kategori_id`, `stok`, `harga_sewa`, `kondisi`, `created_at`) VALUES
(1, 'LEN001', 'Canon EF 50mm f/1.8 STM', 'Canon', 6, 5, 50000, 'baik', '2026-01-25 13:40:27'),
(2, 'LEN002', 'Canon EF 24-70mm f/2.8L', 'Canon', 4, 3, 120000, 'baik', '2026-01-25 13:40:27'),
(3, 'LEN003', 'Canon EF 70-200mm f/2.8L', 'Canon', 5, 2, 150000, 'baik', '2026-01-25 13:40:27'),
(4, 'LEN004', 'Nikon AF-S 50mm f/1.8G', 'Nikon', 6, 5, 50000, 'baik', '2026-01-25 13:40:27'),
(5, 'LEN005', 'Nikon AF-S 24-70mm f/2.8', 'Nikon', 4, 3, 120000, 'baik', '2026-01-25 13:40:27'),
(6, 'LEN006', 'Nikon AF-S 70-200mm f/2.8', 'Nikon', 5, 2, 150000, 'baik', '2026-01-25 13:40:27'),
(7, 'LEN007', 'Sony FE 50mm f/1.8', 'Sony', 6, 5, 60000, 'baik', '2026-01-25 13:40:27'),
(8, 'LEN008', 'Sony FE 24-70mm f/2.8 GM', 'Sony', 4, 3, 140000, 'baik', '2026-01-25 13:40:27'),
(9, 'LEN009', 'Sony FE 70-200mm f/2.8 GM', 'Sony', 5, 2, 170000, 'baik', '2026-01-25 13:40:27'),
(10, 'LEN010', 'Fujifilm XF 35mm f/1.4', 'Fujifilm', 6, 4, 70000, 'baik', '2026-01-25 13:40:27'),
(11, 'LEN011', 'Fujifilm XF 16-55mm f/2.8', 'Fujifilm', 4, 3, 130000, 'baik', '2026-01-25 13:40:27'),
(12, 'LEN012', 'Fujifilm XF 50-140mm f/2.8', 'Fujifilm', 5, 2, 160000, 'baik', '2026-01-25 13:40:27'),
(13, 'LEN013', 'Lumix G 25mm f/1.7', 'Panasonic', 6, 4, 60000, 'baik', '2026-01-25 13:40:27'),
(14, 'LEN014', 'Lumix G 12-35mm f/2.8', 'Panasonic', 4, 3, 120000, 'baik', '2026-01-25 13:40:27'),
(15, 'LEN015', 'Tamron 28-75mm f/2.8', 'Tamron', 4, 3, 110000, 'baik', '2026-01-25 13:40:27'),
(16, 'LEN016', 'Sigma 35mm f/1.4 Art', 'Sigma', 6, 3, 90000, 'baik', '2026-01-25 13:40:27');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) DEFAULT NULL,
  `nik` varchar(50) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id`, `nama`, `nik`, `no_hp`, `alamat`, `created_at`) VALUES
(3, 'Galih', NULL, '088999999', 'ciwiru,pasawahan', '2026-01-25 14:24:45'),
(4, 'Galih', NULL, '08980080', 'ciwiru,pasawahan', '2026-01-25 14:26:10'),
(5, 'Galih', NULL, '08980080', 'ciwiru,pasawahan', '2026-01-25 14:30:22'),
(6, 'wildan', '245245515', '08956517625', 'wjguyfvxwfc', '2026-02-02 03:15:11'),
(7, 'andi', NULL, '090909090', 'KUNINGAN', '2026-02-02 03:57:40'),
(8, 'faiz', NULL, '0909900009', 'sumber', '2026-02-02 04:31:51'),
(11, 'wildan', NULL, '089555515245', 'Losaruy', '2026-02-02 04:39:46'),
(12, 'wildan', NULL, '089555515245', 'Losaruy', '2026-02-02 04:43:54'),
(15, 'Galih', NULL, '098989898', 'CIREBON', '2026-02-02 05:27:15'),
(16, 'WILDAN', NULL, '098989877', 'CIREBON', '2026-02-02 05:28:52'),
(17, 'dada', NULL, '089777799', 'cirebon', '2026-02-02 05:47:22'),
(18, 'dada', NULL, '089777799', 'cirebon', '2026-02-02 05:48:51'),
(19, 'riski', NULL, '0877777777', 'CIREBON', '2026-02-02 06:00:04'),
(20, 'ZAKI', NULL, '0896554427', 'CIREBON', '2026-02-02 06:08:29'),
(22, 'Galih', NULL, '090909099', 'ciwiru', '2026-02-14 11:14:00'),
(23, 'Galih', NULL, '090909099', 'ciwiru', '2026-02-14 11:15:54'),
(24, 'Galih', NULL, '090909099', 'ciwiru', '2026-02-14 11:19:55'),
(25, 'Galih', NULL, '090909099', 'ciwiru', '2026-02-14 11:20:29'),
(26, 'Galih', NULL, '090909099', 'ciwiru', '2026-02-14 11:23:28'),
(27, 'Galih', NULL, '090909099', 'ciwiru', '2026-02-14 11:25:13'),
(28, 'Galih', NULL, '090909099', 'ciwiru', '2026-02-14 11:28:46'),
(29, 'Galih', NULL, '090909099', 'ciwiru', '2026-02-14 11:29:50'),
(30, 'Galih', NULL, '090909099', 'ciwiru', '2026-02-14 11:31:21'),
(31, 'Galih', NULL, '090909099', 'ciwiru', '2026-02-14 11:33:20'),
(32, 'Galih', NULL, '0823131239214', 'CIWIRU', '2026-02-14 11:50:51'),
(33, 'Galih', NULL, '0823131239214', 'CIWIRU', '2026-02-14 11:58:21'),
(34, 'Galih', NULL, '0823131239214', 'CIWIRU', '2026-02-14 11:58:43'),
(35, 'Galih', NULL, '0823131239214', 'CIWIRU', '2026-02-14 12:09:20');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
-- FIXED: Renamed from transaksi1 to transaksi and changed id to INT(11) UNSIGNED
--

CREATE TABLE `transaksi` (
  `id` int(11) UNSIGNED NOT NULL,
  `kode_transaksi` varchar(100) NOT NULL,
  `pelanggan_id` int(11) DEFAULT NULL,
  `tgl_sewa` datetime NOT NULL,
  `tgl_kembali` datetime NOT NULL,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `jaminan` varchar(255) DEFAULT NULL,
  `status` enum('disewa','dikembalikan') NOT NULL DEFAULT 'disewa',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `kode_transaksi`, `pelanggan_id`, `tgl_sewa`, `tgl_kembali`, `total`, `jaminan`, `status`, `created_at`, `updated_at`) VALUES
(3, 'TRX-20260214182328', 26, '2026-02-14 00:00:00', '2026-02-16 00:00:00', 400000.00, 'uploads/jaminan/jaminan_20260214182328_69905b3050c69.png', 'disewa', '2026-02-14 18:23:28', NULL),
(4, 'TRX-20260214182513', 27, '2026-02-14 00:00:00', '2026-02-16 00:00:00', 400000.00, 'uploads/jaminan/jaminan_20260214182513_69905b99ca414.png', 'disewa', '2026-02-14 18:25:13', NULL),
(5, 'TRX-20260214182846', 28, '2026-02-14 00:00:00', '2026-02-16 00:00:00', 400000.00, 'uploads/jaminan/jaminan_20260214182846_69905c6ea6414.png', 'disewa', '2026-02-14 18:28:46', NULL),
(6, 'TRX-20260214182950', 29, '2026-02-14 00:00:00', '2026-02-16 00:00:00', 400000.00, 'uploads/jaminan/jaminan_20260214182950_69905caef0051.png', 'disewa', '2026-02-14 18:29:50', NULL),
(7, 'TRX-20260214183121', 30, '2026-02-14 00:00:00', '2026-02-16 00:00:00', 400000.00, 'uploads/jaminan/jaminan_20260214183121_69905d0901114.png', 'disewa', '2026-02-14 18:31:21', NULL),
(8, 'TRX-20260214183320', 31, '2026-02-14 00:00:00', '2026-02-16 00:00:00', 400000.00, 'uploads/jaminan/jaminan_20260214183320_69905d803e6f9.png', 'disewa', '2026-02-14 18:33:20', NULL),
(9, 'TRX-20260214185051', 32, '2026-02-14 00:00:00', '2026-02-16 00:00:00', 400000.00, 'uploads/jaminan/jaminan_20260214185051_6990619b9d427.png', 'disewa', '2026-02-14 18:50:51', NULL),
(10, 'TRX-20260214185821', 33, '2026-02-14 00:00:00', '2026-02-16 00:00:00', 400000.00, 'uploads/jaminan/jaminan_20260214185821_6990635dc8464.png', 'disewa', '2026-02-14 18:58:21', NULL),
(11, 'TRX-20260214185843', 34, '2026-02-14 00:00:00', '2026-02-16 00:00:00', 400000.00, 'uploads/jaminan/jaminan_20260214185843_6990637333ebd.png', 'disewa', '2026-02-14 18:58:43', NULL),
(12, 'TRX-20260214190920', 35, '2026-02-14 00:00:00', '2026-02-16 00:00:00', 400000.00, 'uploads/jaminan/jaminan_20260214190920_699065f05682f.png', 'disewa', '2026-02-14 19:09:20', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksi`
-- FIXED: Changed transaksi_id to INT(11) UNSIGNED to match transaksi.id
--

CREATE TABLE `detail_transaksi` (
  `id` int(11) NOT NULL,
  `transaksi_id` int(11) UNSIGNED NOT NULL,
  `jenis` enum('kamera','lensa') NOT NULL,
  `barang_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id`, `transaksi_id`, `jenis`, `barang_id`, `qty`, `harga`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 12, 'kamera', 9, 1, 400000.00, 400000.00, '2026-02-14 12:09:20', '2026-02-14 12:09:20');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
-- FIXED: Changed transaksi_id to INT(11) UNSIGNED to match transaksi.id
--

CREATE TABLE `pembayaran` (
  `id` int(11) NOT NULL,
  `transaksi_id` int(11) UNSIGNED DEFAULT NULL,
  `tgl_bayar` date DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `metode` enum('cash','transfer','qris') DEFAULT NULL,
  `status` enum('lunas','belum lunas') DEFAULT 'belum lunas'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengembalian`
-- FIXED: Changed transaksi_id to INT(11) UNSIGNED to match transaksi.id
--

CREATE TABLE `pengembalian` (
  `id` int(11) NOT NULL,
  `transaksi_id` int(11) UNSIGNED DEFAULT NULL,
  `tgl_dikembalikan` date DEFAULT NULL,
  `terlambat` int(11) DEFAULT NULL,
  `denda` int(11) DEFAULT NULL,
  `kondisi_barang` enum('baik','rusak') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengembalian`
--

INSERT INTO `pengembalian` (`id`, `transaksi_id`, `tgl_dikembalikan`, `terlambat`, `denda`, `kondisi_barang`) VALUES
(1, 3, '2026-01-25', 2, 180000, 'baik'),
(2, 3, '2026-01-25', 2, 180000, 'baik'),
(3, NULL, '2026-01-25', 2, 180000, 'baik'),
(4, 11, '2026-02-02', 7, 262500, 'baik'),
(5, NULL, '2026-02-02', 6, 540000, 'baik'),
(6, 8, '2026-02-02', 4, 160000, 'baik'),
(7, 7, '2026-02-02', 4, 533336, 'baik'),
(8, 5, '2026-02-02', 3, 320001, 'baik'),
(9, NULL, '2026-02-04', 1, 270000, 'baik');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','petugas') DEFAULT 'petugas',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'Administrator', 'admin', '0192023a7bbd73250516f069df18b500', 'admin', '2026-01-25 13:40:27'),
(3, NULL, 'admin2', '$2y$10$4IOiDH9ZF.atlnvI9maPBeW1bmmdT0kYafTKsun55BN5FBVQWM9au', 'admin', '2026-01-26 02:50:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kamera`
--
ALTER TABLE `kamera`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_kamera` (`kode_kamera`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indexes for table `lensa`
--
ALTER TABLE `lensa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_lensa` (`kode_lensa`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pelanggan` (`pelanggan_id`),
  ADD KEY `idx_tgl_sewa` (`tgl_sewa`);

--
-- Indexes for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_id` (`transaksi_id`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_id` (`transaksi_id`);

--
-- Indexes for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_id` (`transaksi_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kamera`
--
ALTER TABLE `kamera`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `lensa`
--
ALTER TABLE `lensa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pengembalian`
--
ALTER TABLE `pengembalian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kamera`
--
ALTER TABLE `kamera`
  ADD CONSTRAINT `kamera_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`);

--
-- Constraints for table `lensa`
--
ALTER TABLE `lensa`
  ADD CONSTRAINT `lensa_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`);

--
-- Constraints for table `detail_transaksi`
-- FIXED: Now references the correct transaksi table with matching data types
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pembayaran`
-- FIXED: Now references the correct transaksi table with matching data types
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pengembalian`
-- FIXED: Now references the correct transaksi table with matching data types
--
ALTER TABLE `pengembalian`
  ADD CONSTRAINT `pengembalian_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
