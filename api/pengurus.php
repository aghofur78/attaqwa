<?php
$action = $_GET['action'] ?? $urlParts[2] ?? '';
if (empty($action) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') { $action = 'list'; }
$type = $_GET['type'] ?? '';
$db = Database::getInstance();

// Parse POST/JSON payload or File uploads
$isMultipart = strpos($_SERVER["CONTENT_TYPE"] ?? '', 'multipart/form-data') !== false;
if ($isMultipart) {
    $payload = $_POST;
} else {
    $payload = json_decode(file_get_contents('php://input'), true) ?? [];
}

$validTypes = [
    'pembina_agenda', 'pembina_rapat', 
    'pengawas_konsultasi', 'pengawas_catatan', 
    'bph_rapat', 'bph_anggaran', 
    'divisi_anggaran', 'divisi_laporan'
];

if (!in_array($type, $validTypes)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid type']);
    exit;
}

$tableMap = [
    'pembina_agenda' => 'kelola__pembina_agenda',
    'pembina_rapat' => 'kelola__pembina_rapat',
    'pengawas_konsultasi' => 'kelola__pengawas_konsultasi',
    'pengawas_catatan' => 'kelola__pengawas_catatan',
    'bph_rapat' => 'kelola__bph_rapat',
    'bph_anggaran' => 'keuangan__bph_anggaran',
    'divisi_anggaran' => 'keuangan__divisi_anggaran',
    'divisi_laporan' => 'keuangan__divisi_laporan'
];
$tableName = $tableMap[$type];

if ($action === 'list' || $action === 'get' || $action === 'summary') {
    if (!Security::hasPermission($type, 'view') && !Security::hasPermission('pengurus', 'view')) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses melihat data ini']);
        exit;
    }
} else if ($action === 'save' || $action === 'delete') {
    if (!Security::hasPermission($type, 'manage') && !Security::hasPermission('pengurus', 'manage')) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses mengedit data ini']);
        exit;
    }
}

if ($action === 'summary') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') { http_response_code(405); exit; }
    
    $stats = [];
    if ($type === 'pembina_agenda') {
        $stats['aktif'] = $db->query("SELECT COUNT(*) FROM kelola__pembina_agenda WHERE status = 'Terjadwal'")->fetchColumn();
        $stats['selesai'] = $db->query("SELECT COUNT(*) FROM kelola__pembina_agenda WHERE status = 'Selesai' AND MONTH(tanggal) = MONTH(CURRENT_DATE())")->fetchColumn();
        $stats['total'] = $db->query("SELECT COUNT(*) FROM kelola__pembina_agenda")->fetchColumn();
    } elseif ($type === 'pembina_rapat' || $type === 'bph_rapat') {
        $stats['terjadwal'] = $db->query("SELECT COUNT(*) FROM {$tableName} WHERE status = 'Terjadwal'")->fetchColumn();
        $stats['selesai'] = $db->query("SELECT COUNT(*) FROM {$tableName} WHERE status = 'Selesai'")->fetchColumn();
        $stats['tanpa_notulensi'] = $db->query("SELECT COUNT(*) FROM {$tableName} WHERE status = 'Selesai' AND (file_dokumen IS NULL OR file_dokumen = '')")->fetchColumn();
        if ($type === 'bph_rapat') {
            $stats['tanpa_notulensi'] = $db->query("SELECT COUNT(*) FROM {$tableName} WHERE status = 'Selesai' AND (file_notulensi IS NULL OR file_notulensi = '')")->fetchColumn();
        }
        
        // Terdekat
        $stmt = $db->query("SELECT * FROM {$tableName} WHERE status = 'Terjadwal' AND tanggal >= CURRENT_DATE() ORDER BY tanggal ASC, waktu ASC LIMIT 1");
        $stats['next_meeting'] = $stmt->fetch(PDO::FETCH_ASSOC);
    } elseif ($type === 'pengawas_konsultasi') {
        $stats['pending'] = $db->query("SELECT COUNT(*) FROM kelola__pengawas_konsultasi WHERE status = 'Pending'")->fetchColumn();
        $stats['ditinjau'] = $db->query("SELECT COUNT(*) FROM kelola__pengawas_konsultasi WHERE status = 'Ditinjau'")->fetchColumn();
        $stats['selesai'] = $db->query("SELECT COUNT(*) FROM kelola__pengawas_konsultasi WHERE status = 'Diimplementasikan'")->fetchColumn();
    } elseif ($type === 'bph_anggaran' || $type === 'divisi_anggaran') {
        $stats['diajukan'] = $db->query("SELECT SUM(nominal) FROM {$tableName} WHERE status = 'Diajukan'")->fetchColumn() ?: 0;
        $stats['disetujui'] = $db->query("SELECT SUM(nominal) FROM {$tableName} WHERE status = 'Disetujui'")->fetchColumn() ?: 0;
        $stats['ditolak'] = $db->query("SELECT SUM(nominal) FROM {$tableName} WHERE status = 'Ditolak'")->fetchColumn() ?: 0;
    } elseif ($type === 'divisi_laporan') {
        $stats['bulan_ini'] = $db->query("SELECT COUNT(*) FROM keuangan__divisi_laporan WHERE MONTH(tanggal) = MONTH(CURRENT_DATE()) AND YEAR(tanggal) = YEAR(CURRENT_DATE())")->fetchColumn();
        $stats['bulan_lalu'] = $db->query("SELECT COUNT(*) FROM keuangan__divisi_laporan WHERE MONTH(tanggal) = MONTH(CURRENT_DATE() - INTERVAL 1 MONTH) AND YEAR(tanggal) = YEAR(CURRENT_DATE() - INTERVAL 1 MONTH)")->fetchColumn();
        $stats['total'] = $db->query("SELECT COUNT(*) FROM keuangan__divisi_laporan")->fetchColumn();
    }
    
    echo json_encode(['status' => 'success', 'data' => $stats]);
    exit;
}


