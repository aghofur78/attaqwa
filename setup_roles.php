<?php
require_once 'core/Database.php';

try {
    $db = Database::getInstance();
    
    echo "Creating roles table...\n";
    $db->exec("
        CREATE TABLE IF NOT EXISTS `roles` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `role_name` VARCHAR(50) NOT NULL UNIQUE,
            `description` TEXT,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    echo "Inserting default roles...\n";
    $default_roles = [
        ['superadmin', 'Administrator Utama dengan hak akses penuh'],
        ['admin', 'Administrator Sistem'],
        ['pembina', 'Dewan Pembina'],
        ['pengawas', 'Dewan Pengawas'],
        ['ketua', 'Ketua Pengurus'],
        ['sekretaris', 'Sekretaris'],
        ['bendahara', 'Bendahara'],
        ['anggota', 'Anggota Pengurus'],
        ['divisi', 'Koordinator / Anggota Divisi']
    ];

    $stmt = $db->prepare("INSERT IGNORE INTO `roles` (`role_name`, `description`) VALUES (?, ?)");
    foreach ($default_roles as $role) {
        $stmt->execute($role);
    }

    echo "Altering users table to change role column type...\n";
    // Check if role is still enum
    $check_column = $db->query("SHOW COLUMNS FROM `users` LIKE 'role'");
    $column_info = $check_column->fetch();
    
    if ($column_info && strpos($column_info['Type'], 'enum') !== false) {
        $db->exec("ALTER TABLE `users` MODIFY COLUMN `role` VARCHAR(50) DEFAULT 'anggota'");
        echo "Users table modified.\n";
    } else {
        echo "Users table already modified or role column not found.\n";
    }

    echo "Migration completed successfully!\n";
} catch (Exception $e) {
    die("Error during migration: " . $e->getMessage() . "\n");
}
