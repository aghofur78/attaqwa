<?php
// API for Setting Global Filter
$action = $_GET['action'] ?? $urlParts[2] ?? '';
if (empty($action) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') { $action = 'list'; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$periode_id = $input['periode_id'] ?? null;
$tahun = $input['tahun'] ?? null;

if ($periode_id) {
    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT * FROM kelola__periode WHERE id = ?");
    $stmt->execute([$periode_id]);
    $p = $stmt->fetch();
    
    if ($p) {
        $_SESSION['filter_periode_id'] = $p['id'];
        $_SESSION['filter_periode_status'] = $p['status'];
        $_SESSION['filter_periode_mulai'] = $p['tanggal_mulai'];
        $_SESSION['filter_periode_selesai'] = $p['tanggal_selesai'];
        
        echo json_encode(['status' => 'success', 'message' => 'Filter diperbarui']);
        exit;
    }
}

echo json_encode(['status' => 'error', 'message' => 'Periode tidak ditemukan']);
