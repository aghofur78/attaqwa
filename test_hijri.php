<?php
$fmt = new IntlDateFormatter("id_ID@calendar=islamic", IntlDateFormatter::FULL, IntlDateFormatter::NONE, 'Asia/Jakarta', IntlDateFormatter::TRADITIONAL);
if ($fmt) {
    echo $fmt->format(new DateTime());
} else {
    echo "IntlDateFormatter failed or not installed.";
}
