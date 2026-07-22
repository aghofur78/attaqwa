-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 22, 2026 at 03:05 PM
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
-- Database: `yayasan_attaqwa`
--

-- --------------------------------------------------------

--
-- Table structure for table `aset`
--

CREATE TABLE `aset` (
  `id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `nomor_aset` varchar(50) NOT NULL,
  `nama_aset` varchar(255) NOT NULL,
  `kondisi` enum('Baik','Rusak Ringan','Rusak Berat') DEFAULT 'Baik',
  `lokasi` varchar(255) DEFAULT NULL,
  `tanggal_perolehan` date DEFAULT NULL,
  `harga` decimal(15,2) DEFAULT 0.00,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aset`
--

INSERT INTO `aset` (`id`, `kategori_id`, `nomor_aset`, `nama_aset`, `kondisi`, `lokasi`, `tanggal_perolehan`, `harga`, `keterangan`, `created_at`) VALUES
(1, 4, 'TNH-0001', 'Tanah Wakaf Yayasan 500m2', 'Baik', 'Pusat Yayasan', '2024-03-16', 1500000000.00, 'Seed data standar inventaris', '2026-07-08 18:26:59'),
(2, 4, 'TNH-0002', 'Gedung Utama (Sekretariat)', 'Baik', 'Pusat Yayasan', '2024-05-07', 850000000.00, 'Seed data standar inventaris', '2026-07-08 18:26:59'),
(3, 3, 'KND-0001', 'Mobil Ambulans', 'Baik', 'Garasi Yayasan', '2026-05-22', 250000000.00, 'Seed data standar inventaris', '2026-07-08 18:26:59'),
(4, 3, 'KND-0002', 'Motor Operasional Honda Revo', 'Baik', 'Garasi Yayasan', '2024-06-28', 15000000.00, 'Seed data standar inventaris', '2026-07-08 18:26:59'),
(5, 1, 'ELK-0001', 'AC Split 1 PK Panasonic', 'Baik', 'Ruang Sekretariat', '2025-06-24', 3500000.00, 'Seed data standar inventaris', '2026-07-08 18:26:59'),
(6, 1, 'ELK-0002', 'Laptop Operasional Lenovo', 'Baik', 'Ruang Administrasi', '2024-02-04', 7500000.00, 'Seed data standar inventaris', '2026-07-08 18:26:59'),
(7, 1, 'ELK-0003', 'Printer Epson L3110', 'Baik', 'Ruang Administrasi', '2025-01-24', 2200000.00, 'Seed data standar inventaris', '2026-07-08 18:26:59'),
(8, 1, 'ELK-0004', 'Sound System Masjid (Lengkap)', 'Baik', 'Masjid', '2023-11-22', 15000000.00, 'Seed data standar inventaris', '2026-07-08 18:26:59'),
(9, 2, 'MBL-0001', 'Meja Kerja Direktur', 'Baik', 'Ruang Ketua', '2025-05-11', 1200000.00, 'Seed data standar inventaris', '2026-07-08 18:26:59'),
(10, 2, 'MBL-0002', 'Kursi Kantor Ergonomis', 'Baik', 'Ruang Ketua', '2024-09-04', 800000.00, 'Seed data standar inventaris', '2026-07-08 18:26:59'),
(11, 2, 'MBL-0003', 'Lemari Arsip Kaca', 'Baik', 'Ruang Administrasi', '2025-09-19', 2500000.00, 'Seed data standar inventaris', '2026-07-08 18:26:59'),
(12, 2, 'MBL-0004', 'Rak Sepatu', 'Baik', 'Teras Masjid', '2024-11-27', 350000.00, 'Seed data standar inventaris', '2026-07-08 18:26:59'),
(13, 5, 'IBD-0001', 'Karpet Masjid Tebal (Role)', 'Baik', 'Ruang Utama Masjid', '2024-03-08', 25000000.00, 'Seed data standar inventaris', '2026-07-08 18:26:59'),
(14, 5, 'IBD-0002', 'Mimbar Jati Ukir', 'Baik', 'Ruang Utama Masjid', '2025-02-22', 5000000.00, 'Seed data standar inventaris', '2026-07-08 18:26:59'),
(15, 5, 'IBD-0003', 'Jam Dinding Digital Jadwal Sholat', 'Baik', 'Ruang Utama Masjid', '2024-11-01', 1500000.00, 'Seed data standar inventaris', '2026-07-08 18:26:59');

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `konten` text NOT NULL,
  `kategori_id` int(11) DEFAULT 1,
  `status` enum('draft','publish') DEFAULT 'publish',
  `penulis_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id`, `judul`, `konten`, `kategori_id`, `status`, `penulis_id`, `created_at`) VALUES
(1, 'Peringatan Hari Besar Islam: Pembukaan Pesantren Kilat Ramadhan', '<p><img src=\"https://images.unsplash.com/photo-1542810634-71277d95dcbb?auto=format&amp;fit=crop&amp;w=1000&amp;q=80\" alt=\"Pesantren Kilat\"></p><p><br></p><p>Yayasan At-Taqwa secara resmi membuka kegiatan Pesantren Kilat Ramadhan yang diikuti oleh lebih dari 150 santri dan remaja masjid. Acara dibuka langsung oleh Ketua Yayasan dengan menyelipkan pesan pembinaan akhlak mulia dan pendalaman Al-Qur\'an selama bulan suci.</p><p>Kegiatan ini berlangsung selama dua pekan dengan materi fiqh ibadah, hafalan juz amma, serta pelatihan kepemimpinan Islam untuk generasi muda.</p>', 5, 'publish', 10, '2026-07-13 17:00:00'),
(2, 'Pelatihan &amp; Workshop Manajemen Keuangan Masjid Berbasis Digital', '<p><img src=\"https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&amp;fit=crop&amp;w=1000&amp;q=80\" alt=\"Workshop Digital\"></p><p><br></p><p>Divisi Pendidikan Yayasan At-Taqwa menyelenggarakan workshop pengelolaan keuangan masjid berbasis transparansi digital. Dihadiri oleh 40 perwakilan takmir masjid se-kabupaten.</p><p>Tujuan acara ini adalah meningkatkan efisiensi pencatatan infaq dan transparansi laporan keuangan masjid kepada para jamaah.</p>', 1, 'publish', 7, '2026-07-11 02:18:41'),
(3, 'Pawai Syiar &amp; Lomba Musabaqah Tilawatil Qur&#039;an (MTQ) Antar Santri', '<p><img src=\"https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?auto=format&amp;fit=crop&amp;w=1000&amp;q=80\" alt=\"Lomba MTQ\"></p><p><br></p><p>Dalam rangka menyambut tahun baru Islam, Yayasan mengadakan lomba MTQ dan Pawai Syiar Islam yang meriah. Lebih dari 200 santri menampilkan kebolehan membaca Al-Qur\'an dengan tartil dan merdu.</p><p>Para pemenang mendapatkan piala bergilir serta beasiswa pendidikan penuh selama satu semester dari yayasan.</p>', 1, 'publish', 10, '2026-07-08 02:18:41'),
(4, 'Peresmian Laboratorium Komputer Baru Madrasah Yayasan At-Taqwa', '<p><img src=\"https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&amp;fit=crop&amp;w=1000&amp;q=80\" alt=\"Lab Komputer\"></p><p><br></p><p>Fasilitas baru berupa Laboratorium Komputer lengkap dengan 15 unit PC terbaru resmi diluncurkan oleh Dewan Pembina Yayasan. Ruang komputer ini akan menunjang pembelajaran teknologi informasi bagi para santri.</p><p>Pengadaan fasilitas ini bersumber dari alokasi pembagian dana abadi dan dukungan para donatur tetap yayasan.</p>', 1, 'publish', 5, '2026-07-05 02:18:41'),
(5, 'Pengumuman Penerimaan Santri &amp; Peserta Didik Baru Tahun Ajaran 2026/2027', '<p><img src=\"https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&amp;fit=crop&amp;w=1000&amp;q=80\" alt=\"Penerimaan Santri Baru\"></p><p><br></p><p>Panitia Penerimaan Santri Baru (PPSB) Yayasan At-Taqwa resmi membuka pendaftaran untuk jenjang TPA, Madrasah Diniyah, dan Program Tahfizh Al-Qur\'an tahun ajaran 2026/2027.</p><p>Pendaftaran dapat dilakukan secara langsung di sekretariat yayasan atau secara online melalui portal resmi aplikasi yayasan.</p>', 1, 'publish', 5, '2026-07-02 02:18:41'),
(6, 'Jadwal Operasional Layanan Sekretariat &amp; Administrasi Bulan Ramadhan', '<p><img src=\"https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&amp;fit=crop&amp;w=1000&amp;q=80\" alt=\"Jadwal Pelayanan\"></p><p><br></p><p>Diberitahukan kepada seluruh donatur, pengurus, dan masyarakat umum bahwa layanan sekretariat yayasan selama bulan suci Ramadhan disesuaikan menjadi pukul 08:30 - 15:00 WIB.</p><p>Layanan konsultasi online dan penerimaan infaq via transfer bank tetap dilayani selama 24 jam nonstop.</p>', 2, 'publish', 9, '2026-06-29 02:18:41'),
(7, 'Edaran SOP Transparansi &amp;amp; Bebas Gratifikasi Pengurus Yayasan', '<p><img src=\"https://images.unsplash.com/photo-1450133064473-71024230f91b?auto=format&amp;fit=crop&amp;w=1000&amp;q=80\" alt=\"SOP Transparansi\"></p><p><br></p><p>Dewan Pengawas menerbitkan Surat Edaran tertulis mengenai komitmen bersama penerapan SOP Transparansi dan Bebas Gratifikasi di lingkungan pengurus Yayasan At-Taqwa.</p><p>Seluruh jatah transaksi dan penerimaan wajib dicatat ke dalam sistem laporan keuangan ISAK 35 yang terverifikasi.</p>', 2, 'publish', 6, '2026-06-26 02:18:41'),
(8, 'Pemberitahuan Rekening Resmi &amp; Himbauan Waspada Penipuan', '<p><img src=\"https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&amp;fit=crop&amp;w=1000&amp;q=80\" alt=\"Keamanan Rekening\"></p><p><br></p><p>Dimohon kepada para donatur untuk selalu memastikan bahwa pengiriman donasi, infaq, dan zakat disalurkan melalui Rekening Resmi atas nama <strong>YAYASAN AT-TAQWA</strong>.</p><p>Yayasan tidak pernah meminta transfer ke rekening pribadi atas nama individu pengurus.</p>', 2, 'publish', 5, '2026-06-23 02:18:41'),
(9, 'Kajian Rutin Pekanan: Keutamaan Menjaga Silaturahmi &amp; Persaudaraan Islam', '<p><img src=\"https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&amp;fit=crop&amp;w=1000&amp;q=80\" alt=\"Kajian Rutin\"></p><p><br></p><p>Kajian rutin pekanan yang diselenggarakan Divisi Pendidikan &amp; Dakwah membahas topik keutamaan menyambung tali silaturahmi menurut Al-Qur\'an dan As-Sunnah.</p><p>Silaturahmi tidak hanya memperpanjang usia dan melapangkan rezeki, tetapi juga memperkokoh persatuan umat dalam menghadapi berbagai tantangan zaman.</p>', 2, 'publish', 10, '2026-06-20 02:18:41'),
(10, 'Tausiyah Dakwah: Manajemen Waktu &amp; Produktivitas Seorang Muslim', '<p><img src=\"https://images.unsplash.com/photo-1506784983877-45594efa4cbe?auto=format&amp;fit=crop&amp;w=1000&amp;q=80\" alt=\"Manajemen Waktu\"></p><p><br></p><p>Waktu adalah nikmat terbesar yang sering dilupakan manusia. Seorang muslim hendaknya mengarahkan detik demi detik waktunya untuk beribadah dan menebar kebermanfaatan bagi sesama.</p><p>Mari jadikan evaluasi harian sebagai kebiasaan wajib demi meningkatkan kualitas ketakwaan kita kepada Allah SWT.</p>', 3, 'publish', 10, '2026-06-17 02:18:41'),
(11, 'Adab Mencari Ilmu &amp; Menghormati Guru Menurut Imam Al-Ghazali', '<p><img src=\"https://images.unsplash.com/photo-1532012197267-da84d127e765?auto=format&amp;fit=crop&amp;w=1000&amp;q=80\" alt=\"Adab Menuntut Ilmu\"></p><p>Pentingnya mendahulukan adab sebelum menuntut ilmu menjadi pembahasan utama dalam syarah kitab Ihya Ulumuddin pada pengajian bulanan majelis taklim yayasan.</p><p>Keberkahan ilmu sangat ditentukan oleh rasa hormat, kerendahan hati, dan pengabdian seorang murid kepada para gurunya.</p>', 3, 'publish', 10, '2026-06-14 02:18:41'),
(12, 'Fiqh Muamalah: Mengenal Akad Infaq, Zakat, dan Pengelolaannya', '<p><img src=\"https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?auto=format&amp;fit=crop&amp;w=1000&amp;q=80\" alt=\"Fiqh Muamalah\"></p><p><br></p><p>Ulasan ringkas fiqh muamalah maliyah yang mengupas perbedaan akad Zakat Mal, Zakat Fitrah, Infaq Terikat, dan Sedekah Jariah dalam Islam.</p><p>Pemahaman akad ini krusial agar pengalokasian dana dari donatur tepat sasaran sesuai dengan ketetapan syariat.</p>', 3, 'publish', 10, '2026-06-11 02:18:41'),
(13, 'Penyaluran Paket Sembako &amp; Santunan Tunai Bagi 150 Anak Yatim &amp; Dhuafa', '<p><img src=\"https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&amp;fit=crop&amp;w=1000&amp;q=80\" alt=\"Santunan Yatim\"></p><p><br></p><p>Divisi Sosial &amp; Humas Yayasan At-Taqwa kembali menyalurkan 150 paket sembako beserta santunan tunai kepada anak-anak yatim dan keluarga dhuafa di wilayah sekitar yayasan.</p><p>Kegiatan ini dapat terselenggara berkat dukungan dermawan para donatur yang menyisihkan rezekinya melalui dompet kemanusiaan yayasan.</p>', 5, 'publish', 9, '2026-06-08 02:18:41'),
(14, 'Aksi Tanggap Bencana: Pengiriman Bantuan Logistik &amp; Layanan Kesehatan Free', '<p><img src=\"https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&amp;fit=crop&amp;w=1000&amp;q=80\" alt=\"Aksi Tanggap Bencana\"></p><p><br></p><p>Tim relawan kemanusiaan Yayasan At-Taqwa terjun langsung menyerahkan paket bantuan makanan siap saji, perlengkapan bayi, serta posko medis gratis bagi korban terdampak banjir.</p><p>Aksi cepat tanggap ini merupakan komitmen nyata hadirnya yayasan dalam meringankan beban sesama yang tertimpa musibah.</p>', 5, 'publish', 9, '2026-06-05 02:18:41'),
(15, 'Program Bedah Rumah Dhuafa &amp; Perbaikan Sanitasi Warga Kurang Mampu', '<p><img src=\"https://images.unsplash.com/photo-1541888946425-d0fbb186a5b7?auto=format&amp;fit=crop&amp;w=1000&amp;q=80\" alt=\"Bedah Rumah\"></p><p><br></p><p>Kolaborasi antara Divisi Sarpras dan Divisi Sosial berhasil menyelesaikan renovasi 2 unit rumah tidak layak huni milik warga lanjut usia kurang mampu.</p><p>Program bedah rumah mencakup perbaikan atap bocor, semen lantai, dan pembuatan sarana sanitasi MCK yang bersih dan layak.</p>', 5, 'publish', 9, '2026-06-02 02:18:41'),
(16, 'Penyediaan Layanan Ambulans Gratis 24 Jam Untuk Warga Membutuhkan', '<p><img src=\"https://images.unsplash.com/photo-1587745416684-47953f16f02f?auto=format&amp;fit=crop&amp;w=1000&amp;q=80\" alt=\"Ambulans Gratis\"></p><p><br></p><p>Yayasan At-Taqwa kini mengoperasikan unit Ambulans Gratis yang siap melayani pengantaran pasien darurat maupun armada jenazah selama 24 jam penuh tanpa dipungut biaya.</p><p>Fasilitas ini dapat diakses oleh seluruh lapisan masyarakat yang membutuhkan bantuan transportasi medis darurat.</p>', 5, 'publish', 9, '2026-05-30 02:18:41'),
(17, 'Tentang Kami', '<p><img src=\"https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?auto=format&fit=crop&w=1000&q=80\" alt=\"Tentang Kami\" class=\"w-full rounded-xl mb-4 shadow-md\"></p><h3>Profil Yayasan At-Taqwa</h3><p><strong>Yayasan At-Taqwa</strong> adalah lembaga nirlaba berbadan hukum resmi yang bergerak di bidang pendidikan, keagamaan, sosial kemasyarakatan, dan kemanusiaan. Didirikan dengan tekad untuk mewujudkan tata kelola organisasi islami yang transparan, akuntabel, dan profesional.</p><h3>Visi Yayasan</h3><p>Menjadi lembaga dakwah, pendidikan, dan sosial terdepan yang amanah dan berkontribusi nyata dalam mencetak generasi bertakwa serta sejahtera.</p><h3>Misi Yayasan</h3><ul><li>Menyelenggarakan pendidikan Al-Qur\'an dan ilmu keislaman yang berkualitas bagi masyarakat.</li><li>Mengembangkan tata kelola keuangan dan administrasi organisasi berbasis digital yang transparan (ISAK 35).</li><li>Menyelenggarakan program santunan, bantuan bencana, dan pemberdayaan sosial ekonomi dhuafa.</li></ul>', 6, 'publish', 1, '2026-05-27 02:18:41'),
(18, 'Program Yayasan', '<p><img src=\"https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1000&q=80\" alt=\"Program Utama\" class=\"w-full rounded-xl mb-4 shadow-md\"></p><h3>Program Unggulan Yayasan At-Taqwa</h3><p>Yayasan menjalankan 4 pilar program utama untuk menebar manfaat luas:</p><h4>1. Pendidikan & Tahfizh Al-Qur\'an</h4><p>Penyelenggaraan Madrasah Diniyah, TPA Anak, dan Rumah Tahfizh santri mukim.</p><h4>2. Social & Humanity Care</h4><p>Program orang tua asuh beasiswa yatim, bantuan pangan lansia, dan layanan armada ambulans gratis 24 jam.</p><h4>3. Dakwah & Syiar Islam</h4><p>Penyelenggaraan majelis kajian keislaman rutin, peringatan hari besar Islam, dan penerbitan media syiar digital.</p><h4>4. Pemberdayaan Ekonomi Ummat</h4><p>Pembinaan usaha mikro produktif bagi keluarga dhuafa dan pengelolaan sarana inventaris keummatan.</p>', 6, 'publish', 1, '2026-05-24 02:18:41'),
(19, 'Donasi', '<p><img src=\"https://images.unsplash.com/photo-1532629345422-7515f3d16bb0?auto=format&fit=crop&w=1000&q=80\" alt=\"Donasi Keuangan\" class=\"w-full rounded-xl mb-4 shadow-md\"></p><h3>Salurkan Infaq, Sedekah & Zakat Anda</h3><p>Mari bersama mendukung keberlanjutan program pendidikan santri dan bantuan kemanusiaan Yayasan At-Taqwa. Setiap rupiah donasi Anda disalurkan secara transparan dan dipertanggungjawabkan melalui Laporan Keuangan ISAK 35.</p><div class=\"bg-brand-50 border border-brand-200 rounded-xl p-6 my-4\"><h4 class=\"text-brand-800 font-bold mb-2\">Rekening Resmi Yayasan:</h4><p class=\"font-mono text-lg font-bold text-brand-900 mb-1\">BSI (Bank Syariah Indonesia): 7788-9900-11</p><p class=\"text-sm text-brand-700\">Atas Nama: <strong>YAYASAN AT-TAQWA</strong></p></div><p>Konfirmasi donasi & tanda terima resmi dapat diakses melalui layanan sekretariat kami.</p>', 6, 'publish', 1, '2026-05-21 02:18:41'),
(20, 'Hubungi Kami', '<p><img src=\"https://images.unsplash.com/photo-1423666639041-f56000c27a9a?auto=format&fit=crop&w=1000&q=80\" alt=\"Kontak Yayasan\" class=\"w-full rounded-xl mb-4 shadow-md\"></p><h3>Layanan Informasi & Sekretariat Yayasan At-Taqwa</h3><p>Kami siap melayani pertanyaan, konsultasi program, penyerahan bantuan, dan kerjasama kemitraan.</p><ul><li><strong>Alamat Sekretariat:</strong> Jl. Masjid At-Taqwa No. 01, Kompleks Pusat Dakwah Yayasan.</li><li><strong>Telepon / WhatsApp:</strong> 0812-3456-7890</li><li><strong>Email Resmi:</strong> sekretariat@attaqwa.or.id</li><li><strong>Jam Layanan Kantor:</strong> Senin - Sabtu (08.00 - 16.00 WIB)</li></ul>', 6, 'publish', 1, '2026-05-18 02:18:41'),
(21, 'Test Auto-Generate Berita Rapat #1', '<p>Berita hasil notulensi rapat</p>', 1, 'publish', 1, '2026-07-21 06:59:54'),
(22, 'Test Auto-Generate Berita Rapat #1', '<p>Berita hasil notulensi rapat</p>', 1, 'publish', 1, '2026-07-21 12:58:23'),
(23, 'Test Auto-Generate Berita Rapat #1', '<p>Berita hasil notulensi rapat</p>', 1, 'publish', 1, '2026-07-21 13:08:07');

