<?php
$c = file_get_contents('core/Router.php');

// Add laporan to private_routes
$c = str_replace("'users', 'roles', 'keuangan']", "'users', 'roles', 'keuangan', 'laporan']", $c);

// Add laporan to validPages
$c = str_replace("'aset', 'kategori_aset']", "'aset', 'kategori_aset', 'laporan']", $c);

// Add laporan permission alias (same as keuangan)
if (strpos($c, "'laporan' => 'keuangan'") === false) {
    $c = str_replace("'keuangan' => 'keuangan',", "'keuangan' => 'keuangan',\n            'laporan' => 'keuangan',", $c);
}

file_put_contents('core/Router.php', $c);
echo 'OK';
