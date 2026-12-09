<?php
$action = $_GET['action'] ?? $urlParts[2] ?? '';
if (empty($action) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') { $action = 'list'; }
$db = Database::getInstance();

$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

if ($action === 'list') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405); exit;
    }
    
    // Get notifications for this user or broadcast (user_id IS NULL)
    // Order by created_at DESC, limit 20
    $stmt = $db->prepare("SELECT * FROM kelola__notifications 
                          WHERE user_id = ? OR user_id IS NULL 
                          ORDER BY created_at DESC LIMIT 20");
    $stmt->execute([$userId]);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format time ago
    function time_elapsed_string($datetime, $full = false) {
        $now = new DateTime;
        $ago = new DateTime($datetime);
        $diff = $now->diff($ago);

        $diff->w = floor($diff->d / 7);
        $diff->d -= $diff->w * 7;

        $string = array(
            'y' => 'tahun',
            'm' => 'bulan',
            'w' => 'minggu',
            'd' => 'hari',
            'h' => 'jam',
            'i' => 'menit',
            's' => 'detik',
        );
        foreach ($string as $k => &$v) {
            if ($diff->$k) {
                $v = $diff->$k . ' ' . $v;
            } else {
                unset($string[$k]);
            }
        }

        if (!$full) $string = array_slice($string, 0, 1);
        return $string ? implode(', ', $string) . ' yang lalu' : 'baru saja';
    }

    foreach ($data as &$row) {
        $row['time_ago'] = time_elapsed_string($row['created_at']);
    }

    echo json_encode(['status' => 'success', 'data' => $data]);
    exit;
}

if ($action === 'mark_read') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405); exit;
    }
    
    $payload = json_decode(file_get_contents('php://input'), true);
    $id = intval($payload['id'] ?? 0);
    
    if ($id > 0) {
        $stmt = $db->prepare("UPDATE kelola__notifications SET is_read = 1 WHERE id = ? AND (user_id = ? OR user_id IS NULL)");
        $stmt->execute([$id, $userId]);
    }
    
    echo json_encode(['status' => 'success']);
    exit;
}

if ($action === 'mark_read_all') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405); exit;
    }
    
    $stmt = $db->prepare("UPDATE kelola__notifications SET is_read = 1 WHERE user_id = ? OR user_id IS NULL");
    $stmt->execute([$userId]);
    
    echo json_encode(['status' => 'success']);
    exit;
}

http_response_code(404);
echo json_encode(['status' => 'error', 'message' => 'Action not found']);
