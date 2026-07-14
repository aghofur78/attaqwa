<?php
require_once 'core/Database.php';
$db = Database::getInstance();

$categories = [
    ['kode' => 'TNH', 'nama' => 'Tanah dan Bangunan', 'ket' => 'Aset berupa tanah, gedung, dan bangunan permanen'],
    ['kode' => 'KND', 'nama' => 'Kendaraan', 'ket' => 'Kendaraan operasional roda dua dan empat'],
    ['kode' => 'ELK', 'nama' => 'Elektronik & Mesin', 'ket' => 'Aset elektronik seperti AC, komputer, mesin, dll'],
    ['kode' => 'MBL', 'nama' => 'Mebelair', 'ket' => 'Peralatan mebel seperti meja, kursi, lemari'],
    ['kode' => 'IBD', 'nama' => 'Perlengkapan Ibadah', 'ket' => 'Karpet, mimbar, mukena, sajadah, dll']
];

// Insert categories if not exist
$catIds = [];
foreach ($categories as $cat) {
    $stmt = $db->prepare("SELECT id FROM kategori_aset WHERE kode_kategori = ? OR nama_kategori = ?");
    $stmt->execute([$cat['kode'], $cat['nama']]);
    $id = $stmt->fetchColumn();
    
    if (!$id) {
        $ins = $db->prepare("INSERT INTO kategori_aset (kode_kategori, nama_kategori, keterangan) VALUES (?, ?, ?)");
        $ins->execute([$cat['kode'], $cat['nama'], $cat['ket']]);
        $id = $db->lastInsertId();
    }
    $catIds[$cat['kode']] = $id;
}

$seedAssets = [
    // Tanah dan Bangunan
    ['kode_kat' => 'TNH', 'nama' => 'Tanah Wakaf Yayasan 500m2', 'kondisi' => 'Baik', 'lokasi' => 'Pusat Yayasan', 'harga' => 1500000000],
    ['kode_kat' => 'TNH', 'nama' => 'Gedung Utama (Sekretariat)', 'kondisi' => 'Baik', 'lokasi' => 'Pusat Yayasan', 'harga' => 850000000],
    
    // Kendaraan
    ['kode_kat' => 'KND', 'nama' => 'Mobil Ambulans', 'kondisi' => 'Baik', 'lokasi' => 'Garasi Yayasan', 'harga' => 250000000],
    ['kode_kat' => 'KND', 'nama' => 'Motor Operasional Honda Revo', 'kondisi' => 'Baik', 'lokasi' => 'Garasi Yayasan', 'harga' => 15000000],
    
    // Elektronik
    ['kode_kat' => 'ELK', 'nama' => 'AC Split 1 PK Panasonic', 'kondisi' => 'Baik', 'lokasi' => 'Ruang Sekretariat', 'harga' => 3500000],
    ['kode_kat' => 'ELK', 'nama' => 'Laptop Operasional Lenovo', 'kondisi' => 'Baik', 'lokasi' => 'Ruang Administrasi', 'harga' => 7500000],
    ['kode_kat' => 'ELK', 'nama' => 'Printer Epson L3110', 'kondisi' => 'Baik', 'lokasi' => 'Ruang Administrasi', 'harga' => 2200000],
    ['kode_kat' => 'ELK', 'nama' => 'Sound System Masjid (Lengkap)', 'kondisi' => 'Baik', 'lokasi' => 'Masjid', 'harga' => 15000000],
    
    // Mebelair
    ['kode_kat' => 'MBL', 'nama' => 'Meja Kerja Direktur', 'kondisi' => 'Baik', 'lokasi' => 'Ruang Ketua', 'harga' => 1200000],
    ['kode_kat' => 'MBL', 'nama' => 'Kursi Kantor Ergonomis', 'kondisi' => 'Baik', 'lokasi' => 'Ruang Ketua', 'harga' => 800000],
    ['kode_kat' => 'MBL', 'nama' => 'Lemari Arsip Kaca', 'kondisi' => 'Baik', 'lokasi' => 'Ruang Administrasi', 'harga' => 2500000],
    ['kode_kat' => 'MBL', 'nama' => 'Rak Sepatu', 'kondisi' => 'Baik', 'lokasi' => 'Teras Masjid', 'harga' => 350000],
    
    // Perlengkapan Ibadah
    ['kode_kat' => 'IBD', 'nama' => 'Karpet Masjid Tebal (Role)', 'kondisi' => 'Baik', 'lokasi' => 'Ruang Utama Masjid', 'harga' => 25000000],
    ['kode_kat' => 'IBD', 'nama' => 'Mimbar Jati Ukir', 'kondisi' => 'Baik', 'lokasi' => 'Ruang Utama Masjid', 'harga' => 5000000],
    ['kode_kat' => 'IBD', 'nama' => 'Jam Dinding Digital Jadwal Sholat', 'kondisi' => 'Baik', 'lokasi' => 'Ruang Utama Masjid', 'harga' => 1500000]
];

foreach ($seedAssets as $asset) {
    $kategori_id = $catIds[$asset['kode_kat']];
    
    $stmtLast = $db->prepare("SELECT COUNT(*) FROM aset WHERE kategori_id = ?");
    $stmtLast->execute([$kategori_id]);
    $count = $stmtLast->fetchColumn() + 1;
    
    $nomor_aset = $asset['kode_kat'] . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    
    $ins = $db->prepare("INSERT INTO aset (kategori_id, nomor_aset, nama_aset, kondisi, lokasi, tanggal_perolehan, harga, keterangan) 
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $ins->execute([
        $kategori_id,
        $nomor_aset,
        $asset['nama'],
        $asset['kondisi'],
        $asset['lokasi'],
        date('Y-m-d', strtotime('-' . rand(30, 1000) . ' days')),
        $asset['harga'],
        'Seed data standar inventaris'
    ]);
}

echo "Berhasil menambahkan " . count($seedAssets) . " data aset inventaris beserta harganya.";
