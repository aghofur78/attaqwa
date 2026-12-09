<?php
// API for Kepanitiaan Ad-Hoc (Event Microsite & Workspace)
$action = $_GET['action'] ?? $urlParts[2] ?? 'list';
$db = Database::getInstance();

header('Content-Type: application/json');

$role = strtolower($_SESSION['role'] ?? '');
$user_id = $_SESSION['user_id'] ?? 1;

// -------------------------------------------------------------
// GET ACTIONS
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    // 1. List Kepanitiaan (Primary Source: `kepanitiaan__master` table)
    if ($action === 'list') {
        $status = $_GET['status'] ?? null;
        $where = [];
        $params = [];

        if (!empty($status)) {
            $where[] = "k.status = ?";
            $params[] = $status;
        }

        $whereSql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
        $stmt = $db->prepare("SELECT 
            k.id, 
            k.program_id,
            k.nama_kepanitiaan,
            k.slug,
            COALESCE(NULLIF(k.deskripsi, ''), p.keterangan, '') as deskripsi,
            p.keterangan as deskripsi_program,
            COALESCE(NULLIF(k.target_anggaran, 0), p.anggaran, 0) as target_anggaran,
            COALESCE(k.petty_cash_limit, 5000000) as petty_cash_limit,
            COALESCE(NULLIF(k.status, ''), p.status, 'rencana') as status,
            p.status as status_program,
            COALESCE(NULLIF(k.tanggal_mulai, '0000-00-00'), p.tanggal_pelaksanaan) as tanggal_mulai,
            k.tanggal_selesai,
            p.tanggal_pelaksanaan as tanggal_program,
            k.created_at,
            (SELECT COUNT(*) FROM kepanitiaan__susunan ps WHERE ps.kepanitiaan_id = k.id) as total_panitia,
            (SELECT COALESCE(SUM(nominal),0) FROM kepanitiaan__keuangan pk WHERE pk.kepanitiaan_id = k.id AND pk.tipe = 'pemasukan') as total_pemasukan,
            (SELECT COALESCE(SUM(nominal),0) FROM kepanitiaan__keuangan pk WHERE pk.kepanitiaan_id = k.id AND pk.tipe = 'pengeluaran') as total_pengeluaran,
            (SELECT COALESCE(SUM(nominal),0) FROM kepanitiaan__keuangan pk WHERE pk.kepanitiaan_id = k.id AND pk.tipe = 'pengeluaran' AND pk.sumber_jenis = 'petty_cash') as total_petty_cash
            FROM kepanitiaan__master k
            LEFT JOIN program__master p ON k.program_id = p.id OR (k.program_id IS NULL AND k.id = p.id)
            $whereSql 
            ORDER BY k.id DESC");
        $stmt->execute($params);
        $data = $stmt->fetchAll();

        // Calculate sisa petty cash limit & saldo kas for each
        foreach ($data as &$item) {
            $item['saldo_kas_kegiatan'] = floatval($item['total_pemasukan']) - floatval($item['total_pengeluaran']);
            $item['sisa_petty_cash'] = floatval($item['petty_cash_limit']) - floatval($item['total_petty_cash']);
        }

        echo json_encode(['status' => 'success', 'data' => $data]);
        exit;
    }

    // 2. Detail Kepanitiaan Full Data
    if ($action === 'detail') {
        $id = intval($_GET['id'] ?? 0);
        $slug = trim($_GET['slug'] ?? '');

        if ($id > 0) {
            $stmt = $db->prepare("SELECT k.*, 
                COALESCE(NULLIF(k.deskripsi, ''), p.keterangan, '') as deskripsi,
                p.keterangan as deskripsi_program, 
                p.tanggal_pelaksanaan as tanggal_program, 
                COALESCE(NULLIF(k.status, ''), p.status, 'rencana') as status,
                p.status as status_program 
                FROM kepanitiaan__master k 
                LEFT JOIN program__master p ON k.program_id = p.id OR (k.program_id IS NULL AND k.id = p.id) 
                WHERE k.id = ?");
            $stmt->execute([$id]);
        } else {
            $stmt = $db->prepare("SELECT k.*, 
                COALESCE(NULLIF(k.deskripsi, ''), p.keterangan, '') as deskripsi,
                p.keterangan as deskripsi_program, 
                p.tanggal_pelaksanaan as tanggal_program, 
                COALESCE(NULLIF(k.status, ''), p.status, 'rencana') as status,
                p.status as status_program 
                FROM kepanitiaan__master k 
                LEFT JOIN program__master p ON k.program_id = p.id OR (k.program_id IS NULL AND k.id = p.id) 
                WHERE k.slug = ?");
            $stmt->execute([$slug]);
        }

        $panitia = $stmt->fetch();

        if (!$panitia) {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Kepanitiaan tidak ditemukan']);
            exit;
        }

        $kId = $panitia['id'];

        // Susunan Panitia & User Data
        $stmtSusunan = $db->prepare("SELECT ps.*, u.username, u.full_name, u.email, u.phone_number as phone, u.role as role_utama 
            FROM kepanitiaan__susunan ps 
            JOIN kelola__users u ON ps.user_id = u.id 
            WHERE ps.kepanitiaan_id = ? 
            ORDER BY FIELD(ps.jabatan, 'Ketua Panitia', 'Ketua', 'Wakil Ketua', 'Sekretaris', 'Bendahara'), ps.created_at ASC");
        $stmtSusunan->execute([$kId]);
        $susunan = $stmtSusunan->fetchAll();

        // Alur Kerja & Tasks
        $stmtAlur = $db->prepare("SELECT ak.*, u.full_name as pj_name 
            FROM kepanitiaan__alur_kerja ak 
            LEFT JOIN kelola__users u ON ak.penanggung_jawab_id = u.id 
            WHERE ak.kepanitiaan_id = ? 
            ORDER BY FIELD(ak.tahapan, 'persiapan', 'pelaksanaan', 'pasca_kegiatan'), ak.tenggat_waktu ASC");
        $stmtAlur->execute([$kId]);
        $alurKerja = $stmtAlur->fetchAll();

        // Rapat & Notulensi
        $stmtRapat = $db->prepare("SELECT pr.*, u1.full_name as pimpinan_name, u2.full_name as notulis_name 
            FROM kepanitiaan__rapat pr 
            LEFT JOIN kelola__users u1 ON pr.pimpinan_rapat_id = u1.id 
            LEFT JOIN kelola__users u2 ON pr.notulis_id = u2.id 
            WHERE pr.kepanitiaan_id = ? 
            ORDER BY pr.tanggal_rapat DESC");
        $stmtRapat->execute([$kId]);
        $rapat = $stmtRapat->fetchAll();

        // Keuangan & Transactions
        $stmtKeuangan = $db->prepare("SELECT pk.*, u.full_name as pencatat 
            FROM kepanitiaan__keuangan pk 
            LEFT JOIN kelola__users u ON pk.created_by = u.id 
            WHERE pk.kepanitiaan_id = ? 
            ORDER BY pk.tanggal DESC, pk.id DESC");
        $stmtKeuangan->execute([$kId]);
        $keuangan = $stmtKeuangan->fetchAll();

        // Kebutuhan Persiapan
        $stmtKebutuhan = $db->prepare("SELECT * FROM kepanitiaan__kebutuhan WHERE kepanitiaan_id = ? ORDER BY id DESC");
        $stmtKebutuhan->execute([$kId]);
        $kebutuhan = $stmtKebutuhan->fetchAll();

        // Dokumentasi
        $stmtDok = $db->prepare("SELECT * FROM kepanitiaan__dokumentasi WHERE kepanitiaan_id = ? ORDER BY created_at DESC");
        $stmtDok->execute([$kId]);
        $dokumentasi = $stmtDok->fetchAll();

        // Financial summary calculation
        $totalPemasukan = 0;
        $totalPengeluaran = 0;
        $totalDonasi = 0;
        $totalPettyCash = 0;

        foreach ($keuangan as $row) {
            $nom = floatval($row['nominal']);
            if ($row['tipe'] === 'pemasukan') {
                $totalPemasukan += $nom;
                if ($row['sumber_jenis'] === 'donasi_jamaah') {
                    $totalDonasi += $nom;
                }
            } else {
                $totalPengeluaran += $nom;
                if ($row['sumber_jenis'] === 'petty_cash') {
                    $totalPettyCash += $nom;
                }
            }
        }

        $summary = [
            'total_pemasukan' => $totalPemasukan,
            'total_pengeluaran' => $totalPengeluaran,
            'saldo_akhir' => $totalPemasukan - $totalPengeluaran,
            'total_donasi' => $totalDonasi,
            'total_petty_cash_used' => $totalPettyCash,
            'sisa_petty_cash' => floatval($panitia['petty_cash_limit']) - $totalPettyCash,
            'persen_anggaran' => floatval($panitia['target_anggaran']) > 0 ? round(($totalPemasukan / floatval($panitia['target_anggaran'])) * 100, 1) : 0
        ];

        echo json_encode([
            'status' => 'success',
            'data' => [
                'kepanitiaan' => $panitia,
                'susunan' => $susunan,
                'alur_kerja' => $alurKerja,
                'rapat' => $rapat,
                'keuangan' => $keuangan,
                'kebutuhan' => $kebutuhan,
                'dokumentasi' => $dokumentasi,
                'summary' => $summary
            ]
        ]);
        exit;
    }

    // 3. User Keaktifan Jamaah List
    if ($action === 'keaktifan_jamaah') {
        $stmt = $db->query("SELECT u.id, u.username, u.full_name, u.rt, u.rw,
            COUNT(ps.id) as total_kepanitiaan,
            COALESCE(SUM(ps.poin_keaktifan), 0) as total_poin,
            GROUP_CONCAT(CONCAT(k.nama_kepanitiaan, ' (', ps.jabatan, ')') SEPARATOR ', ') as daftar_peran
            FROM kelola__users u
            LEFT JOIN kepanitiaan__susunan ps ON u.id = ps.user_id
            LEFT JOIN kepanitiaan__master k ON ps.kepanitiaan_id = k.id
            GROUP BY u.id
            HAVING total_kepanitiaan > 0
            ORDER BY total_poin DESC");
        $data = $stmt->fetchAll();

        echo json_encode(['status' => 'success', 'data' => $data]);
        exit;
    }
}

// -------------------------------------------------------------
// POST MODIFICATION ACTIONS
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = json_decode(file_get_contents("php://input"), true);
    if (!$payload) {
        $payload = $_POST;
    }

    // Verify CSRF token
    if (!isset($payload['csrf_token']) || !Security::verifyCSRFToken($payload['csrf_token'])) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Token CSRF tidak valid']);
        exit;
    }

    // A0. Tambah Kepanitiaan dari Program yang sudah ada
    if ($action === 'save_from_program') {
        $program_id       = intval($payload['program_id'] ?? 0);
        $petty_cash_limit = floatval($payload['petty_cash_limit'] ?? 5000000);
        $target_anggaran  = floatval($payload['target_anggaran'] ?? 0);
        $nama_kepanitiaan = trim($payload['nama_kepanitiaan'] ?? '');
        $deskripsi        = trim($payload['deskripsi'] ?? '');
        $tanggal_mulai    = trim($payload['tanggal_mulai'] ?? '');
        $tanggal_selesai  = trim($payload['tanggal_selesai'] ?? '');
        $status           = trim($payload['status'] ?? 'rencana');

        if ($program_id <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Program wajib dipilih.']);
            exit;
        }
        $pStmt = $db->prepare("SELECT * FROM program__master WHERE id = ?");
        $pStmt->execute([$program_id]);
        $pData = $pStmt->fetch(PDO::FETCH_ASSOC);
        if (!$pData) {
            echo json_encode(['status' => 'error', 'message' => 'Program tidak ditemukan.']);
            exit;
        }

        $namaFinal = $nama_kepanitiaan ?: $pData['nama_program'];

        // Cek jika sudah ada di kepanitiaan
        $chk = $db->prepare("SELECT id FROM kepanitiaan__master WHERE program_id = ? OR id = ?");
        $chk->execute([$program_id, $program_id]);
        $existing = $chk->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            $kId = $existing['id'];
            $stmtUp = $db->prepare("UPDATE kepanitiaan__master SET 
                program_id = ?,
                nama_kepanitiaan = ?,
                deskripsi = ?,
                tanggal_mulai = ?,
                tanggal_selesai = ?,
                target_anggaran = ?,
                petty_cash_limit = ?,
                status = ?
                WHERE id = ?");
            $stmtUp->execute([
                $program_id,
                $namaFinal,
                $deskripsi ?: ($pData['keterangan'] ?? ''),
                $tanggal_mulai ?: ($pData['tanggal_pelaksanaan'] ?? null),
                $tanggal_selesai ?: null,
                $target_anggaran ?: ($pData['anggaran'] ?? 0),
                $petty_cash_limit,
                $status ?: ($pData['status'] ?? 'rencana'),
                $kId
            ]);
            echo json_encode(['status' => 'success', 'message' => 'Kepanitiaan berhasil diperbarui.', 'id' => $kId]);
            exit;
        }

        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $namaFinal), '-'));
        $cSlug = $db->prepare("SELECT id FROM kepanitiaan__master WHERE slug = ?");
        $cSlug->execute([$slug]);
        if ($cSlug->fetch()) { $slug .= '-' . rand(10, 99); }

        $ins = $db->prepare("INSERT INTO kepanitiaan__master
            (program_id, nama_kepanitiaan, slug, deskripsi, tanggal_mulai, tanggal_selesai, target_anggaran, petty_cash_limit, status, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $ins->execute([
            $program_id,
            $namaFinal,
            $slug,
            $deskripsi ?: ($pData['keterangan'] ?? ''),
            $tanggal_mulai ?: ($pData['tanggal_pelaksanaan'] ?? null),
            $tanggal_selesai ?: null,
            $target_anggaran ?: ($pData['anggaran'] ?? 0),
            $petty_cash_limit,
            $status ?: ($pData['status'] ?? 'rencana'),
            $user_id
        ]);
        $kId = $db->lastInsertId();
        echo json_encode(['status' => 'success', 'message' => 'Kepanitiaan berhasil ditambahkan.', 'id' => $kId]);
        exit;
    }

    // A. Save / Edit Kepanitiaan Master
    if ($action === 'save_kepanitiaan') {

        $id = intval($payload['id'] ?? 0);
        $nama = trim($payload['nama_kepanitiaan'] ?? '');
        $deskripsi = trim($payload['deskripsi'] ?? '');
        $tanggal_mulai = !empty($payload['tanggal_mulai']) ? $payload['tanggal_mulai'] : NULL;
        $tanggal_selesai = !empty($payload['tanggal_selesai']) ? $payload['tanggal_selesai'] : NULL;
        $target_anggaran = floatval($payload['target_anggaran'] ?? 0);
        $petty_cash_limit = floatval($payload['petty_cash_limit'] ?? 0);
        $status = $payload['status'] ?? 'perencanaan';

        if (empty($nama)) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Nama Kepanitiaan wajib diisi']);
            exit;
        }

        // Generate Slug
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $nama), '-'));
        if (empty($slug)) $slug = 'event-' . time();

        if ($id > 0) {
            // Update program__master table
            $stmtProg = $db->prepare("UPDATE program__master SET 
                nama_program = ?, keterangan = ?, anggaran = ?, status = ?, tanggal_pelaksanaan = ? WHERE id = ?");
            $stmtProg->execute([$nama, $deskripsi, $target_anggaran, $status, $tanggal_mulai, $id]);

            // Sync kepanitiaan table
            $stmt = $db->prepare("UPDATE kepanitiaan__master SET 
                nama_kepanitiaan = ?, deskripsi = ?, tanggal_mulai = ?, tanggal_selesai = ?, 
                target_anggaran = ?, petty_cash_limit = ?, status = ? WHERE id = ?");
            $stmt->execute([$nama, $deskripsi, $tanggal_mulai, $tanggal_selesai, $target_anggaran, $petty_cash_limit, $status, $id]);
            $kId = $id;
        } else {
            // Insert into program__master table
            $periode_id = $_SESSION['filter_periode_id'] ?? null;
            $stmtProg = $db->prepare("INSERT INTO program__master 
                (nama_program, keterangan, anggaran, status, tanggal_pelaksanaan, periode_id) 
                VALUES (?, ?, ?, ?, ?, ?)");
            $stmtProg->execute([$nama, $deskripsi, $target_anggaran, $status, $tanggal_mulai, $periode_id]);
            $kId = $db->lastInsertId();

            // Check existing slug for kepanitiaan legacy table
            $stmtCheck = $db->prepare("SELECT id FROM kepanitiaan__master WHERE slug = ?");
            $stmtCheck->execute([$slug]);
            if ($stmtCheck->fetch()) {
                $slug .= '-' . rand(10, 99);
            }

            // Sync legacy kepanitiaan table using same ID
            $stmt = $db->prepare("INSERT INTO kepanitiaan__master 
                (id, nama_kepanitiaan, slug, deskripsi, tanggal_mulai, tanggal_selesai, target_anggaran, petty_cash_limit, status, created_by) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$kId, $nama, $slug, $deskripsi, $tanggal_mulai, $tanggal_selesai, $target_anggaran, $petty_cash_limit, $status, $user_id]);
        }

        echo json_encode(['status' => 'success', 'message' => 'Data Kepanitiaan & Program berhasil disimpan', 'id' => $kId]);
        exit;
    }

    // B. Save Susunan Panitia & Sync Jamaah Activity
    if ($action === 'save_panitia') {
        $kepanitiaan_id = intval($payload['kepanitiaan_id'] ?? 0);
        $user_id_target = intval($payload['user_id'] ?? 0);
        $jabatan = trim($payload['jabatan'] ?? 'Anggota');
        $tugas_peran = trim($payload['tugas_peran'] ?? '');
        $poin = intval($payload['poin_keaktifan'] ?? 10);

        if ($kepanitiaan_id <= 0 || $user_id_target <= 0) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Kepanitiaan dan Jamaah wajib dipilih']);
            exit;
        }

        $stmt = $db->prepare("INSERT INTO kepanitiaan__susunan (kepanitiaan_id, user_id, jabatan, tugas_peran, poin_keaktifan) 
            VALUES (?, ?, ?, ?, ?) 
            ON DUPLICATE KEY UPDATE jabatan = VALUES(jabatan), tugas_peran = VALUES(tugas_peran), poin_keaktifan = VALUES(poin_keaktifan)");
        $stmt->execute([$kepanitiaan_id, $user_id_target, $jabatan, $tugas_peran, $poin]);

        // Log to jamaah_keaktifan_log
        $stmtK = $db->prepare("SELECT nama_kepanitiaan FROM kepanitiaan__master WHERE id = ?");
        $stmtK->execute([$kepanitiaan_id]);
        $kNama = $stmtK->fetchColumn();

        $stmtLog = $db->prepare("INSERT INTO kepanitiaan__jamaah_log (user_id, kepanitiaan_id, aktivitas, poin) VALUES (?, ?, ?, ?)");
        $stmtLog->execute([$user_id_target, $kepanitiaan_id, "Bergabung dalam $kNama sebagai $jabatan", $poin]);

        echo json_encode(['status' => 'success', 'message' => 'Panitia berhasil ditambahkan']);
        exit;
    }

    // Delete Panitia Member
    if ($action === 'delete_panitia') {
        $id = intval($payload['id'] ?? 0);
        $stmt = $db->prepare("DELETE FROM kepanitiaan__susunan WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Anggota panitia dihapus']);
        exit;
    }

    // C. Save Alur Kerja & Tasks
    if ($action === 'save_alur_kerja') {
        $id = intval($payload['id'] ?? 0);
        $kId = intval($payload['kepanitiaan_id'] ?? 0);
        $tahapan = $payload['tahapan'] ?? 'persiapan';
        $nama_tugas = trim($payload['nama_tugas'] ?? '');
        $deskripsi = trim($payload['deskripsi_kebutuhan'] ?? '');
        $pj_id = !empty($payload['penanggung_jawab_id']) ? intval($payload['penanggung_jawab_id']) : NULL;
        $tenggat = !empty($payload['tenggat_waktu']) ? $payload['tenggat_waktu'] : NULL;
        $status_tugas = $payload['status'] ?? 'pending';
        $prioritas = $payload['prioritas'] ?? 'sedang';
        $anggaran = floatval($payload['anggaran_estimasi'] ?? 0);

        if ($kId <= 0 || empty($nama_tugas)) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Judul Tugas & Kepanitiaan wajib diisi']);
            exit;
        }

        if ($id > 0) {
            $stmt = $db->prepare("UPDATE kepanitiaan__alur_kerja SET 
                tahapan = ?, nama_tugas = ?, deskripsi_kebutuhan = ?, penanggung_jawab_id = ?, 
                tenggat_waktu = ?, status = ?, prioritas = ?, anggaran_estimasi = ? WHERE id = ?");
            $stmt->execute([$tahapan, $nama_tugas, $deskripsi, $pj_id, $tenggat, $status_tugas, $prioritas, $anggaran, $id]);
        } else {
            $stmt = $db->prepare("INSERT INTO kepanitiaan__alur_kerja 
                (kepanitiaan_id, tahapan, nama_tugas, deskripsi_kebutuhan, penanggung_jawab_id, tenggat_waktu, status, prioritas, anggaran_estimasi) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$kId, $tahapan, $nama_tugas, $deskripsi, $pj_id, $tenggat, $status_tugas, $prioritas, $anggaran]);
        }

        echo json_encode(['status' => 'success', 'message' => 'Alur kerja berhasil disimpan']);
        exit;
    }

    // Delete Alur Kerja Task
    if ($action === 'delete_alur_kerja') {
        $id = intval($payload['id'] ?? 0);
        $stmt = $db->prepare("DELETE FROM kepanitiaan__alur_kerja WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Tugas berhasil dihapus']);
        exit;
    }

    // D. Save Agenda & Notulensi Rapat
    if ($action === 'save_rapat') {
        $id = intval($payload['id'] ?? 0);
        $kId = intval($payload['kepanitiaan_id'] ?? 0);
        $judul = trim($payload['judul_rapat'] ?? '');
        $tanggal = !empty($payload['tanggal_rapat']) ? date('Y-m-d H:i:s', strtotime($payload['tanggal_rapat'])) : date('Y-m-d H:i:s');
        $lokasi = trim($payload['lokasi'] ?? 'Masjid At-Taqwa');
        $agenda = trim($payload['agenda'] ?? '');
        $notulensi = trim($payload['notulensi'] ?? '');
        $pimpinan_id = !empty($payload['pimpinan_rapat_id']) ? intval($payload['pimpinan_rapat_id']) : NULL;
        $notulis_id = !empty($payload['notulis_id']) ? intval($payload['notulis_id']) : NULL;

        if ($kId <= 0 || empty($judul)) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Judul rapat wajib diisi']);
            exit;
        }

        if ($id > 0) {
            $stmt = $db->prepare("UPDATE kepanitiaan__rapat SET 
                judul_rapat = ?, tanggal_rapat = ?, lokasi = ?, agenda = ?, notulensi = ?, 
                pimpinan_rapat_id = ?, notulis_id = ? WHERE id = ?");
            $stmt->execute([$judul, $tanggal, $lokasi, $agenda, $notulensi, $pimpinan_id, $notulis_id, $id]);
            $rapatId = $id;
        } else {
            $stmt = $db->prepare("INSERT INTO kepanitiaan__rapat 
                (kepanitiaan_id, judul_rapat, tanggal_rapat, lokasi, agenda, notulensi, pimpinan_rapat_id, notulis_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$kId, $judul, $tanggal, $lokasi, $agenda, $notulensi, $pimpinan_id, $notulis_id]);
            $rapatId = $db->lastInsertId();
        }

        echo json_encode(['status' => 'success', 'message' => 'Rapat & Notulensi berhasil disimpan', 'id' => $rapatId]);
        exit;
    }

    // AUTO GENERATE BERITA FROM NOTULENSI RAPAT
    if ($action === 'auto_generate_berita_rapat') {
        $rapatId = intval($payload['rapat_id'] ?? 0);
        if ($rapatId <= 0) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'ID Rapat tidak valid']);
            exit;
        }

        $stmt = $db->prepare("SELECT pr.*, k.nama_kepanitiaan 
            FROM kepanitiaan__rapat pr 
            JOIN kepanitiaan__master k ON pr.kepanitiaan_id = k.id 
            WHERE pr.id = ?");
        $stmt->execute([$rapatId]);
        $rapatData = $stmt->fetch();

        if (!$rapatData) {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Data Rapat tidak ditemukan']);
            exit;
        }

        $judulBerita = "Hasil Notulensi: " . $rapatData['judul_rapat'] . " (" . $rapatData['nama_kepanitiaan'] . ")";
        $waktuStr = date('d F Y H:i', strtotime($rapatData['tanggal_rapat']));
        
        $kontenHtml = "<p><strong>Telah dilaksanakan Rapat Koordinasi Panitia:</strong> " . Security::escape($rapatData['nama_kepanitiaan']) . "</p>";
        $kontenHtml .= "<p><strong>Waktu & Tempat:</strong> " . $waktuStr . " di " . Security::escape($rapatData['lokasi']) . "</p>";
        $kontenHtml .= "<h3>Agenda Utama:</h3><p>" . nl2br(Security::escape($rapatData['agenda'])) . "</p>";
        $kontenHtml .= "<h3>Ringkasan Notulensi & Keputusan Rapat:</h3><p>" . nl2br(Security::escape($rapatData['notulensi'])) . "</p>";
        $kontenHtml .= "<hr><p><em>Dipublikasikan secara otomatis melalui Sistem Kepanitiaan Ad Hoc Yayasan At-Taqwa.</em></p>";

        // Get default category for news
        $stmtKat = $db->query("SELECT id FROM program__berita_kategori LIMIT 1");
        $kategoriId = $stmtKat->fetchColumn() ?: 1;

        $stmtBerita = $db->prepare("INSERT INTO program__berita (judul, konten, kategori_id, penulis_id, status) VALUES (?, ?, ?, ?, 'publish')");
        $stmtBerita->execute([$judulBerita, $kontenHtml, $kategoriId, $user_id]);
        $beritaId = $db->lastInsertId();

        // Link back to kepanitiaan__rapat
        $stmtUpdateRapat = $db->prepare("UPDATE kepanitiaan__rapat SET berita_id = ? WHERE id = ?");
        $stmtUpdateRapat->execute([$beritaId, $rapatId]);

        echo json_encode(['status' => 'success', 'message' => 'Berita notulensi rapat berhasil dibuat & dipublikasikan!', 'berita_id' => $beritaId]);
        exit;
    }

    // E. Save Cashflow Transaction (Pemasukan, Petty Cash Pengeluaran, Donasi)
    if ($action === 'save_keuangan') {
        $kId = intval($payload['kepanitiaan_id'] ?? 0);
        $tipe = $payload['tipe'] ?? 'pemasukan';
        $sumber_jenis = $payload['sumber_jenis'] ?? 'petty_cash';
        $donatur = trim($payload['nama_donatur'] ?? '');
        $nominal = floatval($payload['nominal'] ?? 0);
        $tanggal = !empty($payload['tanggal']) ? $payload['tanggal'] : date('Y-m-d');
        $keterangan = trim($payload['keterangan'] ?? '');

        if ($kId <= 0 || $nominal <= 0) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Kepanitiaan & Nominal valid wajib diisi']);
            exit;
        }

        // Validate Petty Cash Limit
        if ($tipe === 'pengeluaran' && $sumber_jenis === 'petty_cash') {
            $stmtLimit = $db->prepare("SELECT petty_cash_limit, 
                (SELECT COALESCE(SUM(nominal),0) FROM kepanitiaan__keuangan WHERE kepanitiaan_id = ? AND tipe = 'pengeluaran' AND sumber_jenis = 'petty_cash') as used_petty
                FROM kepanitiaan__master WHERE id = ?");
            $stmtLimit->execute([$kId, $kId]);
            $limInfo = $stmtLimit->fetch();
            
            $limit = floatval($limInfo['petty_cash_limit']);
            $used = floatval($limInfo['used_petty']);
            if ($limit > 0 && ($used + $nominal) > $limit) {
                http_response_code(400);
                echo json_encode([
                    'status' => 'error', 
                    'message' => 'Pengeluaran Petty Cash melebihi batas (Limit: Rp ' . number_format($limit,0,',','.') . ', Terpakai: Rp ' . number_format($used,0,',','.') . ')'
                ]);
                exit;
            }
        }

        $stmt = $db->prepare("INSERT INTO kepanitiaan__keuangan 
            (kepanitiaan_id, tipe, sumber_jenis, nama_donatur, nominal, tanggal, keterangan, created_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$kId, $tipe, $sumber_jenis, !empty($donatur) ? $donatur : NULL, $nominal, $tanggal, $keterangan, $user_id]);

        echo json_encode(['status' => 'success', 'message' => 'Transaksi keuangan berhasil dicatat']);
        exit;
    }

    // F. Save Checklist Kebutuhan Persiapan
    if ($action === 'save_kebutuhan') {
        $id = intval($payload['id'] ?? 0);
        $kId = intval($payload['kepanitiaan_id'] ?? 0);
        $nama_barang = trim($payload['nama_barang'] ?? '');
        $jumlah = intval($payload['jumlah'] ?? 1);
        $satuan = trim($payload['satuan'] ?? 'unit');
        $estimasi = floatval($payload['estimasi_biaya'] ?? 0);
        $status_pemenuhan = $payload['status_pemenuhan'] ?? 'belum';
        $sumber_aset = $payload['sumber_aset'] ?? 'inventaris_masjid';
        $catatan = trim($payload['catatan'] ?? '');

        if ($kId <= 0 || empty($nama_barang)) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Nama Barang & Kepanitiaan wajib diisi']);
            exit;
        }

        if ($id > 0) {
            $stmt = $db->prepare("UPDATE kepanitiaan__kebutuhan SET 
                nama_barang = ?, jumlah = ?, satuan = ?, estimasi_biaya = ?, 
                status_pemenuhan = ?, sumber_aset = ?, catatan = ? WHERE id = ?");
            $stmt->execute([$nama_barang, $jumlah, $satuan, $estimasi, $status_pemenuhan, $sumber_aset, $catatan, $id]);
        } else {
            $stmt = $db->prepare("INSERT INTO kepanitiaan__kebutuhan 
                (kepanitiaan_id, nama_barang, jumlah, satuan, estimasi_biaya, status_pemenuhan, sumber_aset, catatan) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$kId, $nama_barang, $jumlah, $satuan, $estimasi, $status_pemenuhan, $sumber_aset, $catatan]);
        }

        echo json_encode(['status' => 'success', 'message' => 'Kebutuhan barang berhasil disimpan']);
        exit;
    }

    // G. Save Dokumentasi Media & AUTO GENERATE BERITA
    if ($action === 'save_dokumentasi') {
        $kId = intval($payload['kepanitiaan_id'] ?? 0);
        $tahapan = $payload['tahapan'] ?? 'pelaksanaan';
        $judul = trim($payload['judul_kegiatan'] ?? '');
        $deskripsi = trim($payload['deskripsi'] ?? '');
        $filePath = trim($payload['file_media_path'] ?? '');
        $tipeFile = $payload['tipe_file'] ?? 'gambar';

        if ($kId <= 0 || empty($judul)) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Judul Kegiatan wajib diisi']);
            exit;
        }

        $stmt = $db->prepare("INSERT INTO kepanitiaan__dokumentasi 
            (kepanitiaan_id, tahapan, judul_kegiatan, deskripsi, file_media_path, tipe_file) 
            VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$kId, $tahapan, $judul, $deskripsi, $filePath, $tipeFile]);
        $dokId = $db->lastInsertId();

        // Check if user requested auto generate berita
        if (!empty($payload['auto_publish_berita'])) {
            $stmtK = $db->prepare("SELECT nama_kepanitiaan FROM kepanitiaan__master WHERE id = ?");
            $stmtK->execute([$kId]);
            $namaPanitia = $stmtK->fetchColumn();

            $judulBerita = "Kegiatan " . Security::escape($judul) . " - " . Security::escape($namaPanitia);
            $kontenHtml = "<p><strong>Dokumentasi Kegiatan:</strong> " . Security::escape($judul) . "</p>";
            $kontenHtml .= "<p><strong>Tahapan:</strong> " . ucfirst($tahapan) . "</p>";
            $kontenHtml .= "<p>" . nl2br(Security::escape($deskripsi)) . "</p>";
            if (!empty($filePath)) {
                $kontenHtml .= "<p><img src='" . Security::escape($filePath) . "' alt='Foto Kegiatan' style='max-width:100%; border-radius:8px;'></p>";
            }
            $kontenHtml .= "<hr><p><em>Dipublikasikan via Dokumentasi Kepanitiaan Ad Hoc Yayasan At-Taqwa.</em></p>";

            $stmtKat = $db->query("SELECT id FROM program__berita_kategori LIMIT 1");
            $kategoriId = $stmtKat->fetchColumn() ?: 1;

            $stmtBerita = $db->prepare("INSERT INTO program__berita (judul, konten, kategori_id, penulis_id, status) VALUES (?, ?, ?, ?, 'publish')");
            $stmtBerita->execute([$judulBerita, $kontenHtml, $kategoriId, $user_id]);
            $beritaId = $db->lastInsertId();

            $db->prepare("UPDATE kepanitiaan__dokumentasi SET berita_id = ? WHERE id = ?")->execute([$beritaId, $dokId]);
        }

        echo json_encode(['status' => 'success', 'message' => 'Dokumentasi kegiatan berhasil disimpan']);
        exit;
    }

    // AUTO GENERATE BERITA FOR LPJ / DOKUMENTASI MANUALLY
    if ($action === 'auto_generate_berita_dokumen') {
        $dokId = intval($payload['dokumentasi_id'] ?? 0);
        $stmt = $db->prepare("SELECT pd.*, k.nama_kepanitiaan 
            FROM kepanitiaan__dokumentasi pd 
            JOIN kepanitiaan__master k ON pd.kepanitiaan_id = k.id 
            WHERE pd.id = ?");
        $stmt->execute([$dokId]);
        $dokData = $stmt->fetch();

        if (!$dokData) {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Dokumentasi tidak ditemukan']);
            exit;
        }

        $judulBerita = "Dokumentasi " . ucfirst($dokData['tahapan']) . ": " . $dokData['judul_kegiatan'] . " (" . $dokData['nama_kepanitiaan'] . ")";
        $kontenHtml = "<p><strong>Tahapan Kegiatan:</strong> " . ucfirst($dokData['tahapan']) . "</p>";
        $kontenHtml .= "<p><strong>Deskripsi:</strong><br>" . nl2br(Security::escape($dokData['deskripsi'])) . "</p>";
        if (!empty($dokData['file_media_path'])) {
            $kontenHtml .= "<p><img src='" . Security::escape($dokData['file_media_path']) . "' style='max-width:100%; border-radius:12px;'></p>";
        }
        $kontenHtml .= "<hr><p><em>Dipublikasikan secara otomatis melalui Sistem Dokumentasi Kepanitiaan.</em></p>";

        $stmtKat = $db->query("SELECT id FROM program__berita_kategori LIMIT 1");
        $kategoriId = $stmtKat->fetchColumn() ?: 1;

        $stmtBerita = $db->prepare("INSERT INTO program__berita (judul, konten, kategori_id, penulis_id, status) VALUES (?, ?, ?, ?, 'publish')");
        $stmtBerita->execute([$judulBerita, $kontenHtml, $kategoriId, $user_id]);
        $beritaId = $db->lastInsertId();

        $db->prepare("UPDATE kepanitiaan__dokumentasi SET berita_id = ? WHERE id = ?")->execute([$beritaId, $dokId]);

        echo json_encode(['status' => 'success', 'message' => 'Berita dokumentasi berhasil dibuat & dipublikasikan!', 'berita_id' => $beritaId]);
        exit;
    }

    // DELETE ACTIONS FOR ALL TABS
    if ($action === 'delete_rapat') {
        $id = intval($payload['id'] ?? 0);
        $db->prepare("DELETE FROM kepanitiaan__rapat WHERE id = ?")->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Notulensi rapat dihapus']);
        exit;
    }

    if ($action === 'delete_keuangan') {
        $id = intval($payload['id'] ?? 0);
        $db->prepare("DELETE FROM kepanitiaan__keuangan WHERE id = ?")->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Transaksi keuangan dihapus']);
        exit;
    }

    if ($action === 'delete_kebutuhan') {
        $id = intval($payload['id'] ?? 0);
        $db->prepare("DELETE FROM kepanitiaan__kebutuhan WHERE id = ?")->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Item kebutuhan dihapus']);
        exit;
    }

    if ($action === 'delete_dokumentasi') {
        $id = intval($payload['id'] ?? 0);
        $db->prepare("DELETE FROM kepanitiaan__dokumentasi WHERE id = ?")->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Dokumentasi dihapus']);
        exit;
    }

    if ($action === 'delete_kepanitiaan') {
        $id = intval($payload['id'] ?? 0);
        $db->prepare("DELETE FROM kepanitiaan__master WHERE id = ?")->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Data kepanitiaan dihapus']);
        exit;
    }
}

http_response_code(400);
echo json_encode(['status' => 'error', 'message' => 'Invalid Request Action']);
