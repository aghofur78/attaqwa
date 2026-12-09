<?php
$action = $_GET['action'] ?? $urlParts[2] ?? '';
if (empty($action) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') { $action = 'list'; }
$db = Database::getInstance();

// Check if logged-in user is Pengurus / Admin / Organ Yayasan
function isPengurusRole() {
    if (!empty($_SESSION['permissions']['pengaturan_manage'])) return true;
    $role = strtolower($_SESSION['role'] ?? '');
    return in_array($role, ['superadmin', 'admin', 'pembina', 'pengurus', 'pengawas', 'ketua', 'sekretaris', 'bendahara']);
}

if ($action === 'list') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405); exit;
    }
    
    try {
        $stmt = $db->query("SELECT id, username, email, full_name, role, phone_number, nik, socio_economic_status, mustahik_category, admin_notes, created_at FROM kelola__users ORDER BY id DESC");
        $data = $stmt->fetchAll();
    } catch (Exception $e) {
        // Fallback if schema doesn't have admin_notes
        try {
            $stmt = $db->query("SELECT id, username, email, full_name, role, phone_number, nik, socio_economic_status, mustahik_category, created_at FROM kelola__users ORDER BY id DESC");
            $data = $stmt->fetchAll();
        } catch (Exception $ex) {
            $stmt = $db->query("SELECT id, username, role, created_at FROM kelola__users ORDER BY id DESC");
            $data = $stmt->fetchAll();
        }
    }

    echo json_encode(['data' => $data]);
    exit;
}

