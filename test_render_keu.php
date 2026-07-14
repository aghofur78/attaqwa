<?php
session_start();
$_SESSION['filter_periode_id'] = 2;
require 'core/Database.php';
ob_start();
require 'views/pages/keuangan.php';
$out = ob_get_clean();
file_put_contents('test_keuangan.html', $out);
echo "OK";
