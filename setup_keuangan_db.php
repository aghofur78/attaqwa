<?php
require 'core/Database.php';

try {
    $db = Database::getInstance();
    
    // 1. Create kategori_dana
    $sql1 = "CREATE TABLE IF NOT EXISTS kategori_dana (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama_kategori VARCHAR(100) NOT NULL,
        jenis ENUM('tanpa_pembatasan', 'dengan_pembatasan') NOT NULL DEFAULT 'tanpa_pembatasan',
        keterangan TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $db->exec($sql1);
    
    // Seed default kategori dana
    $stmt = $db->query("SELECT COUNT(*) FROM kategori_dana");
    if ($stmt->fetchColumn() == 0) {
        $insert = $db->prepare("INSERT INTO kategori_dana (nama_kategori, jenis, keterangan) VALUES (?, ?, ?)");
        $insert->execute(['Infaq Operasional', 'tanpa_pembatasan', 'Infaq umum untuk operasional harian']);
        $insert->execute(['Infaq Pembangunan', 'dengan_pembatasan', 'Infaq khusus untuk pembangunan fisik']);
        $insert->execute(['Infaq Anak Yatim', 'dengan_pembatasan', 'Infaq khusus untuk anak yatim']);
        $insert->execute(['Zakat', 'dengan_pembatasan', 'Dana zakat yang harus disalurkan sesuai asnaf']);
    }

    // 2. Alter kas table
    $columns = $db->query("SHOW COLUMNS FROM kas LIKE 'kategori_dana_id'")->fetchAll();
    if (empty($columns)) {
        $db->exec("ALTER TABLE kas ADD COLUMN kategori_dana_id INT NULL AFTER jenis");
        $db->exec("ALTER TABLE kas ADD COLUMN periode_id INT NULL AFTER tanggal");
    }

    // 3. Create utang_piutang
    $sql3 = "CREATE TABLE IF NOT EXISTS utang_piutang (
        id INT AUTO_INCREMENT PRIMARY KEY,
        jenis ENUM('utang', 'piutang') NOT NULL,
        nominal DECIMAL(15,2) NOT NULL DEFAULT 0,
        keterangan TEXT,
        tanggal DATE NOT NULL,
        periode_id INT NULL,
        status ENUM('belum_lunas', 'lunas') DEFAULT 'belum_lunas',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $db->exec($sql3);

    // 4. Create keuangan_periode
    $sql4 = "CREATE TABLE IF NOT EXISTS keuangan_periode (
        id INT AUTO_INCREMENT PRIMARY KEY,
        periode_id INT NOT NULL UNIQUE,
        saldo_awal_kas DECIMAL(15,2) DEFAULT 0,
        status_buku ENUM('buka', 'tutup') DEFAULT 'buka',
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $db->exec($sql4);

    // 5. Create catatan_laporan
    $sql5 = "CREATE TABLE IF NOT EXISTS catatan_laporan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        periode_id INT NOT NULL UNIQUE,
        isi_catatan TEXT,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $db->exec($sql5);

    echo "Database setup for Finance ISAK 35 completed successfully!\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
