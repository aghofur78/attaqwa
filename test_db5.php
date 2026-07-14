<?php
require 'core/Database.php';
$db = Database::getInstance();
$stmt = $db->query('SHOW COLUMNS FROM kategori_program');
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
