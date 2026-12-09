<?php
// API for Organ Yayasan (Pembina, Pengurus, Pengawas)
$action = $_GET['action'] ?? $urlParts[2] ?? '';
if (empty($action) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') { $action = 'list'; }

$db = Database::getInstance();

if ($action === 'list') {
    $tipe = $_GET['tipe'] ?? '';
    if (!in_array($tipe, ['pembina', 'pengurus', 'pengawas'])) {
        echo json_encode(['data' => []]);
        exit;
    }

    $stmt = $db->prepare("SELECT * FROM kelola__organ WHERE tipe = ? ORDER BY id DESC");
    $stmt->execute([$tipe]);
    $data = $stmt->fetchAll();

    // Escape output for XSS protection
    $clean_data = array_map(function($row) {
        return [
            'id' => $row['id'],
            'nama' => Security::escape($row['nama']),
            'jabatan' => Security::escape($row['jabatan']),
            'kontak' => Security::escape($row['kontak']),
        ];
    }, $data);

    echo json_encode(['data' => $clean_data]);
    exit;
}

if ($action === 'get') {
    $id = $_GET['id'] ?? 0;
    $stmt = $db->prepare("SELECT * FROM kelola__organ WHERE id = ?");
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

// Ensure POST request for modification
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit;
}

// Decode JSON Payload
$payload = json_decode(file_get_contents("php://input"), true);

// Verify CSRF Token
if (!isset($payload['csrf_token']) || !Security::verifyCSRFToken($payload['csrf_token'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Invalid CSRF Token']);
    exit;
}

if ($action === 'save') {
    $id = $payload['id'] ?? null;
    $nama = trim($payload['nama'] ?? '');
    $jabatan = trim($payload['jabatan'] ?? '');
    $kontak = trim($payload['kontak'] ?? '');
    $tipe = $payload['tipe'] ?? '';

    if (empty($nama) || empty($jabatan) || empty($tipe)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Nama dan Jabatan wajib diisi']);
        exit;
    }

    try {
        if ($id) {
            // Update
            $stmt = $db->prepare("UPDATE kelola__organ SET nama = ?, jabatan = ?, kontak = ? WHERE id = ?");
            $stmt->execute([$nama, $jabatan, $kontak, $id]);
            $msg = "Data berhasil diperbarui";
        } else {
            // Insert
            $stmt = $db->prepare("INSERT INTO kelola__organ (nama, jabatan, kontak, tipe) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nama, $jabatan, $kontak, $tipe]);
            $msg = "Data berhasil ditambahkan";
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
        $stmt = $db->prepare("DELETE FROM kelola__organ WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Database error']);
    }
    exit;
}

http_response_code(404);
echo json_encode(['status' => 'error', 'message' => 'Action not found']);