-- --------------------------------------------------------

--
-- Table structure for table `bph_anggaran`
--

CREATE TABLE `bph_anggaran` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `status` enum('Diajukan','Disetujui','Ditolak','Direvisi') DEFAULT 'Diajukan',
  `file_proposal` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bph_anggaran`
--

INSERT INTO `bph_anggaran` (`id`, `tanggal`, `judul`, `deskripsi`, `nominal`, `status`, `file_proposal`, `created_at`) VALUES
(1, '2026-07-09', 'Pengadaan Fasilitas Pembelajaran Komputer Madrasah', 'Pengadaan 10 unit Komputer PC Desktop untuk laboratorium komputer santri dan peserta didik.', 45000000.00, 'Disetujui', NULL, '2026-07-14 03:10:16'),
(2, '2026-07-13', 'Program Santunan Yatim & Beasiswa Santri Prestasi', 'Penyaluran beasiswa pendidikan semester ganjil untuk 50 santri berprestasi dan yatim.', 25000000.00, 'Diajukan', NULL, '2026-07-14 03:10:16'),
(3, '2026-06-25', 'Renovasi Kamar Mandi & Tempat Wudhu Utama', 'Perbaikan keramik dan instalasi air bersih tempat wudhu lantai 1.', 12500000.00, 'Disetujui', NULL, '2026-07-14 03:10:16');

-- --------------------------------------------------------

--
-- Table structure for table `bph_rapat`
--

CREATE TABLE `bph_rapat` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `tempat` varchar(255) NOT NULL,
  `agenda` text NOT NULL,
  `status` enum('Terjadwal','Selesai','Batal') DEFAULT 'Terjadwal',
  `file_notulensi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bph_rapat`
--

INSERT INTO `bph_rapat` (`id`, `tanggal`, `waktu`, `tempat`, `agenda`, `status`, `file_notulensi`, `created_at`) VALUES
(1, '2026-07-18', '08:30:00', 'Ruang Sekretariat BPH Inti', 'Rapat Koordinasi Anggaran & Program Kerja Semester II (Ref Surat: 018/YAT-UND/VII/2026)', 'Terjadwal', NULL, '2026-07-14 03:10:16'),
(2, '2026-07-03', '14:00:00', 'Ruang Meeting BPH', 'Pembahasan Finalisasi Pengajuan Anggaran Divisi Pendidikan dan Sosial', 'Selesai', NULL, '2026-07-14 03:10:16');

-- --------------------------------------------------------

--
-- Table structure for table `catatan_laporan`
--

CREATE TABLE `catatan_laporan` (
  `id` int(11) NOT NULL,
  `tahun` int(11) NOT NULL,
  `isi_catatan` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `catatan_laporan`
--

INSERT INTO `catatan_laporan` (`id`, `tahun`, `isi_catatan`, `updated_at`) VALUES
(1, 2025, 'tidak ada catatan resmi terkait dengan pembukuan tahun 2025', '2026-07-09 19:29:11'),
(3, 2024, 'tidak ada catatan resmi terkait dengan pembukuan', '2026-07-09 19:59:52'),
(4, 2023, 'tidak ada catatan resmi terkait dengan pembukuan', '2026-07-09 20:00:02');

-- --------------------------------------------------------

--
-- Table structure for table `divisi_anggaran`
--

CREATE TABLE `divisi_anggaran` (
  `id` int(11) NOT NULL,
  `divisi_nama` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `judul` varchar(255) NOT NULL,
  `kegiatan` text DEFAULT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `status` enum('Diajukan','Disetujui','Ditolak','Direvisi') DEFAULT 'Diajukan',
  `file_proposal` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `divisi_anggaran`
--

INSERT INTO `divisi_anggaran` (`id`, `divisi_nama`, `tanggal`, `judul`, `kegiatan`, `nominal`, `status`, `file_proposal`, `created_at`) VALUES
(1, 'Divisi Pendidikan & Dakwah', '2026-07-10', 'Pengadaan Buku Pelajaran & Kitab Santri', 'Penyediaan sarana belajar santri awal tahun ajaran baru', 8500000.00, 'Disetujui', NULL, '2026-07-14 03:10:16'),
(2, 'Divisi Sosial & Humas', '2026-07-12', 'Kegiatan Bakti Sosial & Donor Darah Masyarakat', 'Pelaksanaan Baksos Rutin triwulan bersama warga sekitar', 6000000.00, 'Diajukan', NULL, '2026-07-14 03:10:16'),
(3, 'Divisi Sarana & Prasarana', '2026-07-14', 'Pembelian Generator Listrik (Genset Cadangan 5KVA)', 'Pengadaan daya listrik darurat untuk kompleks yayasan', 15000000.00, 'Diajukan', NULL, '2026-07-14 03:10:16');

-- --------------------------------------------------------

--
-- Table structure for table `divisi_laporan`
--

CREATE TABLE `divisi_laporan` (
  `id` int(11) NOT NULL,
  `divisi_nama` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `judul_program` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `file_laporan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `divisi_laporan`
--

INSERT INTO `divisi_laporan` (`id`, `divisi_nama`, `tanggal`, `judul_program`, `deskripsi`, `file_laporan`, `created_at`) VALUES
(1, 'Divisi Pendidikan & Dakwah', '2026-07-01', 'Laporan Pelaksanaan Kajian Rutin Pekanan & Tabligh Akbar', 'Program berjalan lancar dihadiri lebih dari 300 jamaah dengan total dana terealisasi 100%.', NULL, '2026-07-14 03:10:16'),
(2, 'Divisi Sosial & Humas', '2026-06-28', 'Laporan Penyaluran Paket Sembako Ramadhan & Idul Adha', 'Penyaluran 150 paket sembako kepada dhuafa di lingkungan sekitar yayasan.', NULL, '2026-07-14 03:10:16');

-- --------------------------------------------------------

--
-- Table structure for table `dokumen_konten`
--

