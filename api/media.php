<?php
// API for Media Upload and Media Library
$action = $_GET['action'] ?? $urlParts[2] ?? '';
if (empty($action) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') { $action = 'list'; }
$db = Database::getInstance();

$uploadDir = __DIR__ . '/../public/uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if ($action === 'upload') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
        exit;
    }

    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'File tidak valid atau gagal diunggah']);
        exit;
    }

    $file = $_FILES['file'];
    $maxSize = 1 * 1024 * 1024; // 1 MB limit
    if ($file['size'] > $maxSize) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Ukuran file foto melebihi batas maksimal 1 MB']);
        exit;
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
    
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedTypes)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Tipe file tidak didukung. Harap unggah foto atau gambar (JPG, PNG, GIF, WEBP, SVG)']);
        exit;
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newFileName = 'media_' . time() . '_' . uniqid() . '.' . strtolower($ext);
    $targetPath = $uploadDir . $newFileName;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        $fileUrl = (defined('BASE_URL') ? BASE_URL : '') . '/public/uploads/' . $newFileName;
        echo json_encode([
            'status' => 'success',
            'message' => 'File media berhasil diunggah',
            'url' => $fileUrl,
            'filename' => $newFileName
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan file di server']);
    }
    exit;
}

if ($action === 'list') {
    $files = [];
    if (is_dir($uploadDir)) {
        $scan = scandir($uploadDir);
        foreach ($scan as $f) {
            if ($f !== '.' && $f !== '..' && is_file($uploadDir . $f)) {
                $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'])) {
                    $files[] = [
                        'name' => $f,
                        'url' => (defined('BASE_URL') ? BASE_URL : '') . '/public/uploads/' . $f,
                        'size' => filesize($uploadDir . $f),
                        'mtime' => filemtime($uploadDir . $f)
                    ];
                }
            }
        }
    }
    // Sort newest first
    usort($files, function($a, $b) {
        return $b['mtime'] - $a['mtime'];
    });

    echo json_encode(['status' => 'success', 'data' => $files]);
    exit;
}

http_response_code(400);
echo json_encode(['status' => 'error', 'message' => 'Action tidak valid']);
