<?php
// API for Periode Kepengurusan
$action = $_GET['action'] ?? $urlParts[2] ?? '';
if (empty($action) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') { $action = 'list'; }
$db = Database::getInstance();

if ($action === 'list') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405); exit;
    }
    
    $stmt = $db->query("SELECT * FROM kelola__periode ORDER BY tanggal_mulai DESC");
    $data = $stmt->fetchAll();

    echo json_encode(['data' => $data]);
    exit;
}

if ($action === 'tahun_list') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405); exit;
    }
    
    $periode_id = $_GET['periode_id'] ?? 0;
    $stmt = $db->prepare("SELECT * FROM tahun_kepengurusan WHERE periode_id = ? ORDER BY tahun ASC");
    $stmt->execute([$periode_id]);
    $data = $stmt->fetchAll();

    echo json_encode(['data' => $data]);
    exit;
}

if ($action === 'get') {
    $id = $_GET['id'] ?? 0;
    $stmt = $db->prepare("SELECT * FROM kelola__periode WHERE id = ?");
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

if ($action === 'tahun_get') {
    $id = $_GET['id'] ?? 0;
    $stmt = $db->prepare("SELECT * FROM tahun_kepengurusan WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch();
    
    if ($data) {
        echo json_encode(['status' => 'success', 'data' => $data]);
    } else {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Data tahun tidak ditemukan']);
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

$role = $_SESSION['role'] ?? '';
if (!in_array($role, ['superadmin', 'admin', 'bph'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki akses mengelola periode']);
    exit;
}

if ($action === 'save') {
    $id = $payload['id'] ?? null;
    $nama_periode = trim($payload['nama_periode'] ?? '');
    $tanggal_mulai = $payload['tanggal_mulai'] ?? '';
    $tanggal_selesai = $payload['tanggal_selesai'] ?? '';
    $status = $payload['status'] ?? 'rencana';

    if (empty($nama_periode) || empty($tanggal_mulai) || empty($tanggal_selesai)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Semua kolom wajib diisi']);
        exit;
    }

    try {
        // If status is 'berjalan', we might want to set other 'berjalan' to 'arsip'
        if ($status === 'berjalan') {
            $db->exec("UPDATE kelola__periode SET status = 'arsip' WHERE status = 'berjalan' AND id != " . intval($id));
        }

        if ($id) {
            $stmt = $db->prepare("UPDATE kelola__periode SET nama_periode = ?, tanggal_mulai = ?, tanggal_selesai = ?, status = ? WHERE id = ?");
            $stmt->execute([$nama_periode, $tanggal_mulai, $tanggal_selesai, $status, $id]);
            $msg = "Periode berhasil diperbarui";
        } else {
            $stmt = $db->prepare("INSERT INTO kelola__periode (nama_periode, tanggal_mulai, tanggal_selesai, status) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nama_periode, $tanggal_mulai, $tanggal_selesai, $status]);
            $msg = "Periode berhasil ditambahkan";
        }
        
        echo json_encode(['status' => 'success', 'message' => $msg]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Database error']);
    }
    exit;
}

if ($action === 'tahun_save') {
    $id = $payload['id'] ?? null;
    $periode_id = $payload['periode_id'] ?? null;
    $tahun = $payload['tahun'] ?? '';
    $status = $payload['status'] ?? 'rencana';

    if (empty($periode_id) || empty($tahun)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Periode dan Tahun wajib diisi']);
        exit;
    }

    try {
        if ($status === 'berjalan') {
            $db->exec("UPDATE tahun_kepengurusan SET status = 'arsip' WHERE status = 'berjalan' AND periode_id = " . intval($periode_id) . " AND id != " . intval($id));
        }

        if ($id) {
            $stmt = $db->prepare("UPDATE tahun_kepengurusan SET tahun = ?, status = ? WHERE id = ?");
            $stmt->execute([$tahun, $status, $id]);
            $msg = "Tahun berhasil diperbarui";
        } else {
            $stmt = $db->prepare("INSERT INTO tahun_kepengurusan (periode_id, tahun, status) VALUES (?, ?, ?)");
            $stmt->execute([$periode_id, $tahun, $status]);
            $msg = "Tahun berhasil ditambahkan";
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
        $stmt = $db->prepare("DELETE FROM kelola__periode WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Periode berhasil dihapus']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Tidak dapat menghapus periode ini karena sedang digunakan (berelasi dengan data lain)']);
    }
    exit;
}

if ($action === 'tahun_delete') {
    $id = $payload['id'] ?? 0;
    
    try {
        $stmt = $db->prepare("DELETE FROM tahun_kepengurusan WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Tahun berhasil dihapus']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Tidak dapat menghapus tahun ini karena sedang digunakan (berelasi dengan data lain)']);
    }
    exit;
}

http_response_code(404);
echo json_encode(['status' => 'error', 'message' => 'Action not found']);
