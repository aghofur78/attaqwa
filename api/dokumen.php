<?php
$action = $_GET['action'] ?? $urlParts[2] ?? '';
if (empty($action) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') { $action = 'list'; }
$db = Database::getInstance();
$payload = json_decode(file_get_contents('php://input'), true) ?? [];

if ($action === 'list') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405); exit;
    }
    
    $kategori = $_GET['kategori'] ?? 'ad_art';
    $subKey = 'dokumen_' . $kategori;
    if (!Security::hasPermission($subKey, 'view') && !Security::hasPermission('dokumen', 'view')) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses melihat dokumen ini']);
        exit;
    }
    
    $stmt = $db->prepare("SELECT * FROM persuratan__dokumen_konten WHERE kategori = ? ORDER BY bab_ke ASC");
    $stmt->execute([$kategori]);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['status' => 'success', 'data' => $data]);
    exit;
}

if ($action === 'get') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405); exit;
    }
    
    $id = intval($_GET['id'] ?? 0);
    $stmt = $db->prepare("SELECT * FROM persuratan__dokumen_konten WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($data) {
        $subKey = 'dokumen_' . ($data['kategori'] ?? 'ad_art');
        if (!Security::hasPermission($subKey, 'view') && !Security::hasPermission('dokumen', 'view')) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses']);
            exit;
        }
        echo json_encode(['status' => 'success', 'data' => $data]);
    } else {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Not found']);
    }
    exit;
}

if ($action === 'save') {
    $kategori = $payload['kategori'] ?? 'ad_art';
    $subKey = 'dokumen_' . $kategori;
    if (!Security::hasPermission($subKey, 'manage') && !Security::hasPermission('dokumen', 'manage')) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses mengedit dokumen ini']);
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405); exit;
    }
    
    $role = strtolower(trim($_SESSION['role'] ?? ''));
    // Only superadmin, admin, pembina, ketua can edit
    if (!in_array($role, ['superadmin', 'admin', 'pembina', 'ketua'])) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses untuk menyimpan dokumen.']);
        exit;
    }
    
    $id = intval($payload['id'] ?? 0);
    $judul_bab = trim($payload['judul_bab'] ?? '');
    $konten = trim($payload['konten'] ?? '');
    $user_id = $_SESSION['user_id'] ?? null;
    
    if (empty($judul_bab)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Judul Bab wajib diisi']);
        exit;
    }
    
    if ($id > 0) {
        $stmt = $db->prepare("UPDATE persuratan__dokumen_konten SET judul_bab = ?, konten = ?, last_updated_by = ? WHERE id = ?");
        $stmt->execute([$judul_bab, $konten, $user_id, $id]);
        echo json_encode(['status' => 'success', 'message' => 'Dokumen berhasil disimpan']);
    } else {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'ID tidak valid']);
    }
    exit;
}

http_response_code(404);
echo json_encode(['status' => 'error', 'message' => 'Action not found']);
