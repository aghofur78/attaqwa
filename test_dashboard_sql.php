<?php
require 'core/Database.php';

try {
    $db = Database::getInstance();
    
    // Test the specific query for statistik program kerja
    $stmt = $db->prepare("
        SELECT 
            kp.nama_kategori, 
            SUM(CASE WHEN p.status = 'selesai' THEN 1 ELSE 0 END) as jml_selesai,
            SUM(CASE WHEN p.status = 'berjalan' THEN 1 ELSE 0 END) as jml_berjalan,
            SUM(CASE WHEN p.status = 'rencana' THEN 1 ELSE 0 END) as jml_rencana,
            COUNT(p.id) as total_program
        FROM kategori_program kp
        LEFT JOIN program p ON p.kategori_id = kp.id 
        GROUP BY kp.id, kp.nama_kategori 
        ORDER BY total_program DESC, kp.nama_kategori ASC
    ");
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Result:\n";
    print_r($result);
} catch (PDOException $e) {
    echo "SQL Error: " . $e->getMessage();
}
