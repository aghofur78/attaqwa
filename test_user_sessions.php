<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'superadmin';
$_SESSION['role'] = 'superadmin';

require_once 'core/Database.php';
require_once 'core/Security.php';
require_once 'core/AccessTracker.php';

echo "=== 1. TEST LOGGING ACCESS TRACKER ===\n";
AccessTracker::log('statistik_akses');
echo "Log pencatatan akses 'statistik_akses' berhasil dipanggil.\n\n";

echo "=== 2. TEST GET USER SESSIONS API ===\n";

$_SERVER['REQUEST_METHOD'] = 'GET';
$_GET['action'] = 'stats';

ob_start();
require 'api/user_sessions.php';
$output = ob_get_clean();

$res = json_decode($output, true);
echo "API Status: " . ($res['status'] ?? 'error') . "\n";
echo "Total Online Now: " . ($res['data']['summary']['online_total'] ?? 0) . "\n";
echo "Active Logged In Users: " . count($res['data']['online_users_list'] ?? []) . "\n";
echo "Active Guest Visitors: " . count($res['data']['online_guests_list'] ?? []) . "\n";

if ($res['status'] === 'success') {
    echo "\nPengujian Modul Statistik Akses & Sesi Online BERHASIL!\n";
} else {
    echo "\nPengujian GAGAL: " . json_encode($res) . "\n";
}
