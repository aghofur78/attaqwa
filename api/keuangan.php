<?php
require_once 'core/Database.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? ($urlParts[2] ?? '');

// Handle JSON payload from API.js
if (empty($_POST) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = json_decode(file_get_contents("php://input"), true);
    if (is_array($payload)) {
        $_POST = array_merge($_POST, $payload);
    }
}

$db = Database::getInstance();

$periode_id = $_SESSION['filter_periode_id'] ?? null;

if (!$periode_id) {
    echo json_encode(['status' => 'error', 'message' => 'Periode aktif tidak ditemukan']);
    exit;
}

try {
    // Check permission for modification actions
    $manageActions = ['add_kategori_dana', 'edit_kategori_dana', 'delete_kategori_dana', 'add_jurnal', 'batal_jurnal', 'add_piutang', 'bayar_piutang', 'add_utang', 'bayar_utang'];
    if (in_array($action, $manageActions)) {
        $subKey = strpos($action, 'kategori_dana') !== false ? 'kategori_dana' : 'keuangan';
        if (!Security::hasPermission($subKey, 'manage') && !Security::hasPermission('keuangan', 'manage')) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses mengubah data keuangan']);
            exit;
        }
    }

    switch ($action) {
        // --- KATEGORI DANA ---
        case 'list_kategori_dana':
            $stmt = $db->query("SELECT * FROM keuangan__kategori_dana ORDER BY jenis, nama_kategori");
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['status' => 'success', 'data' => $data]);
            break;
            
        case 'add_kategori_dana':
            $nama = $_POST['nama_kategori'] ?? '';
            $jenis = $_POST['jenis'] ?? 'tanpa_pembatasan';
            $ket = $_POST['keterangan'] ?? '';
            if (empty($nama)) throw new Exception('Nama kategori wajib diisi');
            
            $stmt = $db->prepare("INSERT INTO keuangan__kategori_dana (nama_kategori, jenis, keterangan) VALUES (?, ?, ?)");
            $stmt->execute([$nama, $jenis, $ket]);
            echo json_encode(['status' => 'success', 'message' => 'Kategori berhasil ditambahkan']);
            break;

        case 'delete_kategori_dana':
            $id = $_POST['id'] ?? 0;
            // Cek apakah dipakai di kas
            $cek = $db->prepare("SELECT COUNT(*) FROM keuangan__kas WHERE kategori_dana_id = ?");
            $cek->execute([$id]);
            if ($cek->fetchColumn() > 0) throw new Exception('Kategori tidak bisa dihapus karena sedang digunakan');
            
            $stmt = $db->prepare("DELETE FROM keuangan__kategori_dana WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['status' => 'success']);
            break;

        // --- KAS ---
        case 'list_kas':
            $stmt = $db->prepare("SELECT k.*, kd.nama_kategori, kd.jenis as jenis_dana FROM keuangan__kas k LEFT JOIN keuangan__kategori_dana kd ON k.kategori_dana_id = kd.id WHERE k.periode_id = ? ORDER BY k.tanggal DESC, k.id DESC");
            $stmt->execute([$periode_id]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['status' => 'success', 'data' => $data]);
            break;
            
        case 'add_kas':
            $jenis = $_POST['jenis'] ?? '';
            $nominal = str_replace(['.', ','], '', $_POST['nominal'] ?? '0');
            $ket = $_POST['keterangan'] ?? '';
            $tgl = $_POST['tanggal'] ?? date('Y-m-d');
            $kat_id = $_POST['kategori_dana_id'] ?? null;
            
            if (empty($jenis) || empty($nominal)) throw new Exception('Data tidak lengkap');
            if ($jenis == 'pemasukan' && empty($kat_id)) throw new Exception('Pemasukan wajib memilih kategori dana');
            
            $stmt = $db->prepare("INSERT INTO keuangan__kas (jenis, nominal, keterangan, tanggal, kategori_dana_id, periode_id) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$jenis, $nominal, $ket, $tgl, $kat_id, $periode_id]);
            echo json_encode(['status' => 'success', 'message' => 'Data kas berhasil disimpan']);
            break;

        case 'delete_kas':
            $id = $_POST['id'] ?? 0;
            $stmt = $db->prepare("DELETE FROM keuangan__kas WHERE id = ? AND periode_id = ?");
            $stmt->execute([$id, $periode_id]);
            echo json_encode(['status' => 'success']);
            break;

        case 'download_template_kas':
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="template_import_kas.csv"');
            $output = fopen('php://output', 'w');
            fputcsv($output, ['tanggal (YYYY-MM-DD)', 'jenis (pemasukan/pengeluaran)', 'kategori_dana_id (lihat di UI)', 'nominal', 'keterangan']);
            fputcsv($output, [date('Y-m-d'), 'pemasukan', '1', '500000', 'Contoh pemasukan']);
            fputcsv($output, [date('Y-m-d'), 'pengeluaran', '', '150000', 'Contoh pengeluaran (kategori_dana_id bisa dikosongkan untuk pengeluaran)']);
            fclose($output);
            exit;
            
        case 'import_kas':
            if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('File gagal diunggah');
            }
            $file = $_FILES['file']['tmp_name'];
            if (($handle = fopen($file, "r")) !== FALSE) {
                $header = fgetcsv($handle, 1000, ",");
                $inserted = 0;
                $db->beginTransaction();
                try {
                    $stmt = $db->prepare("INSERT INTO keuangan__kas (jenis, nominal, keterangan, tanggal, kategori_dana_id, periode_id) VALUES (?, ?, ?, ?, ?, ?)");
                    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                        if (count($data) < 5) continue;
                        $tgl = trim($data[0]);
                        $jenis = strtolower(trim($data[1]));
                        $kat_id = !empty(trim($data[2])) ? (int)trim($data[2]) : null;
                        $nominal = str_replace(['.', ','], '', trim($data[3]));
                        $ket = trim($data[4]);
                        
                        if ($jenis !== 'pemasukan' && $jenis !== 'pengeluaran') continue;
                        if (!is_numeric($nominal)) continue;
                        
                        $stmt->execute([$jenis, $nominal, $ket, $tgl, $kat_id, $periode_id]);
                        $inserted++;
                    }
                    $db->commit();
                    echo json_encode(['status' => 'success', 'message' => "$inserted baris kas berhasil diimpor!"]);
                } catch (Exception $e) {
                    $db->rollBack();
                    throw new Exception('Gagal memproses isi file: ' . $e->getMessage());
                }
                fclose($handle);
            } else {
                throw new Exception('Tidak dapat membaca file CSV');
            }
            break;

        // --- UTANG PIUTANG ---
        case 'list_utang_piutang':
            $stmt = $db->prepare("SELECT * FROM keuangan__utang_piutang WHERE periode_id = ? ORDER BY tanggal DESC");
            $stmt->execute([$periode_id]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['status' => 'success', 'data' => $data]);
            break;
            
        case 'add_utang_piutang':
            $jenis = $_POST['jenis'] ?? '';
            $nominal = str_replace(['.', ','], '', $_POST['nominal'] ?? '0');
            $ket = $_POST['keterangan'] ?? '';
            $tgl = $_POST['tanggal'] ?? date('Y-m-d');
            
            if (empty($jenis) || empty($nominal)) throw new Exception('Data tidak lengkap');
            
            $stmt = $db->prepare("INSERT INTO keuangan__utang_piutang (jenis, nominal, keterangan, tanggal, periode_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$jenis, $nominal, $ket, $tgl, $periode_id]);
            echo json_encode(['status' => 'success', 'message' => 'Data utang/piutang berhasil disimpan']);
            break;

        case 'update_status_up':
            $id = $_POST['id'] ?? 0;
            $status = $_POST['status'] ?? 'belum_lunas';
            $stmt = $db->prepare("UPDATE keuangan__utang_piutang SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            echo json_encode(['status' => 'success']);
            break;

        // --- INFO PERIODE (SALDO AWAL & CALK) ---
        case 'get_setup_data':
            $stmt = $db->query("SELECT tahun, saldo_awal_kas FROM keuangan__periode ORDER BY tahun DESC");
            $saldo = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $stmt2 = $db->query("SELECT DISTINCT tahun FROM keuangan__catatan_laporan ORDER BY tahun DESC");
            $years = $stmt2->fetchAll(PDO::FETCH_COLUMN);
            
            $stmt3 = $db->query("SELECT tahun, isi_catatan FROM keuangan__catatan_laporan ORDER BY tahun DESC");
            $list_calk = $stmt3->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'status' => 'success', 
                'data' => [
                    'saldo' => $saldo,
                    'years' => $years,
                    'list_calk' => $list_calk
                ]
            ]);
            break;

        case 'save_saldo_awal':
            $tahun = $_POST['tahun'] ?? date('Y');
            $saldo_awal = str_replace(['.', ','], '', $_POST['saldo'] ?? '0');
            $stmt = $db->prepare("INSERT INTO keuangan__periode (tahun, saldo_awal_kas) VALUES (?, ?) ON DUPLICATE KEY UPDATE saldo_awal_kas = ?");
            $stmt->execute([$tahun, $saldo_awal, $saldo_awal]);
            echo json_encode(['status' => 'success', 'message' => 'Saldo awal tersimpan']);
            break;

        case 'delete_saldo_awal':
            $tahun = $_POST['tahun'] ?? '';
            if ($tahun) {
                $stmt = $db->prepare("DELETE FROM keuangan__periode WHERE tahun = ?");
                $stmt->execute([$tahun]);
                echo json_encode(['status' => 'success', 'message' => 'Saldo awal dihapus']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Tahun tidak valid']);
            }
            break;

        case 'get_calk':
            $tahun = $_POST['tahun'] ?? date('Y');
            $stmt = $db->prepare("SELECT isi_catatan FROM keuangan__catatan_laporan WHERE tahun = ?");
            $stmt->execute([$tahun]);
            $calk = $stmt->fetchColumn() ?: '';
            echo json_encode(['status' => 'success', 'data' => ['calk' => $calk]]);
            break;

        case 'save_calk':
            $tahun = $_POST['tahun'] ?? date('Y');
            $calk = $_POST['calk'] ?? '';
            $stmt = $db->prepare("INSERT INTO keuangan__catatan_laporan (tahun, isi_catatan) VALUES (?, ?) ON DUPLICATE KEY UPDATE isi_catatan = ?");
            $stmt->execute([$tahun, $calk, $calk]);
            echo json_encode(['status' => 'success', 'message' => 'CaLK tersimpan']);
            break;
            
        case 'delete_calk':
            $tahun = $_POST['tahun'] ?? '';
            if ($tahun) {
                $stmt = $db->prepare("DELETE FROM keuangan__catatan_laporan WHERE tahun = ?");
                $stmt->execute([$tahun]);
                echo json_encode(['status' => 'success', 'message' => 'CaLK dihapus']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Tahun tidak valid']);
            }
            break;
            
        // --- DATA LAPORAN ---
        case 'get_report_data':
            $start_date = $_POST['start_date'] ?? null;
            $end_date = $_POST['end_date'] ?? null;
            
            $date_sql = "";
            $date_sql_k = "";
            $date_params = [];
            
            if ($start_date && $end_date) {
                $date_sql = " AND tanggal BETWEEN ? AND ?";
                $date_sql_k = " AND k.tanggal BETWEEN ? AND ?";
                $date_params = [$start_date, $end_date];
            }
            
            $base_params = array_merge([$periode_id], $date_params);

            // 1. Saldo Awal Tahun 
            $filter_year = $_POST['filter_year'] ?? date('Y');
            $stmt = $db->prepare("SELECT saldo_awal_kas FROM keuangan__periode WHERE tahun = ?");
            $stmt->execute([$filter_year]);
            $saldo_awal_base = $stmt->fetchColumn() ?: 0;
            
            // Hitung saldo kas masuk dan keluar SEBELUM start_date jika filter tanggal aktif
            $saldo_awal_tambahan = 0;
            if ($start_date && $end_date) {
                // Gunakan filter_year untuk membatasi query tambahan hanya dari awal tahun yang sama hingga start_date
                $year_start = $filter_year . "-01-01";
                $stmtPrevIn = $db->prepare("SELECT SUM(nominal) FROM keuangan__kas WHERE periode_id = ? AND jenis = 'pemasukan' AND tanggal >= ? AND tanggal < ?");
                $stmtPrevIn->execute([$periode_id, $year_start, $start_date]);
                $prevIn = $stmtPrevIn->fetchColumn() ?: 0;
                
                $stmtPrevOut = $db->prepare("SELECT SUM(nominal) FROM keuangan__kas WHERE periode_id = ? AND jenis = 'pengeluaran' AND tanggal >= ? AND tanggal < ?");
                $stmtPrevOut->execute([$periode_id, $year_start, $start_date]);
                $prevOut = $stmtPrevOut->fetchColumn() ?: 0;
                
                $saldo_awal_tambahan = $prevIn - $prevOut;
            }
            $saldo_awal = $saldo_awal_base + $saldo_awal_tambahan;
            
            // Ambil CaLK untuk tahun ini
            $stmtCalk = $db->prepare("SELECT isi_catatan FROM keuangan__catatan_laporan WHERE tahun = ?");
            $stmtCalk->execute([$filter_year]);
            $calk_content = $stmtCalk->fetchColumn() ?: '';
            
            // 2. Pemasukan (Total & Per Kategori)
            $stmtIn = $db->prepare("SELECT kd.jenis, SUM(k.nominal) as total FROM keuangan__kas k LEFT JOIN keuangan__kategori_dana kd ON k.kategori_dana_id = kd.id WHERE k.periode_id = ? AND k.jenis = 'pemasukan' {$date_sql_k} GROUP BY kd.jenis");
            $stmtIn->execute($base_params);
            $in_data = $stmtIn->fetchAll(PDO::FETCH_ASSOC);
            $pemasukan_tanpa = 0;
            $pemasukan_dengan = 0;
            foreach($in_data as $row) {
                if ($row['jenis'] == 'dengan_pembatasan') $pemasukan_dengan += $row['total'];
                else $pemasukan_tanpa += $row['total'];
            }
            $pemasukan_total = $pemasukan_tanpa + $pemasukan_dengan;
            
            // Pemasukan per kategori untuk rincian
            $stmtInDet = $db->prepare("SELECT kd.nama_kategori, kd.jenis, SUM(k.nominal) as total FROM keuangan__kas k LEFT JOIN keuangan__kategori_dana kd ON k.kategori_dana_id = kd.id WHERE k.periode_id = ? AND k.jenis = 'pemasukan' {$date_sql_k} GROUP BY kd.id");
            $stmtInDet->execute($base_params);
            $pemasukan_detail = $stmtInDet->fetchAll(PDO::FETCH_ASSOC);

            // 3. Pengeluaran
            $stmtOut = $db->prepare("SELECT SUM(nominal) as total FROM keuangan__kas WHERE periode_id = ? AND jenis = 'pengeluaran' {$date_sql}");
            $stmtOut->execute($base_params);
            $pengeluaran_total = $stmtOut->fetchColumn() ?: 0;
            // Pengeluaran per item (disederhanakan untuk laporan)
            $stmtOutDet = $db->prepare("SELECT keterangan, SUM(nominal) as total FROM keuangan__kas WHERE periode_id = ? AND jenis = 'pengeluaran' {$date_sql} GROUP BY keterangan");
            $stmtOutDet->execute($base_params);
            $pengeluaran_detail = $stmtOutDet->fetchAll(PDO::FETCH_ASSOC);

            // 4. Saldo Kas Akhir
            $saldo_akhir = $saldo_awal + $pemasukan_total - $pengeluaran_total;
            
            // 5. Utang & Piutang
            $stmtUP = $db->prepare("SELECT jenis, SUM(nominal) as total FROM keuangan__utang_piutang WHERE periode_id = ? AND status = 'belum_lunas' {$date_sql} GROUP BY jenis");
            $stmtUP->execute($base_params);
            $up_data = $stmtUP->fetchAll(PDO::FETCH_ASSOC);
            $utang = 0;
            $piutang = 0;
            foreach($up_data as $row) {
                if ($row['jenis'] == 'utang') $utang = $row['total'];
                if ($row['jenis'] == 'piutang') $piutang = $row['total'];
            }
            
            // 6. Aset Tetap
            // Anggap semua aset dibeli dari periode berjalan atau sebelumnya (tidak filter by periode_id karena aset bertahan lama).
            $stmtAset = $db->query("SELECT SUM(harga) as total FROM aset__master");
            $aset_tetap = $stmtAset->fetchColumn() ?: 0;

            // Perhitungan Laporan Posisi Keuangan (Neraca)
            $total_aset = $saldo_akhir + $piutang + $aset_tetap;
            $liabilitas = $utang;
            $aset_neto = $total_aset - $liabilitas;
            
            // Aset neto dengan pembatasan (Asumsi saldo awal tidak dipisah, dan saldo dibelanjakan campur. Di ISAK 35 ini lebih kompleks, tapi untuk versi sederhana, Aset Neto Dengan Pembatasan = Total Pemasukan Dengan Pembatasan yang belum terpakai. Kita asumsikan semua pengeluaran memotong Tanpa Pembatasan dulu).
            $aset_neto_dengan = $pemasukan_dengan; // Sederhananya
            $aset_neto_tanpa = $aset_neto - $aset_neto_dengan;

            echo json_encode([
                'status' => 'success',
                'data' => [
                    'calk' => $calk_content,
                    'khas' => [
                        'saldo_awal' => $saldo_awal,
                        'pemasukan' => $pemasukan_total,
                        'pengeluaran' => $pengeluaran_total,
                        'saldo_akhir' => $saldo_akhir
                    ],
                    'neraca' => [
                        'kas' => $saldo_akhir,
                        'piutang' => $piutang,
                        'aset_tetap' => $aset_tetap,
                        'total_aset' => $total_aset,
                        'liabilitas' => $liabilitas,
                        'aset_neto_tanpa' => $aset_neto_tanpa,
                        'aset_neto_dengan' => $aset_neto_dengan,
                        'total_liabilitas_neto' => ($liabilitas + $aset_neto_tanpa + $aset_neto_dengan)
                    ],
                    'aktivitas' => [
                        'pendapatan_tanpa' => $pemasukan_tanpa,
                        'pendapatan_dengan' => $pemasukan_dengan,
                        'pendapatan_detail' => $pemasukan_detail,
                        'beban_total' => $pengeluaran_total,
                        'beban_detail' => $pengeluaran_detail
                    ]
                ]
            ]);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Action tidak dikenali']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
