<?php
$c = file_get_contents('views/layout/header.php');
$pos = strpos($c, 'const api');
if ($pos !== false) {
    echo substr($c, $pos, 800);
}
