<?php
require_once 'core/Database.php';
$db = Database::getInstance();
$stmt = $db->query("SHOW COLUMNS FROM program");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
