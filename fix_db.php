<?php
require_once 'core/Database.php';
$db = Database::getInstance();
$db->query("UPDATE keuangan_periode SET saldo_awal_kas = 15000000 WHERE periode_id = 1");
echo 'OK';
