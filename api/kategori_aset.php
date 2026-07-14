<?php
$action = $_GET['action'] ?? $urlParts[2] ?? '';
$db = Database::getInstance();
$payload = json_decode(file_get_contents('php://input'), true) ?? [];

if ($action === 'list') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405); exit;
    }
    
    $stmt = $db->query("SELECT * FROM kategori_aset ORDER BY id DESC");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['data' => $data]);
    exit;
}

if ($action === 'get') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405); exit;
    }
    
    $id = intval($_GET['id'] ?? 0);
    $stmt = $db->prepare("SELECT * FROM kategori_aset WHERE id = ?");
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

if ($action === 'save') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405); exit;
    }
    
    $id = intval($payload['id'] ?? 0);
    $kode_kategori = trim($payload['kode_kategori'] ?? '');
    $nama_kategori = trim($payload['nama_kategori'] ?? '');
    $keterangan = trim($payload['keterangan'] ?? '');
    
    if (empty($kode_kategori) || empty($nama_kategori)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Kode dan Nama Kategori wajib diisi']);
        exit;
    }
    
    if ($id > 0) {
        $stmt = $db->prepare("UPDATE kategori_aset SET kode_kategori = ?, nama_kategori = ?, keterangan = ? WHERE id = ?");
        $stmt->execute([$kode_kategori, $nama_kategori, $keterangan, $id]);
    } else {
        $stmt = $db->prepare("INSERT INTO kategori_aset (kode_kategori, nama_kategori, keterangan) VALUES (?, ?, ?)");
        $stmt->execute([$kode_kategori, $nama_kategori, $keterangan]);
    }
    
    echo json_encode(['status' => 'success', 'message' => 'Data berhasil disimpan']);
    exit;
}

if ($action === 'delete') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405); exit;
    }
    
    $id = intval($payload['id'] ?? 0);
    
    if ($id > 0) {
        try {
            $stmt = $db->prepare("DELETE FROM kategori_aset WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['status' => 'success', 'message' => 'Data berhasil dihapus']);
        } catch (PDOException $e) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Kategori ini tidak dapat dihapus karena masih ada aset yang menggunakannya.']);
        }
    } else {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid ID']);
    }
    exit;
}

http_response_code(404);
echo json_encode(['status' => 'error', 'message' => 'Action not found']);