if ($action === 'list') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') { http_response_code(405); exit; }
    $stmt = $db->query("SELECT * FROM {$tableName} ORDER BY id DESC");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['data' => $data]);
    exit;
}

if ($action === 'get') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') { http_response_code(405); exit; }
    $id = intval($_GET['id'] ?? 0);
    $stmt = $db->prepare("SELECT * FROM {$tableName} WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($data) {
        echo json_encode(['status' => 'success', 'data' => $data]);
    } else {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Not found']);
    }
    exit;
}

if ($action === 'delete') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
    $id = intval($payload['id'] ?? 0);
    if ($id > 0) {
        // Find if there is a file attached and delete it if needed (not implementing here for brevity, but could)
        $stmt = $db->prepare("DELETE FROM {$tableName} WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success']);
    } else {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid ID']);
    }
    exit;
}

if ($action === 'save') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
    
    $id = intval($payload['id'] ?? 0);
    
    // Simple helper to handle file upload
    $handleFileUpload = function($inputName) {
        if (isset($_FILES[$inputName]) && $_FILES[$inputName]['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../public/uploads/pengurus/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $fileName = time() . '_' . basename($_FILES[$inputName]['name']);
            if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $uploadDir . $fileName)) {
                return 'public/uploads/pengurus/' . $fileName;
            }
        }
        return null;
    };

    try {
        switch ($type) {
            case 'pembina_agenda':
                $tanggal = $payload['tanggal'] ?? '';
                $judul = $payload['judul'] ?? '';
                $deskripsi = $payload['deskripsi'] ?? '';
                $status = $payload['status'] ?? 'Terjadwal';
                if ($id > 0) {
                    $stmt = $db->prepare("UPDATE kelola__pembina_agenda SET tanggal=?, judul=?, deskripsi=?, status=? WHERE id=?");
                    $stmt->execute([$tanggal, $judul, $deskripsi, $status, $id]);
                } else {
                    $stmt = $db->prepare("INSERT INTO kelola__pembina_agenda (tanggal, judul, deskripsi, status) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$tanggal, $judul, $deskripsi, $status]);
                }
                break;

            case 'pembina_rapat':
                $tanggal = $payload['tanggal'] ?? '';
                $waktu = $payload['waktu'] ?? '';
                $tempat = $payload['tempat'] ?? '';
                $agenda = $payload['agenda'] ?? '';
                $status = $payload['status'] ?? 'Terjadwal';
                $file = $handleFileUpload('file_dokumen') ?? $payload['existing_file_dokumen'] ?? null;
                if ($id > 0) {
                    $stmt = $db->prepare("UPDATE kelola__pembina_rapat SET tanggal=?, waktu=?, tempat=?, agenda=?, status=?, file_dokumen=? WHERE id=?");
                    $stmt->execute([$tanggal, $waktu, $tempat, $agenda, $status, $file, $id]);
                } else {
                    $stmt = $db->prepare("INSERT INTO kelola__pembina_rapat (tanggal, waktu, tempat, agenda, status, file_dokumen) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$tanggal, $waktu, $tempat, $agenda, $status, $file]);
                }
                break;

            case 'pengawas_konsultasi':
                $tanggal = $payload['tanggal'] ?? '';
                $topik = $payload['topik'] ?? '';
                $masukan = $payload['masukan'] ?? '';
                $status = $payload['status'] ?? 'Pending';
                if ($id > 0) {
                    $stmt = $db->prepare("UPDATE kelola__pengawas_konsultasi SET tanggal=?, topik=?, masukan=?, status=? WHERE id=?");
                    $stmt->execute([$tanggal, $topik, $masukan, $status, $id]);
                } else {
                    $stmt = $db->prepare("INSERT INTO kelola__pengawas_konsultasi (tanggal, topik, masukan, status) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$tanggal, $topik, $masukan, $status]);
                }
                break;

            case 'pengawas_catatan':
                $tanggal = $payload['tanggal'] ?? '';
                $periode = $payload['periode'] ?? '';
                $catatan = $payload['catatan'] ?? '';
                $file = $handleFileUpload('file_dokumen') ?? $payload['existing_file_dokumen'] ?? null;
                if ($id > 0) {
                    $stmt = $db->prepare("UPDATE kelola__pengawas_catatan SET tanggal=?, periode=?, catatan=?, file_dokumen=? WHERE id=?");
                    $stmt->execute([$tanggal, $periode, $catatan, $file, $id]);
                } else {
                    $stmt = $db->prepare("INSERT INTO kelola__pengawas_catatan (tanggal, periode, catatan, file_dokumen) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$tanggal, $periode, $catatan, $file]);
                }
                break;

            case 'bph_rapat':
                $tanggal = $payload['tanggal'] ?? '';
                $waktu = $payload['waktu'] ?? '';
                $tempat = $payload['tempat'] ?? '';
                $agenda = $payload['agenda'] ?? '';
                $status = $payload['status'] ?? 'Terjadwal';
                $file = $handleFileUpload('file_notulensi') ?? $payload['existing_file_notulensi'] ?? null;
                if ($id > 0) {
                    $stmt = $db->prepare("UPDATE kelola__bph_rapat SET tanggal=?, waktu=?, tempat=?, agenda=?, status=?, file_notulensi=? WHERE id=?");
                    $stmt->execute([$tanggal, $waktu, $tempat, $agenda, $status, $file, $id]);
                } else {
                    $stmt = $db->prepare("INSERT INTO kelola__bph_rapat (tanggal, waktu, tempat, agenda, status, file_notulensi) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$tanggal, $waktu, $tempat, $agenda, $status, $file]);
                }
                break;

            case 'bph_anggaran':
                $tanggal = $payload['tanggal'] ?? '';
                $judul = $payload['judul'] ?? '';
                $deskripsi = $payload['deskripsi'] ?? '';
                $nominal = floatval($payload['nominal'] ?? 0);
                $status = $payload['status'] ?? 'Diajukan';
                $file = $handleFileUpload('file_proposal') ?? $payload['existing_file_proposal'] ?? null;
                if ($id > 0) {
                    $stmt = $db->prepare("UPDATE keuangan__bph_anggaran SET tanggal=?, judul=?, deskripsi=?, nominal=?, status=?, file_proposal=? WHERE id=?");
                    $stmt->execute([$tanggal, $judul, $deskripsi, $nominal, $status, $file, $id]);
                } else {
                    $stmt = $db->prepare("INSERT INTO keuangan__bph_anggaran (tanggal, judul, deskripsi, nominal, status, file_proposal) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$tanggal, $judul, $deskripsi, $nominal, $status, $file]);
                }
                break;

            case 'divisi_anggaran':
                $divisi_nama = $payload['divisi_nama'] ?? '';
                $tanggal = $payload['tanggal'] ?? '';
                $judul = $payload['judul'] ?? '';
                $kegiatan = $payload['kegiatan'] ?? '';
                $nominal = floatval($payload['nominal'] ?? 0);
                $status = $payload['status'] ?? 'Diajukan';
                $file = $handleFileUpload('file_proposal') ?? $payload['existing_file_proposal'] ?? null;
                if ($id > 0) {
                    $stmt = $db->prepare("UPDATE keuangan__divisi_anggaran SET divisi_nama=?, tanggal=?, judul=?, kegiatan=?, nominal=?, status=?, file_proposal=? WHERE id=?");
                    $stmt->execute([$divisi_nama, $tanggal, $judul, $kegiatan, $nominal, $status, $file, $id]);
                } else {
                    $stmt = $db->prepare("INSERT INTO keuangan__divisi_anggaran (divisi_nama, tanggal, judul, kegiatan, nominal, status, file_proposal) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$divisi_nama, $tanggal, $judul, $kegiatan, $nominal, $status, $file]);
                }
                break;

            case 'divisi_laporan':
                $divisi_nama = $payload['divisi_nama'] ?? '';
                $tanggal = $payload['tanggal'] ?? '';
                $judul_program = $payload['judul_program'] ?? '';
                $deskripsi = $payload['deskripsi'] ?? '';
                $file = $handleFileUpload('file_laporan') ?? $payload['existing_file_laporan'] ?? null;
                if ($id > 0) {
                    $stmt = $db->prepare("UPDATE keuangan__divisi_laporan SET divisi_nama=?, tanggal=?, judul_program=?, deskripsi=?, file_laporan=? WHERE id=?");
                    $stmt->execute([$divisi_nama, $tanggal, $judul_program, $deskripsi, $file, $id]);
                } else {
                    $stmt = $db->prepare("INSERT INTO keuangan__divisi_laporan (divisi_nama, tanggal, judul_program, deskripsi, file_laporan) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$divisi_nama, $tanggal, $judul_program, $deskripsi, $file]);
                }
                break;
        }
        
        echo json_encode(['status' => 'success']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

http_response_code(400);
echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
