<?php
$action = $_GET['action'] ?? $urlParts[2] ?? '';
$db = Database::getInstance();

if ($action === 'list') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405); exit;
    }
    
    $stmt = $db->query("SELECT id, username, role, created_at FROM users ORDER BY id DESC");
    $data = $stmt->fetchAll();

    echo json_encode(['data' => $data]);
    exit;
}

if ($action === 'get') {
    $id = $_GET['id'] ?? 0;
    $stmt = $db->prepare("SELECT id, username, role FROM users WHERE id = ?");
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

if ($action === 'download_template') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405); exit;
    }
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="template_import_users.csv"');
    echo "username,password,role\n";
    echo "budi,password123,pengurus\n";
    echo "siti,password123,bendahara\n";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit;
}

// Check CSRF and Role
if (empty($_SESSION['permissions']['pengaturan_manage'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki akses mengelola pengguna']);
    exit;
}

// Handling JSON payload or FormData (for import)
$isFormData = !empty($_FILES);
$payload = [];
if ($isFormData) {
    $payload = $_POST;
} else {
    $payload = json_decode(file_get_contents("php://input"), true);
}

if (!isset($payload['csrf_token']) || !Security::verifyCSRFToken($payload['csrf_token'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Invalid CSRF Token']);
    exit;
}

if ($action === 'save') {
    $id = $payload['id'] ?? null;
    $username = trim($payload['username'] ?? '');
    $password = $payload['password'] ?? '';
    $user_role = $payload['role'] ?? 'anggota';

    if (empty($username)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Username wajib diisi']);
        exit;
    }

    try {
        if ($id) {
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $db->prepare("UPDATE users SET username = ?, password = ?, role = ? WHERE id = ?");
                $stmt->execute([$username, $hashed_password, $user_role, $id]);
            } else {
                $stmt = $db->prepare("UPDATE users SET username = ?, role = ? WHERE id = ?");
                $stmt->execute([$username, $user_role, $id]);
            }
            $msg = "Pengguna berhasil diperbarui";
        } else {
            if (empty($password)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Password wajib diisi untuk pengguna baru']);
                exit;
            }
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $db->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->execute([$username, $hashed_password, $user_role]);
            $msg = "Pengguna berhasil ditambahkan";
        }
        
        echo json_encode(['status' => 'success', 'message' => $msg]);
    } catch (Exception $e) {
        http_response_code(500);
        if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
            echo json_encode(['status' => 'error', 'message' => 'Username sudah digunakan']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error']);
        }
    }
    exit;
}

if ($action === 'delete') {
    $id = $payload['id'] ?? 0;
    
    // Prevent deleting self
    if ($id == $_SESSION['user_id']) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Anda tidak dapat menghapus akun Anda sendiri']);
        exit;
    }
    
    try {
        $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Pengguna berhasil dihapus']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus pengguna']);
    }
    exit;
}

if ($action === 'import') {
    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'File tidak valid atau tidak ditemukan']);
        exit;
    }
    
    $fileTmpPath = $_FILES['file']['tmp_name'];
    $fileExtension = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
    
    if ($fileExtension !== 'csv') {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Hanya file CSV yang diizinkan']);
        exit;
    }
    
    if (($handle = fopen($fileTmpPath, "r")) !== FALSE) {
        $header = fgetcsv($handle, 1000, ",");
        $successCount = 0;
        $errorCount = 0;
        
        $db->beginTransaction();
        try {
            $stmt = $db->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                if (count($data) < 3) continue; // Pastikan ada username, password, role
                
                $username = trim($data[0]);
                $password = trim($data[1]);
                $user_role = trim($data[2]);
                
                if (empty($username) || empty($password) || empty($user_role)) continue;
                
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                try {
                    $stmt->execute([$username, $hashed_password, $user_role]);
                    $successCount++;
                } catch (Exception $e) {
                    $errorCount++;
                }
            }
            $db->commit();
            fclose($handle);
            
            echo json_encode([
                'status' => 'success', 
                'message' => "Import selesai. Berhasil: $successCount, Gagal (Duplikat): $errorCount"
            ]);
        } catch (Exception $e) {
            $db->rollBack();
            fclose($handle);
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan saat import data']);
        }
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Tidak dapat membaca file']);
    }
    exit;
}

http_response_code(404);
echo json_encode(['status' => 'error', 'message' => 'Action not found']);
