<?php
require 'core/Database.php';

try {
    $db = Database::getInstance();
    
    // Pastikan periode aktif ada
    $stmt = $db->query("SELECT id FROM periode_kepengurusan WHERE status = 'aktif' LIMIT 1");
    $periode_id = $stmt->fetchColumn();
    
    if (!$periode_id) {
        // Jika tidak ada periode aktif, ambil periode terbaru atau buat baru
        $stmt = $db->query("SELECT id FROM periode_kepengurusan ORDER BY id DESC LIMIT 1");
        $periode_id = $stmt->fetchColumn();
        
        if (!$periode_id) {
            $db->exec("INSERT INTO periode_kepengurusan (nama_periode, tanggal_mulai, tanggal_selesai, status) VALUES ('Periode 2026', '2026-01-01', '2026-12-31', 'aktif')");
            $periode_id = $db->lastInsertId();
        }
    }

    // Ambil daftar kategori dana
    $kategori = $db->query("SELECT id, nama_kategori, jenis FROM kategori_dana")->fetchAll(PDO::FETCH_ASSOC);
    if (empty($kategori)) {
        die("Kategori dana masih kosong. Harap seed kategori dana terlebih dahulu.\n");
    }

    $kategori_tanpa = array_filter($kategori, fn($k) => $k['jenis'] == 'tanpa_pembatasan');
    $kategori_dengan = array_filter($kategori, fn($k) => $k['jenis'] == 'dengan_pembatasan');
    
    if (empty($kategori_tanpa)) $kategori_tanpa = $kategori;
    if (empty($kategori_dengan)) $kategori_dengan = $kategori;

    // Bersihkan tabel kas agar tidak duplikat berkali-kali
    $db->exec("TRUNCATE TABLE kas");

    $insertStmt = $db->prepare("
        INSERT INTO kas (tanggal, periode_id, jenis, kategori_dana_id, keterangan, nominal) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $data_kas = [];
    
    // Generate data untuk 3 bulan terakhir (Bulan berjalan, dan 2 bulan mundur)
    $bulan_sekarang = (int)date('n');
    $tahun_sekarang = (int)date('Y');
    
    for ($i = 0; $i < 3; $i++) {
        $bulan = $bulan_sekarang - $i;
        $tahun = $tahun_sekarang;
        if ($bulan <= 0) {
            $bulan += 12;
            $tahun -= 1;
        }
        
        $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        
        // Buat 10-15 transaksi tiap bulan
        $jml_transaksi = rand(10, 15);
        
        for ($j = 0; $j < $jml_transaksi; $j++) {
            $hari = rand(1, $jumlah_hari);
            $tanggal = sprintf("%04d-%02d-%02d", $tahun, $bulan, $hari);
            
            // 70% kemungkinan Pemasukan, 30% Pengeluaran
            $jenis = (rand(1, 100) <= 70) ? 'pemasukan' : 'pengeluaran';
            
            if ($jenis == 'pemasukan') {
                // Pemasukan bisa dengan pembatasan atau tanpa pembatasan
                $kat_array = (rand(1, 100) <= 60) ? $kategori_tanpa : $kategori_dengan;
                $k = $kat_array[array_rand($kat_array)];
                
                $nominal = rand(10, 200) * 50000; // Antara 500rb - 10jt
                
                $keterangan = "";
                if (stripos($k['nama_kategori'], 'zakat') !== false) {
                    $keterangan = "Terima dana zakat dari Hamba Allah";
                } elseif (stripos($k['nama_kategori'], 'pembangunan') !== false) {
                    $keterangan = "Infaq semen dan bata untuk masjid dari Jamaah";
                } elseif (stripos($k['nama_kategori'], 'yatim') !== false) {
                    $keterangan = "Santunan anak yatim rutin bulan " . date('F', mktime(0,0,0,$bulan,1));
                } else {
                    $keterangan = "Pemasukan kotak amal Jumat";
                }
                
                $data_kas[] = [$tanggal, $periode_id, 'pemasukan', $k['id'], $keterangan, $nominal];
                
            } else {
                // Pengeluaran biasanya tanpa pembatasan (operasional) atau dengan pembatasan (penyaluran)
                $kat_array = (rand(1, 100) <= 70) ? $kategori_tanpa : $kategori_dengan;
                $k = $kat_array[array_rand($kat_array)];
                
                $nominal = rand(5, 50) * 20000; // Antara 100rb - 1jt
                
                $keterangan = "";
                if (stripos($k['nama_kategori'], 'zakat') !== false) {
                    $keterangan = "Penyaluran zakat untuk 5 mustahik desa";
                } elseif (stripos($k['nama_kategori'], 'pembangunan') !== false) {
                    $keterangan = "Bayar tukang renovasi plafon masjid";
                } elseif (stripos($k['nama_kategori'], 'yatim') !== false) {
                    $keterangan = "Pembagian santunan anak yatim";
                } else {
                    $keterangan = "Biaya kebersihan dan tagihan PLN/PDAM";
                }
                
                $data_kas[] = [$tanggal, $periode_id, 'pengeluaran', $k['id'], $keterangan, $nominal];
            }
        }
    }
    
    // Sortir berdasarkan tanggal dari terlama ke terbaru
    usort($data_kas, function($a, $b) {
        return strtotime($a[0]) - strtotime($b[0]);
    });
    
    foreach ($data_kas as $data) {
        $insertStmt->execute($data);
    }
    
    // Update saldo_awal_kas untuk periode ini (Simulasi)
    $stmt = $db->prepare("SELECT COUNT(*) FROM keuangan_periode WHERE periode_id = ?");
    $stmt->execute([$periode_id]);
    if ($stmt->fetchColumn() == 0) {
        $db->prepare("INSERT INTO keuangan_periode (periode_id, saldo_awal_kas, status_buku) VALUES (?, 15000000, 'buka')")->execute([$periode_id]);
    }

    echo "Berhasil memasukkan " . count($data_kas) . " data kas simulasi!\n";
    
} catch (PDOException $e) {
    echo "Gagal: " . $e->getMessage() . "\n";
}
