USE yayasan_attaqwa;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('superadmin', 'admin', 'pembina', 'pengawas', 'ketua', 'sekretaris', 'bendahara', 'anggota', 'divisi') DEFAULT 'anggota',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Passwords are 'password123' (bcrypt hash)
INSERT INTO `users` (`username`, `password`, `role`) VALUES
('superadmin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'superadmin'),
('admin1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('pembina1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pembina'),
('pengawas1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pengawas'),
('ketua1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ketua'),
('sekretaris1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'sekretaris'),
('bendahara1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'bendahara'),
('anggota1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'anggota'),
('divisi_sosial', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'divisi'),
('divisi_dakwah', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'divisi');

CREATE TABLE IF NOT EXISTS `berita` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `konten` TEXT NOT NULL,
  `penulis_id` INT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`penulis_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
);

-- Seed Berita
INSERT INTO `berita` (`judul`, `konten`, `penulis_id`) VALUES
('Penyaluran Bantuan Sosial Ramadhan', '<p>Yayasan telah sukses menyalurkan bantuan kepada <strong>100 KK</strong> di desa sekitar.</p>', 1),
('Program Renovasi Masjid At-Taqwa', '<p>Rencana renovasi masjid akan dimulai bulan depan. Mari kita bantu donasi.</p>', 2);
