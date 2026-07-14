<?php
require 'core/Database.php';
$db = Database::getInstance();
$stmt = $db->query("SELECT * FROM dokumen_konten");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "Total: " . count($data) . "\n";
