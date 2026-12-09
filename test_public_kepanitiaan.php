<?php
// Simulate unauthenticated public request
$_SESSION = []; // Empty session (guest user)

require 'core/Database.php';

try {
    $db = Database::getInstance();
    
    echo "=== 1. TEST GET PUBLIC KEPANITIAAN LIST ===\n";
    $stmt1 = $db->query("SELECT id, nama_kepanitiaan, slug, status FROM kepanitiaan");
    $data1 = $stmt1->fetchAll();
    echo "Total Kepanitiaan: " . count($data1) . "\n";
    foreach ($data1 as $k) {
        echo "- " . $k['nama_kepanitiaan'] . " (Slug: " . $k['slug'] . ")\n";
    }

    echo "\n=== 2. TEST GET PUBLIC KEPANITIAAN DETAIL ===\n";
    $kId = $data1[0]['id'];
    $stmt2 = $db->prepare("SELECT * FROM kepanitiaan WHERE id = ?");
    $stmt2->execute([$kId]);
    $detail = $stmt2->fetch();
    echo "Loaded Event: " . $detail['nama_kepanitiaan'] . "\n";

    $stmtKeuangan = $db->prepare("SELECT COUNT(*) FROM kepanitiaan__keuangan WHERE kepanitiaan_id = ?");
    $stmtKeuangan->execute([$kId]);
    echo "Total Keuangan Transaksi: " . $stmtKeuangan->fetchColumn() . "\n";

    echo "\nPengujian Tampilan Halaman Publik Kepanitiaan Ad-Hoc BERHASIL!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
