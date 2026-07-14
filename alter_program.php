<?php
require_once 'core/Database.php';

try {
    $db = Database::getInstance();
    
    // Add pic and tanggal_pelaksanaan columns
    $db->exec("ALTER TABLE program ADD COLUMN pic VARCHAR(150) NULL AFTER status");
    $db->exec("ALTER TABLE program ADD COLUMN tanggal_pelaksanaan DATE NULL AFTER pic");
    
    echo "Columns added successfully.\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Columns already exist.\n";
    } else {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
