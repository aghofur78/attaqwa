<?php
// API for Authentication
$action = $_GET['action'] ?? $urlParts[2] ?? '';
if (empty($action) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') { $action = 'list'; }

if ($action === 'refresh_captcha') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405); exit;
    }
    $num1 = rand(1, 9);
    $num2 = rand(1, 9);
    $_SESSION['captcha_question'] = "Berapa $num1 + $num2 ?";
    $_SESSION['captcha_answer'] = $num1 + $num2;
    echo json_encode(['status' => 'success', 'question' => $_SESSION['captcha_question']]);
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

// Helper to set session permissions for a user
function setUserSession($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    
    $permissions = [];
    if ($user['role'] === 'superadmin') {
        $keys = ['dokumen', 'berita', 'program', 'aset', 'keuangan', 'persuratan', 'pengurus', 'pengaturan'];
        foreach ($keys as $k) {
            $permissions[$k . '_view'] = true;
            $permissions[$k . '_manage'] = true;
        }
    } else {
        $db = Database::getInstance();
        $stmtRole = $db->prepare("SELECT permissions FROM kelola__roles WHERE role_name = ?");
        $stmtRole->execute([$user['role']]);
        $roleData = $stmtRole->fetch();
        if ($roleData && !empty($roleData['permissions'])) {
            $permissions = json_decode($roleData['permissions'], true);
        }
    }
    $_SESSION['permissions'] = $permissions;
    
    unset($_SESSION['captcha_question']);
    unset($_SESSION['captcha_answer']);
}

