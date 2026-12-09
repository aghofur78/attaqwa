<?php
// API for Berita & Publikasi
$action = $_GET['action'] ?? $urlParts[2] ?? '';
if (empty($action) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') { $action = 'list'; }
$db = Database::getInstance();

// Public endpoint for Homepage
if ($action === 'public_news') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        exit;
    }
    
    $stmt = $db->query("SELECT b.id, b.judul, b.konten, b.created_at, b.status, u.username as penulis, k.nama_kategori 
                        FROM program__berita b 
                        LEFT JOIN kelola__users u ON b.penulis_id = u.id 
                        LEFT JOIN program__berita_kategori k ON b.kategori_id = k.id
                        WHERE b.status = 'publish'
                        ORDER BY b.created_at DESC LIMIT 6");
    $data = $stmt->fetchAll();
    
    // For public news, we might need to sanitize slightly if we don't trust our own admins, 
    // but typically WYSIWYG HTML from admins is allowed. We use strip_tags in JS for excerpt.
    echo json_encode(['status' => 'success', 'data' => $data]);
    exit;
}

// Protected list endpoint
if ($action === 'list') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405); exit;
    }
    
    $mulai = $_SESSION['filter_periode_mulai'] ?? null;
    $selesai = $_SESSION['filter_periode_selesai'] ?? null;
    $tahun = $_SESSION['filter_tahun'] ?? null;
    $status_periode = $_SESSION['filter_periode_status'] ?? 'berjalan';

    $where = [];
    $params = [];
    
    if ($mulai && $selesai) {
        $where[] = "b.created_at BETWEEN ? AND ?";
        $params[] = $mulai . " 00:00:00";
        $params[] = $selesai . " 23:59:59";
    }

    $kategori_id = $_GET['kategori_id'] ?? null;
    if ($kategori_id && intval($kategori_id) > 0) {
        $where[] = "b.kategori_id = ?";
        $params[] = intval($kategori_id);
    }

    $whereSql = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";
    
    $role = $_SESSION['role'] ?? '';
    $user_id = $_SESSION['user_id'] ?? 1;
    if ($role === 'anggota') {
        if ($whereSql) {
            $whereSql .= " AND (b.status = 'publish' OR b.penulis_id = " . intval($user_id) . ")";
        } else {
            $whereSql = "WHERE (b.status = 'publish' OR b.penulis_id = " . intval($user_id) . ")";
        }
    }

    $stmt = $db->prepare("SELECT b.id, b.judul, b.created_at, b.status, b.penulis_id, u.username as penulis, k.nama_kategori as kategori
                          FROM program__berita b 
                          LEFT JOIN kelola__users u ON b.penulis_id = u.id
                          LEFT JOIN program__berita_kategori k ON b.kategori_id = k.id
                          $whereSql
                          ORDER BY b.created_at DESC");
    $stmt->execute($params);
    $data = $stmt->fetchAll();

    echo json_encode(['data' => $data]);
    exit;
}

if ($action === 'get') {
    $id = $_GET['id'] ?? 0;
    $stmt = $db->prepare("SELECT * FROM program__berita WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch();
    
    if ($data) {
        // We don't escape konten here because it contains safe WYSIWYG HTML needed for editor
        $data['judul'] = Security::escape($data['judul']);
        echo json_encode(['status' => 'success', 'data' => $data]);
    } else {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
    }
    exit;
}

// Ensure POST request for modification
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
    $role = $_SESSION['role'] ?? '';
    $user_id = $_SESSION['user_id'] ?? 1;

    if (!Security::hasPermission('berita', 'manage')) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses mengedit berita']);
        exit;
    }

    $id = $payload['id'] ?? null;
    $judul = trim($payload['judul'] ?? '');
    $konten = trim($payload['konten'] ?? '');
    $kategori_id = intval($payload['kategori_id'] ?? 1);
    
    // Anggota hanya bisa simpan sebagai draft
    if ($role === 'anggota') {
        $status = 'draft';
    } else {
        $status = $payload['status'] ?? 'publish';
    }
    
    $penulis_id = !empty($payload['penulis_id']) ? intval($payload['penulis_id']) : $user_id;

    $created_at_input = trim($payload['created_at'] ?? '');
    if (!empty($created_at_input)) {
        $created_at = date('Y-m-d H:i:s', strtotime($created_at_input));
    } else {
        $created_at = date('Y-m-d H:i:s');
    }

    if ($id && in_array($role, ['bph', 'divisi', 'anggota'])) {
        $checkStmt = $db->prepare("SELECT penulis_id FROM program__berita WHERE id = ?");
        $checkStmt->execute([$id]);
        $owner = $checkStmt->fetchColumn();
        if ($owner != $user_id) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Anda hanya bisa mengubah berita Anda sendiri']);
            exit;
        }
    }

    if (empty($judul) || empty($konten)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Judul dan Konten wajib diisi']);
        exit;
    }

    try {
        if ($id) {
            $stmt = $db->prepare("UPDATE program__berita SET judul = ?, konten = ?, kategori_id = ?, status = ?, penulis_id = ?, created_at = ? WHERE id = ?");
            $stmt->execute([$judul, $konten, $kategori_id, $status, $penulis_id, $created_at, $id]);
            $msg = "Berita berhasil diperbarui";
        } else {
            $stmt = $db->prepare("INSERT INTO program__berita (judul, konten, kategori_id, status, penulis_id, created_at) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$judul, $konten, $kategori_id, $status, $penulis_id, $created_at]);
            $msg = "Berita berhasil dipublikasikan";
        }
        
        echo json_encode(['status' => 'success', 'message' => $msg]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Database error']);
    }
    exit;
}

if ($action === 'delete') {
    $role = $_SESSION['role'] ?? '';
    $user_id = $_SESSION['user_id'] ?? 1;

    if (!Security::hasPermission('berita', 'manage')) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses menghapus berita']);
        exit;
    }

    $id = $payload['id'] ?? 0;
    
    if ($id && in_array($role, ['bph', 'divisi', 'anggota'])) {
        $checkStmt = $db->prepare("SELECT penulis_id FROM program__berita WHERE id = ?");
        $checkStmt->execute([$id]);
        $owner = $checkStmt->fetchColumn();
        if ($owner != $user_id) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Anda hanya bisa menghapus berita Anda sendiri']);
            exit;
        }
    }
    
    try {
        $stmt = $db->prepare("DELETE FROM program__berita WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Berita berhasil dihapus']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Database error']);
    }
    exit;
}

http_response_code(404);
echo json_encode(['status' => 'error', 'message' => 'Action not found']);
