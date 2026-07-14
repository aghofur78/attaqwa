<?php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://localhost/attaqwa/api/keuangan/get_report_data");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["csrf_token" => "dummy"]));
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Accept: application/json', 'X-Requested-With: XMLHttpRequest'));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// Need session cookie to authenticate, but we can bypass or just see what it returns
// We'll see if it says Unauthorized or Action tidak dikenali
$response = curl_exec($ch);
curl_close($ch);
echo "Response: " . $response;
