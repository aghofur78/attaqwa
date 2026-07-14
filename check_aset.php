<?php
require_once 'core/Database.php';
$db = Database::getInstance();
echo "Table aset:\n";
print_r($db->query('DESCRIBE aset')->fetchAll(PDO::FETCH_ASSOC));
echo "\nTable kategori_aset:\n";
print_r($db->query('DESCRIBE kategori_aset')->fetchAll(PDO::FETCH_ASSOC));
