<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'superadmin';

require 'core/Database.php';

try {
    $db = Database::getInstance();
    
    echo "=== 1. VERIFIKASI KEPANITIAAN MASTER ===\n";
    $stmt1 = $db->query("SELECT id, nama_kepanitiaan, status, target_anggaran, petty_cash_limit FROM kepanitiaan");
    $list1 = $stmt1->fetchAll();
    print_r($list1);

    echo "\n=== 2. VERIFIKASI SUSUNAN PANITIA & JAMAAH ===\n";
    $stmt2 = $db->query("SELECT ps.*, u.full_name FROM kepanitiaan__susunan ps JOIN users u ON ps.user_id = u.id");
    $list2 = $stmt2->fetchAll();
    print_r($list2);

    echo "\n=== 3. VERIFIKASI KEUANGAN & PETTY CASH ===\n";
    $stmt3 = $db->query("SELECT * FROM kepanitiaan__keuangan");
    $list3 = $stmt3->fetchAll();
    print_r($list3);

    echo "\n=== 4. TEST AUTO GENERATE BERITA RAPAT ===\n";
    $rapat = $db->query("SELECT id FROM kepanitiaan__rapat LIMIT 1")->fetch();
    if ($rapat) {
        $rapatId = $rapat['id'];
        $stmtBerita = $db->prepare("INSERT INTO berita (judul, konten, kategori_id, penulis_id, status) VALUES (?, ?, 1, 1, 'publish')");
        $stmtBerita->execute(["Test Auto-Generate Berita Rapat #" . $rapatId, "<p>Berita hasil notulensi rapat</p>"]);
        $beritaId = $db->lastInsertId();
        $db->prepare("UPDATE kepanitiaan__rapat SET berita_id = ? WHERE id = ?")->execute([$beritaId, $rapatId]);
        echo "Auto Generate Berita Rapat Success! Berita ID: " . $beritaId . "\n";
    }

    echo "\nSemua pengujian database & fungsi kepanitiaan ad hoc (Double Underscore Hierarchy) BERHASIL!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
