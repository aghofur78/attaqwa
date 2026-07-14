<?php
$lines = file('views/pages/keuangan.php');
foreach($lines as $i => $line) {
    if (strpos($line, '<div x-show="activeTab === \'laporan\'"') !== false) { echo "Start: " . ($i+1) . "\n"; }
    if (strpos($line, '<!-- END TABS -->') !== false) { echo "End: " . ($i+1) . "\n"; }
}
