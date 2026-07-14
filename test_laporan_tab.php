<?php
$c = file_get_contents('views/pages/keuangan.php');
$pos1 = strpos($c, "activeTab === 'laporan'");
if($pos1 !== false) { 
    echo substr($c, $pos1 - 200, 400); 
} else { 
    echo 'NO TAB LAPORAN'; 
}
