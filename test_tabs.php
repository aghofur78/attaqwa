<?php
$c = file_get_contents('views/pages/keuangan.php');
$pos = strpos($c, 'tabs: [');
if ($pos !== false) {
    echo substr($c, $pos, 250);
}
