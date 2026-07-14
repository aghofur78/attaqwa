<?php
require 'core/Database.php';

try {
    $db = Database::getInstance();
    $insert = $db->prepare("INSERT INTO kategori_dana (nama_kategori, jenis, keterangan) VALUES (?, ?, ?)");
    
    // Comprehensive ISAK 35 / PSAK 45 Standard Categories for Yayasan/Masjid
    $categories = [
        // --- TANPA PEMBATASAN (UNRESTRICTED) ---
        // Pendapatan yang penggunaannya tidak dibatasi oleh donatur, bisa digunakan untuk operasional umum yayasan/masjid.
        ['Kotak Amal / Tromol Umum', 'tanpa_pembatasan', 'Penerimaan dari kotak amal yang tidak ditentukan peruntukannya (operasional rutin).'],
        ['Infaq / Sedekah Umum', 'tanpa_pembatasan', 'Penerimaan infaq/sedekah bebas yang tidak terikat peruntukannya.'],
        ['Hasil Usaha dan Persewaan', 'tanpa_pembatasan', 'Penerimaan dari kegiatan usaha mandiri yayasan atau sewa aset (gedung, dll).'],
        ['Jasa Giro / Bagi Hasil Bank', 'tanpa_pembatasan', 'Penerimaan dari hasil penempatan dana di bank (bagi hasil/jasa giro).'],
        ['Hibah Tidak Mengikat', 'tanpa_pembatasan', 'Bantuan/Hibah dari pemerintah atau instansi yang tidak memiliki syarat penggunaan spesifik.'],
        
        // --- DENGAN PEMBATASAN (RESTRICTED) ---
        // Pendapatan yang penggunaannya dibatasi oleh donatur untuk tujuan spesifik tertentu.
        ['Zakat Fitrah', 'dengan_pembatasan', 'Dana zakat fitrah yang wajib disalurkan kepada asnaf tertentu pada waktu tertentu.'],
        ['Zakat Maal', 'dengan_pembatasan', 'Dana zakat harta yang wajib disalurkan kepada 8 asnaf.'],
        ['Infaq Pembangunan / Renovasi', 'dengan_pembatasan', 'Infaq yang dikhususkan donatur untuk pembangunan atau perbaikan fisik.'],
        ['Infaq Anak Yatim', 'dengan_pembatasan', 'Infaq yang dikhususkan donatur untuk santunan dan pembinaan anak yatim.'],
        ['Wakaf Tunai', 'dengan_pembatasan', 'Dana pokok wakaf tunai yang nilai pokoknya tidak boleh berkurang (hanya hasil pengelolaannya yang digunakan).'],
        ['Fidyah dan Kifarat', 'dengan_pembatasan', 'Dana fidyah dan kifarat yang harus disalurkan kepada fakir miskin.'],
        ['Dana Qurban / Aqiqah', 'dengan_pembatasan', 'Penerimaan dana khusus untuk pelaksanaan pemotongan hewan qurban atau aqiqah.'],
        ['Sumbangan Bencana Alam', 'dengan_pembatasan', 'Dana titipan donatur khusus untuk disalurkan ke korban bencana tertentu.']
    ];

    $count = 0;
    foreach($categories as $cat) {
        // Cek apakah sudah ada untuk menghindari duplikat nama yang sama
        $cek = $db->prepare("SELECT id FROM kategori_dana WHERE nama_kategori = ?");
        $cek->execute([$cat[0]]);
        if ($cek->fetchColumn() === false) {
            $insert->execute($cat);
            $count++;
        }
    }

    echo "Berhasil menambahkan $count kategori dana standar ISAK 35 / PSAK 45 ke database!\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
