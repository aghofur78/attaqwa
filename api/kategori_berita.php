<?php
// API for Kategori Berita
$action = $_GET['action'] ?? $urlParts[2] ?? '';
if (empty($action) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') { $action = 'list'; }
$db = Database::getInstance();

if ($action === 'list') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405); exit;
    }
    $stmt = $db->query("SELECT * FROM program__berita_kategori ORDER BY id DESC");
    $data = $stmt->fetchAll();
    echo json_encode(['data' => $data]);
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
    $id = $payload['id'] ?? null;
    $nama_kategori = trim($payload['nama_kategori'] ?? '');
    $deskripsi = trim($payload['deskripsi'] ?? '');

    if (empty($nama_kategori)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Nama Kategori wajib diisi']);
        exit;
    }

    try {
        if ($id) {
            $stmt = $db->prepare("UPDATE program__berita_kategori SET nama_kategori = ?, deskripsi = ? WHERE id = ?");
            $stmt->execute([$nama_kategori, $deskripsi, $id]);
            $msg = "Kategori berhasil diperbarui";
        } else {
            $stmt = $db->prepare("INSERT INTO program__berita_kategori (nama_kategori, deskripsi) VALUES (?, ?)");
            $stmt->execute([$nama_kategori, $deskripsi]);
            $msg = "Kategori berhasil ditambahkan";
        }
        echo json_encode(['status' => 'success', 'message' => $msg]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Database error atau nama sudah ada']);
    }
    exit;
}

if ($action === 'delete') {
    $id = $payload['id'] ?? 0;
    try {
        $stmt = $db->prepare("DELETE FROM program__berita_kategori WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Kategori berhasil dihapus']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Tidak dapat dihapus, sedang digunakan oleh berita']);
    }
    exit;
}

http_response_code(404);
echo json_encode(['status' => 'error', 'message' => 'Action not found']);
