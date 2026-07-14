<?php
require 'core/Database.php';
$db = Database::getInstance();
$stmt = $db->query("SELECT id, username, role FROM users");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
