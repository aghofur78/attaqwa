<?php
$c = file_get_contents('views/pages/keuangan.php');
$pos = strpos($c, 'async loadReport()');
if ($pos !== false) {
    echo substr($c, $pos - 100, 500);
}
