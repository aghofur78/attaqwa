<?php
$c = file_get_contents('api/keuangan.php');
preg_match_all('/case \'(.*?)\':/', $c, $matches);
print_r($matches[1]);
