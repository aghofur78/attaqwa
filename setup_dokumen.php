<?php
require 'core/Database.php';

try {
    $db = Database::getInstance();
    
    // Create dokumen_konten table
    $sql = "CREATE TABLE IF NOT EXISTS dokumen_konten (
        id INT AUTO_INCREMENT PRIMARY KEY,
        kategori VARCHAR(50) NOT NULL,
        bab_ke INT NOT NULL,
        judul_bab VARCHAR(150) NOT NULL,
        konten TEXT NULL,
        last_updated_by INT NULL,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_dokumen (kategori, bab_ke)
    )";
    $db->exec($sql);
    
    // Seed AD/ART
    $stmt = $db->prepare("SELECT COUNT(*) FROM dokumen_konten WHERE kategori = 'ad_art'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $insert = $db->prepare("INSERT INTO dokumen_konten (kategori, bab_ke, judul_bab, konten) VALUES (?, ?, ?, ?)");
        $babs = [
            1 => 'NAMA, WAKTU DAN KEDUDUKAN',
            2 => 'ASAS DAN TUJUAN',
            3 => 'KEGIATAN YAYASAN',
            4 => 'KEKAYAAN YAYASAN',
            5 => 'ORGAN YAYASAN',
            6 => 'PEMBUBARAN YAYASAN',
            7 => 'PENUTUP'
        ];
        
        foreach ($babs as $bab_ke => $judul) {
            $insert->execute(['ad_art', $bab_ke, $judul, '<p>Isi dari Bab ' . $bab_ke . ' (' . $judul . ') belum ditulis.</p>']);
        }
    }
    
    // Seed Buku Besar
    $stmt = $db->prepare("SELECT COUNT(*) FROM dokumen_konten WHERE kategori = 'buku_besar'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $insert = $db->prepare("INSERT INTO dokumen_konten (kategori, bab_ke, judul_bab, konten) VALUES (?, ?, ?, ?)");
        $babs = [
            1 => 'PENDAHULUAN',
            2 => 'KEBIJAKAN AKUNTANSI',
            3 => 'ASET',
            4 => 'KEWAJIBAN',
            5 => 'EKUITAS',
            6 => 'PENDAPATAN DAN BEBAN',
            7 => 'PENUTUP'
        ];
        
        foreach ($babs as $bab_ke => $judul) {
            $insert->execute(['buku_besar', $bab_ke, $judul, '<p>Isi dari Bab ' . $bab_ke . ' (' . $judul . ') belum ditulis.</p>']);
        }
    }
    
    echo "Tabel dokumen_konten berhasil dibuat dan di-seed dengan 7 bab.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
