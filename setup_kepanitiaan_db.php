<?php
require 'core/Database.php';

try {
    $db = Database::getInstance();
    
    // 1. Table: kepanitiaan (Ad-Hoc Committee Master)
    $sql1 = "CREATE TABLE IF NOT EXISTS kepanitiaan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama_kepanitiaan VARCHAR(150) NOT NULL,
        slug VARCHAR(150) NOT NULL UNIQUE,
        deskripsi TEXT NULL,
        tanggal_mulai DATE NULL,
        tanggal_selesai DATE NULL,
        target_anggaran DECIMAL(15,2) DEFAULT 0,
        petty_cash_limit DECIMAL(15,2) DEFAULT 0,
        status ENUM('perencanaan', 'berjalan', 'lpj_review', 'selesai') DEFAULT 'perencanaan',
        created_by INT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $db->exec($sql1);

    // 2. Table: kepanitiaan__susunan (Committee Structure & Jamaah Activity Link)
    $sql2 = "CREATE TABLE IF NOT EXISTS kepanitiaan__susunan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        kepanitiaan_id INT NOT NULL,
        user_id INT NOT NULL,
        jabatan VARCHAR(100) NOT NULL DEFAULT 'Anggota',
        tugas_peran TEXT NULL,
        status_keaktifan ENUM('aktif', 'inaktif') DEFAULT 'aktif',
        poin_keaktifan INT DEFAULT 10,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_user_panitia (kepanitiaan_id, user_id),
        FOREIGN KEY (kepanitiaan_id) REFERENCES kepanitiaan(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $db->exec($sql2);

    // 3. Table: kepanitiaan__alur_kerja (Workflows & Tasks)
    $sql3 = "CREATE TABLE IF NOT EXISTS kepanitiaan__alur_kerja (
        id INT AUTO_INCREMENT PRIMARY KEY,
        kepanitiaan_id INT NOT NULL,
        tahapan ENUM('persiapan', 'pelaksanaan', 'pasca_kegiatan') DEFAULT 'persiapan',
        nama_tugas VARCHAR(200) NOT NULL,
        deskripsi_kebutuhan TEXT NULL,
        penanggung_jawab_id INT NULL,
        tenggat_waktu DATE NULL,
        status ENUM('pending', 'proses', 'selesai') DEFAULT 'pending',
        prioritas ENUM('rendah', 'sedang', 'tinggi') DEFAULT 'sedang',
        anggaran_estimasi DECIMAL(15,2) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (kepanitiaan_id) REFERENCES kepanitiaan(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $db->exec($sql3);

    // 4. Table: kepanitiaan__rapat (Agendas & Meeting Minutes)
    $sql4 = "CREATE TABLE IF NOT EXISTS kepanitiaan__rapat (
        id INT AUTO_INCREMENT PRIMARY KEY,
        kepanitiaan_id INT NOT NULL,
        judul_rapat VARCHAR(200) NOT NULL,
        tanggal_rapat DATETIME NOT NULL,
        lokasi VARCHAR(150) DEFAULT 'Masjid At-Taqwa',
        agenda TEXT NULL,
        notulensi TEXT NULL,
        pimpinan_rapat_id INT NULL,
        notulis_id INT NULL,
        daftar_hadir_json TEXT NULL,
        berita_id INT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (kepanitiaan_id) REFERENCES kepanitiaan(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $db->exec($sql4);

    // 5. Table: kepanitiaan__keuangan (Cash Flow, Petty Cash & Event Donations)
    $sql5 = "CREATE TABLE IF NOT EXISTS kepanitiaan__keuangan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        kepanitiaan_id INT NOT NULL,
        tipe ENUM('pemasukan', 'pengeluaran') NOT NULL,
        sumber_jenis ENUM('donasi_jamaah', 'kas_utama_yayasan', 'petty_cash', 'sponsor', 'belanja_kebutuhan', 'operasional', 'lainnya') DEFAULT 'petty_cash',
        nama_donatur VARCHAR(150) NULL,
        nominal DECIMAL(15,2) NOT NULL DEFAULT 0,
        tanggal DATE NOT NULL,
        keterangan TEXT NULL,
        bukti_transaksi VARCHAR(255) NULL,
        created_by INT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (kepanitiaan_id) REFERENCES kepanitiaan(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $db->exec($sql5);

    // 6. Table: kepanitiaan__kebutuhan (Preparation Checklist & Asset Needs)
    $sql6 = "CREATE TABLE IF NOT EXISTS kepanitiaan__kebutuhan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        kepanitiaan_id INT NOT NULL,
        nama_barang VARCHAR(150) NOT NULL,
        jumlah INT DEFAULT 1,
        satuan VARCHAR(50) DEFAULT 'unit',
        estimasi_biaya DECIMAL(15,2) DEFAULT 0,
        status_pemenuhan ENUM('belum', 'dipinjam', 'dibeli', 'tersedia') DEFAULT 'belum',
        sumber_aset ENUM('inventaris_masjid', 'sewa', 'pembelian_baru', 'pinjaman_jamaah') DEFAULT 'inventaris_masjid',
        catatan TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (kepanitiaan_id) REFERENCES kepanitiaan(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $db->exec($sql6);

    // 7. Table: kepanitiaan__dokumentasi (Documentation per Stage)
    $sql7 = "CREATE TABLE IF NOT EXISTS kepanitiaan__dokumentasi (
        id INT AUTO_INCREMENT PRIMARY KEY,
        kepanitiaan_id INT NOT NULL,
        tahapan ENUM('persiapan', 'pelaksanaan', 'pasca_kegiatan') DEFAULT 'pelaksanaan',
        judul_kegiatan VARCHAR(200) NOT NULL,
        deskripsi TEXT NULL,
        file_media_path VARCHAR(255) NULL,
        tipe_file ENUM('gambar', 'dokumen', 'video_link') DEFAULT 'gambar',
        berita_id INT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (kepanitiaan_id) REFERENCES kepanitiaan(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $db->exec($sql7);

    // 8. Table: jamaah_keaktifan_log (Activity Log for Jamaah)
    $sql8 = "CREATE TABLE IF NOT EXISTS jamaah_keaktifan_log (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        kepanitiaan_id INT NULL,
        aktivitas VARCHAR(255) NOT NULL,
        poin INT DEFAULT 0,
        tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $db->exec($sql8);

    // Backward compatibility Views for single underscore and panitia_*
    $views = [
        'panitia_susunan'          => 'kepanitiaan__susunan',
        'panitia_alur_kerja'       => 'kepanitiaan__alur_kerja',
        'panitia_rapat'            => 'kepanitiaan__rapat',
        'panitia_keuangan'         => 'kepanitiaan__keuangan',
        'panitia_kebutuhan'        => 'kepanitiaan__kebutuhan',
        'panitia_dokumentasi'      => 'kepanitiaan__dokumentasi',
        'kepanitiaan_susunan'     => 'kepanitiaan__susunan',
        'kepanitiaan_alur_kerja'  => 'kepanitiaan__alur_kerja',
        'kepanitiaan_rapat'       => 'kepanitiaan__rapat',
        'kepanitiaan_keuangan'    => 'kepanitiaan__keuangan',
        'kepanitiaan_kebutuhan'   => 'kepanitiaan__kebutuhan',
        'kepanitiaan_dokumentasi' => 'kepanitiaan__dokumentasi',
    ];
    foreach ($views as $viewName => $targetTable) {
        $checkOld = $db->query("SHOW TABLES LIKE '$viewName'")->fetch();
        $isTable = false;
        if ($checkOld) {
            $tableType = $db->query("SHOW FULL TABLES LIKE '$viewName'")->fetch();
            if ($tableType && isset($tableType[1]) && strtoupper($tableType[1]) === 'BASE TABLE') {
                $isTable = true;
            }
        }
        if (!$isTable) {
            $db->exec("CREATE OR REPLACE VIEW `$viewName` AS SELECT * FROM `$targetTable`");
        }
    }

    // Seed sample Kepanitiaan data if empty
    $check = $db->query("SELECT COUNT(*) FROM kepanitiaan")->fetchColumn();
    if ($check == 0) {
        $stmtPanitia = $db->prepare("INSERT INTO kepanitiaan 
            (nama_kepanitiaan, slug, deskripsi, tanggal_mulai, tanggal_selesai, target_anggaran, petty_cash_limit, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmtPanitia->execute([
            'Panitia Peringatan Isra Miraj 1448 H',
            'isra-miraj-1448h',
            'Kepanitiaan Ad Hoc penyelenggaraan peringatan Isra Miraj & Santunan Anak Yatim Jamaah At-Taqwa.',
            date('Y-m-d', strtotime('+3 days')),
            date('Y-m-d', strtotime('+10 days')),
            15000000.00,
            2500000.00,
            'berjalan'
        ]);
        $kepanitiaanId = $db->lastInsertId();

        $stmtPanitia->execute([
            'Panitia Amaliah Ramadhan & Idul Fitri 1447 H',
            'ramadhan-idulfitri-1447h',
            'Kepanitiaan Khusus Rangkaian Kegiatan Buka Puasa Bersama, Tarawih, Zakat Fitrah & Shalat Idul Fitri.',
            date('Y-m-d', strtotime('-30 days')),
            date('Y-m-d', strtotime('-5 days')),
            50000000.00,
            5000000.00,
            'selesai'
        ]);

        // Seed kepanitiaan__susunan if users exist
        $users = $db->query("SELECT id FROM users LIMIT 3")->fetchAll(PDO::FETCH_COLUMN);
        if (!empty($users)) {
            $roles = ['Ketua Panitia', 'Sekretaris', 'Bendahara'];
            $stmtSusunan = $db->prepare("INSERT INTO kepanitiaan__susunan (kepanitiaan_id, user_id, jabatan, tugas_peran, poin_keaktifan) VALUES (?, ?, ?, ?, ?)");
            foreach ($users as $idx => $uid) {
                $jbt = $roles[$idx] ?? 'Anggota Panitia';
                $stmtSusunan->execute([$kepanitiaanId, $uid, $jbt, "Tugas utama sebagai $jbt", 25]);
            }
        }

        // Seed sample financial cash flow & donation
        $stmtKeuangan = $db->prepare("INSERT INTO kepanitiaan__keuangan (kepanitiaan_id, tipe, sumber_jenis, nama_donatur, nominal, tanggal, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmtKeuangan->execute([$kepanitiaanId, 'pemasukan', 'donasi_jamaah', 'H. Ahmad Syarif', 5000000.00, date('Y-m-d'), 'Donasi awal untuk acara Isra Miraj']);
        $stmtKeuangan->execute([$kepanitiaanId, 'pemasukan', 'kas_utama_yayasan', NULL, 3000000.00, date('Y-m-d'), 'Subsidi operasional dari Kas Utama Yayasan']);
        $stmtKeuangan->execute([$kepanitiaanId, 'pengeluaran', 'petty_cash', NULL, 450000.00, date('Y-m-d'), 'Pembelian konsumsi dan air mineral rapat koordinasi 1']);
        $stmtKeuangan->execute([$kepanitiaanId, 'pengeluaran', 'belanja_kebutuhan', NULL, 1200000.00, date('Y-m-d'), 'Sewa sound system dan panggung mini']);

        // Seed sample workflow task
        $stmtAlur = $db->prepare("INSERT INTO kepanitiaan__alur_kerja (kepanitiaan_id, tahapan, nama_tugas, deskripsi_kebutuhan, tenggat_waktu, status, prioritas, anggaran_estimasi) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmtAlur->execute([$kepanitiaanId, 'persiapan', 'Pengurusan Izin & Undangan Penceramah', 'Menghubungi Ustadz penceramah & sebar undangan ke RT/RW', date('Y-m-d', strtotime('+4 days')), 'proses', 'tinggi', 500000.00]);
        $stmtAlur->execute([$kepanitiaanId, 'pelaksanaan', 'Gladi Bersih & Setting Sound', 'Memastikan panggung, penerangan & sound system siap H-1', date('Y-m-d', strtotime('+8 days')), 'pending', 'tinggi', 1000000.00]);

        // Seed sample rapat
        $stmtRapat = $db->prepare("INSERT INTO kepanitiaan__rapat (kepanitiaan_id, judul_rapat, tanggal_rapat, lokasi, agenda, notulensi) VALUES (?, ?, ?, ?, ?, ?)");
        $stmtRapat->execute([$kepanitiaanId, 'Rapat Koordinasi Perdana', date('Y-m-d H:i:s'), 'Ruang Rapat Masjid', 'Pembagian tugas dan penetapan anggaran awal', 'Hasil rapat menyetujui susunan panitia, pembukaan donasi jamaah, dan batas petty cash operasional. Rapat dipimpin oleh Ketua Panitia.']);

        // Seed sample kebutuhan
        $stmtBth = $db->prepare("INSERT INTO kepanitiaan__kebutuhan (kepanitiaan_id, nama_barang, jumlah, satuan, estimasi_biaya, status_pemenuhan, sumber_aset) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmtBth->execute([$kepanitiaanId, 'Kursi Lipat', 100, 'unit', 0, 'tersedia', 'inventaris_masjid']);
        $stmtBth->execute([$kepanitiaanId, 'Spanduk / Banner Utama 4x2m', 2, 'buah', 350000.00, 'dibeli', 'pembelian_baru']);

        // Seed sample dokumentasi
        $stmtDok = $db->prepare("INSERT INTO kepanitiaan__dokumentasi (kepanitiaan_id, tahapan, judul_kegiatan, deskripsi, tipe_file) VALUES (?, ?, ?, ?, ?)");
        $stmtDok->execute([$kepanitiaanId, 'persiapan', 'Rapat Pembentukan Kepanitiaan', 'Suasana rapat koordinasi pertama pengurus dan jamaah ad hoc.', 'gambar']);
    }

    echo "Setup database kepanitiaan ad-hoc berhasil dijalankan (Hierarki Tree: kepanitiaan__*)!\n";
} catch (PDOException $e) {
    echo "Error Database Setup Kepanitiaan: " . $e->getMessage() . "\n";
}
