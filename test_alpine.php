<?php
$c = file_get_contents('views/layout/header.php');
$pos = strpos($c, 'alpine');
if ($pos !== false) { echo substr($c, $pos - 50, 150); }
