<?php
require_once 'core/Database.php';

try {
    $db = Database::getInstance(); // Fixed Database::getInstance() to get the PDO instance

    // 1. Table: surat_masuk
    $db->exec("CREATE TABLE IF NOT EXISTS surat_masuk (
        id INT AUTO_INCREMENT PRIMARY KEY,
        periode_id INT NOT NULL,
        nomor_surat VARCHAR(100) NOT NULL,
        tanggal_surat DATE NOT NULL,
        tanggal_terima DATE NOT NULL,
        pengirim VARCHAR(255) NOT NULL,
        perihal TEXT NOT NULL,
        file_lampiran VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (periode_id) REFERENCES periode_kepengurusan(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    echo "Tabel surat_masuk berhasil dibuat atau sudah ada.\n";

    // 2. Table: surat_keluar
    $db->exec("CREATE TABLE IF NOT EXISTS surat_keluar (
        id INT AUTO_INCREMENT PRIMARY KEY,
        periode_id INT NOT NULL,
        nomor_surat VARCHAR(100) NOT NULL,
        tanggal_surat DATE NOT NULL,
        tujuan VARCHAR(255) NOT NULL,
        perihal TEXT NOT NULL,
        jenis_surat VARCHAR(100) NOT NULL DEFAULT 'Umum',
        file_lampiran VARCHAR(255),
        isi_arsip TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (periode_id) REFERENCES periode_kepengurusan(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    echo "Tabel surat_keluar berhasil dibuat atau sudah ada.\n";

    // 3. Add global settings for letter formatting
    $settings = [
        ['kop_yayasan', 'YAYASAN AT-TAQWA'],
        ['kop_alamat', 'Jl. Contoh Alamat No. 123, Kota, Provinsi'],
        ['kop_kontak', 'Telp: 0812-3456-7890 | Email: info@attaqwa.or.id'],
        ['format_nomor_surat', '[NOMOR]/[KODE]/YYS/[BULAN]/[TAHUN]']
    ];

    $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = setting_value");
    foreach ($settings as $setting) {
        $stmt->execute($setting);
    }
    
    echo "Pengaturan administrasi berhasil ditambahkan.\n";

} catch (PDOException $e) {
    die("Error: " . $e->getMessage() . "\n");
}
