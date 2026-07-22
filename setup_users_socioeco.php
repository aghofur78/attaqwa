<?php
require_once __DIR__ . '/core/Database.php';

try {
    $db = Database::getInstance();
    
    // Add columns if they do not exist
    $columns = [
        "google_id VARCHAR(255) UNIQUE DEFAULT NULL",
        "email VARCHAR(255) UNIQUE DEFAULT NULL",
        "full_name VARCHAR(255) DEFAULT NULL",
        "avatar_url TEXT DEFAULT NULL",
        "phone_number VARCHAR(50) DEFAULT NULL",
        "nik VARCHAR(16) UNIQUE DEFAULT NULL",
        "birth_date DATE DEFAULT NULL",
        "gender ENUM('Laki-laki', 'Perempuan') DEFAULT NULL",
        "address_domicile TEXT DEFAULT NULL",
        "marital_status ENUM('Belum Menikah', 'Menikah', 'Janda/Duda') DEFAULT NULL",
        "education_last ENUM('SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2', 'S3', 'Tidak Sekolah') DEFAULT NULL",
        "profession VARCHAR(100) DEFAULT NULL",
        "income_range ENUM('< 1 Juta', '1 - 3 Juta', '3 - 5 Juta', '5 - 10 Juta', '> 10 Juta') DEFAULT NULL",
        "dependent_count INT DEFAULT 0",
        "socio_economic_status ENUM('Muzakki', 'Munfiq', 'Mustahik') DEFAULT 'Muzakki'",
        "mustahik_category ENUM('Fakir', 'Miskin', 'Amil', 'Mualaf', 'Riqab', 'Gharim', 'Fisabilillah', 'Ibnu Sabil') DEFAULT NULL",
        "house_ownership ENUM('Milik Sendiri', 'Sewa/Kontrak', 'Numpang/Menumpang', 'Rumah Dinas') DEFAULT NULL",
        "admin_notes TEXT DEFAULT NULL",
        "updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"
    ];

    foreach ($columns as $colDef) {
        $colName = explode(' ', trim($colDef))[0];
        try {
            $db->exec("ALTER TABLE `users` ADD COLUMN $colDef");
            echo "Added column $colName successfully.\n";
        } catch (PDOException $e) {
            // Duplicate column name exception is expected if already added
            if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
                echo "Column $colName already exists.\n";
            } else {
                echo "Notice for column $colName: " . $e->getMessage() . "\n";
            }
        }
    }

    echo "Database setup updated with admin_notes successfully!\n";
} catch (Exception $ex) {
    echo "Error updating database: " . $ex->getMessage() . "\n";
}
