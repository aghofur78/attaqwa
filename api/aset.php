<?php
$action = $_GET['action'] ?? $urlParts[2] ?? '';
if (empty($action) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') { $action = 'list'; }
$db = Database::getInstance();
$payload = json_decode(file_get_contents('php://input'), true) ?? [];

if ($action === 'list') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405); exit;
    }
    
    $stmt = $db->query("SELECT a.*, k.nama_kategori 
                        FROM aset__master a 
                        LEFT JOIN aset__kategori k ON a.kategori_id = k.id 
                        ORDER BY a.id DESC");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['data' => $data]);
    exit;
}

if ($action === 'get') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405); exit;
    }
    
    $id = intval($_GET['id'] ?? 0);
    $stmt = $db->prepare("SELECT * FROM aset__master WHERE id = ?");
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
    if (!Security::hasPermission('aset', 'manage')) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses mengedit aset']);
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405); exit;
    }
    
    $id = intval($payload['id'] ?? 0);
    $kategori_id = intval($payload['kategori_id'] ?? 0);
    $nama_aset = trim($payload['nama_aset'] ?? '');
    $kondisi = $payload['kondisi'] ?? 'Baik';
    $lokasi = trim($payload['lokasi'] ?? '');
    $tanggal_perolehan = $payload['tanggal_perolehan'] ?? date('Y-m-d');
    $harga = str_replace(['Rp', '.', ',', ' '], '', $payload['harga'] ?? 0);
    $keterangan = trim($payload['keterangan'] ?? '');
    
    if (empty($nama_aset) || empty($kategori_id)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Kategori dan Nama Aset wajib diisi']);
        exit;
    }
    
    if ($id > 0) {
        $stmt = $db->prepare("UPDATE aset__master SET kategori_id = ?, nama_aset = ?, kondisi = ?, lokasi = ?, tanggal_perolehan = ?, harga = ?, keterangan = ? WHERE id = ?");
        $stmt->execute([$kategori_id, $nama_aset, $kondisi, $lokasi, $tanggal_perolehan, $harga, $keterangan, $id]);
    } else {
        // Generate nomor aset
        $stmtKat = $db->prepare("SELECT kode_kategori FROM aset__kategori WHERE id = ?");
        $stmtKat->execute([$kategori_id]);
        $kode_kat = $stmtKat->fetchColumn();
        
        $stmtLast = $db->prepare("SELECT COUNT(*) FROM aset__master WHERE kategori_id = ?");
        $stmtLast->execute([$kategori_id]);
        $count = $stmtLast->fetchColumn() + 1;
        
        $nomor_aset = $kode_kat . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
        
        $stmt = $db->prepare("INSERT INTO aset__master (kategori_id, nomor_aset, nama_aset, kondisi, lokasi, tanggal_perolehan, harga, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$kategori_id, $nomor_aset, $nama_aset, $kondisi, $lokasi, $tanggal_perolehan, $harga, $keterangan]);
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
        $stmt = $db->prepare("DELETE FROM aset__master WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    } else {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid ID']);
    }
    exit;
}

http_response_code(404);
echo json_encode(['status' => 'error', 'message' => 'Action not found']);
