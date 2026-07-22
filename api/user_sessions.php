<?php
// API Endpoint for Active Sessions & Access Statistics
$action = $_GET['action'] ?? $urlParts[2] ?? 'stats';
$db = Database::getInstance();

header('Content-Type: application/json');

$role = strtolower($_SESSION['role'] ?? '');

// Permission check: superadmin or users with 'pengaturan' permission
if ($role !== 'superadmin' && !Security::hasPermission('pengaturan', 'view')) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses untuk statistik sesi']);
    exit;
}

// -------------------------------------------------------------
// GET ACTIONS
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    // 1. Full Access & Session Statistics
    if ($action === 'stats') {
        // Active threshold: last 15 minutes
        $timeThreshold = date('Y-m-d H:i:s', time() - (15 * 60));

        // Online Logged-In Users
        $stmtUsers = $db->prepare("SELECT l.*, u.full_name, u.email, u.avatar_url 
            FROM user_access_logs l 
            LEFT JOIN users u ON l.user_id = u.id 
            WHERE l.last_activity >= ? AND l.is_logged_in = 1 
            ORDER BY l.last_activity DESC");
        $stmtUsers->execute([$timeThreshold]);
        $onlineUsers = $stmtUsers->fetchAll(PDO::FETCH_ASSOC);

        // Online Guests / Visitors
        $stmtGuests = $db->prepare("SELECT * FROM user_access_logs 
            WHERE last_activity >= ? AND (is_logged_in = 0 OR is_logged_in IS NULL) 
            ORDER BY last_activity DESC");
        $stmtGuests->execute([$timeThreshold]);
        $onlineGuests = $stmtGuests->fetchAll(PDO::FETCH_ASSOC);

        // Total Counts
        $countOnlineUsers = count($onlineUsers);
        $countOnlineGuests = count($onlineGuests);
        $totalOnlineNow = $countOnlineUsers + $countOnlineGuests;

        // Today's total unique sessions & pageviews
        $todayDate = date('Y-m-d 00:00:00');
        $stmtToday = $db->prepare("SELECT COUNT(*) as total_requests, COUNT(DISTINCT session_id) as unique_sessions FROM user_access_logs WHERE last_activity >= ?");
        $stmtToday->execute([$todayDate]);
        $todayStats = $stmtToday->fetch(PDO::FETCH_ASSOC);

        // Total All-time Sessions
        $stmtAll = $db->query("SELECT COUNT(*) as total_all, COUNT(DISTINCT session_id) as unique_all FROM user_access_logs");
        $allStats = $stmtAll->fetch(PDO::FETCH_ASSOC);

        // Top Visited Pages
        $stmtTopPages = $db->query("SELECT current_page, COUNT(*) as visit_count 
            FROM user_access_logs 
            GROUP BY current_page 
            ORDER BY visit_count DESC LIMIT 5");
        $topPages = $stmtTopPages->fetchAll(PDO::FETCH_ASSOC);

        // Device Breakdown
        $stmtDevices = $db->query("SELECT device_type, COUNT(*) as device_count 
            FROM user_access_logs 
            GROUP BY device_type 
            ORDER BY device_count DESC");
        $deviceBreakdown = $stmtDevices->fetchAll(PDO::FETCH_ASSOC);

        // Recent Logs Stream (Last 50 activity logs)
        $limit = intval($_GET['limit'] ?? 50);
        $search = trim($_GET['search'] ?? '');
        $filterType = $_GET['type'] ?? 'all';

        $where = [];
        $params = [];

        if (!empty($search)) {
            $where[] = "(l.username LIKE ? OR l.ip_address LIKE ? OR l.current_page LIKE ? OR u.full_name LIKE ?)";
            $searchTerm = "%$search%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        }

        if ($filterType === 'users') {
            $where[] = "l.is_logged_in = 1";
        } elseif ($filterType === 'guests') {
            $where[] = "(l.is_logged_in = 0 OR l.is_logged_in IS NULL)";
        }

        $whereSql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

        $stmtLogs = $db->prepare("SELECT l.*, u.full_name, u.avatar_url 
            FROM user_access_logs l 
            LEFT JOIN users u ON l.user_id = u.id 
            $whereSql 
            ORDER BY l.last_activity DESC LIMIT $limit");
        $stmtLogs->execute($params);
        $recentLogs = $stmtLogs->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'status' => 'success',
            'data' => [
                'summary' => [
                    'online_total' => $totalOnlineNow,
                    'online_users' => $countOnlineUsers,
                    'online_guests' => $countOnlineGuests,
                    'today_sessions' => intval($todayStats['unique_sessions'] ?? 0),
                    'today_requests' => intval($todayStats['total_requests'] ?? 0),
                    'all_time_sessions' => intval($allStats['unique_all'] ?? 0),
                    'all_time_requests' => intval($allStats['total_all'] ?? 0)
                ],
                'online_users_list' => $onlineUsers,
                'online_guests_list' => $onlineGuests,
                'top_pages' => $topPages,
                'device_breakdown' => $deviceBreakdown,
                'recent_logs' => $recentLogs
            ]
        ]);
        exit;
    }
}

// -------------------------------------------------------------
// POST ACTIONS (TERMINATE SESSION / CLEAR OLD LOGS)
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = json_decode(file_get_contents("php://input"), true);
    if (!$payload) $payload = $_POST;

    if (!isset($payload['csrf_token']) || !Security::verifyCSRFToken($payload['csrf_token'])) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Token CSRF tidak valid']);
        exit;
    }

    if ($action === 'terminate_session') {
        $id = intval($payload['id'] ?? 0);
        $stmt = $db->prepare("DELETE FROM user_access_logs WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Sesi akses pengguna berhasil diakhiri / dihapus']);
        exit;
    }

    if ($action === 'clear_logs') {
        $db->exec("DELETE FROM user_access_logs WHERE last_activity < NOW() - INTERVAL 30 DAY");
        echo json_encode(['status' => 'success', 'message' => 'Log riwayat akses lebih dari 30 hari telah dibersihkan']);
        exit;
    }
}

http_response_code(400);
echo json_encode(['status' => 'error', 'message' => 'Invalid Request Action']);