// -----------------------------------------------------------------------------
// ACTION 1: LOGIN (Username + Password + Captcha)
// -----------------------------------------------------------------------------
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
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        $_SESSION['captcha_question'] = "Berapa $num1 + $num2 ?";
        $_SESSION['captcha_answer'] = $num1 + $num2;
        
        http_response_code(400);
        echo json_encode([
            'status' => 'error', 
            'message' => 'Jawaban Captcha Matematika Salah!', 
            'new_captcha' => $_SESSION['captcha_question']
        ]);
        exit;
    }

    try {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM kelola__users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();

        if ($user && !empty($user['password']) && password_verify($password, $user['password'])) {
            setUserSession($user);
            echo json_encode(['status' => 'success', 'message' => 'Login berhasil, mengalihkan...']);
        } else {
            http_response_code(401);
            echo json_encode(['status' => 'error', 'message' => 'Username/Email atau Password salah!']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan sistem database.']);
    }
    exit;
}

// -----------------------------------------------------------------------------
// ACTION 2: REGISTER (Username + Password + Email + Captcha)
// -----------------------------------------------------------------------------
if ($action === 'register') {
    $full_name = trim($payload['full_name'] ?? '');
    $username = trim($payload['username'] ?? '');
    $email = trim($payload['email'] ?? '');
    $password = trim($payload['password'] ?? '');
    $captcha = trim($payload['captcha'] ?? '');
    $captcha_answer = $_SESSION['captcha_answer'] ?? null;

    if (empty($username) || empty($email) || empty($password) || empty($captcha)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Mohon lengkapi Username, Email, Password, dan Jawaban Captcha']);
        exit;
    }

    if ($captcha != $captcha_answer) {
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        $_SESSION['captcha_question'] = "Berapa $num1 + $num2 ?";
        $_SESSION['captcha_answer'] = $num1 + $num2;
        
        http_response_code(400);
        echo json_encode([
            'status' => 'error', 
            'message' => 'Jawaban Captcha Matematika Salah!', 
            'new_captcha' => $_SESSION['captcha_question']
        ]);
        exit;
    }

    try {
        $db = Database::getInstance();

        // Check if username or email exists
        $stmtCheck = $db->prepare("SELECT id, username, email FROM kelola__users WHERE username = ? OR email = ?");
        $stmtCheck->execute([$username, $email]);
        $existing = $stmtCheck->fetch();

        if ($existing) {
            http_response_code(400);
            if (strtolower($existing['username']) === strtolower($username)) {
                echo json_encode(['status' => 'error', 'message' => 'Username sudah digunakan oleh akun lain.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Alamat Email sudah terdaftar dalam sistem.']);
            }
            exit;
        }

        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $default_role = 'anggota';
        $default_status = 'Muzakki';

        $sql = "INSERT INTO kelola__users (username, password, email, full_name, role, socio_economic_status) VALUES (?, ?, ?, ?, ?, ?)";
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute([$username, $hashed_password, $email, $full_name, $default_role, $default_status]);
        } catch (Exception $eFallback) {
            // Fallback for basic legacy schema
            $stmt = $db->prepare("INSERT INTO kelola__users (username, password, role) VALUES (?, ?, ?)");
            $stmt->execute([$username, $hashed_password, 'anggota']);
        }

        $newUserId = $db->lastInsertId();
        $userObj = [
            'id' => $newUserId,
            'username' => $username,
            'role' => $default_role
        ];

        setUserSession($userObj);
        echo json_encode(['status' => 'success', 'message' => 'Pendaftaran akun berhasil! Mengalihkan ke dashboard...']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan sistem saat mendaftarkan akun.']);
    }
    exit;
}

// -----------------------------------------------------------------------------
// ACTION 3: GOOGLE OAUTH REGISTRATION & SIGN IN
// -----------------------------------------------------------------------------
if ($action === 'google_oauth' || $action === 'google_register') {
    $email = strtolower(trim($payload['email'] ?? ''));
    $google_id = trim($payload['google_id'] ?? '');
    $full_name = trim($payload['full_name'] ?? '');
    $avatar_url = trim($payload['avatar_url'] ?? '');

    if (empty($email)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Alamat email akun Google wajib diisi']);
        exit;
    }

    if (empty($google_id)) {
        $google_id = 'google_' . substr(md5($email), 0, 16);
    }

    try {
        $db = Database::getInstance();

        // 1. Check if user already exists by google_id or email
        $stmt = $db->prepare("SELECT * FROM kelola__users WHERE (google_id IS NOT NULL AND google_id = ?) OR LOWER(email) = LOWER(?)");
        $stmt->execute([$google_id, $email]);
        $user = $stmt->fetch();

        if ($user) {
            // Update Google OAuth Metadata if missing
            $updateSql = "UPDATE kelola__users SET google_id = COALESCE(google_id, ?), avatar_url = COALESCE(avatar_url, ?), full_name = COALESCE(full_name, ?) WHERE id = ?";
            try {
                $stmtUpdate = $db->prepare($updateSql);
                $stmtUpdate->execute([$google_id, $avatar_url, $full_name, $user['id']]);
            } catch (Exception $exUp) {}

            setUserSession($user);
            echo json_encode(['status' => 'success', 'message' => 'Login Google berhasil! Mengalihkan ke dashboard...']);
            exit;
        }

        // 2. Register New User via Google OAuth
        // Generate clean username from email or full name
        $baseUsername = strtolower(explode('@', $email)[0]);
        $baseUsername = preg_replace('/[^a-z0-9_]/', '', $baseUsername);
        $username = $baseUsername;
        
        $counter = 1;
        while (true) {
            $stmtCheck = $db->prepare("SELECT id FROM kelola__users WHERE username = ?");
            $stmtCheck->execute([$username]);
            if (!$stmtCheck->fetch()) break;
            $username = $baseUsername . rand(100, 999);
            $counter++;
            if ($counter > 10) break;
        }

        $dummyPassword = password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT);
        $defaultRole = 'anggota';
        $defaultStatus = 'Muzakki';

        $sqlInsert = "INSERT INTO kelola__users (username, password, google_id, email, full_name, avatar_url, role, socio_economic_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        try {
            $stmt = $db->prepare($sqlInsert);
            $stmt->execute([$username, $dummyPassword, $google_id, $email, $full_name, $avatar_url, $defaultRole, $defaultStatus]);
        } catch (Exception $eFall) {
            $stmt = $db->prepare("INSERT INTO kelola__users (username, password, role) VALUES (?, ?, ?)");
            $stmt->execute([$username, $dummyPassword, 'anggota']);
        }

        $newUserId = $db->lastInsertId();
        $newUser = [
            'id' => $newUserId,
            'username' => $username,
            'role' => $defaultRole
        ];

        setUserSession($newUser);
        echo json_encode(['status' => 'success', 'message' => 'Pendaftaran akun dengan Google berhasil! Mengalihkan...']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Gagal memproses otentikasi Google: ' . $e->getMessage()]);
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
