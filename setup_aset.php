<?php
require 'core/Database.php';

try {
    $db = Database::getInstance();
    
    // Create kategori_aset table
    $sql1 = "CREATE TABLE IF NOT EXISTS kategori_aset (
        id INT AUTO_INCREMENT PRIMARY KEY,
        kode_kategori VARCHAR(50) NOT NULL,
        nama_kategori VARCHAR(100) NOT NULL,
        keterangan TEXT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    $db->exec($sql1);
    
    // Create aset table
    $sql2 = "CREATE TABLE IF NOT EXISTS aset (
        id INT AUTO_INCREMENT PRIMARY KEY,
        kategori_id INT NOT NULL,
        nomor_aset VARCHAR(50) NOT NULL,
        nama_aset VARCHAR(255) NOT NULL,
        kondisi ENUM('Baik', 'Rusak Ringan', 'Rusak Berat') DEFAULT 'Baik',
        lokasi VARCHAR(255) NULL,
        tanggal_perolehan DATE NULL,
        harga DECIMAL(15,2) DEFAULT 0,
        keterangan TEXT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (kategori_id) REFERENCES kategori_aset(id) ON DELETE RESTRICT
    )";
    $db->exec($sql2);
    
    // Seed kategori_aset
    $stmt = $db->query("SELECT COUNT(*) FROM kategori_aset");
    if ($stmt->fetchColumn() == 0) {
        $insert = $db->prepare("INSERT INTO kategori_aset (kode_kategori, nama_kategori, keterangan) VALUES (?, ?, ?)");
        $insert->execute(['ELK', 'Elektronik', 'Barang elektronik seperti komputer, AC, sound system']);
        $insert->execute(['MBL', 'Mebel', 'Lemari, meja, kursi, karpet']);
        $insert->execute(['KND', 'Kendaraan', 'Mobil ambulan, motor operasional']);
    }
    
    echo "Tables aset and kategori_aset created successfully.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
