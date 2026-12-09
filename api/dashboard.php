<?php
// API Handler for Dashboard
// Method: GET
// Endpoint: /attaqwa/api/dashboard/stats

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit;
}

try {
    $db = Database::getInstance();

    $periode_id = $_SESSION['filter_periode_id'] ?? null;

    $where = [];
    $params = [];

    if ($periode_id) {
        $where[] = "periode_id = ?";
        $params[] = $periode_id;
    }

    $whereSql = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";
    $whereAndSql = count($where) > 0 ? "AND " . implode(" AND ", $where) : "";

    // 1. Kas & Pengeluaran
    $stmt = $db->query("SELECT SUM(nominal) as total FROM keuangan__kas WHERE jenis = 'pemasukan'");
    $total_kas = $stmt->fetch()['total'] ?? 0;
    
    $stmt = $db->query("SELECT SUM(nominal) as total FROM keuangan__kas WHERE jenis = 'pengeluaran'");
    $total_pengeluaran = $stmt->fetch()['total'] ?? 0;
    
    $saldo_akhir = $total_kas - $total_pengeluaran;

    // 2. Program Stats
    $stmt = $db->prepare("SELECT COUNT(*) as total, SUM(anggaran) as total_anggaran FROM program__master $whereSql");
    $stmt->execute($params);
    $program_stats = $stmt->fetch();
    $total_program = $program_stats['total'] ?? 0;
    $total_anggaran = $program_stats['total_anggaran'] ?? 0;

    $stmt = $db->prepare("SELECT COUNT(*) as total FROM program__master WHERE status = 'berjalan' $whereAndSql");
    $stmt->execute($params);
    $program_berjalan = $stmt->fetch()['total'] ?? 0;
    
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM program__master WHERE status = 'selesai' $whereAndSql");
    $stmt->execute($params);
    $program_selesai = $stmt->fetch()['total'] ?? 0;

    // 3. Statistik program berdasarkan kategori (status selesai, berjalan, rencana)
    // Here we need to include the params properly. Since we join, we apply whereSql to program table 'p'
    $whereSqlP = count($where) > 0 ? "WHERE " . implode(" AND ", array_map(function($w) { return "p." . $w; }, $where)) : "";
    
    $stmt = $db->prepare("
        SELECT 
            kp.nama_kategori, 
            SUM(CASE WHEN p.status = 'selesai' THEN 1 ELSE 0 END) as jml_selesai,
            SUM(CASE WHEN p.status = 'berjalan' THEN 1 ELSE 0 END) as jml_berjalan,
            SUM(CASE WHEN p.status = 'rencana' THEN 1 ELSE 0 END) as jml_rencana,
            COUNT(p.id) as total_program
        FROM program__kategori kp
        LEFT JOIN program__master p ON p.kategori_id = kp.id 
        $whereSqlP 
        GROUP BY kp.id, kp.nama_kategori 
        ORDER BY total_program DESC, kp.nama_kategori ASC
    ");
    $stmt->execute($params);
    $kategori_stats = $stmt->fetchAll();

    // 4. Latest Programs (Berjalan & Rencana)
    $stmt = $db->prepare("
        SELECT p.id, p.nama_program, kp.nama_kategori as kategori, p.status 
        FROM program__master p 
        LEFT JOIN program__kategori kp ON p.kategori_id = kp.id 
        WHERE p.status IN ('berjalan', 'rencana') 
        ORDER BY p.created_at DESC 
        LIMIT 5
    ");
    $stmt->execute();
    $latest_programs = $stmt->fetchAll();

    echo json_encode([
        'status' => 'success',
        'message' => 'Dashboard data loaded successfully',
        'data' => [
            'keuangan' => [
                'total_kas' => (float)$total_kas,
                'total_pengeluaran' => (float)$total_pengeluaran,
                'saldo_akhir' => (float)$saldo_akhir
            ],
            'program' => [
                'total_program' => (int)$total_program,
                'program_berjalan' => (int)$program_berjalan,
                'program_selesai' => (int)$program_selesai,
                'total_anggaran' => (float)$total_anggaran
            ],
            'kategori_stats' => $kategori_stats,
            'latest_programs' => $latest_programs
        ]
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Server error: ' . $e->getMessage()]);
}
