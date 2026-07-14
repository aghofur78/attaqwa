<?php
require 'core/Database.php';
$db = Database::getInstance();
$db->exec("INSERT IGNORE INTO keuangan_periode (periode_id, saldo_awal_kas, status_buku) VALUES (1, 15000000, 'buka')");
echo 'OK';
