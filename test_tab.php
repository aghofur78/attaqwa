<?php
$c = file_get_contents('views/pages/keuangan.php');
$start = strpos($c, '<div x-show="activeTab === \'laporan\'"');
if ($start !== false) {
    echo substr($c, $start, 8000);
}
