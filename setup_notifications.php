<?php
require 'core/Database.php';

try {
    $db = Database::getInstance();
    
    // Create notifications table
    $sql = "CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NULL,
        title VARCHAR(255) NOT NULL,
        message TEXT,
        link VARCHAR(255) NULL,
        is_read TINYINT(1) DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_user (user_id),
        INDEX idx_is_read (is_read)
    )";
    $db->exec($sql);
    
    // Check if empty, then seed
    $stmt = $db->query("SELECT COUNT(*) FROM notifications");
    if ($stmt->fetchColumn() == 0) {
        $insert = $db->prepare("INSERT INTO notifications (user_id, title, message, link) VALUES (?, ?, ?, ?)");
        
        // Broadcast notification (null user_id)
        $insert->execute([
            null, 
            'Pembaruan Sistem', 
            'Fitur notifikasi baru saja diaktifkan. Klik di sini untuk melihat pengaturan sistem.', 
            '/attaqwa/settings'
        ]);
        
        // Broadcast notification
        $insert->execute([
            null, 
            'Berita Baru Diterbitkan', 
            'Terdapat berita baru di portal website.', 
            '/attaqwa/berita'
        ]);
    }
    
    echo "Table notifications created and seeded successfully.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
