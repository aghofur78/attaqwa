<?php
require 'core/Database.php';

try {
    $db = Database::getInstance();
    $insert = $db->prepare("INSERT INTO kategori_dana (nama_kategori, jenis, keterangan) VALUES (?, ?, ?)");
    
    // ISAK 35 / PSAK 45 Standard Categories
    $categories = [
        ['Sumbangan Tidak Terikat', 'tanpa_pembatasan', 'Penerimaan dana bebas yang tidak memiliki batasan penggunaan'],
        ['Hasil Usaha dan Jasa', 'tanpa_pembatasan', 'Penerimaan dari kegiatan usaha yayasan atau jasa pelayanan'],
        ['Wakaf Tunai', 'dengan_pembatasan', 'Dana pokok wakaf yang tidak boleh berkurang nilainya'],
        ['Hibah Terikat', 'dengan_pembatasan', 'Hibah dari donatur untuk proyek/kegiatan spesifik tertentu']
    ];

    foreach($categories as $cat) {
        $insert->execute($cat);
    }

    echo "Categories added successfully!\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
