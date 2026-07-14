<?php
$c = file_get_contents('views/pages/keuangan.php');
$pos1 = strpos($c, 'activeTab === \'setup\'');
$pos2 = strpos($c, 'activeTab === \'kas\'');

if ($pos1 !== false && $pos2 !== false) {
    echo substr($c, $pos1 - 100, $pos2 - $pos1 + 100);
} else {
    echo "Markers not found";
}
