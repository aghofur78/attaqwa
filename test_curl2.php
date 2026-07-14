<?php
$ch = curl_init('http://localhost/attaqwa/api/keuangan/get_periode_info');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, 1);
echo curl_exec($ch);
