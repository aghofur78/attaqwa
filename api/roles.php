<?php
$action = $_GET['action'] ?? $urlParts[2] ?? '';
if (empty($action) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') { $action = 'list'; }
$db = Database::getInstance();

if ($action === 'list') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405); exit;
    }
    
    if (!Security::hasPermission('roles', 'view') && !Security::hasPermission('pengaturan', 'view')) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses']);
        exit;
    }
    
    $stmt = $db->query("SELECT * FROM kelola__roles ORDER BY id ASC");
    $data = $stmt->fetchAll();

    echo json_encode(['data' => $data]);
    exit;
}

if ($action === 'get') {
    if (!Security::hasPermission('roles', 'view') && !Security::hasPermission('pengaturan', 'view')) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses']);
        exit;
    }
    $id = $_GET['id'] ?? 0;
    $stmt = $db->prepare("SELECT * FROM kelola__roles WHERE id = ?");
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

if (!Security::hasPermission('roles', 'manage') && !Security::hasPermission('pengaturan', 'manage')) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki akses mengelola role']);
    exit;
}

if ($action === 'save') {
    $id = $payload['id'] ?? null;
    $role_name = trim($payload['role_name'] ?? '');
    $description = trim($payload['description'] ?? '');
    
    // Convert permissions payload to boolean values dynamically
    $perms = [];
    if (!empty($payload['permissions']) && is_array($payload['permissions'])) {
        foreach ($payload['permissions'] as $k => $v) {
            $perms[$k] = !empty($v);
        }
    }
    $permissionsJson = json_encode($perms);

    if (empty($role_name)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Nama Role wajib diisi']);
        exit;
    }

    try {
        if ($id) {
            $stmt = $db->prepare("UPDATE kelola__roles SET role_name = ?, description = ?, permissions = ? WHERE id = ?");
            $stmt->execute([$role_name, $description, $permissionsJson, $id]);
            $msg = "Role berhasil diperbarui";
        } else {
            $stmt = $db->prepare("INSERT INTO kelola__roles (role_name, description, permissions) VALUES (?, ?, ?)");
            $stmt->execute([$role_name, $description, $permissionsJson]);
            $msg = "Role berhasil ditambahkan";
        }
        
        echo json_encode(['status' => 'success', 'message' => $msg]);
    } catch (Exception $e) {
        http_response_code(500);
        if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
            echo json_encode(['status' => 'error', 'message' => 'Nama role sudah ada']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error']);
        }
    }
    exit;
}

if ($action === 'delete') {
    $id = $payload['id'] ?? 0;
    
    // Check if role is used by users? (We changed user role to VARCHAR, so technically no DB foreign key constraint, but we might want to check conceptually, or just allow deletion and users might have orphaned string roles). 
    // To be safe, we can just delete it.
    
    try {
        $stmt = $db->prepare("DELETE FROM kelola__roles WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Role berhasil dihapus']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus role']);
    }
    exit;
}

http_response_code(404);
echo json_encode(['status' => 'error', 'message' => 'Action not found']);
