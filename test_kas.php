<?php
require_once 'core/Database.php';
$db = Database::getInstance();
$stmt = $db->query("SELECT * FROM kas");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
