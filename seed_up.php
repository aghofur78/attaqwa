<?php
require 'core/Database.php';

try {
    $db = Database::getInstance();
    
    // Clear old data
    $db->exec("TRUNCATE TABLE utang_piutang");
    
    // Use active periode
    $stmt = $db->query("SELECT id FROM periode_kepengurusan WHERE status = 'berjalan' LIMIT 1");
    $periode_id = $stmt->fetchColumn();
    if (!$periode_id) $periode_id = 1;
    
    $insertStmt = $db->prepare("
        INSERT INTO utang_piutang (jenis, nominal, keterangan, tanggal, periode_id, status) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    $data_up = [
        ['utang', 1500000, 'Utang material toko bangunan untuk perbaikan toilet masjid', date('Y-m-d', strtotime('-15 days')), $periode_id, 'belum_lunas'],
        ['piutang', 500000, 'Pinjaman pengurus untuk keperluan mendesak', date('Y-m-d', strtotime('-10 days')), $periode_id, 'belum_lunas'],
        ['utang', 2000000, 'Biaya cetak kalender yayasan 2026 (DP)', date('Y-m-d', strtotime('-5 days')), $periode_id, 'belum_lunas'],
        ['piutang', 750000, 'Kelebihan bayar catering acara maulid', date('Y-m-d', strtotime('-2 days')), $periode_id, 'lunas'],
        ['utang', 300000, 'Pinjaman kas untuk konsumsi rapat mendadak', date('Y-m-d'), $periode_id, 'belum_lunas']
    ];
    
    foreach ($data_up as $data) {
        $insertStmt->execute($data);
    }
    
    echo "Berhasil memasukkan 5 data utang piutang simulasi!\n";
    
} catch (PDOException $e) {
    echo "Gagal: " . $e->getMessage() . "\n";
}
