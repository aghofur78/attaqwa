<?php
$c = file_get_contents('views/pages/keuangan.php');
$pos1 = strpos($c, '<!-- Kategori Dana -->');
$pos2 = strpos($c, '<!-- TAB 2: Input Kas Harian -->');
if ($pos1 !== false && $pos2 !== false) {
    echo substr($c, $pos1 - 100, $pos2 - $pos1 + 100);
}
