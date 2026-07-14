<?php
require 'core/Database.php';
$db = Database::getInstance();
print_r($db->query('SELECT * FROM keuangan_periode')->fetchAll(PDO::FETCH_ASSOC));
