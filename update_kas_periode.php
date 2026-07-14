<?php
require 'core/Database.php';
$db = Database::getInstance();
$db->exec('UPDATE kas SET periode_id = 1 WHERE periode_id = 2');
echo 'OK kas';
