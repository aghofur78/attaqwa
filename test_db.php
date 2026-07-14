<?php
require 'core/Database.php';
$db = Database::getInstance();
$stmt = $db->query('SELECT * FROM keuangan_periode');
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
