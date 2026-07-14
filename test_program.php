<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'superadmin';
$cookie = 'PHPSESSID=' . session_id();
session_write_close(); // Unlock session

$ch = curl_init('http://localhost/attaqwa/api/program/get?id=1');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIE, $cookie);
$response = curl_exec($ch);
curl_close($ch);

echo "RESPONSE:\n";
echo $response;
