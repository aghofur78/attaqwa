<?php
require_once "core/Database.php";
$db = Database::getInstance();

try {
    // 1. Create periode_kepengurusan
    $db->exec("CREATE TABLE IF NOT EXISTS periode_kepengurusan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama_periode VARCHAR(100) NOT NULL,
        tanggal_mulai DATE NOT NULL,
        tanggal_selesai DATE NOT NULL,
        status ENUM('berjalan', 'arsip', 'rencana') DEFAULT 'rencana',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // 2. Create sk_arsip
    $db->exec("CREATE TABLE IF NOT EXISTS sk_arsip (
        id INT AUTO_INCREMENT PRIMARY KEY,
        periode_id INT NOT NULL,
        judul_sk VARCHAR(255) NOT NULL,
        file_url VARCHAR(255) NOT NULL,
        jenis_sk VARCHAR(100) DEFAULT 'Pengangkatan',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (periode_id) REFERENCES periode_kepengurusan(id) ON DELETE CASCADE
    )");

    // 3. Alter program table
    // Check if column exists first
    $stmt = $db->query("SHOW COLUMNS FROM program LIKE 'periode_id'");
    if ($stmt->rowCount() == 0) {
        $db->exec("ALTER TABLE program ADD COLUMN periode_id INT NULL AFTER id");
        $db->exec("ALTER TABLE program ADD CONSTRAINT fk_program_periode FOREIGN KEY (periode_id) REFERENCES periode_kepengurusan(id) ON DELETE SET NULL");
    }

    // 4. Insert Default Periode if empty
    $stmt = $db->query("SELECT COUNT(*) FROM periode_kepengurusan");
    if ($stmt->fetchColumn() == 0) {
        $db->exec("INSERT INTO periode_kepengurusan (nama_periode, tanggal_mulai, tanggal_selesai, status) VALUES 
        ('Periode 2024 - 2027', '2024-01-01', '2027-12-31', 'berjalan')");
        
        $periodeId = $db->lastInsertId();
        
        // Map existing programs to this period
        $db->exec("UPDATE program SET periode_id = $periodeId WHERE periode_id IS NULL");
    }

    echo "Migration Success!";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
