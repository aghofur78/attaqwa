<?php
function getKemenagDateString($time = null) {
    $time = $time ?: time();
    $d = intval(date('j', $time));
    $m = intval(date('n', $time));
    $y = intval(date('Y', $time));

    $masehiMonths = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $masehiStr = "$d " . ($masehiMonths[$m] ?? '') . " $y";

    $julian = intval((1461 * ($y + 4800 + intval(($m - 14) / 12))) / 4) +
              intval((367 * ($m - 2 - 12 * (intval(($m - 14) / 12)))) / 12) -
              intval((3 * (intval(($y + 4900 + intval(($m - 14) / 12)) / 100))) / 4) +
              $d - 32075;

    $daysPassed = $julian - 1948440;
    $hYear = intval((30 * $daysPassed + 10646) / 10631);
    $daysInYear = $daysPassed - intval((10631 * $hYear - 10646) / 30);
    
    $hMonth = intval(floor(($daysInYear + 0.5) / 29.530588)) + 1;
    if ($hMonth > 12) $hMonth = 12;
    if ($hMonth < 1) $hMonth = 1;
    
    $daysInMonths = intval(floor(($hMonth - 1) * 29.530588));
    $hDay = intval($daysInYear - $daysInMonths);

    if ($hDay <= 0) {
        $hMonth -= 1;
        if ($hMonth < 1) {
            $hMonth = 12;
            $hYear -= 1;
        }
        $hDay = 29;
    }

    $hijriMonths = [
        1 => 'Muharram', 'Safar', 'Rabiul Awal', 'Rabiul Akhir', 
        'Jumadil Awal', 'Jumadil Akhir', 'Rajab', 'Sya\'ban', 
        'Ramadhan', 'Syawal', 'Zulqa\'dah', 'Zulhijjah'
    ];
    
    $monthName = $hijriMonths[$hMonth] ?? 'Muharram';
    return "$hDay $monthName $hYear H / $masehiStr";
}

echo getKemenagDateString(strtotime('2026-07-14')) . "\n";
