<?php
// API for Authentication
$action = $_GET['action'] ?? $urlParts[2] ?? '';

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

if ($action === 'login') {
    $username = trim($payload['username'] ?? '');
    $password = trim($payload['password'] ?? '');
    $captcha = trim($payload['captcha'] ?? '');
    $captcha_answer = $_SESSION['captcha_answer'] ?? null;

    if (empty($username) || empty($password) || empty($captcha)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Semua kolom wajib diisi']);
        exit;
    }

    if ($captcha != $captcha_answer) {
        // Regenerate captcha on fail
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        $_SESSION['captcha_question'] = "Berapa $num1 + $num2 ?";
        $_SESSION['captcha_answer'] = $num1 + $num2;
        
        http_response_code(400);
        echo json_encode([
            'status' => 'error', 
            'message' => 'Captcha salah!', 
            'new_captcha' => $_SESSION['captcha_question']
        ]);
        exit;
    }

    try {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Success Login
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            // Get Permissions
            $permissions = [];
            if ($user['role'] === 'superadmin') {
                $keys = ['dokumen', 'berita', 'program', 'aset', 'keuangan', 'persuratan', 'pengurus', 'pengaturan'];
                foreach ($keys as $k) {
                    $permissions[$k . '_view'] = true;
                    $permissions[$k . '_manage'] = true;
                }
            } else {
                $stmtRole = $db->prepare("SELECT permissions FROM roles WHERE role_name = ?");
                $stmtRole->execute([$user['role']]);
                $roleData = $stmtRole->fetch();
                if ($roleData && !empty($roleData['permissions'])) {
                    $permissions = json_decode($roleData['permissions'], true);
                }
            }
            $_SESSION['permissions'] = $permissions;

            unset($_SESSION['captcha_question']);
            unset($_SESSION['captcha_answer']);

            echo json_encode(['status' => 'success', 'message' => 'Login berhasil, mengalihkan...']);
        } else {
            http_response_code(401);
            echo json_encode(['status' => 'error', 'message' => 'Username atau Password salah!']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Database error']);
    }
    exit;
}

if ($action === 'logout') {
    session_destroy();
    echo json_encode(['status' => 'success', 'message' => 'Logout berhasil']);
    exit;
}

http_response_code(404);
echo json_encode(['status' => 'error', 'message' => 'Action not found']);
