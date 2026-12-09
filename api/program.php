<?php
// API for Program
$action = $_GET['action'] ?? $urlParts[2] ?? '';
if (empty($action) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') { $action = 'list'; }

$db = Database::getInstance();

if ($action === 'list') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405); exit;
    }
    $periode_id = $_SESSION['filter_periode_id'] ?? null;
    $tahun = $_SESSION['filter_tahun'] ?? null;
    $status_periode = $_SESSION['filter_periode_status'] ?? 'berjalan';

    $where = [];
    $params = [];

    $filter_kategori = $_GET['kategori_id'] ?? '';
    $filter_status = $_GET['status'] ?? '';

    if ($periode_id) {
        $where[] = "p.periode_id = ?";
        $params[] = $periode_id;
    }
    
    if ($filter_kategori !== '') {
        $where[] = "p.kategori_id = ?";
        $params[] = intval($filter_kategori);
    }
    
    if ($filter_status !== '') {
        $where[] = "p.status = ?";
        $params[] = $filter_status;
    }

    $whereSql = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

    $stmt = $db->prepare("SELECT p.*, kp.nama_kategori as nama_kategori_program FROM program__master p LEFT JOIN program__kategori kp ON p.kategori_id = kp.id $whereSql ORDER BY p.id DESC");
    $stmt->execute($params);
    $data = $stmt->fetchAll();
    echo json_encode(['data' => $data]);
    exit;
}

if ($action === 'get') {
    $id = $_GET['id'] ?? 0;
    $stmt = $db->prepare("SELECT * FROM program__master WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch();
    
    if ($data) {
        echo json_encode(['status' => 'success', 'data' => $data]);
    } else {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit;
}

$payload = json_decode(file_get_contents("php://input"), true);

if (!isset($payload['csrf_token']) || !Security::verifyCSRFToken($payload['csrf_token'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Invalid CSRF Token']);
    exit;
}

if ($action === 'save') {
    if (!Security::hasPermission('program', 'manage')) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses mengedit program']);
        exit;
    }
    $id = $payload['id'] ?? null;
    $nama_program = trim($payload['nama_program'] ?? '');
    $kategori = $payload['kategori'] ?? 'sosial'; // Legacy field, keeping for fallback
    $kategori_id = intval($payload['kategori_id'] ?? 1);
    $status = $payload['status'] ?? 'rencana';
    $anggaran = floatval($payload['anggaran'] ?? 0);
    $keterangan = trim($payload['keterangan'] ?? '');
    $pic = trim($payload['pic'] ?? '');
    $tanggal_pelaksanaan = trim($payload['tanggal_pelaksanaan'] ?? '');
    if ($tanggal_pelaksanaan === '') $tanggal_pelaksanaan = null;

    if (empty($nama_program)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Nama Program wajib diisi']);
        exit;
    }

    try {
        if ($id) {
            $stmt = $db->prepare("UPDATE program__master SET nama_program = ?, kategori = ?, kategori_id = ?, status = ?, anggaran = ?, keterangan = ?, pic = ?, tanggal_pelaksanaan = ? WHERE id = ?");
            $stmt->execute([$nama_program, $kategori, $kategori_id, $status, $anggaran, $keterangan, $pic, $tanggal_pelaksanaan, $id]);
            $msg = "Program berhasil diperbarui";
        } else {
            $periode_id = $_SESSION['filter_periode_id'] ?? null;
            $stmt = $db->prepare("INSERT INTO program__master (nama_program, kategori, kategori_id, status, anggaran, keterangan, pic, tanggal_pelaksanaan, periode_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nama_program, $kategori, $kategori_id, $status, $anggaran, $keterangan, $pic, $tanggal_pelaksanaan, $periode_id]);
            $msg = "Program berhasil ditambahkan";
        }
        
        echo json_encode(['status' => 'success', 'message' => $msg]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Database error']);
    }
    exit;
}

if ($action === 'delete') {
    $id = $payload['id'] ?? 0;
    
    try {
        $stmt = $db->prepare("DELETE FROM program__master WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Program berhasil dihapus']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Database error']);
    }
    exit;
}

http_response_code(404);
echo json_encode(['status' => 'error', 'message' => 'Action not found']);
