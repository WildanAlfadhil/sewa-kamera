-- SQL file to create transaksi and detail_transaksi tables
-- Run in mysql or phpMyAdmin after setting the correct database (db_kamera)

USE `db_kamera`;

-- Create transaksi
CREATE TABLE IF NOT EXISTS `transaksi` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_transaksi` VARCHAR(100) NOT NULL,
  `pelanggan_id` INT(11) DEFAULT NULL,
  `tgl_sewa` DATETIME NOT NULL,
  `tgl_kembali` DATETIME NOT NULL,
  `total` DECIMAL(12,2) NOT NULL DEFAULT 0,
  `jaminan` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('disewa','dikembalikan') NOT NULL DEFAULT 'disewa',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pelanggan` (`pelanggan_id`),
  KEY `idx_tgl_sewa` (`tgl_sewa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create detail_transaksi
CREATE TABLE IF NOT EXISTS `detail_transaksi` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `transaksi_id` INT(11) UNSIGNED DEFAULT NULL,
  `jenis` VARCHAR(20) NOT NULL,
  `barang_id` INT(11) NOT NULL,
  `qty` INT(11) NOT NULL DEFAULT 1,
  `harga` DECIMAL(12,2) NOT NULL DEFAULT 0,
  `subtotal` DECIMAL(12,2) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_transaksi` (`transaksi_id`),
  KEY `idx_jenis` (`jenis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional: add foreign keys if your pelanggan/kamera/lensa tables exist and use InnoDB
-- ALTER TABLE `transaksi` ADD CONSTRAINT `fk_transaksi_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
-- ALTER TABLE `detail_transaksi` ADD CONSTRAINT `fk_detail_transaksi_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi`(`id`) ON DELETE CASCADE ON UPDATE CASCADE;

-- End of file
