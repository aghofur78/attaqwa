<?php
require_once 'core/Database.php';

$db = Database::getInstance();

echo "=== MEMBUAT TABEL USER ACCESS LOGS & SESI ONLINE ===\n";

$sql = "CREATE TABLE IF NOT EXISTS `user_access_logs` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `session_id` VARCHAR(255) NOT NULL,
  `user_id` INT NULL,
  `username` VARCHAR(100) NULL,
  `role` VARCHAR(50) NULL,
  `ip_address` VARCHAR(45) NOT NULL,
  `user_agent` TEXT NULL,
  `device_type` VARCHAR(50) DEFAULT 'Desktop',
  `browser_name` VARCHAR(50) DEFAULT 'Browser',
  `current_page` VARCHAR(255) NOT NULL,
  `request_method` VARCHAR(10) DEFAULT 'GET',
  `is_logged_in` TINYINT(1) DEFAULT 0,
  `last_activity` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (`session_id`),
  INDEX (`user_id`),
  INDEX (`ip_address`),
  INDEX (`last_activity`),
  INDEX (`is_logged_in`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

$db->exec($sql);
echo "Tabel user_access_logs berhasil dibuat / diverifikasi!\n";

// Seed sample access logs for testing
$db->exec("DELETE FROM user_access_logs WHERE session_id LIKE 'sample_session_%'");

$sampleLogs = [
    ['sample_session_1', 1, 'superadmin', 'superadmin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0', 'Desktop', 'Chrome', 'dashboard', 'GET', 1],
    ['sample_session_2', 2, 'pengurus_masjid', 'pengurus', '192.168.1.15', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) Safari/604.1', 'Mobile Smartphone', 'Safari', 'kepanitiaan', 'GET', 1],
    ['sample_session_3', NULL, NULL, 'guest', '180.252.12.98', 'Mozilla/5.0 (Linux; Android 13; SM-G998B) Chrome/119.0', 'Mobile Smartphone', 'Chrome', 'home', 'GET', 0],
    ['sample_session_4', NULL, NULL, 'guest', '114.122.45.10', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) Firefox/121.0', 'Desktop', 'Firefox', 'berita', 'GET', 0],
];

$stmt = $db->prepare("INSERT INTO user_access_logs (session_id, user_id, username, role, ip_address, user_agent, device_type, browser_name, current_page, request_method, is_logged_in, last_activity) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

foreach ($sampleLogs as $log) {
    $stmt->execute($log);
}

echo "Seeding data sampel sesi aktif selesai!\n";
