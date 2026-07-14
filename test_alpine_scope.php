<?php
$c = file_get_contents('views/pages/keuangan.php');
$pos = strpos($c, 'x-data="keuanganApp()"');
if ($pos !== false) {
    echo substr($c, $pos - 100, 200);
}
