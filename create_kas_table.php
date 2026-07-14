<?php
require 'core/Database.php';

try {
    $db = Database::getInstance();
    
    $sql = "
    CREATE TABLE IF NOT EXISTS kas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        jenis ENUM('pemasukan', 'pengeluaran') NOT NULL,
        nominal DECIMAL(15,2) NOT NULL DEFAULT 0,
        keterangan TEXT,
        tanggal DATE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    );
    ";
    
    $db->exec($sql);
    echo "Table 'kas' created successfully or already exists.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
