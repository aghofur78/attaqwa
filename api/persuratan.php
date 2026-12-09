<?php
// API for Persuratan
$action = $_GET['action'] ?? $urlParts[2] ?? '';
if (empty($action) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') { $action = 'list'; }
$db = Database::getInstance();

$periode_id = $_SESSION['filter_periode_id'] ?? null;
if (!$periode_id && $action !== 'get') {
    // Some endpoints might require periode_id, but we'll check individually
}

function handleUpload($fileArray, $targetDir) {
    if (!isset($fileArray['error']) || is_array($fileArray['error'])) {
        return null;
    }
    if ($fileArray['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($fileArray['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Failed to upload file.');
    }
    
    // Create dir if not exists
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    $ext = strtolower(pathinfo($fileArray['name'], PATHINFO_EXTENSION));
    $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
    if (!in_array($ext, $allowed)) {
        throw new RuntimeException('Invalid file format. Only PDF, JPG, PNG allowed.');
    }
    
    $filename = uniqid('surat_') . '.' . $ext;
    $filepath = $targetDir . '/' . $filename;
    
    if (!move_uploaded_file($fileArray['tmp_name'], $filepath)) {
        throw new RuntimeException('Failed to move uploaded file.');
    }
    
    return $filename; // Store relative filename
}

if ($action === 'list_masuk') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') { http_response_code(405); exit; }
    
    $stmt = $db->prepare("SELECT * FROM persuratan__masuk WHERE periode_id = ? ORDER BY id DESC");
    $stmt->execute([$periode_id]);
    echo json_encode(['data' => $stmt->fetchAll()]);
    exit;
}

if ($action === 'list_keluar') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') { http_response_code(405); exit; }
    
    $stmt = $db->prepare("SELECT * FROM persuratan__keluar WHERE periode_id = ? ORDER BY id DESC");
    $stmt->execute([$periode_id]);
    echo json_encode(['data' => $stmt->fetchAll()]);
    exit;
}

// Ensure POST for save/delete operations
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['save_masuk', 'save_keluar', 'delete_masuk', 'delete_keluar'])) {
    $subKey = strpos($action, 'masuk') !== false ? 'surat_masuk' : 'surat_keluar';
    if (!Security::hasPermission($subKey, 'manage') && !Security::hasPermission('persuratan', 'manage')) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses mengedit persuratan']);
        exit;
    }
    
    // For delete requests, we might receive JSON
    $contentType = isset($_SERVER["CONTENT_TYPE"]) ? trim($_SERVER["CONTENT_TYPE"]) : '';
    if (strpos($contentType, 'application/json') !== false) {
        $payload = json_decode(file_get_contents("php://input"), true);
        $_POST = $payload; // Merge JSON into POST for uniformity
    }

    if (!isset($_POST['csrf_token']) || !Security::verifyCSRFToken($_POST['csrf_token'])) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Invalid CSRF Token']);
        exit;
    }
    
    $targetDir = __DIR__ . '/../public/uploads/surat';
    
    if ($action === 'save_masuk') {
        $id = $_POST['id'] ?? null;
        $nomor = trim($_POST['nomor_surat'] ?? '');
        $tgl_surat = $_POST['tanggal_surat'] ?? '';
        $tgl_terima = $_POST['tanggal_terima'] ?? '';
        $pengirim = $_POST['pengirim'] ?? '';
        $perihal = $_POST['perihal'] ?? '';
        
        try {
            $filename = null;
            if (isset($_FILES['file_lampiran'])) {
                $filename = handleUpload($_FILES['file_lampiran'], $targetDir);
            }
            
            if ($id) {
                // Update
                if ($filename) {
                    $stmt = $db->prepare("UPDATE persuratan__masuk SET nomor_surat=?, tanggal_surat=?, tanggal_terima=?, pengirim=?, perihal=?, file_lampiran=? WHERE id=?");
                    $stmt->execute([$nomor, $tgl_surat, $tgl_terima, $pengirim, $perihal, $filename, $id]);
                } else {
                    $stmt = $db->prepare("UPDATE persuratan__masuk SET nomor_surat=?, tanggal_surat=?, tanggal_terima=?, pengirim=?, perihal=? WHERE id=?");
                    $stmt->execute([$nomor, $tgl_surat, $tgl_terima, $pengirim, $perihal, $id]);
                }
                $msg = "Surat Masuk diperbarui";
            } else {
                // Insert
                $stmt = $db->prepare("INSERT INTO persuratan__masuk (periode_id, nomor_surat, tanggal_surat, tanggal_terima, pengirim, perihal, file_lampiran) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$periode_id, $nomor, $tgl_surat, $tgl_terima, $pengirim, $perihal, $filename]);
                $msg = "Surat Masuk ditambahkan";
            }
            echo json_encode(['status' => 'success', 'message' => $msg]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }
    
    if ($action === 'save_keluar') {
        $id = $_POST['id'] ?? null;
        $nomor = trim($_POST['nomor_surat'] ?? '');
        $tgl_surat = $_POST['tanggal_surat'] ?? '';
        $tujuan = $_POST['tujuan'] ?? '';
        $perihal = $_POST['perihal'] ?? '';
        $jenis_surat = $_POST['jenis_surat'] ?? 'Umum';
        $isi_arsip = $_POST['isi_arsip'] ?? null;
        
        try {
            $filename = null;
            if (isset($_FILES['file_lampiran'])) {
                $filename = handleUpload($_FILES['file_lampiran'], $targetDir);
            }
            
            if ($id) {
                // Update
                if ($filename) {
                    $stmt = $db->prepare("UPDATE persuratan__keluar SET nomor_surat=?, tanggal_surat=?, tujuan=?, perihal=?, jenis_surat=?, file_lampiran=?, isi_arsip=? WHERE id=?");
                    $stmt->execute([$nomor, $tgl_surat, $tujuan, $perihal, $jenis_surat, $filename, $isi_arsip, $id]);
                } else {
                    $stmt = $db->prepare("UPDATE persuratan__keluar SET nomor_surat=?, tanggal_surat=?, tujuan=?, perihal=?, jenis_surat=?, isi_arsip=? WHERE id=?");
                    $stmt->execute([$nomor, $tgl_surat, $tujuan, $perihal, $jenis_surat, $isi_arsip, $id]);
                }
                $msg = "Surat Keluar diperbarui";
            } else {
                // Insert
                $stmt = $db->prepare("INSERT INTO persuratan__keluar (periode_id, nomor_surat, tanggal_surat, tujuan, perihal, jenis_surat, file_lampiran, isi_arsip) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$periode_id, $nomor, $tgl_surat, $tujuan, $perihal, $jenis_surat, $filename, $isi_arsip]);
                $msg = "Surat Keluar ditambahkan";
            }
            echo json_encode(['status' => 'success', 'message' => $msg]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }
    
    if ($action === 'delete_masuk') {
        $id = $_POST['id'] ?? 0;
        try {
            $stmt = $db->prepare("DELETE FROM persuratan__masuk WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['status' => 'success', 'message' => 'Dihapus']);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Error']);
        }
        exit;
    }

    if ($action === 'delete_keluar') {
        $id = $_POST['id'] ?? 0;
        try {
            $stmt = $db->prepare("DELETE FROM persuratan__keluar WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['status' => 'success', 'message' => 'Dihapus']);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Error']);
        }
        exit;
    }
}

http_response_code(404);
echo json_encode(['status' => 'error', 'message' => 'Action not found']);
