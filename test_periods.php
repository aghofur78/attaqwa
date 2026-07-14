<?php
require 'core/Database.php';
$db = Database::getInstance();
print_r($db->query('SELECT * FROM periode_kepengurusan')->fetchAll(PDO::FETCH_ASSOC));
