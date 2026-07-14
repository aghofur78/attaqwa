<?php
require 'core/Database.php';

try {
    $db = Database::getInstance();
    
    // Create kategori_program table
    $sql1 = "CREATE TABLE IF NOT EXISTS kategori_program (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama_kategori VARCHAR(150) NOT NULL,
        keterangan TEXT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    $db->exec($sql1);
    
    // Seed kategori_program if empty
    $stmt = $db->query("SELECT COUNT(*) FROM kategori_program");
    if ($stmt->fetchColumn() == 0) {
        $insert = $db->prepare("INSERT INTO kategori_program (nama_kategori, keterangan) VALUES (?, ?)");
        $insert->execute(['Sosial Kemanusiaan', 'Program bantuan sosial, santunan, dan kemanusiaan']);
        $insert->execute(['Keagamaan', 'Program kajian, perayaan hari besar Islam, dan ibadah']);
        $insert->execute(['Pendidikan', 'Program beasiswa, pelatihan, dan bimbingan belajar']);
        
        // Get the ID of the first category as default
        $default_kategori_id = $db->lastInsertId();
        if (!$default_kategori_id) $default_kategori_id = 1;
    } else {
        $default_kategori_id = $db->query("SELECT id FROM kategori_program LIMIT 1")->fetchColumn();
    }
    
    // Check if kategori_id exists in program table
    $columns = $db->query("SHOW COLUMNS FROM program")->fetchAll(PDO::FETCH_COLUMN);
    
    if (!in_array('kategori_id', $columns)) {
        // Add kategori_id column
        $db->exec("ALTER TABLE program ADD COLUMN kategori_id INT NOT NULL DEFAULT " . intval($default_kategori_id) . " AFTER id");
        // Add foreign key
        $db->exec("ALTER TABLE program ADD CONSTRAINT fk_program_kategori FOREIGN KEY (kategori_id) REFERENCES kategori_program(id) ON DELETE RESTRICT");
    }
    
    if (!in_array('keterangan', $columns)) {
        // Add keterangan column
        $db->exec("ALTER TABLE program ADD COLUMN keterangan TEXT NULL");
    }
    
    echo "Tabel kategori_program dan kolom baru pada program berhasil ditambahkan.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
