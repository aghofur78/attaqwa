CREATE DATABASE IF NOT EXISTS yayasan_attaqwa;
USE yayasan_attaqwa;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'pengurus', 'pembina') DEFAULT 'pengurus',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `organ_yayasan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `jabatan` VARCHAR(50) NOT NULL,
  `tipe` ENUM('pembina', 'pengurus', 'pengawas') NOT NULL,
  `kontak` VARCHAR(20),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `program` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_program` VARCHAR(150) NOT NULL,
  `kategori` ENUM('sosial', 'kemanusiaan', 'keagamaan') NOT NULL,
  `status` ENUM('rencana', 'berjalan', 'selesai') DEFAULT 'rencana',
  `anggaran` DECIMAL(15,2) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Delete existing to avoid duplicates if run multiple times
TRUNCATE TABLE `organ_yayasan`;
TRUNCATE TABLE `program`;

-- Dummy Data
INSERT INTO `organ_yayasan` (`nama`, `jabatan`, `tipe`) VALUES
('H. Ahmad', 'Ketua Pembina', 'pembina'),
('Budi Santoso', 'Ketua Pengurus', 'pengurus'),
('Siti Aminah', 'Bendahara', 'pengurus'),
('Dr. Haryanto', 'Ketua Pengawas', 'pengawas');

INSERT INTO `program` (`nama_program`, `kategori`, `status`, `anggaran`) VALUES
('Bantuan Panti Asuhan', 'sosial', 'berjalan', 5000000),
('Tanggap Bencana Banjir', 'kemanusiaan', 'selesai', 15000000),
('Pengajian Bulanan Rutin', 'keagamaan', 'berjalan', 2000000);
