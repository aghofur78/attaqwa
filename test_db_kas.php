<?php
require 'core/Database.php';
$db = Database::getInstance();
$stmt = $db->prepare('SELECT k.*, kd.nama_kategori, kd.jenis as jenis_dana FROM kas k LEFT JOIN kategori_dana kd ON k.kategori_dana_id = kd.id ORDER BY k.tanggal DESC, k.id DESC LIMIT 5');
$stmt->execute();
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
