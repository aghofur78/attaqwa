<?php
require 'core/Database.php';
$db = Database::getInstance();
$stmt = $db->query("SHOW TABLES");
$tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
echo "Tables:\n";
print_r($tables);

foreach ($tables as $table) {
    if (strpos(strtolower($table), 'kas') !== false || strpos(strtolower($table), 'keuangan') !== false || strpos(strtolower($table), 'transaksi') !== false) {
        echo "\nSchema for $table:\n";
        $cols = $db->query("SHOW COLUMNS FROM $table")->fetchAll(PDO::FETCH_ASSOC);
        print_r($cols);
    }
}
