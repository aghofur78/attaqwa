<?php
// API for Settings
$action = $_GET['action'] ?? $urlParts[2] ?? '';
if (empty($action) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') { $action = 'load'; }
$db = Database::getInstance();

// Check view permission for GET actions and manage permission for POST/modification actions
if (!Security::hasPermission('settings', 'view')) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses melihat pengaturan']);
    exit;
}

if ($action === 'load' || $action === 'get') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        exit;
    }
    
    $stmt = $db->query("SELECT setting_key, setting_value FROM kelola__settings");
    $data = [];
    while ($row = $stmt->fetch()) {
        $data[$row['setting_key']] = $row['setting_value'];
    }
    
    echo json_encode(['status' => 'success', 'data' => $data]);
    exit;
}

if ($action === 'list_logos') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        exit;
    }
    
    $uploadDir = __DIR__ . '/../public/uploads/settings/';
    $logos = [];
    
    if (is_dir($uploadDir)) {
        $files = scandir($uploadDir);
        foreach ($files as $file) {
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'svg']) && $file !== '.' && $file !== '..') {
                $logos[] = [
                    'name' => $file,
                    'path' => 'public/uploads/settings/' . $file,
                    'url' => (defined('BASE_URL') ? BASE_URL : '') . '/public/uploads/settings/' . $file
                ];
            }
        }
    }
    
    echo json_encode(['status' => 'success', 'data' => $logos]);
    exit;
}

if ($action === 'save') {
    if (!Security::hasPermission('settings', 'manage')) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses mengubah pengaturan']);
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit;
    }

    $isMultipart = strpos($_SERVER["CONTENT_TYPE"] ?? '', 'multipart/form-data') !== false;
    if ($isMultipart) {
        $payload = $_POST;
    } else {
        $payload = json_decode(file_get_contents("php://input"), true) ?? [];
    }

    if (!isset($payload['csrf_token']) || !Security::verifyCSRFToken($payload['csrf_token'])) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Invalid CSRF Token']);
        exit;
    }

    unset($payload['csrf_token']);

    // Handle logo file upload
    if (isset($_FILES['logo_file']) && $_FILES['logo_file']['error'] === UPLOAD_ERR_OK) {
        $fileSize = $_FILES['logo_file']['size'];
        if ($fileSize > 200 * 1024) { // 200 KB
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Ukuran file maksimal 200 KB']);
            exit;
        }

        $uploadDir = __DIR__ . '/../public/uploads/settings/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        
        $ext = pathinfo($_FILES['logo_file']['name'], PATHINFO_EXTENSION);
        $fileName = 'logo_' . time() . '.' . $ext;
        
        if (move_uploaded_file($_FILES['logo_file']['tmp_name'], $uploadDir . $fileName)) {
            $payload['logo_url'] = 'public/uploads/settings/' . $fileName;
        }
    }

    try {
        $db->beginTransaction();
        $stmt = $db->prepare("INSERT INTO kelola__settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        
        foreach ($payload as $key => $value) {
            $value = trim($value);
            $stmt->execute([$key, $value, $value]);
        }
        
        $db->commit();
        echo json_encode(['status' => 'success', 'message' => 'Pengaturan berhasil disimpan']);
    } catch (Exception $e) {
        $db->rollBack();
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Database error']);
    }
    exit;
}

http_response_code(404);
echo json_encode(['status' => 'error', 'message' => 'Action not found']);
