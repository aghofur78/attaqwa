<?php
$c = file_get_contents('api/keuangan.php');
$c = str_replace("case 'get_report_data':", "case 'get_report_data':\nfile_put_contents('debug.txt', date('Y-m-d H:i:s') . ' - get_report_data called with periode_id: ' . \$periode_id . '\n', FILE_APPEND);", $c);
file_put_contents('api/keuangan.php', $c);