CREATE TABLE `dokumen_konten` (
  `id` int(11) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `bab_ke` int(11) NOT NULL,
  `judul_bab` varchar(150) NOT NULL,
  `konten` text DEFAULT NULL,
  `last_updated_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dokumen_konten`
--

INSERT INTO `dokumen_konten` (`id`, `kategori`, `bab_ke`, `judul_bab`, `konten`, `last_updated_by`, `updated_at`) VALUES
(1, 'ad_art', 1, 'NAMA, WAKTU DAN KEDUDUKAN', '<p>Isi dari Bab 1 (NAMA, WAKTU DAN KEDUDUKAN) belum ditulis.</p>', NULL, '2026-07-07 11:07:50'),
(2, 'ad_art', 2, 'ASAS DAN TUJUAN', '<p>Isi dari Bab 2 (ASAS DAN TUJUAN) belum ditulis.</p>', NULL, '2026-07-07 11:07:50'),
(3, 'ad_art', 3, 'KEGIATAN YAYASAN', '<p>Isi dari Bab 3 (KEGIATAN YAYASAN) belum ditulis.</p>', NULL, '2026-07-07 11:07:50'),
(4, 'ad_art', 4, 'KEKAYAAN YAYASAN', '<p>Isi dari Bab 4 (KEKAYAAN YAYASAN) belum ditulis.</p>', NULL, '2026-07-07 11:07:50'),
(5, 'ad_art', 5, 'ORGAN YAYASAN', '<p>Isi dari Bab 5 (ORGAN YAYASAN) belum ditulis.</p>', NULL, '2026-07-07 11:07:50'),
(6, 'ad_art', 6, 'PEMBUBARAN YAYASAN', '<p>Isi dari Bab 6 (PEMBUBARAN YAYASAN) belum ditulis.</p>', NULL, '2026-07-07 11:07:50'),
(7, 'ad_art', 7, 'PENUTUP', '<p>Isi dari Bab 7 (PENUTUP) belum ditulis.</p>', NULL, '2026-07-07 11:07:50'),
(8, 'buku_besar', 1, 'PENDAHULUAN', '<p>Isi dari Bab 1 (PENDAHULUAN) belum ditulis.</p>', NULL, '2026-07-07 11:07:50'),
(9, 'buku_besar', 2, 'KEBIJAKAN AKUNTANSI', '<p>Isi dari Bab 2 (KEBIJAKAN AKUNTANSI) belum ditulis.</p>', NULL, '2026-07-07 11:07:50'),
(10, 'buku_besar', 3, 'ASET', '<p>Isi dari Bab 3 (ASET) belum ditulis.</p>', NULL, '2026-07-07 11:07:50'),
(11, 'buku_besar', 4, 'KEWAJIBAN', '<p>Isi dari Bab 4 (KEWAJIBAN) belum ditulis.</p>', NULL, '2026-07-07 11:07:50'),
(12, 'buku_besar', 5, 'EKUITAS', '<p>Isi dari Bab 5 (EKUITAS) belum ditulis.</p>', NULL, '2026-07-07 11:07:50'),
(13, 'buku_besar', 6, 'PENDAPATAN DAN BEBAN', '<p>Isi dari Bab 6 (PENDAPATAN DAN BEBAN) belum ditulis.</p>', NULL, '2026-07-07 11:07:50'),
(14, 'buku_besar', 7, 'PENUTUP', '<p>Isi dari Bab 7 (PENUTUP) belum ditulis.</p>', NULL, '2026-07-07 11:07:50'),
(17, 'sop_keuangan', 1, 'Ketentuan Umum & Prinsip Pengelolaan Keuangan', '<h3><strong>1. Prinsip Utama</strong></h3><p><br></p><p>Pengelolaan keuangan Yayasan At-Taqwa berlandaskan pada prinsip <strong>transparansi, akuntabilitas, efektivitas, dan kehati-hatian (prudential)</strong> sesuai dengan syariat Islam dan regulasi keuangan organisasi nirlaba (ISAK 35).</p><p><br></p><h3><strong>2. Wewenang Pengelolaan Dana</strong></h3><p><br></p><p>Setiap pengeluaran kas dan pemindahbukuan rekening wajib mendapatkan verifikasi dari BPH Keuangan serta persetujuan tertulis dari Ketua Yayasan.</p>', 1, '2026-07-14 20:23:33'),
(18, 'sop_keuangan', 2, 'Prosedur Penerimaan & Penyetoran Dana (Infaq/Sedekah/Zakat)', '<h3><strong>1. Alur Penerimaan Tunai &amp; Transfer</strong></h3><p>Petugas penerima kas wajib menerbitkan Kwitansi Resmi Yayasan At-Taqwa berstempel resmi kepada pihak donatur.</p><p><br></p><h3><strong>2. Penyetoran Kas ke Bank</strong></h3><p>Seluruh dana tunai hasil penerimaan harian wajib disetorkan ke rekening resmi yayasan paling lambat <strong>1x24 jam</strong> kerja untuk meminimalisir risiko penyimpan kas tunai berlebih.</p>', 1, '2026-07-14 20:23:50'),
(19, 'sop_keuangan', 3, 'Prosedur Pengajuan & Realisasi Anggaran Divisi', '<h3><strong>1. Pengajuan Proposal &amp; Rencana Anggaran (RAB)</strong></h3><p>Setiap Kepala Divisi wajib mengajukan Formulir Pengajuan Anggaran minimal <strong>5 hari kerja</strong> sebelum pelaksanaan kegiatan.</p><p><br></p><h3><strong>2. Laporan Pertanggungjawaban (LPJ)</strong></h3><p>Penyerahan LPJ disertai nota/bukti transaksi sah wajib diserahkan kepada BPH Keuangan paling lambat <strong>7 hari kalender</strong> setelah kegiatan selesai.</p>', 1, '2026-07-14 20:24:16'),
(20, 'sop_keuangan', 4, 'Pelaporan Keuangan & Auditing Berkala (ISAK 35)', '<p><strong>1. Laporan Bulanan &amp; Tahunan. </strong></p><p>BPH Keuangan menyusun Laporan Posisi Keuangan, Laporan Aktivitas, Laporan Arus Kas, dan Catatan atas Laporan Keuangan (CaLK) secara rutin bulanan dan tahunan.</p><p><br></p><p><strong>2. Audit Keuangan. </strong></p><p>Audit eksternal dapat dilakukan sewaktu-waktu atas rekomendasi Dewan Pengawas dan persetujuan Dewan Pembina.</p>', 1, '2026-07-14 20:25:24'),
(21, 'sop_administrasi', 1, 'Tata Kelola Persuratan & Penomoran Surat Resmi', '<h3>1. Format &amp; Kop Surat</h3><p>Seluruh surat keluar instansi wajib menggunakan Kop Surat Resmi Yayasan At-Taqwa yang dikonfigurasi melalui sistem aplikasi.</p><p><br></p><h3>2. Kodefikasi Penomoran Surat</h3><p>Format penomoran surat keluar mengikuti standar: <code>[NomorUrut]/YAT-[KodeJenis]/[BulanRomawi]/[Tahun]</code> (contoh: <code>015/YAT-UND/VII/2026</code> untuk undangan rapat).</p>', 1, '2026-07-14 21:07:04'),
(22, 'sop_administrasi', 2, 'Pengelolaan Pelaksanaan Rapat & Risalah Notulensi', '<h3>1. Penerbitan Undangan Rapat</h3><p>Undangan rapat (Pembina, Pengawas, BPH, atau Divisi) diterbitkan dan didistribusikan minimal 3 hari sebelum rapat dilaksanakan.</p><p><br></p><h3>2. Dokumentasi Notulensi Rapat</h3><p>Setiap rapat wajib dihadiri oleh Notulis yang mencatat risalah rapat, daftar hadir, dan lembar keputusan yang diunggah ke dalam sistem aplikasi yayasan.</p>', 1, '2026-07-14 21:06:56'),
(23, 'sop_administrasi', 3, 'Manajemen Inventaris Aset & Pemeliharaan Fasilitas', '<h3>1. Pencatatan Aset Baru</h3><p>Setiap barang/fasilitas baru bernilai di atas Rp 500.000 wajib dicatat ke dalam Master Aset Yayasan dan diberi Label Kode Inventaris.</p><p><br></p><h3>2. Pemeliharaan &amp; Audit Fisik</h3><p>Pemeriksaan kondisi fisik inventaris dilakukan secara berkala tiap kuartal oleh Divisi Sarana &amp; Prasarana bersama Dewan Pengawas.</p>', 1, '2026-07-14 21:06:47'),
(24, 'sop_administrasi', 4, 'Pengarsipan Legalitas & Aksesibilitas Dokumen', '<h3>1. Kerahasiaan Dokumen</h3><p>Dokumen Akta Pendirian, SK Kemenkumham, Sertifikat Tanah/Wakaf, dan IMB disimpan di brankas arsip utama dengan akses terbatas pada Ketua Yayasan dan Pembina.</p><p><br></p><h3>2. Salinan Digital</h3><p>Salinan digital wajib diunggah pada repositori aplikasi untuk memudahkan verifikasi administrasi harian.</p>', 1, '2026-07-14 21:06:37');

-- --------------------------------------------------------

--
-- Table structure for table `jamaah_keaktifan_log`
--

CREATE TABLE `jamaah_keaktifan_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `kepanitiaan_id` int(11) DEFAULT NULL,
  `aktivitas` varchar(255) NOT NULL,
  `poin` int(11) DEFAULT 0,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jamaah_keaktifan_log`
--

INSERT INTO `jamaah_keaktifan_log` (`id`, `user_id`, `kepanitiaan_id`, `aktivitas`, `poin`, `tanggal`) VALUES
(1, 5, 1, 'Bergabung dalam Panitia Peringatan Isra Miraj 1448 H sebagai Ketua Panitia', 25, '2026-07-21 13:46:36'),
(2, 5, 1, 'Bergabung dalam Panitia Peringatan Isra Miraj 1448 H sebagai Ketua', 25, '2026-07-21 13:47:25');

-- --------------------------------------------------------

--
-- Table structure for table `kas`
--

CREATE TABLE `kas` (
  `id` int(11) NOT NULL,
  `jenis` enum('pemasukan','pengeluaran') NOT NULL,
  `kategori_dana_id` int(11) DEFAULT NULL,
  `nominal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `keterangan` text DEFAULT NULL,
  `tanggal` date NOT NULL,
  `periode_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kas`
--

INSERT INTO `kas` (`id`, `jenis`, `kategori_dana_id`, `nominal`, `keterangan`, `tanggal`, `periode_id`, `created_at`, `updated_at`) VALUES
(1, 'pemasukan', 6, 8100000.00, 'Pemasukan kotak amal Jumat', '2026-05-01', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(2, 'pemasukan', 15, 6050000.00, 'Terima dana zakat dari Hamba Allah', '2026-05-01', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(3, 'pemasukan', 11, 5850000.00, 'Pemasukan kotak amal Jumat', '2026-05-06', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(4, 'pemasukan', 13, 9850000.00, 'Pemasukan kotak amal Jumat', '2026-05-07', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(5, 'pengeluaran', 13, 480000.00, 'Biaya kebersihan dan tagihan PLN/PDAM', '2026-05-09', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(6, 'pemasukan', 13, 3700000.00, 'Pemasukan kotak amal Jumat', '2026-05-15', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(7, 'pengeluaran', 9, 980000.00, 'Biaya kebersihan dan tagihan PLN/PDAM', '2026-05-16', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(8, 'pemasukan', 6, 3500000.00, 'Pemasukan kotak amal Jumat', '2026-05-18', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(9, 'pengeluaran', 5, 640000.00, 'Biaya kebersihan dan tagihan PLN/PDAM', '2026-05-21', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(10, 'pemasukan', 17, 5600000.00, 'Pemasukan kotak amal Jumat', '2026-05-26', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(11, 'pengeluaran', 15, 360000.00, 'Penyaluran zakat untuk 5 mustahik desa', '2026-05-28', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(12, 'pengeluaran', 13, 180000.00, 'Biaya kebersihan dan tagihan PLN/PDAM', '2026-06-04', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(13, 'pengeluaran', 5, 180000.00, 'Biaya kebersihan dan tagihan PLN/PDAM', '2026-06-12', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(14, 'pemasukan', 17, 6850000.00, 'Pemasukan kotak amal Jumat', '2026-06-13', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(15, 'pengeluaran', 13, 680000.00, 'Biaya kebersihan dan tagihan PLN/PDAM', '2026-06-17', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(16, 'pemasukan', 5, 9000000.00, 'Pemasukan kotak amal Jumat', '2026-06-19', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(17, 'pemasukan', 8, 6050000.00, 'Pemasukan kotak amal Jumat', '2026-06-19', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(18, 'pemasukan', 4, 2800000.00, 'Terima dana zakat dari Hamba Allah', '2026-06-20', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(19, 'pemasukan', 17, 7950000.00, 'Pemasukan kotak amal Jumat', '2026-06-20', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(20, 'pemasukan', 5, 9350000.00, 'Pemasukan kotak amal Jumat', '2026-06-23', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(21, 'pemasukan', 6, 6600000.00, 'Pemasukan kotak amal Jumat', '2026-06-28', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(22, 'pengeluaran', 12, 720000.00, 'Biaya kebersihan dan tagihan PLN/PDAM', '2026-07-03', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(23, 'pemasukan', 14, 6950000.00, 'Terima dana zakat dari Hamba Allah', '2026-07-06', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(24, 'pemasukan', 11, 2150000.00, 'Pemasukan kotak amal Jumat', '2026-07-10', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(25, 'pemasukan', 6, 8200000.00, 'Pemasukan kotak amal Jumat', '2026-07-10', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(26, 'pengeluaran', 11, 520000.00, 'Biaya kebersihan dan tagihan PLN/PDAM', '2026-07-14', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(27, 'pemasukan', 13, 900000.00, 'Pemasukan kotak amal Jumat', '2026-07-14', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(28, 'pemasukan', 6, 4800000.00, 'Pemasukan kotak amal Jumat', '2026-07-15', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(29, 'pemasukan', 18, 9850000.00, 'Pemasukan kotak amal Jumat', '2026-07-15', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(30, 'pemasukan', 4, 4450000.00, 'Terima dana zakat dari Hamba Allah', '2026-07-16', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(31, 'pemasukan', 13, 3250000.00, 'Pemasukan kotak amal Jumat', '2026-07-18', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(32, 'pemasukan', 11, 4850000.00, 'Pemasukan kotak amal Jumat', '2026-07-23', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25'),
(33, 'pemasukan', 12, 4100000.00, 'Pemasukan kotak amal Jumat', '2026-07-27', 1, '2026-07-09 06:24:33', '2026-07-09 06:37:25');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_aset`
--

CREATE TABLE `kategori_aset` (
  `id` int(11) NOT NULL,
  `kode_kategori` varchar(50) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_aset`
--

INSERT INTO `kategori_aset` (`id`, `kode_kategori`, `nama_kategori`, `keterangan`, `created_at`) VALUES
(1, 'ELK-VII-2026', 'Elektronik', 'Barang elektronik seperti komputer, AC, sound system', '2026-07-06 14:25:48'),
(2, 'MBL', 'Mebel', 'Lemari, meja, kursi, karpet', '2026-07-06 14:25:48'),
(3, 'KND', 'Kendaraan', 'Mobil ambulan, motor operasional', '2026-07-06 14:25:48'),
(4, 'TNH', 'Tanah dan Bangunan', 'Aset berupa tanah, gedung, dan bangunan permanen', '2026-07-08 18:26:59'),
(5, 'IBD-VII-2026', 'Perlengkapan Ibadah', 'Karpet, mimbar, mukena, sajadah, dll', '2026-07-08 18:26:59');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_berita`
--

CREATE TABLE `kategori_berita` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_berita`
--

INSERT INTO `kategori_berita` (`id`, `nama_kategori`, `deskripsi`) VALUES
(1, 'Berita', 'Berita apa saja yang bersifat keilmuan dalam bidang apapun terkait yayasan dan seluruh program kerjanya'),
(2, 'Pengumuman', 'Pengumuman dari yayasan atau organ bagiannya untuk jamaah'),
(3, 'Artikel', 'Artkel apa saja yang bersifat keilmuan dalam bidang apapun terkait yayasan dan seluruh program kerjanya'),
(5, 'Laporan', 'Laporan kegiatan semua organ yayasan yang sifatnya langsung dan tidak terperinci berupa liputan'),
(6, 'Halaman', 'Halaman digunakan untuk menampilkan informasi atau berita di tampilan web untuk publik/umum');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_dana`
--

CREATE TABLE `kategori_dana` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `jenis` enum('tanpa_pembatasan','dengan_pembatasan') NOT NULL DEFAULT 'tanpa_pembatasan',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_dana`
--

INSERT INTO `kategori_dana` (`id`, `nama_kategori`, `jenis`, `keterangan`, `created_at`) VALUES
(1, 'Infaq Operasional', 'tanpa_pembatasan', 'Infaq umum untuk operasional harian', '2026-07-08 13:32:07'),
(2, 'Infaq Pembangunan', 'dengan_pembatasan', 'Infaq khusus untuk pembangunan fisik', '2026-07-08 13:32:07'),
(3, 'Infaq Anak Yatim', 'dengan_pembatasan', 'Infaq khusus untuk anak yatim', '2026-07-08 13:32:07'),
(4, 'Zakat', 'dengan_pembatasan', 'Dana zakat yang harus disalurkan sesuai asnaf', '2026-07-08 13:32:07'),
(5, 'Sumbangan Tidak Terikat', 'tanpa_pembatasan', 'Penerimaan dana bebas yang tidak memiliki batasan penggunaan', '2026-07-08 13:46:34'),
(6, 'Hasil Usaha dan Jasa', 'tanpa_pembatasan', 'Penerimaan dari kegiatan usaha yayasan atau jasa pelayanan', '2026-07-08 13:46:34'),
(7, 'Wakaf Tunai', 'dengan_pembatasan', 'Dana pokok wakaf yang tidak boleh berkurang nilainya', '2026-07-08 13:46:34'),
(8, 'Hibah Terikat', 'dengan_pembatasan', 'Hibah dari donatur untuk proyek/kegiatan spesifik tertentu', '2026-07-08 13:46:34'),
(9, 'Kotak Amal / Tromol Umum', 'tanpa_pembatasan', 'Penerimaan dari kotak amal yang tidak ditentukan peruntukannya (operasional rutin).', '2026-07-08 15:39:45'),
(10, 'Infaq / Sedekah Umum', 'tanpa_pembatasan', 'Penerimaan infaq/sedekah bebas yang tidak terikat peruntukannya.', '2026-07-08 15:39:45'),
(11, 'Hasil Usaha dan Persewaan', 'tanpa_pembatasan', 'Penerimaan dari kegiatan usaha mandiri yayasan atau sewa aset (gedung, dll).', '2026-07-08 15:39:45'),
(12, 'Jasa Giro / Bagi Hasil Bank', 'tanpa_pembatasan', 'Penerimaan dari hasil penempatan dana di bank (bagi hasil/jasa giro).', '2026-07-08 15:39:45'),
(13, 'Hibah Tidak Mengikat', 'tanpa_pembatasan', 'Bantuan/Hibah dari pemerintah atau instansi yang tidak memiliki syarat penggunaan spesifik.', '2026-07-08 15:39:45'),
(14, 'Zakat Fitrah', 'dengan_pembatasan', 'Dana zakat fitrah yang wajib disalurkan kepada asnaf tertentu pada waktu tertentu.', '2026-07-08 15:39:45'),
(15, 'Zakat Maal', 'dengan_pembatasan', 'Dana zakat harta yang wajib disalurkan kepada 8 asnaf.', '2026-07-08 15:39:45'),
(16, 'Infaq Pembangunan / Renovasi', 'dengan_pembatasan', 'Infaq yang dikhususkan donatur untuk pembangunan atau perbaikan fisik.', '2026-07-08 15:39:45'),
(17, 'Fidyah dan Kifarat', 'dengan_pembatasan', 'Dana fidyah dan kifarat yang harus disalurkan kepada fakir miskin.', '2026-07-08 15:39:45'),
(18, 'Dana Qurban / Aqiqah', 'dengan_pembatasan', 'Penerimaan dana khusus untuk pelaksanaan pemotongan hewan qurban atau aqiqah.', '2026-07-08 15:39:45'),
(19, 'Sumbangan Bencana Alam', 'dengan_pembatasan', 'Dana titipan donatur khusus untuk disalurkan ke korban bencana tertentu.', '2026-07-08 15:39:45');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_program`
--

CREATE TABLE `kategori_program` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(150) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_program`
--

INSERT INTO `kategori_program` (`id`, `nama_kategori`, `keterangan`, `created_at`) VALUES
(1, 'Pembina', 'Kegiatan Pembina Yayasan', '2026-07-08 13:57:43'),
(2, 'Pengawas', 'Kegiatan dewan pengawas yayasan', '2026-07-08 13:58:08'),
(3, 'Ketua', 'Program kegiatan ketua yayasan', '2026-07-08 13:58:39'),
(4, 'Sekretaris', 'Program kegiatan sekretaris yayasan', '2026-07-08 13:59:39'),
(5, 'Bendahara', 'Program kegiatan bendahara yayasan', '2026-07-08 13:58:59'),
(6, 'Humas dan Kemitraan', 'Hubungan masyarakat dan kemitraan', '2026-07-07 21:16:11'),
(7, 'Aset dan Rumah Tangga', 'Pembangunan, rehabilitasi, renovasi, pengadaan, perbaikan, pemusnahan aset-aset yayasan', '2026-07-08 13:41:57'),
(8, 'Pendidikan dan remaja masjid', 'Program beasiswa, pelatihan, dan bimbingan belajar untuk anak-anak dan pembinaan remaja masjid', '2026-07-06 14:44:44'),
(9, 'Sosial dan Pemberdayaan Ekonomi', 'Program bantuan sosial, santunan, dan kemanusiaan serta unit usaha yayasan', '2026-07-06 14:44:44'),
(10, 'BSO - Ketakmiran', 'Badan Semi Otonom -  Ketakmiran:  Program kajian, perayaan hari besar Islam, dan ibadah harian, mingguan, bulanan, tahunan', '2026-07-06 14:44:44'),
(11, 'BSO - Taman Pendidikan Alqur\'an', 'Badan Semi Otonom - Taman Pendidikan Alqur\'an', '2026-07-08 13:50:25');

-- --------------------------------------------------------

--
-- Table structure for table `kepanitiaan`
--

CREATE TABLE `kepanitiaan` (
  `id` int(11) NOT NULL,
  `nama_kepanitiaan` varchar(150) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `target_anggaran` decimal(15,2) DEFAULT 0.00,
  `petty_cash_limit` decimal(15,2) DEFAULT 0.00,
  `status` enum('perencanaan','berjalan','lpj_review','selesai') DEFAULT 'perencanaan',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kepanitiaan`
--

INSERT INTO `kepanitiaan` (`id`, `nama_kepanitiaan`, `slug`, `deskripsi`, `tanggal_mulai`, `tanggal_selesai`, `target_anggaran`, `petty_cash_limit`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Panitia Peringatan Isra Miraj 1448 H', 'isra-miraj-1448h', 'Kepanitiaan Ad Hoc penyelenggaraan peringatan Isra Miraj & Santunan Anak Yatim Jamaah At-Taqwa.', '2026-07-24', '2026-07-31', 15000000.00, 2500000.00, 'berjalan', NULL, '2026-07-21 06:58:36', '2026-07-21 06:58:36'),
(2, 'Panitia Amaliah Ramadhan & Idul Fitri 1447 H', 'ramadhan-idulfitri-1447h', 'Kepanitiaan Khusus Rangkaian Kegiatan Buka Puasa Bersama, Tarawih, Zakat Fitrah & Shalat Idul Fitri.', '2026-06-21', '2026-07-16', 50000000.00, 5000000.00, 'selesai', NULL, '2026-07-21 06:58:36', '2026-07-21 06:58:36');

-- --------------------------------------------------------

--
-- Table structure for table `keuangan_periode`
--

CREATE TABLE `keuangan_periode` (
  `id` int(11) NOT NULL,
  `tahun` int(11) NOT NULL,
  `saldo_awal_kas` decimal(15,2) DEFAULT 0.00,
  `status_buku` enum('buka','tutup') DEFAULT 'buka',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keuangan_periode`
--

INSERT INTO `keuangan_periode` (`id`, `tahun`, `saldo_awal_kas`, `status_buku`, `updated_at`) VALUES
(1, 2026, 14500000.00, 'buka', '2026-07-09 18:38:05'),
(2, 2025, 8545000.00, 'buka', '2026-07-09 18:38:38'),
(3, 2024, 0.00, 'buka', '2026-07-09 19:58:46');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `link`, `is_read`, `created_at`) VALUES
(1, NULL, 'Pembaruan Sistem', 'Fitur notifikasi baru saja diaktifkan. Klik di sini untuk melihat pengaturan sistem.', '/attaqwa/settings', 1, '2026-07-06 09:41:36'),
(2, NULL, 'Berita Baru Diterbitkan', 'Terdapat berita baru di portal website.', '/attaqwa/berita', 1, '2026-07-06 09:41:36');

-- --------------------------------------------------------

--
-- Table structure for table `organ_yayasan`
--

CREATE TABLE `organ_yayasan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(50) NOT NULL,
  `tipe` enum('pembina','pengurus','pengawas') NOT NULL,
  `kontak` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `organ_yayasan`
--

INSERT INTO `organ_yayasan` (`id`, `nama`, `jabatan`, `tipe`, `kontak`, `created_at`) VALUES
(1, 'H. Ahmad', 'Ketua Pembina', 'pembina', NULL, '2026-07-04 03:19:06'),
(2, 'Budi Santoso', 'Ketua Pengurus', 'pengurus', NULL, '2026-07-04 03:19:06'),
(3, 'Siti Aminah', 'Bendahara', 'pengurus', NULL, '2026-07-04 03:19:06'),
(4, 'Dr. Haryanto', 'Ketua Pengawas', 'pengawas', NULL, '2026-07-04 03:19:06');

-- --------------------------------------------------------

--
-- Table structure for table `panitia_alur_kerja`
--

CREATE TABLE `panitia_alur_kerja` (
  `id` int(11) NOT NULL,
  `kepanitiaan_id` int(11) NOT NULL,
  `tahapan` enum('persiapan','pelaksanaan','pasca_kegiatan') DEFAULT 'persiapan',
  `nama_tugas` varchar(200) NOT NULL,
  `deskripsi_kebutuhan` text DEFAULT NULL,
  `penanggung_jawab_id` int(11) DEFAULT NULL,
  `tenggat_waktu` date DEFAULT NULL,
  `status` enum('pending','proses','selesai') DEFAULT 'pending',
  `prioritas` enum('rendah','sedang','tinggi') DEFAULT 'sedang',
  `anggaran_estimasi` decimal(15,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `panitia_alur_kerja`
--

INSERT INTO `panitia_alur_kerja` (`id`, `kepanitiaan_id`, `tahapan`, `nama_tugas`, `deskripsi_kebutuhan`, `penanggung_jawab_id`, `tenggat_waktu`, `status`, `prioritas`, `anggaran_estimasi`, `created_at`) VALUES
(1, 1, 'persiapan', 'Pengurusan Izin & Undangan Penceramah', 'Menghubungi Ustadz penceramah & sebar undangan ke RT/RW', NULL, '2026-07-25', 'proses', 'tinggi', 500000.00, '2026-07-21 06:58:36'),
(2, 1, 'pelaksanaan', 'Gladi Bersih & Setting Sound', 'Memastikan panggung, penerangan & sound system siap H-1', NULL, '2026-07-29', 'pending', 'tinggi', 1000000.00, '2026-07-21 06:58:36');

-- --------------------------------------------------------

--
-- Table structure for table `panitia_dokumentasi`
--

CREATE TABLE `panitia_dokumentasi` (
  `id` int(11) NOT NULL,
  `kepanitiaan_id` int(11) NOT NULL,
  `tahapan` enum('persiapan','pelaksanaan','pasca_kegiatan') DEFAULT 'pelaksanaan',
  `judul_kegiatan` varchar(200) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `file_media_path` varchar(255) DEFAULT NULL,
  `tipe_file` enum('gambar','dokumen','video_link') DEFAULT 'gambar',
  `berita_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `panitia_dokumentasi`
--

INSERT INTO `panitia_dokumentasi` (`id`, `kepanitiaan_id`, `tahapan`, `judul_kegiatan`, `deskripsi`, `file_media_path`, `tipe_file`, `berita_id`, `created_at`) VALUES
(1, 1, 'persiapan', 'Rapat Pembentukan Kepanitiaan', 'Suasana rapat koordinasi pertama pengurus dan jamaah ad hoc.', NULL, 'gambar', NULL, '2026-07-21 06:58:36');

-- --------------------------------------------------------

--
-- Table structure for table `panitia_kebutuhan`
--

CREATE TABLE `panitia_kebutuhan` (
  `id` int(11) NOT NULL,
  `kepanitiaan_id` int(11) NOT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `jumlah` int(11) DEFAULT 1,
  `satuan` varchar(50) DEFAULT 'unit',
  `estimasi_biaya` decimal(15,2) DEFAULT 0.00,
  `status_pemenuhan` enum('belum','dipinjam','dibeli','tersedia') DEFAULT 'belum',
  `sumber_aset` enum('inventaris_masjid','sewa','pembelian_baru','pinjaman_jamaah') DEFAULT 'inventaris_masjid',
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `panitia_kebutuhan`
--

INSERT INTO `panitia_kebutuhan` (`id`, `kepanitiaan_id`, `nama_barang`, `jumlah`, `satuan`, `estimasi_biaya`, `status_pemenuhan`, `sumber_aset`, `catatan`, `created_at`) VALUES
(1, 1, 'Kursi Lipat', 100, 'unit', 0.00, 'tersedia', 'inventaris_masjid', NULL, '2026-07-21 06:58:36'),
(2, 1, 'Spanduk / Banner Utama 4x2m', 2, 'buah', 350000.00, 'dibeli', 'pembelian_baru', NULL, '2026-07-21 06:58:36');

-- --------------------------------------------------------

--
-- Table structure for table `panitia_keuangan`
--

CREATE TABLE `panitia_keuangan` (
  `id` int(11) NOT NULL,
  `kepanitiaan_id` int(11) NOT NULL,
  `tipe` enum('pemasukan','pengeluaran') NOT NULL,
  `sumber_jenis` enum('donasi_jamaah','kas_utama_yayasan','petty_cash','sponsor','belanja_kebutuhan','operasional','lainnya') DEFAULT 'petty_cash',
  `nama_donatur` varchar(150) DEFAULT NULL,
  `nominal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tanggal` date NOT NULL,
  `keterangan` text DEFAULT NULL,
  `bukti_transaksi` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `panitia_keuangan`
--

INSERT INTO `panitia_keuangan` (`id`, `kepanitiaan_id`, `tipe`, `sumber_jenis`, `nama_donatur`, `nominal`, `tanggal`, `keterangan`, `bukti_transaksi`, `created_by`, `created_at`) VALUES
(1, 1, 'pemasukan', 'donasi_jamaah', 'H. Ahmad Syarif', 5000000.00, '2026-07-21', 'Donasi awal untuk acara Isra Miraj', NULL, NULL, '2026-07-21 06:58:36'),
(2, 1, 'pemasukan', 'kas_utama_yayasan', NULL, 3000000.00, '2026-07-21', 'Subsidi operasional dari Kas Utama Yayasan', NULL, NULL, '2026-07-21 06:58:36'),
(3, 1, 'pengeluaran', 'petty_cash', NULL, 450000.00, '2026-07-21', 'Pembelian konsumsi dan air mineral rapat koordinasi 1', NULL, NULL, '2026-07-21 06:58:36'),
(4, 1, 'pengeluaran', 'belanja_kebutuhan', NULL, 1200000.00, '2026-07-21', 'Sewa sound system dan panggung mini', NULL, NULL, '2026-07-21 06:58:36');

-- --------------------------------------------------------

--
-- Table structure for table `panitia_rapat`
--

CREATE TABLE `panitia_rapat` (
  `id` int(11) NOT NULL,
  `kepanitiaan_id` int(11) NOT NULL,
  `judul_rapat` varchar(200) NOT NULL,
  `tanggal_rapat` datetime NOT NULL,
  `lokasi` varchar(150) DEFAULT 'Masjid At-Taqwa',
  `agenda` text DEFAULT NULL,
  `notulensi` text DEFAULT NULL,
  `pimpinan_rapat_id` int(11) DEFAULT NULL,
  `notulis_id` int(11) DEFAULT NULL,
  `daftar_hadir_json` text DEFAULT NULL,
  `berita_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `panitia_rapat`
--

INSERT INTO `panitia_rapat` (`id`, `kepanitiaan_id`, `judul_rapat`, `tanggal_rapat`, `lokasi`, `agenda`, `notulensi`, `pimpinan_rapat_id`, `notulis_id`, `daftar_hadir_json`, `berita_id`, `created_at`) VALUES
(1, 1, 'Rapat Koordinasi Perdana', '2026-07-21 08:58:36', 'Ruang Rapat Masjid', 'Pembagian tugas dan penetapan anggaran awal', 'Hasil rapat menyetujui susunan panitia, pembukaan donasi jamaah, dan batas petty cash operasional. Rapat dipimpin oleh Ketua Panitia.', NULL, NULL, NULL, 23, '2026-07-21 06:58:36');

-- --------------------------------------------------------

--
-- Table structure for table `panitia_susunan`
--

CREATE TABLE `panitia_susunan` (
  `id` int(11) NOT NULL,
  `kepanitiaan_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `jabatan` varchar(100) NOT NULL DEFAULT 'Anggota',
  `tugas_peran` text DEFAULT NULL,
  `status_keaktifan` enum('aktif','inaktif') DEFAULT 'aktif',
  `poin_keaktifan` int(11) DEFAULT 10,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `panitia_susunan`
--

INSERT INTO `panitia_susunan` (`id`, `kepanitiaan_id`, `user_id`, `jabatan`, `tugas_peran`, `status_keaktifan`, `poin_keaktifan`, `created_at`) VALUES
(1, 1, 2, 'Ketua Panitia', 'Tugas utama sebagai Ketua Panitia', 'aktif', 25, '2026-07-21 06:58:36'),
(2, 1, 8, 'Sekretaris', 'Tugas utama sebagai Sekretaris', 'aktif', 25, '2026-07-21 06:58:36'),
(3, 1, 7, 'Bendahara', 'Tugas utama sebagai Bendahara', 'aktif', 25, '2026-07-21 06:58:36'),
(4, 1, 5, 'Ketua', '', 'aktif', 25, '2026-07-21 13:46:36');

-- --------------------------------------------------------

--
-- Table structure for table `pembina_agenda`
--

CREATE TABLE `pembina_agenda` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` enum('Terjadwal','Selesai','Batal') DEFAULT 'Terjadwal',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembina_agenda`
--

INSERT INTO `pembina_agenda` (`id`, `tanggal`, `judul`, `deskripsi`, `status`, `created_at`) VALUES
(1, '2026-07-20', 'Kunjungan Lapangan & Peninjauan Aset Yayasan', 'Peninjauan fisik gedung madrasah dan fasilitas kesehatan baru bersama Dewan Pembina.', 'Terjadwal', '2026-07-14 03:10:16'),
(2, '2026-07-12', 'Review Laporan Keuangan Tahunan & Auditing Pihak Ketiga', 'Pemeriksaan hasil audit independen keuangan yayasan tahun berjalan.', 'Selesai', '2026-07-14 03:10:16'),
(3, '2026-07-05', 'Penetapan Kebijakan Strategis Pengembangan SDM', 'Perumusan regulasi baru sistem penggajian dan tunjangan guru/pegawai.', 'Selesai', '2026-07-14 03:10:16');

-- --------------------------------------------------------

--
-- Table structure for table `pembina_rapat`
--

CREATE TABLE `pembina_rapat` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `tempat` varchar(255) NOT NULL,
  `agenda` text NOT NULL,
  `status` enum('Terjadwal','Selesai','Batal') DEFAULT 'Terjadwal',
  `file_dokumen` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembina_rapat`
--

INSERT INTO `pembina_rapat` (`id`, `tanggal`, `waktu`, `tempat`, `agenda`, `status`, `file_dokumen`, `created_at`) VALUES
(1, '2026-07-15', '09:00:00', 'Ruang Rapat Utama Gedung Pembina', 'Rapat Pleno Evaluasi Semester I & Pengawasan Program (Ref Surat: 015/YAT-UND/VII/2026)', 'Terjadwal', NULL, '2026-07-14 03:10:16'),
(2, '2026-06-10', '13:30:00', 'Aula Utama Yayasan At-Taqwa', 'Pengesahan Rencana Pembangunan Pusat Dakwah & Pendidikan', 'Selesai', NULL, '2026-07-14 03:10:16');

-- --------------------------------------------------------

--
-- Table structure for table `pengawas_catatan`
--

CREATE TABLE `pengawas_catatan` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `periode` varchar(50) NOT NULL,
  `catatan` text NOT NULL,
  `file_dokumen` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengawas_catatan`
--

INSERT INTO `pengawas_catatan` (`id`, `tanggal`, `periode`, `catatan`, `file_dokumen`, `created_at`) VALUES
(1, '2026-07-02', 'Kuartal II 2026', 'Laporan Hasil Pengawasan Operasional: Pengelolaan sistem kas operasional berjalan baik, efisiensi anggaran mencapai 92%.', NULL, '2026-07-14 03:10:16'),
(2, '2026-04-05', 'Kuartal I 2026', 'Pemeriksaan Fisik Aset & Inventaris: Ditemukan 2 unit komputer di sekretariat membutuhkan pemeliharaan teknis.', NULL, '2026-07-14 03:10:16');

-- --------------------------------------------------------

--
-- Table structure for table `pengawas_konsultasi`
--

CREATE TABLE `pengawas_konsultasi` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `topik` varchar(255) NOT NULL,
  `masukan` text NOT NULL,
  `status` enum('Pending','Ditinjau','Diimplementasikan') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengawas_konsultasi`
--

INSERT INTO `pengawas_konsultasi` (`id`, `tanggal`, `topik`, `masukan`, `status`, `created_at`) VALUES
(1, '2026-07-11', 'Peningkatan Akuntabilitas Pengadaan Barang & Aset Yayasan', 'Disarankan untuk menerapkan SOP verifikasi 3 vendor pada setiap pengadaan aset di atas Rp 10.000.000.', '', '2026-07-14 03:10:16'),
(2, '2026-07-08', 'Digitalisasi Sistem Manajemen Keuangan & Perinventarisan', 'Diperlukan integrasi pelaporan arus kas divisi secara bulanan otomatis pada aplikasi web.', 'Diimplementasikan', '2026-07-14 03:10:16'),
(3, '2026-07-14', 'Evaluasi Kepatuhan Legalitas & Perizinan Yayasan', 'Perlu pembaruan dokumen IMB dan operasional panti asuhan serta madrasah.', 'Pending', '2026-07-14 03:10:16');

-- --------------------------------------------------------

--
-- Table structure for table `periode_kepengurusan`
--

CREATE TABLE `periode_kepengurusan` (
  `id` int(11) NOT NULL,
  `nama_periode` varchar(100) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `status` enum('berjalan','arsip','rencana') DEFAULT 'rencana',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `periode_kepengurusan`
--

INSERT INTO `periode_kepengurusan` (`id`, `nama_periode`, `tanggal_mulai`, `tanggal_selesai`, `status`, `created_at`) VALUES
(1, 'Periode 2022 - 2027', '2022-09-29', '2027-12-31', 'berjalan', '2026-07-05 03:16:48'),
(2, 'Periode 2017-2022', '2022-09-29', '2027-09-29', 'arsip', '2026-07-05 03:38:58');

-- --------------------------------------------------------

--
-- Table structure for table `program`
--

CREATE TABLE `program` (
  `id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL DEFAULT 3,
  `periode_id` int(11) DEFAULT NULL,
  `nama_program` varchar(150) NOT NULL,
  `kategori` enum('sosial','kemanusiaan','keagamaan') NOT NULL,
  `status` enum('rencana','berjalan','selesai') DEFAULT 'rencana',
  `pic` varchar(150) DEFAULT NULL,
  `tanggal_pelaksanaan` date DEFAULT NULL,
  `anggaran` decimal(15,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `program`
--

INSERT INTO `program` (`id`, `kategori_id`, `periode_id`, `nama_program`, `kategori`, `status`, `pic`, `tanggal_pelaksanaan`, `anggaran`, `created_at`, `keterangan`) VALUES
(1, 9, 1, 'Beasiswa Pendidikan Anak Yatim dan Fakir Miskin', 'sosial', 'selesai', 'Bu Syarifuddin', '2026-07-17', 5000000.00, '2026-07-04 03:19:06', 'Memberikan santunan tambahan bekal sekolah (uang pendaftaran, SPP, kebutuhan sekolah dan lain-lainnya.'),
(2, 9, 1, 'Tanggap Bencana Banjir', 'sosial', 'selesai', 'Ketua Dewan Pembina', '2026-04-21', 15000000.00, '2026-07-04 03:19:06', 'Memberikan santunan korban banjir di wilayah terdampak'),
(3, 8, 1, 'Pengajian Rutin Remaja Masjid', 'keagamaan', 'rencana', 'Mas Hilmi', '2026-07-09', 200000.00, '2026-07-04 03:19:06', 'Rutinan malam jumat remaja masjid'),
(4, 9, 1, 'Santunan Anak Yatim', 'sosial', 'rencana', 'Ibu Ambar', '2026-07-31', 12000000.00, '2026-07-04 11:03:07', 'Santunan anak yatim di awal tahun ajaran baru masuk sekolah'),
(5, 9, 1, 'Santunan Janda dan Fakir Miskin', 'sosial', 'rencana', 'Bu Sri Yoyod', '2026-08-01', 24000000.00, '2026-07-04 11:03:57', 'Santunan sembako untuk janda dan fakir miskin di wilayah RW 07'),
(6, 6, 1, 'Pelatihan Administrasi Keuangan', 'sosial', 'rencana', 'Abdul Ghofur', '2026-09-22', 1000000.00, '2026-07-07 15:31:16', 'untuk seluruh anggota yayasan'),
(7, 10, 1, 'PHBI Maulid Nabi 1448 H', 'sosial', 'berjalan', 'Ustadz Jamil, S.Pd.I.', '2026-09-12', 2000000.00, '2026-07-07 15:32:10', 'Kegiatan PHBI Maulid Nabi dengan pelaksana ketakmiran'),
(8, 11, 1, 'Haflah Akhirussanah', 'sosial', 'rencana', 'Pak Hafizh (Kepala TPQ)', '2026-12-30', 5000000.00, '2026-07-08 06:53:38', 'Kegiatan tutup tahun pembekajaran TPQ');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `permissions` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`, `description`, `permissions`, `created_at`) VALUES
(1, 'superadmin', 'Administrator Utama dengan hak akses penuh 100%', '{\"dashboard_view\":true,\"dashboard_manage\":true,\"pengurus_view\":true,\"pengurus_manage\":true,\"pembina_view\":true,\"pembina_manage\":true,\"pengawas_view\":true,\"pengawas_manage\":true,\"pembina_agenda_view\":true,\"pembina_agenda_manage\":true,\"pembina_rapat_view\":true,\"pembina_rapat_manage\":true,\"pengawas_konsultasi_view\":true,\"pengawas_konsultasi_manage\":true,\"pengawas_catatan_view\":true,\"pengawas_catatan_manage\":true,\"bph_rapat_view\":true,\"bph_rapat_manage\":true,\"bph_anggaran_view\":true,\"bph_anggaran_manage\":true,\"divisi_anggaran_view\":true,\"divisi_anggaran_manage\":true,\"divisi_laporan_view\":true,\"divisi_laporan_manage\":true,\"dokumen_view\":true,\"dokumen_manage\":true,\"dokumen_ad_art_view\":true,\"dokumen_ad_art_manage\":true,\"dokumen_buku_besar_view\":true,\"dokumen_buku_besar_manage\":true,\"dokumen_sop_view\":true,\"dokumen_sop_manage\":true,\"berita_view\":true,\"berita_manage\":true,\"kategori_berita_view\":true,\"kategori_berita_manage\":true,\"program_view\":true,\"program_manage\":true,\"kategori_program_view\":true,\"kategori_program_manage\":true,\"aset_view\":true,\"aset_manage\":true,\"kategori_aset_view\":true,\"kategori_aset_manage\":true,\"keuangan_view\":true,\"keuangan_manage\":true,\"kategori_dana_view\":true,\"kategori_dana_manage\":true,\"laporan_view\":true,\"laporan_manage\":true,\"persuratan_view\":true,\"persuratan_manage\":true,\"surat_masuk_view\":true,\"surat_masuk_manage\":true,\"surat_keluar_view\":true,\"surat_keluar_manage\":true,\"pembuatan_surat_view\":true,\"pembuatan_surat_manage\":true,\"pengaturan_view\":true,\"pengaturan_manage\":true,\"users_view\":true,\"users_manage\":true,\"roles_view\":true,\"roles_manage\":true,\"periode_view\":true,\"periode_manage\":true,\"settings_view\":true,\"settings_manage\":true}', '2026-07-08 00:21:01'),
(2, 'admin', 'Administrator Operasional & Pengelolaan Sistem', '{\"dashboard_view\":true,\"dashboard_manage\":true,\"pengurus_view\":true,\"pengurus_manage\":true,\"pembina_view\":true,\"pembina_manage\":true,\"pengawas_view\":true,\"pengawas_manage\":true,\"pembina_agenda_view\":true,\"pembina_agenda_manage\":true,\"pembina_rapat_view\":true,\"pembina_rapat_manage\":true,\"pengawas_konsultasi_view\":true,\"pengawas_konsultasi_manage\":true,\"pengawas_catatan_view\":true,\"pengawas_catatan_manage\":true,\"bph_rapat_view\":true,\"bph_rapat_manage\":true,\"bph_anggaran_view\":true,\"bph_anggaran_manage\":true,\"divisi_anggaran_view\":true,\"divisi_anggaran_manage\":true,\"divisi_laporan_view\":true,\"divisi_laporan_manage\":true,\"dokumen_view\":true,\"dokumen_manage\":true,\"dokumen_ad_art_view\":true,\"dokumen_ad_art_manage\":true,\"dokumen_buku_besar_view\":true,\"dokumen_buku_besar_manage\":true,\"dokumen_sop_view\":true,\"dokumen_sop_manage\":true,\"berita_view\":true,\"berita_manage\":true,\"kategori_berita_view\":true,\"kategori_berita_manage\":true,\"program_view\":true,\"program_manage\":true,\"kategori_program_view\":true,\"kategori_program_manage\":true,\"aset_view\":true,\"aset_manage\":true,\"kategori_aset_view\":true,\"kategori_aset_manage\":true,\"keuangan_view\":true,\"keuangan_manage\":true,\"kategori_dana_view\":true,\"kategori_dana_manage\":true,\"laporan_view\":true,\"laporan_manage\":true,\"persuratan_view\":true,\"persuratan_manage\":true,\"surat_masuk_view\":true,\"surat_masuk_manage\":true,\"surat_keluar_view\":true,\"surat_keluar_manage\":true,\"pembuatan_surat_view\":true,\"pembuatan_surat_manage\":true,\"pengaturan_view\":true,\"pengaturan_manage\":true,\"users_view\":true,\"users_manage\":true,\"roles_view\":true,\"roles_manage\":false,\"periode_view\":true,\"periode_manage\":true,\"settings_view\":true,\"settings_manage\":false,\"halaman_view\":true,\"halaman_manage\":true,\"kepanitiaan_view\":true,\"kepanitiaan_manage\":true}', '2026-07-08 00:21:01'),
(3, 'pembina', 'Dewan Pembina (Pengawasan Tertinggi & Tata Kelola)', '{\"dashboard_view\":true,\"dashboard_manage\":false,\"pengurus_view\":true,\"pengurus_manage\":false,\"pembina_view\":true,\"pembina_manage\":true,\"pengawas_view\":true,\"pengawas_manage\":false,\"pembina_agenda_view\":true,\"pembina_agenda_manage\":true,\"pembina_rapat_view\":true,\"pembina_rapat_manage\":true,\"pengawas_konsultasi_view\":false,\"pengawas_konsultasi_manage\":false,\"pengawas_catatan_view\":false,\"pengawas_catatan_manage\":false,\"bph_rapat_view\":true,\"bph_rapat_manage\":false,\"bph_anggaran_view\":true,\"bph_anggaran_manage\":false,\"divisi_anggaran_view\":false,\"divisi_anggaran_manage\":false,\"divisi_laporan_view\":true,\"divisi_laporan_manage\":false,\"dokumen_view\":true,\"dokumen_manage\":false,\"dokumen_ad_art_view\":true,\"dokumen_ad_art_manage\":false,\"dokumen_buku_besar_view\":true,\"dokumen_buku_besar_manage\":true,\"dokumen_sop_view\":true,\"dokumen_sop_manage\":false,\"berita_view\":true,\"berita_manage\":false,\"kategori_berita_view\":false,\"kategori_berita_manage\":false,\"program_view\":true,\"program_manage\":false,\"kategori_program_view\":false,\"kategori_program_manage\":false,\"aset_view\":true,\"aset_manage\":false,\"kategori_aset_view\":false,\"kategori_aset_manage\":false,\"keuangan_view\":true,\"keuangan_manage\":false,\"kategori_dana_view\":false,\"kategori_dana_manage\":false,\"laporan_view\":true,\"laporan_manage\":false,\"persuratan_view\":true,\"persuratan_manage\":false,\"surat_masuk_view\":false,\"surat_masuk_manage\":false,\"surat_keluar_view\":false,\"surat_keluar_manage\":false,\"pembuatan_surat_view\":false,\"pembuatan_surat_manage\":false,\"pengaturan_view\":false,\"pengaturan_manage\":false,\"users_view\":false,\"users_manage\":false,\"roles_view\":false,\"roles_manage\":false,\"periode_view\":false,\"periode_manage\":false,\"settings_view\":false,\"settings_manage\":false}', '2026-07-08 00:21:01'),
(4, 'pengawas', 'Dewan Pengawas (Audit Operasional & Keuangan)', '{\"dashboard_view\":true,\"dashboard_manage\":false,\"pengurus_view\":true,\"pengurus_manage\":false,\"pembina_view\":false,\"pembina_manage\":false,\"pengawas_view\":true,\"pengawas_manage\":true,\"pembina_agenda_view\":false,\"pembina_agenda_manage\":false,\"pembina_rapat_view\":false,\"pembina_rapat_manage\":false,\"pengawas_konsultasi_view\":true,\"pengawas_konsultasi_manage\":true,\"pengawas_catatan_view\":true,\"pengawas_catatan_manage\":true,\"bph_rapat_view\":true,\"bph_rapat_manage\":false,\"bph_anggaran_view\":true,\"bph_anggaran_manage\":false,\"divisi_anggaran_view\":true,\"divisi_anggaran_manage\":false,\"divisi_laporan_view\":true,\"divisi_laporan_manage\":false,\"dokumen_view\":true,\"dokumen_manage\":false,\"dokumen_ad_art_view\":true,\"dokumen_ad_art_manage\":false,\"dokumen_buku_besar_view\":false,\"dokumen_buku_besar_manage\":false,\"dokumen_sop_view\":true,\"dokumen_sop_manage\":false,\"berita_view\":true,\"berita_manage\":false,\"kategori_berita_view\":false,\"kategori_berita_manage\":false,\"program_view\":true,\"program_manage\":false,\"kategori_program_view\":false,\"kategori_program_manage\":false,\"aset_view\":true,\"aset_manage\":false,\"kategori_aset_view\":false,\"kategori_aset_manage\":false,\"keuangan_view\":true,\"keuangan_manage\":false,\"kategori_dana_view\":true,\"kategori_dana_manage\":false,\"laporan_view\":true,\"laporan_manage\":false,\"persuratan_view\":true,\"persuratan_manage\":false,\"surat_masuk_view\":true,\"surat_masuk_manage\":false,\"surat_keluar_view\":true,\"surat_keluar_manage\":false,\"pembuatan_surat_view\":false,\"pembuatan_surat_manage\":false,\"pengaturan_view\":false,\"pengaturan_manage\":false,\"users_view\":true,\"users_manage\":false,\"roles_view\":false,\"roles_manage\":false,\"periode_view\":false,\"periode_manage\":false,\"settings_view\":false,\"settings_manage\":false}', '2026-07-08 00:21:01'),
(5, 'ketua', 'Ketua Pengurus / Yayasan (Otoritas Utama Operasional)', '{\"dashboard_view\":true,\"dashboard_manage\":true,\"pengurus_view\":true,\"pengurus_manage\":true,\"pembina_view\":true,\"pembina_manage\":true,\"pengawas_view\":true,\"pengawas_manage\":true,\"pembina_agenda_view\":true,\"pembina_agenda_manage\":true,\"pembina_rapat_view\":true,\"pembina_rapat_manage\":true,\"pengawas_konsultasi_view\":true,\"pengawas_konsultasi_manage\":true,\"pengawas_catatan_view\":true,\"pengawas_catatan_manage\":true,\"bph_rapat_view\":true,\"bph_rapat_manage\":true,\"bph_anggaran_view\":true,\"bph_anggaran_manage\":true,\"divisi_anggaran_view\":true,\"divisi_anggaran_manage\":true,\"divisi_laporan_view\":true,\"divisi_laporan_manage\":true,\"dokumen_view\":true,\"dokumen_manage\":true,\"dokumen_ad_art_view\":true,\"dokumen_ad_art_manage\":true,\"dokumen_buku_besar_view\":true,\"dokumen_buku_besar_manage\":true,\"dokumen_sop_view\":true,\"dokumen_sop_manage\":true,\"berita_view\":true,\"berita_manage\":true,\"kategori_berita_view\":true,\"kategori_berita_manage\":true,\"program_view\":true,\"program_manage\":true,\"kategori_program_view\":true,\"kategori_program_manage\":true,\"aset_view\":true,\"aset_manage\":true,\"kategori_aset_view\":true,\"kategori_aset_manage\":true,\"keuangan_view\":true,\"keuangan_manage\":true,\"kategori_dana_view\":true,\"kategori_dana_manage\":true,\"laporan_view\":true,\"laporan_manage\":true,\"persuratan_view\":true,\"persuratan_manage\":true,\"surat_masuk_view\":true,\"surat_masuk_manage\":true,\"surat_keluar_view\":true,\"surat_keluar_manage\":true,\"pembuatan_surat_view\":true,\"pembuatan_surat_manage\":true,\"pengaturan_view\":true,\"pengaturan_manage\":true,\"users_view\":true,\"users_manage\":true,\"roles_view\":true,\"roles_manage\":false,\"periode_view\":true,\"periode_manage\":true,\"settings_view\":true,\"settings_manage\":false}', '2026-07-08 00:21:01'),
(6, 'sekretaris', 'Sekretaris (Persuratan, Dokumen, & Notulensi Rapat)', '{\"dashboard_view\":true,\"dashboard_manage\":false,\"pengurus_view\":true,\"pengurus_manage\":false,\"pembina_view\":false,\"pembina_manage\":false,\"pengawas_view\":false,\"pengawas_manage\":false,\"pembina_agenda_view\":false,\"pembina_agenda_manage\":false,\"pembina_rapat_view\":false,\"pembina_rapat_manage\":false,\"pengawas_konsultasi_view\":false,\"pengawas_konsultasi_manage\":false,\"pengawas_catatan_view\":false,\"pengawas_catatan_manage\":false,\"bph_rapat_view\":true,\"bph_rapat_manage\":true,\"bph_anggaran_view\":false,\"bph_anggaran_manage\":false,\"divisi_anggaran_view\":false,\"divisi_anggaran_manage\":false,\"divisi_laporan_view\":false,\"divisi_laporan_manage\":false,\"dokumen_view\":true,\"dokumen_manage\":true,\"dokumen_ad_art_view\":true,\"dokumen_ad_art_manage\":true,\"dokumen_buku_besar_view\":true,\"dokumen_buku_besar_manage\":true,\"dokumen_sop_view\":true,\"dokumen_sop_manage\":true,\"berita_view\":true,\"berita_manage\":true,\"kategori_berita_view\":true,\"kategori_berita_manage\":true,\"program_view\":true,\"program_manage\":false,\"kategori_program_view\":false,\"kategori_program_manage\":false,\"aset_view\":false,\"aset_manage\":false,\"kategori_aset_view\":false,\"kategori_aset_manage\":false,\"keuangan_view\":false,\"keuangan_manage\":false,\"kategori_dana_view\":false,\"kategori_dana_manage\":false,\"laporan_view\":false,\"laporan_manage\":false,\"persuratan_view\":true,\"persuratan_manage\":true,\"surat_masuk_view\":true,\"surat_masuk_manage\":true,\"surat_keluar_view\":true,\"surat_keluar_manage\":true,\"pembuatan_surat_view\":true,\"pembuatan_surat_manage\":true,\"pengaturan_view\":true,\"pengaturan_manage\":false,\"users_view\":true,\"users_manage\":true,\"roles_view\":false,\"roles_manage\":false,\"periode_view\":true,\"periode_manage\":false,\"settings_view\":false,\"settings_manage\":false}', '2026-07-08 00:21:01'),
(7, 'bendahara', 'Bendahara (Pencatatan Keuangan & Anggaran Organ)', '{\"dashboard_view\":true,\"dashboard_manage\":false,\"pengurus_view\":true,\"pengurus_manage\":false,\"pembina_view\":false,\"pembina_manage\":false,\"pengawas_view\":false,\"pengawas_manage\":false,\"pembina_agenda_view\":false,\"pembina_agenda_manage\":false,\"pembina_rapat_view\":false,\"pembina_rapat_manage\":false,\"pengawas_konsultasi_view\":false,\"pengawas_konsultasi_manage\":false,\"pengawas_catatan_view\":false,\"pengawas_catatan_manage\":false,\"bph_rapat_view\":false,\"bph_rapat_manage\":false,\"bph_anggaran_view\":true,\"bph_anggaran_manage\":true,\"divisi_anggaran_view\":true,\"divisi_anggaran_manage\":true,\"divisi_laporan_view\":true,\"divisi_laporan_manage\":false,\"dokumen_view\":false,\"dokumen_manage\":false,\"dokumen_ad_art_view\":false,\"dokumen_ad_art_manage\":false,\"dokumen_buku_besar_view\":false,\"dokumen_buku_besar_manage\":false,\"dokumen_sop_view\":false,\"dokumen_sop_manage\":false,\"berita_view\":true,\"berita_manage\":true,\"kategori_berita_view\":false,\"kategori_berita_manage\":false,\"program_view\":true,\"program_manage\":true,\"kategori_program_view\":false,\"kategori_program_manage\":false,\"aset_view\":true,\"aset_manage\":true,\"kategori_aset_view\":true,\"kategori_aset_manage\":true,\"keuangan_view\":true,\"keuangan_manage\":true,\"kategori_dana_view\":true,\"kategori_dana_manage\":true,\"laporan_view\":true,\"laporan_manage\":true,\"persuratan_view\":true,\"persuratan_manage\":false,\"surat_masuk_view\":false,\"surat_masuk_manage\":false,\"surat_keluar_view\":false,\"surat_keluar_manage\":false,\"pembuatan_surat_view\":true,\"pembuatan_surat_manage\":true,\"pengaturan_view\":true,\"pengaturan_manage\":false,\"users_view\":true,\"users_manage\":false,\"roles_view\":false,\"roles_manage\":false,\"periode_view\":false,\"periode_manage\":false,\"settings_view\":false,\"settings_manage\":false}', '2026-07-08 00:21:01'),
(8, 'anggota', 'Jamaah & Anggota Umum Yayasan Attaqwa', '{\"dashboard_view\":true,\"dashboard_manage\":false,\"pengurus_view\":false,\"pengurus_manage\":false,\"pembina_view\":false,\"pembina_manage\":false,\"pengawas_view\":false,\"pengawas_manage\":false,\"pembina_agenda_view\":false,\"pembina_agenda_manage\":false,\"pembina_rapat_view\":false,\"pembina_rapat_manage\":false,\"pengawas_konsultasi_view\":false,\"pengawas_konsultasi_manage\":false,\"pengawas_catatan_view\":false,\"pengawas_catatan_manage\":false,\"bph_rapat_view\":false,\"bph_rapat_manage\":false,\"bph_anggaran_view\":false,\"bph_anggaran_manage\":false,\"divisi_anggaran_view\":false,\"divisi_anggaran_manage\":false,\"divisi_laporan_view\":false,\"divisi_laporan_manage\":false,\"dokumen_view\":false,\"dokumen_manage\":false,\"dokumen_ad_art_view\":false,\"dokumen_ad_art_manage\":false,\"dokumen_buku_besar_view\":false,\"dokumen_buku_besar_manage\":false,\"dokumen_sop_view\":false,\"dokumen_sop_manage\":false,\"berita_view\":false,\"berita_manage\":false,\"kategori_berita_view\":false,\"kategori_berita_manage\":false,\"program_view\":false,\"program_manage\":false,\"kategori_program_view\":false,\"kategori_program_manage\":false,\"aset_view\":false,\"aset_manage\":false,\"kategori_aset_view\":false,\"kategori_aset_manage\":false,\"keuangan_view\":false,\"keuangan_manage\":false,\"kategori_dana_view\":false,\"kategori_dana_manage\":false,\"laporan_view\":false,\"laporan_manage\":false,\"persuratan_view\":false,\"persuratan_manage\":false,\"surat_masuk_view\":false,\"surat_masuk_manage\":false,\"surat_keluar_view\":false,\"surat_keluar_manage\":false,\"pembuatan_surat_view\":false,\"pembuatan_surat_manage\":false,\"pengaturan_view\":false,\"pengaturan_manage\":false,\"users_view\":false,\"users_manage\":false,\"roles_view\":false,\"roles_manage\":false,\"periode_view\":false,\"periode_manage\":false,\"settings_view\":false,\"settings_manage\":false,\"halaman_view\":false,\"halaman_manage\":false}', '2026-07-08 00:21:01'),
(9, 'divisi', 'Koordinator & Anggota Divisi Pelaksana Program', '{\"dashboard_view\":true,\"dashboard_manage\":false,\"pengurus_view\":true,\"pengurus_manage\":false,\"pembina_view\":false,\"pembina_manage\":false,\"pengawas_view\":false,\"pengawas_manage\":false,\"pembina_agenda_view\":false,\"pembina_agenda_manage\":false,\"pembina_rapat_view\":false,\"pembina_rapat_manage\":false,\"pengawas_konsultasi_view\":false,\"pengawas_konsultasi_manage\":false,\"pengawas_catatan_view\":false,\"pengawas_catatan_manage\":false,\"bph_rapat_view\":true,\"bph_rapat_manage\":false,\"bph_anggaran_view\":false,\"bph_anggaran_manage\":false,\"divisi_anggaran_view\":true,\"divisi_anggaran_manage\":true,\"divisi_laporan_view\":true,\"divisi_laporan_manage\":true,\"dokumen_view\":true,\"dokumen_manage\":false,\"dokumen_ad_art_view\":true,\"dokumen_ad_art_manage\":false,\"dokumen_buku_besar_view\":true,\"dokumen_buku_besar_manage\":false,\"dokumen_sop_view\":true,\"dokumen_sop_manage\":false,\"berita_view\":true,\"berita_manage\":true,\"kategori_berita_view\":false,\"kategori_berita_manage\":false,\"program_view\":true,\"program_manage\":true,\"kategori_program_view\":true,\"kategori_program_manage\":true,\"aset_view\":true,\"aset_manage\":false,\"kategori_aset_view\":false,\"kategori_aset_manage\":false,\"keuangan_view\":false,\"keuangan_manage\":false,\"kategori_dana_view\":false,\"kategori_dana_manage\":false,\"laporan_view\":false,\"laporan_manage\":false,\"persuratan_view\":false,\"persuratan_manage\":false,\"surat_masuk_view\":false,\"surat_masuk_manage\":false,\"surat_keluar_view\":false,\"surat_keluar_manage\":false,\"pembuatan_surat_view\":true,\"pembuatan_surat_manage\":true,\"pengaturan_view\":false,\"pengaturan_manage\":false,\"users_view\":false,\"users_manage\":false,\"roles_view\":false,\"roles_manage\":false,\"periode_view\":false,\"periode_manage\":false,\"settings_view\":false,\"settings_manage\":false}', '2026-07-08 00:21:01');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('alamat', 'Perumahan Palem Pertiwi BK, Menganti, Gresik 61174'),
('deskripsi_yayasan', 'Menuju masjid yang bermanfaat untuk umat yang lebih berdaya dan bermartabat'),
('email', 'yapp.gresik@gmail.com'),
('format_nomor_surat', ''),
('google_client_id', '936157083715-mbgfji3appa0i2di1jium6pfa710e4uj.apps.googleusercontent.com'),
('google_client_secret', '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'),
('kop_alamat', 'Perumahan Palem Pertiwi BK, Menganti, Gresik 61174'),
('kop_kontak', '082139521312 | yapp.gresik@gmail.com'),
('kop_yayasan', 'Yayasan Attaqwa Palem Pertiwi'),
('logo_bg_color', 'white'),
('logo_display_style', 'logo_saja'),
('logo_url', 'public/uploads/settings/logo_1783907544.jpg'),
('nama_yayasan', 'Yayasan Attaqwa Palem Pertiwi'),
('rekening_donasi', ''),
('telepon', '082139521312');

-- --------------------------------------------------------

--
-- Table structure for table `sk_arsip`
--

CREATE TABLE `sk_arsip` (
  `id` int(11) NOT NULL,
  `periode_id` int(11) NOT NULL,
  `judul_sk` varchar(255) NOT NULL,
  `file_url` varchar(255) NOT NULL,
  `jenis_sk` varchar(100) DEFAULT 'Pengangkatan',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `surat_keluar`
--

CREATE TABLE `surat_keluar` (
  `id` int(11) NOT NULL,
  `periode_id` int(11) NOT NULL,
  `nomor_surat` varchar(100) NOT NULL,
  `tanggal_surat` date NOT NULL,
  `tujuan` varchar(255) NOT NULL,
  `perihal` text NOT NULL,
  `jenis_surat` varchar(100) NOT NULL DEFAULT 'Umum',
  `file_lampiran` varchar(255) DEFAULT NULL,
  `isi_arsip` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surat_keluar`
--

INSERT INTO `surat_keluar` (`id`, `periode_id`, `nomor_surat`, `tanggal_surat`, `tujuan`, `perihal`, `jenis_surat`, `file_lampiran`, `isi_arsip`, `created_at`, `updated_at`) VALUES
(1, 1, '015/YAT-UND/VII/2026', '2026-07-01', 'Seluruh Anggota Dewan Pembina', 'Undangan Rapat Pleno Evaluasi Semester I & Pengawasan Program', 'Undangan', NULL, 'Undangan Rapat Pleno Evaluasi Semester I Pembina dan Pengawas Yayasan At-Taqwa.', '2026-07-14 03:10:16', '2026-07-14 03:10:16'),
(2, 1, '018/YAT-UND/VII/2026', '2026-07-05', 'Pengurus BPH & Kepala Divisi', 'Undangan Rapat Koordinasi Anggaran & Program Kerja Semester II', 'Undangan', NULL, 'Undangan Rapat Koordinasi BPH mengenai Penyusunan Anggaran dan Laporan Kegiatan Divisi.', '2026-07-14 03:10:16', '2026-07-14 03:10:16'),
(3, 1, '022/YAT-UND/VII/2026', '2026-07-10', 'Tim Pengawas Keuangan & Operasional', 'Undangan Rapat Pengawasan Berkala & Konsultasi Manajerial', 'Undangan', NULL, 'Undangan Rapat Pengawasan dan Konsultasi Berkala Dewan Pengawas Yayasan.', '2026-07-14 03:10:16', '2026-07-14 03:10:16');

-- --------------------------------------------------------

--
-- Table structure for table `surat_masuk`
--

CREATE TABLE `surat_masuk` (
  `id` int(11) NOT NULL,
  `periode_id` int(11) NOT NULL,
  `nomor_surat` varchar(100) NOT NULL,
  `tanggal_surat` date NOT NULL,
  `tanggal_terima` date NOT NULL,
  `pengirim` varchar(255) NOT NULL,
  `perihal` text NOT NULL,
  `file_lampiran` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT 'anggota',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `google_id` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `avatar_url` text DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `nik` varchar(50) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `gender` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `address_domicile` text DEFAULT NULL,
  `marital_status` enum('Belum Menikah','Menikah','Janda/Duda') DEFAULT NULL,
  `education_last` enum('SD','SMP','SMA/SMK','D3','S1','S2','S3','Tidak Sekolah') DEFAULT NULL,
  `profession` varchar(100) DEFAULT NULL,
  `income_range` enum('< 1 Juta','1 - 3 Juta','3 - 5 Juta','5 - 10 Juta','> 10 Juta') DEFAULT NULL,
  `dependent_count` int(11) DEFAULT 0,
  `socio_economic_status` enum('Muzakki','Munfiq','Mustahik') DEFAULT 'Muzakki',
  `mustahik_category` enum('Fakir','Miskin','Amil','Mualaf','Riqab','Gharim','Fisabilillah','Ibnu Sabil') DEFAULT NULL,
  `house_ownership` enum('Milik Sendiri','Sewa/Kontrak','Numpang/Menumpang','Rumah Dinas') DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `admin_notes` text DEFAULT NULL,
  `address_kk` text DEFAULT NULL,
  `rt` varchar(20) DEFAULT NULL,
  `rw` varchar(20) DEFAULT NULL,
  `kelurahan` varchar(100) DEFAULT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `kabupaten_kota` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`, `google_id`, `email`, `full_name`, `avatar_url`, `phone_number`, `nik`, `birth_date`, `gender`, `address_domicile`, `marital_status`, `education_last`, `profession`, `income_range`, `dependent_count`, `socio_economic_status`, `mustahik_category`, `house_ownership`, `updated_at`, `admin_notes`, `address_kk`, `rt`, `rw`, `kelurahan`, `kecamatan`, `kabupaten_kota`) VALUES
(1, 'superadmin', '$2y$10$0mFzSEXhyb/4KWBTWWDO4.yMKZiIfj55JkjhtJgQsOKG0XMiziNe2', 'superadmin', '2026-07-04 03:37:13', 'google_732151731', 'abdul.gempur@gmail.com', 'abdul gempur', 'https://lh3.googleusercontent.com/a/default-avatar', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'Muzakki', NULL, NULL, '2026-07-16 06:03:15', '', NULL, NULL, NULL, NULL, NULL, NULL),
(2, 'admin1', '$2y$10$c7D.5s2c3bu2J3j/raLg4uGFYgA8iHqsjqmowHinP2f6KkFlx.DcO', 'admin', '2026-07-04 03:37:13', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'Muzakki', NULL, NULL, '2026-07-15 23:30:25', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(3, 'pembina1', '$2y$10$c7D.5s2c3bu2J3j/raLg4uGFYgA8iHqsjqmowHinP2f6KkFlx.DcO', 'pembina', '2026-07-04 03:37:13', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Laki-laki', NULL, 'Menikah', 'S1', 'Pensiunan', '3 - 5 Juta', 4, 'Muzakki', NULL, 'Milik Sendiri', '2026-07-22 06:17:08', '', NULL, '04', '07', 'Pelemwatu', 'Menganti', 'Gresik'),
(4, 'pengawas1', '$2y$10$c7D.5s2c3bu2J3j/raLg4uGFYgA8iHqsjqmowHinP2f6KkFlx.DcO', 'pengawas', '2026-07-04 03:37:13', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Laki-laki', NULL, 'Menikah', 'S2', 'Tenaga Kependidikan', '5 - 10 Juta', 0, 'Muzakki', NULL, 'Milik Sendiri', '2026-07-22 06:13:18', '', NULL, '05', '07', 'Pelemwatu', 'Menganti', 'Gresik'),
(5, 'ketua1', '$2y$10$c7D.5s2c3bu2J3j/raLg4uGFYgA8iHqsjqmowHinP2f6KkFlx.DcO', 'ketua', '2026-07-04 03:37:13', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Laki-laki', NULL, 'Menikah', 'S1', NULL, '5 - 10 Juta', 0, 'Muzakki', NULL, 'Milik Sendiri', '2026-07-22 06:18:35', '', NULL, '07', '07', 'Pelemwatu', 'Menganti', NULL),
(6, 'sekretaris1', '$2y$10$c7D.5s2c3bu2J3j/raLg4uGFYgA8iHqsjqmowHinP2f6KkFlx.DcO', 'sekretaris', '2026-07-04 03:37:13', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Laki-laki', NULL, 'Menikah', 'SMA/SMK', NULL, '3 - 5 Juta', 0, 'Muzakki', NULL, 'Milik Sendiri', '2026-07-22 06:17:35', '', NULL, '06', '07', 'Pelemwatu', 'Menganti', 'Gresik'),
(7, 'bendahara1', '$2y$10$c7D.5s2c3bu2J3j/raLg4uGFYgA8iHqsjqmowHinP2f6KkFlx.DcO', 'bendahara', '2026-07-04 03:37:13', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Laki-laki', NULL, 'Menikah', 'S1', NULL, '5 - 10 Juta', 0, 'Muzakki', NULL, 'Milik Sendiri', '2026-07-22 06:09:04', '', NULL, '03', '07', 'Pelemwatu', 'Menganti', 'Gresik'),
(8, 'anggota1', '$2y$10$c7D.5s2c3bu2J3j/raLg4uGFYgA8iHqsjqmowHinP2f6KkFlx.DcO', 'anggota', '2026-07-04 03:37:13', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Laki-laki', NULL, 'Menikah', 'SMA/SMK', NULL, '3 - 5 Juta', 0, 'Muzakki', NULL, 'Milik Sendiri', '2026-07-22 06:16:00', '', NULL, '02', '07', 'Pelemwatu', 'Menganti', 'Gresik'),
(9, 'divisi_sosial', '$2y$10$c7D.5s2c3bu2J3j/raLg4uGFYgA8iHqsjqmowHinP2f6KkFlx.DcO', 'divisi', '2026-07-04 03:37:13', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Perempuan', NULL, NULL, 'SMA/SMK', NULL, '1 - 3 Juta', 0, 'Muzakki', NULL, 'Milik Sendiri', '2026-07-22 06:11:04', '', NULL, '05', '07', 'Pelemwatu', 'Menganti', 'Gresik'),
(10, 'divisi_dakwah', '$2y$10$c7D.5s2c3bu2J3j/raLg4uGFYgA8iHqsjqmowHinP2f6KkFlx.DcO', 'divisi', '2026-07-04 03:37:13', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Perempuan', NULL, 'Menikah', NULL, NULL, NULL, 0, 'Muzakki', NULL, NULL, '2026-07-22 06:07:27', '', NULL, '01', '07', NULL, NULL, NULL),
(11, 'gempurabdulghofur', '$2y$10$2hnb2IWx0J5h4sp4QoSgjOI2o5bNg8qkKQ/YjMBkVitHorBRmIpxm', 'anggota', '2026-07-17 06:22:55', 'google_0bef13d53dfb3add', 'gempur.abdul.ghofur@gmail.com', 'abdul ghofur', 'https://lh3.googleusercontent.com/a/default-avatar', NULL, NULL, NULL, 'Laki-laki', NULL, 'Menikah', 'S1', 'Guru', '3 - 5 Juta', 3, 'Muzakki', NULL, 'Milik Sendiri', '2026-07-21 16:17:39', '', NULL, '07', '07', 'Pelemwatu', 'Menganti', 'Gresik'),
(12, 'yappgresik', '$2y$10$n8OWQ1h.TKQ88cEmp2HCLOfSf7Pnby5oKtWLuEsLZs9jGzCys/QKW', 'admin', '2026-07-17 06:48:14', '100425447865718305654', 'yapp.gresik@gmail.com', 'Yayasan Attaqwa', 'https://lh3.googleusercontent.com/a/ACg8ocJBdxAgnTkpiWfFmyXETzPIXBhFrW4DikfJcUPn_i3VIfbrvnw=s96-c', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'Muzakki', NULL, NULL, '2026-07-17 06:51:36', '', NULL, NULL, NULL, NULL, NULL, NULL),
(13, 'pujiantoro', '$2y$10$NoNbxIxprxYoVwhBJb8bgewjmEGCg/QnUMsgvpq1.3t.3OzWIefr6', 'anggota', '2026-07-21 13:43:18', 'google_6ef1fe9882921b6e', 'pujiantoro45@gmail.com', 'Pujiantoro', 'https://lh3.googleusercontent.com/a/default-avatar', NULL, NULL, NULL, 'Laki-laki', NULL, 'Menikah', NULL, NULL, NULL, 0, 'Muzakki', NULL, NULL, '2026-07-21 13:44:10', '', NULL, '06', '07', 'Pelemwatu', 'Menganti', 'Gresik'),
(14, 'nastraazzura', '$2y$10$VM/16PI9VtpujN6BZgeuP.hp.uwK5WbrgI48/FWWEYMR4ZTTasPqC', 'anggota', '2026-07-21 13:51:19', '117896933117301985293', 'nastraazzura@gmail.com', 'Nastra Azzura', 'https://lh3.googleusercontent.com/a/ACg8ocJqbExFE-eNjTImLoVvId5DRoOTVr_sdR0f9YOc8Eyv3oAjzck=s96-c', NULL, NULL, NULL, NULL, NULL, NULL, 'SMA/SMK', NULL, NULL, 0, 'Muzakki', NULL, NULL, '2026-07-21 15:08:43', NULL, NULL, '07', '07', 'Pelemwatu', 'Menganti', 'Gresik'),
(15, 'anggota08', '$2y$10$.uI9A5ixyj.Fw7sNQbRJo.HyHLMHYxkUeFxuU6TleJiqM3kn29S7W', 'anggota', '2026-07-22 06:21:43', NULL, 'anggota-rt8@yapp.my.id', NULL, NULL, NULL, NULL, NULL, 'Laki-laki', NULL, 'Belum Menikah', 'SMA/SMK', NULL, '5 - 10 Juta', 0, 'Muzakki', NULL, 'Milik Sendiri', '2026-07-22 06:21:43', '', NULL, '08', '07', 'Pelemwatu', 'Menganti', 'Gresik');

-- --------------------------------------------------------

--
-- Table structure for table `user_access_logs`
--

CREATE TABLE `user_access_logs` (
  `id` bigint(20) NOT NULL,
  `session_id` varchar(255) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text DEFAULT NULL,
  `device_type` varchar(50) DEFAULT 'Desktop',
  `browser_name` varchar(50) DEFAULT 'Browser',
  `current_page` varchar(255) NOT NULL,
  `request_method` varchar(10) DEFAULT 'GET',
  `is_logged_in` tinyint(1) DEFAULT 0,
  `last_activity` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_access_logs`
--

INSERT INTO `user_access_logs` (`id`, `session_id`, `user_id`, `username`, `role`, `ip_address`, `user_agent`, `device_type`, `browser_name`, `current_page`, `request_method`, `is_logged_in`, `last_activity`, `created_at`) VALUES
(1, 'sample_session_1', 1, 'superadmin', 'superadmin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0', 'Desktop', 'Chrome', 'dashboard', 'GET', 1, '2026-07-21 20:41:18', '2026-07-21 20:41:18'),
(2, 'sample_session_2', 2, 'pengurus_masjid', 'pengurus', '192.168.1.15', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) Safari/604.1', 'Mobile Smartphone', 'Safari', 'kepanitiaan', 'GET', 1, '2026-07-21 20:41:18', '2026-07-21 20:41:18'),
(3, 'sample_session_3', NULL, NULL, 'guest', '180.252.12.98', 'Mozilla/5.0 (Linux; Android 13; SM-G998B) Chrome/119.0', 'Mobile Smartphone', 'Chrome', 'home', 'GET', 0, '2026-07-21 20:41:18', '2026-07-21 20:41:18'),
(4, 'sample_session_4', NULL, NULL, 'guest', '114.122.45.10', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) Firefox/121.0', 'Desktop', 'Firefox', 'berita', 'GET', 0, '2026-07-21 20:41:18', '2026-07-21 20:41:18'),
(5, 'mj5fnr90ai76asbrne9o811ifv', 1, 'superadmin', 'superadmin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Desktop', 'Google Chrome', 'api/notifications/list', 'GET', 1, '2026-07-22 20:05:18', '2026-07-21 20:41:54'),
(6, 'fehei7fbqp5749f57i337p0sls', NULL, NULL, 'guest', '192.168.0.13', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'Mobile Smartphone', 'Google Chrome', 'login', 'GET', 0, '2026-07-21 20:49:03', '2026-07-21 20:44:10'),
(7, 'oufk5krndk8726ult8rbcd02ej', 1, 'superadmin', 'superadmin', '127.0.0.1', '', 'Desktop', 'Browser Lain', 'statistik_akses', 'GET', 1, '2026-07-21 20:47:41', '2026-07-21 20:47:41'),
(8, 'mnv8a12pmqmn256vi66elchgdn', NULL, NULL, 'guest', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Desktop', 'Google Chrome', 'login', 'GET', 0, '2026-07-22 12:35:56', '2026-07-21 20:49:54'),
(9, '8vdtl15vtg72d12mqvue90npgm', 12, 'yappgresik', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Desktop', 'Google Chrome', 'api/notifications/list', 'GET', 1, '2026-07-22 20:04:44', '2026-07-21 20:57:56'),
(10, 'ri4vofvo8obuk9apfepbqdlq85', NULL, NULL, 'guest', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Desktop', 'Google Chrome', 'login', 'GET', 0, '2026-07-22 15:07:09', '2026-07-21 21:10:51'),
(11, 'ifsinbnhqefe77ncflo811qss6', 1, 'superadmin', 'superadmin', '127.0.0.1', '', 'Desktop', 'Browser Lain', 'statistik_akses', 'GET', 1, '2026-07-21 21:57:05', '2026-07-21 21:57:05'),
(12, 'l89j93fj4drp2q35nfgpr8hrvf', 1, 'superadmin', 'superadmin', '127.0.0.1', '', 'Desktop', 'Browser Lain', 'statistik_akses', 'GET', 1, '2026-07-21 21:59:37', '2026-07-21 21:59:37'),
(13, 'uilkhhke5h8ea4a7oa62cg0mee', NULL, NULL, 'guest', '192.168.0.7', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'Mobile Smartphone', 'Google Chrome', 'jamaah', 'GET', 0, '2026-07-21 23:37:03', '2026-07-21 22:58:42');

-- --------------------------------------------------------

--
-- Table structure for table `utang_piutang`
--

CREATE TABLE `utang_piutang` (
  `id` int(11) NOT NULL,
  `jenis` enum('utang','piutang') NOT NULL,
  `nominal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `keterangan` text DEFAULT NULL,
  `tanggal` date NOT NULL,
  `periode_id` int(11) DEFAULT NULL,
  `status` enum('belum_lunas','lunas') DEFAULT 'belum_lunas',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `utang_piutang`
--

INSERT INTO `utang_piutang` (`id`, `jenis`, `nominal`, `keterangan`, `tanggal`, `periode_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 'utang', 1500000.00, 'Utang material toko bangunan untuk perbaikan toilet masjid', '2026-06-24', 1, 'belum_lunas', '2026-07-09 06:38:26', '2026-07-09 06:38:26'),
(2, 'piutang', 500000.00, 'Pinjaman pengurus untuk keperluan mendesak', '2026-06-29', 1, 'belum_lunas', '2026-07-09 06:38:26', '2026-07-09 06:38:26'),
(3, 'utang', 2000000.00, 'Biaya cetak kalender yayasan 2026 (DP)', '2026-07-04', 1, 'belum_lunas', '2026-07-09 06:38:26', '2026-07-09 06:38:26'),
(4, 'piutang', 750000.00, 'Kelebihan bayar catering acara maulid', '2026-07-07', 1, 'lunas', '2026-07-09 06:38:26', '2026-07-09 06:38:26'),
(5, 'utang', 300000.00, 'Pinjaman kas untuk konsumsi rapat mendadak', '2026-07-09', 1, 'belum_lunas', '2026-07-09 06:38:26', '2026-07-09 06:38:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aset`
--
ALTER TABLE `aset`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penulis_id` (`penulis_id`),
  ADD KEY `fk_kategori` (`kategori_id`);

--
-- Indexes for table `bph_anggaran`
--
ALTER TABLE `bph_anggaran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bph_rapat`
--
ALTER TABLE `bph_rapat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `catatan_laporan`
--
ALTER TABLE `catatan_laporan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `periode_id` (`tahun`);

--
-- Indexes for table `divisi_anggaran`
--
ALTER TABLE `divisi_anggaran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `divisi_laporan`
--
ALTER TABLE `divisi_laporan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dokumen_konten`
--
ALTER TABLE `dokumen_konten`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_dokumen` (`kategori`,`bab_ke`);

--
-- Indexes for table `jamaah_keaktifan_log`
--
ALTER TABLE `jamaah_keaktifan_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kas`
--
ALTER TABLE `kas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori_aset`
--
ALTER TABLE `kategori_aset`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori_berita`
--
ALTER TABLE `kategori_berita`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- Indexes for table `kategori_dana`
--
ALTER TABLE `kategori_dana`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori_program`
--
ALTER TABLE `kategori_program`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kepanitiaan`
--
ALTER TABLE `kepanitiaan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `keuangan_periode`
--
ALTER TABLE `keuangan_periode`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `periode_id` (`tahun`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_is_read` (`is_read`);

--
-- Indexes for table `organ_yayasan`
--
ALTER TABLE `organ_yayasan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `panitia_alur_kerja`
--
ALTER TABLE `panitia_alur_kerja`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kepanitiaan_id` (`kepanitiaan_id`);

--
-- Indexes for table `panitia_dokumentasi`
--
ALTER TABLE `panitia_dokumentasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kepanitiaan_id` (`kepanitiaan_id`);

--
-- Indexes for table `panitia_kebutuhan`
--
ALTER TABLE `panitia_kebutuhan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kepanitiaan_id` (`kepanitiaan_id`);

--
-- Indexes for table `panitia_keuangan`
--
ALTER TABLE `panitia_keuangan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kepanitiaan_id` (`kepanitiaan_id`);

--
-- Indexes for table `panitia_rapat`
--
ALTER TABLE `panitia_rapat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kepanitiaan_id` (`kepanitiaan_id`);

--
-- Indexes for table `panitia_susunan`
--
ALTER TABLE `panitia_susunan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_panitia` (`kepanitiaan_id`,`user_id`);

--
-- Indexes for table `pembina_agenda`
--
ALTER TABLE `pembina_agenda`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembina_rapat`
--
ALTER TABLE `pembina_rapat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengawas_catatan`
--
ALTER TABLE `pengawas_catatan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengawas_konsultasi`
--
ALTER TABLE `pengawas_konsultasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `periode_kepengurusan`
--
ALTER TABLE `periode_kepengurusan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `program`
--
ALTER TABLE `program`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_program_periode` (`periode_id`),
  ADD KEY `fk_program_kategori` (`kategori_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `sk_arsip`
--
ALTER TABLE `sk_arsip`
  ADD PRIMARY KEY (`id`),
  ADD KEY `periode_id` (`periode_id`);

--
-- Indexes for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `periode_id` (`periode_id`);

--
-- Indexes for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `periode_id` (`periode_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `google_id` (`google_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `nik` (`nik`);

--
-- Indexes for table `user_access_logs`
--
ALTER TABLE `user_access_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `session_id` (`session_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `ip_address` (`ip_address`),
  ADD KEY `last_activity` (`last_activity`),
  ADD KEY `is_logged_in` (`is_logged_in`);

--
-- Indexes for table `utang_piutang`
--
ALTER TABLE `utang_piutang`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aset`
--
ALTER TABLE `aset`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `bph_anggaran`
--
ALTER TABLE `bph_anggaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `bph_rapat`
--
ALTER TABLE `bph_rapat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `catatan_laporan`
--
ALTER TABLE `catatan_laporan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `divisi_anggaran`
--
ALTER TABLE `divisi_anggaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `divisi_laporan`
--
ALTER TABLE `divisi_laporan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `dokumen_konten`
--
ALTER TABLE `dokumen_konten`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `jamaah_keaktifan_log`
--
ALTER TABLE `jamaah_keaktifan_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kas`
--
ALTER TABLE `kas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `kategori_aset`
--
ALTER TABLE `kategori_aset`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kategori_berita`
--
ALTER TABLE `kategori_berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `kategori_dana`
--
ALTER TABLE `kategori_dana`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `kategori_program`
--
ALTER TABLE `kategori_program`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `kepanitiaan`
--
ALTER TABLE `kepanitiaan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `keuangan_periode`
--
ALTER TABLE `keuangan_periode`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `organ_yayasan`
--
ALTER TABLE `organ_yayasan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `panitia_alur_kerja`
--
ALTER TABLE `panitia_alur_kerja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `panitia_dokumentasi`
--
ALTER TABLE `panitia_dokumentasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `panitia_kebutuhan`
--
ALTER TABLE `panitia_kebutuhan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `panitia_keuangan`
--
ALTER TABLE `panitia_keuangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `panitia_rapat`
--
ALTER TABLE `panitia_rapat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `panitia_susunan`
--
ALTER TABLE `panitia_susunan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pembina_agenda`
--
ALTER TABLE `pembina_agenda`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pembina_rapat`
--
ALTER TABLE `pembina_rapat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pengawas_catatan`
--
ALTER TABLE `pengawas_catatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pengawas_konsultasi`
--
ALTER TABLE `pengawas_konsultasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `periode_kepengurusan`
--
ALTER TABLE `periode_kepengurusan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `program`
--
ALTER TABLE `program`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `sk_arsip`
--
ALTER TABLE `sk_arsip`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `user_access_logs`
--
ALTER TABLE `user_access_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `utang_piutang`
--
ALTER TABLE `utang_piutang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aset`
--
ALTER TABLE `aset`
  ADD CONSTRAINT `aset_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_aset` (`id`);

--
-- Constraints for table `berita`
--
ALTER TABLE `berita`
  ADD CONSTRAINT `berita_ibfk_1` FOREIGN KEY (`penulis_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_berita` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `panitia_alur_kerja`
--
ALTER TABLE `panitia_alur_kerja`
  ADD CONSTRAINT `panitia_alur_kerja_ibfk_1` FOREIGN KEY (`kepanitiaan_id`) REFERENCES `kepanitiaan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `panitia_dokumentasi`
--
ALTER TABLE `panitia_dokumentasi`
  ADD CONSTRAINT `panitia_dokumentasi_ibfk_1` FOREIGN KEY (`kepanitiaan_id`) REFERENCES `kepanitiaan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `panitia_kebutuhan`
--
ALTER TABLE `panitia_kebutuhan`
  ADD CONSTRAINT `panitia_kebutuhan_ibfk_1` FOREIGN KEY (`kepanitiaan_id`) REFERENCES `kepanitiaan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `panitia_keuangan`
--
ALTER TABLE `panitia_keuangan`
  ADD CONSTRAINT `panitia_keuangan_ibfk_1` FOREIGN KEY (`kepanitiaan_id`) REFERENCES `kepanitiaan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `panitia_rapat`
--
ALTER TABLE `panitia_rapat`
  ADD CONSTRAINT `panitia_rapat_ibfk_1` FOREIGN KEY (`kepanitiaan_id`) REFERENCES `kepanitiaan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `panitia_susunan`
--
ALTER TABLE `panitia_susunan`
  ADD CONSTRAINT `panitia_susunan_ibfk_1` FOREIGN KEY (`kepanitiaan_id`) REFERENCES `kepanitiaan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `program`
--
ALTER TABLE `program`
  ADD CONSTRAINT `fk_program_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_program` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_program_periode` FOREIGN KEY (`periode_id`) REFERENCES `periode_kepengurusan` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `sk_arsip`
--
ALTER TABLE `sk_arsip`
  ADD CONSTRAINT `sk_arsip_ibfk_1` FOREIGN KEY (`periode_id`) REFERENCES `periode_kepengurusan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  ADD CONSTRAINT `surat_keluar_ibfk_1` FOREIGN KEY (`periode_id`) REFERENCES `periode_kepengurusan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  ADD CONSTRAINT `surat_masuk_ibfk_1` FOREIGN KEY (`periode_id`) REFERENCES `periode_kepengurusan` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
