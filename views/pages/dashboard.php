<?php
require_once 'core/Database.php';
$db = Database::getInstance();

$where = [];
$params = [];
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$periode_id = $_SESSION['filter_periode_id'] ?? null;
if ($periode_id) {
    $where[] = "periode_id = ?";
    $params[] = $periode_id;
}
$whereSql = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";
$whereAndSql = count($where) > 0 ? "AND " . implode(" AND ", $where) : "";

// 1. Keuangan Stats
$stmt = $db->prepare("SELECT SUM(nominal) as total FROM keuangan__kas WHERE jenis = 'pemasukan' $whereAndSql");
$stmt->execute($params);
$total_kas = $stmt->fetch()['total'] ?? 0;

$stmt = $db->prepare("SELECT SUM(nominal) as total FROM keuangan__kas WHERE jenis = 'pengeluaran' $whereAndSql");
$stmt->execute($params);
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

// 3. Kategori Stats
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
$kategori_stats = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3b. Kategori Dana Stats
$whereSqlK = count($where) > 0 ? "WHERE " . implode(" AND ", array_map(function($w) { return "k." . $w; }, $where)) : "";
$stmtDana = $db->prepare("
    SELECT 
        kd.id,
        kd.nama_kategori,
        kd.jenis,
        SUM(CASE WHEN k.jenis = 'pemasukan' THEN k.nominal ELSE 0 END) as total_pemasukan,
        SUM(CASE WHEN k.jenis = 'pengeluaran' THEN k.nominal ELSE 0 END) as total_pengeluaran
    FROM keuangan__kategori_dana kd
    LEFT JOIN keuangan__kas k ON k.kategori_dana_id = kd.id 
    $whereSqlK
    GROUP BY kd.id, kd.nama_kategori, kd.jenis
    ORDER BY total_pemasukan DESC, kd.nama_kategori ASC
");
$stmtDana->execute(count($params) > 0 ? $params : []);
$kategori_dana_stats = $stmtDana->fetchAll(PDO::FETCH_ASSOC);

// 4. Latest Programs
$stmt = $db->prepare("
    SELECT p.id, p.nama_program, kp.nama_kategori as kategori, p.status 
    FROM program__master p 
    LEFT JOIN program__kategori kp ON p.kategori_id = kp.id 
    WHERE p.status IN ('berjalan', 'rencana') 
    ORDER BY p.created_at DESC 
    LIMIT 5
");
$stmt->execute();
$latest_programs = $stmt->fetchAll(PDO::FETCH_ASSOC);

function formatRupiahDashboard($value) {
    return 'Rp ' . number_format((float)$value, 0, ',', '.');
}
?>

<div class="space-y-6">
    
    <!-- Row 1: Keuangan (Kas, Pengeluaran, Saldo Akhir) -->
    <h3 class="text-lg font-bold text-gray-800 border-b border-gray-100 pb-2" data-aos="fade-down">Statistik Keuangan</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="glass p-6 rounded-xl shadow-sm border border-green-100 hover:shadow-md transition-shadow cursor-pointer">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Kas (Pemasukan)</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2"><?= formatRupiahDashboard($total_kas) ?></h3>
                </div>
                <div class="p-3 bg-green-100 rounded-lg text-green-600">
                    <i data-lucide="arrow-down-circle"></i>
                </div>
            </div>
        </div>

        <div class="glass p-6 rounded-xl shadow-sm border border-red-100 hover:shadow-md transition-shadow cursor-pointer">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Pengeluaran</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2"><?= formatRupiahDashboard($total_pengeluaran) ?></h3>
                </div>
                <div class="p-3 bg-red-100 rounded-lg text-red-600">
                    <i data-lucide="arrow-up-circle"></i>
                </div>
            </div>
        </div>

        <div class="glass p-6 rounded-xl shadow-sm border border-blue-100 hover:shadow-md transition-shadow cursor-pointer">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500">Saldo Akhir</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2"><?= formatRupiahDashboard($saldo_akhir) ?></h3>
                </div>
                <div class="p-3 bg-blue-100 rounded-lg text-blue-600">
                    <i data-lucide="wallet"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Program Stats -->
    <h3 class="text-lg font-bold text-gray-800 border-b border-gray-100 pb-2 pt-4" data-aos="fade-down">Statistik Program Kerja</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <div class="glass p-6 rounded-xl shadow-sm border border-brand-100 hover:shadow-md transition-shadow cursor-pointer">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Program</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2"><?= $total_program ?></h3>
                </div>
                <div class="p-3 bg-brand-100 rounded-lg text-brand-600">
                    <i data-lucide="layers"></i>
                </div>
            </div>
        </div>

        <div class="glass p-6 rounded-xl shadow-sm border border-orange-100 hover:shadow-md transition-shadow cursor-pointer">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Anggaran</p>
                    <h3 class="text-xl md:text-2xl font-bold text-gray-800 mt-2 break-words" title="<?= formatRupiahDashboard($total_anggaran) ?>"><?= formatRupiahDashboard($total_anggaran) ?></h3>
                </div>
                <div class="p-3 bg-orange-100 rounded-lg text-orange-600">
                    <i data-lucide="calculator"></i>
                </div>
            </div>
        </div>

        <div class="glass p-6 rounded-xl shadow-sm border border-blue-100 hover:shadow-md transition-shadow cursor-pointer">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500">Program Berjalan</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2"><?= $program_berjalan ?></h3>
                </div>
                <div class="p-3 bg-blue-100 rounded-lg text-blue-600">
                    <i data-lucide="activity"></i>
                </div>
            </div>
        </div>

        <div class="glass p-6 rounded-xl shadow-sm border border-green-100 hover:shadow-md transition-shadow cursor-pointer">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500">Program Selesai</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2"><?= $program_selesai ?></h3>
                </div>
                <div class="p-3 bg-green-100 rounded-lg text-green-600">
                    <i data-lucide="check-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: Anggaran Kategori & Latest Programs -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 pt-4">

        <!-- Statistik Kategori Dana -->
        <div class="glass p-6 rounded-xl shadow-sm border border-gray-100 hover:border-brand-200 transition-colors">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-100 pb-2">Statistik Keuangan per Kategori Dana</h3>
            <div class="overflow-auto max-h-64 pr-2 w-full">
                <table class="w-full text-left border-collapse">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50/50 sticky top-0 z-10 border-b border-gray-100 tracking-wider">
                        <tr>
                            <th class="px-6 py-4 font-medium rounded-tl-lg">Kategori Dana</th>
                            <th class="px-6 py-4 font-medium text-right text-green-600">Pemasukan</th>
                            <th class="px-6 py-4 font-medium text-right text-red-600">Pengeluaran</th>
                            <th class="px-6 py-4 font-medium text-right rounded-tr-lg">Saldo</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100">
                        <?php if (count($kategori_dana_stats) > 0): ?>
                            <?php foreach ($kategori_dana_stats as $item): 
                                $saldo_kategori = ($item['total_pemasukan'] ?? 0) - ($item['total_pengeluaran'] ?? 0);
                            ?>
                                <tr class="bg-white hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 capitalize"><?= htmlspecialchars($item['nama_kategori']) ?></div>
                                        <div class="text-[10px] text-gray-400 mt-0.5 capitalize"><?= str_replace('_', ' ', htmlspecialchars($item['jenis'])) ?></div>
                                    </td>
                                    <td class="px-6 py-4 text-right"><?= formatRupiahDashboard($item['total_pemasukan'] ?? 0) ?></td>
                                    <td class="px-6 py-4 text-right"><?= formatRupiahDashboard($item['total_pengeluaran'] ?? 0) ?></td>
                                    <td class="px-6 py-4 text-right font-bold <?= $saldo_kategori < 0 ? 'text-red-600' : 'text-gray-900' ?>"><?= formatRupiahDashboard($saldo_kategori) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="px-4 py-3 text-center text-gray-500">Belum ada data kategori dana.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Statistik Kategori List -->
        <div class="glass p-6 rounded-xl shadow-sm border border-gray-100 hover:border-brand-200 transition-colors">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-100 pb-2">Statistik Program per Kategori</h3>
            <div class="overflow-auto max-h-64 pr-2 w-full">
                <table class="w-full text-left border-collapse">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50/50 sticky top-0 z-10 border-b border-gray-100 tracking-wider">
                        <tr>
                            <th class="px-6 py-4 font-medium rounded-tl-lg">Kategori Program</th>
                            <th class="px-6 py-4 font-medium text-center text-gray-500">Rencana</th>
                            <th class="px-6 py-4 font-medium text-center text-blue-600">Berjalan</th>
                            <th class="px-6 py-4 font-medium text-center text-green-600">Selesai</th>
                            <th class="px-6 py-4 font-medium text-center rounded-tr-lg">Total</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100">
                        <?php if (count($kategori_stats) > 0): ?>
                            <?php foreach ($kategori_stats as $item): ?>
                                <tr class="bg-white hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 capitalize"><?= htmlspecialchars($item['nama_kategori']) ?></td>
                                    <td class="px-6 py-4 text-center"><?= $item['jml_rencana'] == 0 ? '-' : $item['jml_rencana'] ?></td>
                                    <td class="px-6 py-4 text-center"><?= $item['jml_berjalan'] == 0 ? '-' : $item['jml_berjalan'] ?></td>
                                    <td class="px-6 py-4 text-center"><?= $item['jml_selesai'] == 0 ? '-' : $item['jml_selesai'] ?></td>
                                    <td class="px-6 py-4 text-center font-bold text-gray-800"><?= $item['total_program'] == 0 ? '0' : $item['total_program'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="px-4 py-3 text-center text-gray-500">Belum ada data statistik kategori.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Latest Programs List -->
        <div class="glass p-6 rounded-xl shadow-sm border border-gray-100 hover:border-brand-200 transition-colors">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-100 pb-2">Daftar Program Terbaru (Berjalan & Rencana)</h3>
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50/50 sticky top-0 z-10 border-b border-gray-100 tracking-wider">
                        <tr>
                            <th class="px-6 py-4 font-medium rounded-tl-lg">Nama Program</th>
                            <th class="px-6 py-4 font-medium">Kategori</th>
                            <th class="px-6 py-4 font-medium rounded-tr-lg">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100">
                        <?php if (count($latest_programs) > 0): ?>
                            <?php foreach ($latest_programs as $program): ?>
                                <tr class="bg-white hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900"><?= htmlspecialchars($program['nama_program']) ?></td>
                                    <td class="px-6 py-4 capitalize text-gray-600"><?= htmlspecialchars($program['kategori'] ?? '') ?></td>
                                    <td class="px-6 py-4">
                                        <?php 
                                            $badgeClass = 'bg-gray-100 text-gray-800 border border-gray-200';
                                            if ($program['status'] === 'selesai') $badgeClass = 'bg-green-50 text-green-700 border border-green-200';
                                            if ($program['status'] === 'berjalan') $badgeClass = 'bg-blue-50 text-blue-700 border border-blue-200';
                                        ?>
                                        <span class="px-2 py-1 text-xs rounded font-medium capitalize <?= $badgeClass ?>">
                                            <?= htmlspecialchars($program['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-center text-gray-500">Belum ada data program terbaru.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