if ($action === 'get') {
    $id = intval($_GET['id'] ?? 0);
    
    // Non-admin users can only fetch their own profile
    $isAdmin = isPengurusRole();
    $isSelf = isset($_SESSION['user_id']) && $_SESSION['user_id'] == $id;
    
    if (!$isAdmin && !$isSelf) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Anda hanya dapat melihat profil diri sendiri']);
        exit;
    }
    
    try {
        $stmt = $db->prepare("SELECT * FROM kelola__users WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();
        if ($data) {
            unset($data['password']); // Protect password hash
        }
    } catch (Exception $e) {
        $stmt = $db->prepare("SELECT id, username, role FROM kelola__users WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();
    }
    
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
    echo "username,password,role,full_name,email,nik,phone_number,socio_economic_status,mustahik_category,admin_notes\n";
    echo "budi,password123,pengurus,Budi Santoso,budi@attaqwa.or.id,3201123456780001,081234567890,Muzakki,,Pengurus Aktif Divisi Keagamaan\n";
    echo "siti,password123,jamaah,Siti Aminah,siti@gmail.com,3201123456780002,081298765432,Mustahik,Fakir,Penerima bantuan rutin beras dan uang tunai bulanan\n";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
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

// Permissional check: editing user account
$canManageAll = isPengurusRole();
$isSelfEdit = isset($_SESSION['user_id']) && isset($payload['id']) && ($_SESSION['user_id'] == $payload['id']);

if (!$canManageAll && !$isSelfEdit && $action !== 'import') {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki wewenang mengedit data pengguna lain']);
    exit;
}

if ($action === 'save') {
    $id = $payload['id'] ?? null;
    $username = trim($payload['username'] ?? '');
    $password = $payload['password'] ?? '';
    $user_role = $payload['role'] ?? 'anggota';
    
    // Socio-economic & demographic fields
    $email = !empty($payload['email']) ? trim($payload['email']) : null;
    $google_id = !empty($payload['google_id']) ? trim($payload['google_id']) : null;
    $full_name = !empty($payload['full_name']) ? trim($payload['full_name']) : null;
    $avatar_url = !empty($payload['avatar_url']) ? trim($payload['avatar_url']) : null;
    $phone_number = !empty($payload['phone_number']) ? trim($payload['phone_number']) : null;
    $nik = !empty($payload['nik']) ? trim($payload['nik']) : null;
    $birth_date = !empty($payload['birth_date']) ? $payload['birth_date'] : null;
    $gender = !empty($payload['gender']) ? $payload['gender'] : null;
    $address_kk = !empty($payload['address_kk']) ? trim($payload['address_kk']) : null;
    $address_domicile = !empty($payload['address_domicile']) ? trim($payload['address_domicile']) : null;
    $rt = !empty($payload['rt']) ? trim($payload['rt']) : null;
    $rw = !empty($payload['rw']) ? trim($payload['rw']) : null;
    $kelurahan = !empty($payload['kelurahan']) ? trim($payload['kelurahan']) : null;
    $kecamatan = !empty($payload['kecamatan']) ? trim($payload['kecamatan']) : null;
    $kabupaten_kota = !empty($payload['kabupaten_kota']) ? trim($payload['kabupaten_kota']) : null;

    $marital_status = !empty($payload['marital_status']) ? $payload['marital_status'] : null;
    $education_last = !empty($payload['education_last']) ? $payload['education_last'] : null;
    $profession = !empty($payload['profession']) ? trim($payload['profession']) : null;
    $sessionRole = strtolower($_SESSION['role'] ?? '');
    $isKetuaRole = in_array($sessionRole, ['ketua', 'superadmin']);
    $isPengurusRole = in_array($sessionRole, ['pengurus', 'pengawas', 'pembina', 'admin', 'sekretaris', 'bendahara', 'ketua', 'superadmin']);

    $income_range = !empty($payload['income_range']) ? $payload['income_range'] : null;
    $dependent_count = isset($payload['dependent_count']) && $payload['dependent_count'] !== '' ? max(0, intval($payload['dependent_count'])) : 0;
    $house_ownership = !empty($payload['house_ownership']) ? $payload['house_ownership'] : null;
    
    // Default values for Section C & D
    $socio_economic_status = !empty($payload['socio_economic_status']) ? $payload['socio_economic_status'] : 'Muzakki';
    $mustahik_category = ($socio_economic_status === 'Mustahik' && !empty($payload['mustahik_category'])) ? $payload['mustahik_category'] : null;
    $admin_notes = isset($payload['admin_notes']) ? trim($payload['admin_notes']) : null;

    // Preserve existing values if user role level is restricted
    if ($id) {
        try {
            $stmtExist = $db->prepare("SELECT role, socio_economic_status, mustahik_category, admin_notes FROM kelola__users WHERE id = ?");
            $stmtExist->execute([$id]);
            $existData = $stmtExist->fetch();

            // Jamaah / Non-pengurus cannot alter their role or Section C (Socio economic status & mustahik category)
            if (!$isPengurusRole && $existData) {
                $user_role = $existData['role'] ?? 'anggota';
                $socio_economic_status = $existData['socio_economic_status'] ?? 'Muzakki';
                $mustahik_category = $existData['mustahik_category'] ?? null;
            }

            // General Pengurus cannot alter Section D (Catatan internal pengurus), only Ketua & Superadmin
            if (!$isKetuaRole && $existData) {
                $admin_notes = $existData['admin_notes'] ?? null;
            }
        } catch (Exception $ex) {}
    } else {
        if (!$isPengurusRole) {
            $socio_economic_status = 'Muzakki';
            $mustahik_category = null;
        }
        if (!$isKetuaRole) {
            $admin_notes = null;
        }
    }

    if (empty($username)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Username wajib diisi']);
        exit;
    }

    try {
        if ($id) {
            // Edit User
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $sql = "UPDATE kelola__users SET username = ?, password = ?, role = ?, google_id = ?, email = ?, full_name = ?, avatar_url = ?, phone_number = ?, nik = ?, birth_date = ?, gender = ?, address_kk = ?, address_domicile = ?, rt = ?, rw = ?, kelurahan = ?, kecamatan = ?, kabupaten_kota = ?, marital_status = ?, education_last = ?, profession = ?, income_range = ?, dependent_count = ?, socio_economic_status = ?, mustahik_category = ?, house_ownership = ?, admin_notes = ? WHERE id = ?";
                $params = [$username, $hashed_password, $user_role, $google_id, $email, $full_name, $avatar_url, $phone_number, $nik, $birth_date, $gender, $address_kk, $address_domicile, $rt, $rw, $kelurahan, $kecamatan, $kabupaten_kota, $marital_status, $education_last, $profession, $income_range, $dependent_count, $socio_economic_status, $mustahik_category, $house_ownership, $admin_notes, $id];
            } else {
                $sql = "UPDATE kelola__users SET username = ?, role = ?, google_id = ?, email = ?, full_name = ?, avatar_url = ?, phone_number = ?, nik = ?, birth_date = ?, gender = ?, address_kk = ?, address_domicile = ?, rt = ?, rw = ?, kelurahan = ?, kecamatan = ?, kabupaten_kota = ?, marital_status = ?, education_last = ?, profession = ?, income_range = ?, dependent_count = ?, socio_economic_status = ?, mustahik_category = ?, house_ownership = ?, admin_notes = ? WHERE id = ?";
                $params = [$username, $user_role, $google_id, $email, $full_name, $avatar_url, $phone_number, $nik, $birth_date, $gender, $address_kk, $address_domicile, $rt, $rw, $kelurahan, $kecamatan, $kabupaten_kota, $marital_status, $education_last, $profession, $income_range, $dependent_count, $socio_economic_status, $mustahik_category, $house_ownership, $admin_notes, $id];
            }
            
            try {
                $stmt = $db->prepare($sql);
                $stmt->execute($params);
            } catch (Exception $fallbackEx) {
                // Fallback if schema doesn't have all columns yet
                if (!empty($password)) {
                    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                    $stmt = $db->prepare("UPDATE kelola__users SET username = ?, password = ?, role = ? WHERE id = ?");
                    $stmt->execute([$username, $hashed_password, $user_role, $id]);
                } else {
                    $stmt = $db->prepare("UPDATE kelola__users SET username = ?, role = ? WHERE id = ?");
                    $stmt->execute([$username, $user_role, $id]);
                }
            }
            $msg = "Pengguna berhasil diperbarui";
        } else {
            // New User
            if (empty($password)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Password wajib diisi untuk pengguna baru']);
                exit;
            }
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            
            $sql = "INSERT INTO kelola__users (username, password, role, google_id, email, full_name, avatar_url, phone_number, nik, birth_date, gender, address_kk, address_domicile, rt, rw, kelurahan, kecamatan, kabupaten_kota, marital_status, education_last, profession, income_range, dependent_count, socio_economic_status, mustahik_category, house_ownership, admin_notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $params = [$username, $hashed_password, $user_role, $google_id, $email, $full_name, $avatar_url, $phone_number, $nik, $birth_date, $gender, $address_kk, $address_domicile, $rt, $rw, $kelurahan, $kecamatan, $kabupaten_kota, $marital_status, $education_last, $profession, $income_range, $dependent_count, $socio_economic_status, $mustahik_category, $house_ownership, $admin_notes];

            try {
                $stmt = $db->prepare($sql);
                $stmt->execute($params);
            } catch (Exception $fallbackEx) {
                // Fallback for basic schema
                $stmt = $db->prepare("INSERT INTO kelola__users (username, password, role) VALUES (?, ?, ?)");
                $stmt->execute([$username, $hashed_password, $user_role]);
            }
            $msg = "Pengguna berhasil ditambahkan";
        }
        
        echo json_encode(['status' => 'success', 'message' => $msg]);
    } catch (Exception $e) {
        http_response_code(500);
        if (strpos($e->getMessage(), 'Duplicate entry') !== false || strpos($e->getMessage(), 'UNIQUE') !== false) {
            echo json_encode(['status' => 'error', 'message' => 'Username, Email, NIK, atau Google ID sudah digunakan oleh pengguna lain.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }
    exit;
}

if ($action === 'delete') {
    if (!$canManageAll) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Hanya Pengurus/Admin yang dapat menghapus pengguna']);
        exit;
    }

    $id = $payload['id'] ?? 0;
    
    // Prevent deleting self
    if ($id == $_SESSION['user_id']) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Anda tidak dapat menghapus akun Anda sendiri']);
        exit;
    }
    
    try {
        $stmt = $db->prepare("DELETE FROM kelola__users WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Pengguna berhasil dihapus']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus pengguna']);
    }
    exit;
}

if ($action === 'import') {
    if (!$canManageAll) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Hanya Pengurus/Admin yang diizinkan melakukan import data']);
        exit;
    }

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
            $stmt = $db->prepare("INSERT INTO kelola__users (username, password, role, full_name, email, nik, phone_number, socio_economic_status, mustahik_category, admin_notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                if (count($data) < 3) continue;
                
                $username = trim($data[0]);
                $password = trim($data[1]);
                $user_role = trim($data[2]);
                $full_name = !empty($data[3]) ? trim($data[3]) : null;
                $email = !empty($data[4]) ? trim($data[4]) : null;
                $nik = !empty($data[5]) ? trim($data[5]) : null;
                $phone = !empty($data[6]) ? trim($data[6]) : null;
                $socio = !empty($data[7]) ? trim($data[7]) : 'Muzakki';
                $mustahik_cat = !empty($data[8]) ? trim($data[8]) : null;
                $admin_note = !empty($data[9]) ? trim($data[9]) : null;
                
                if (empty($username) || empty($password) || empty($user_role)) continue;
                
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                try {
                    $stmt->execute([$username, $hashed_password, $user_role, $full_name, $email, $nik, $phone, $socio, $mustahik_cat, $admin_note]);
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
