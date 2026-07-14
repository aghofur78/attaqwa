<?php
$lines = file("views/pages/keuangan.php");
$out = "";
foreach ($lines as $k => $v) {
    $i = $k + 1;
    if (($i >= 27 && $i <= 108) || 
        ($i >= 176 && $i <= 230) || 
        ($i >= 376 && $i <= 420) || 
        ($i >= 593 && $i <= 626)) {
        continue;
    }
    $out .= $v;
}
file_put_contents("views/pages/keuangan.php", $out);
echo "Done";
