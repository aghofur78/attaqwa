<?php
$db = Database::getInstance();

$search = trim($_GET['search'] ?? '');
$filterRt = trim($_GET['rt'] ?? '');
$filterRw = trim($_GET['rw'] ?? '');
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 20; // Default 20 jamaah per page
$page = max(1, intval($_GET['page'] ?? 1));

$where = ["(LOWER(role) IS NULL OR LOWER(role) NOT IN ('admin', 'superadmin'))"];
$params = [];

if ($search !== '') {
    $where[] = "(LOWER(full_name) LIKE LOWER(?) OR LOWER(username) LIKE LOWER(?))";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}

if ($filterRt !== '') {
    $where[] = "rt = ?";
    $params[] = $filterRt;
}

if ($filterRw !== '') {
    $where[] = "rw = ?";
    $params[] = $filterRw;
}

$whereSql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Count Total Filtered Records
$stmtCount = $db->prepare("SELECT COUNT(*) FROM kelola__users $whereSql");
$stmtCount->execute($params);
$totalMatching = intval($stmtCount->fetchColumn());

// Calculate Pagination
if ($limit > 0) {
    $totalPages = max(1, ceil($totalMatching / $limit));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $limit;
    $limitSql = "LIMIT $offset, $limit";
} else {
    $totalPages = 1;
    $page = 1;
    $offset = 0;
    $limitSql = "";
}

// Sort by role rank: 1. Pembina, 2. Pengawas, 3. Ketua, 4. Sekretaris, 5. Bendahara, 6. Divisi, 7. Anggota
$stmt = $db->prepare("
    SELECT id, username, full_name, role, gender, rt, rw, phone_number, nik, socio_economic_status, mustahik_category, avatar_url, profession
    FROM kelola__users $whereSql 
    ORDER BY FIELD(LOWER(role), 'pembina', 'pengawas', 'ketua', 'sekretaris', 'bendahara', 'divisi', 'anggota') ASC, 
             full_name ASC, 
             username ASC
    $limitSql
");
$stmt->execute($params);
$jamaahList = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get distinct RT and RW for filter dropdowns
$rtList = $db->query("SELECT DISTINCT rt FROM kelola__users WHERE (LOWER(role) IS NULL OR LOWER(role) NOT IN ('admin', 'superadmin')) AND rt IS NOT NULL AND rt != '' ORDER BY CAST(rt AS UNSIGNED) ASC, rt ASC")->fetchAll(PDO::FETCH_COLUMN);
$rwList = $db->query("SELECT DISTINCT rw FROM kelola__users WHERE (LOWER(role) IS NULL OR LOWER(role) NOT IN ('admin', 'superadmin')) AND rw IS NOT NULL AND rw != '' ORDER BY CAST(rw AS UNSIGNED) ASC, rw ASC")->fetchAll(PDO::FETCH_COLUMN);

// Global Stats Summary
$totalJamaah = $db->query("SELECT COUNT(*) FROM kelola__users WHERE (LOWER(role) IS NULL OR LOWER(role) NOT IN ('admin', 'superadmin'))")->fetchColumn();
$totalPria = $db->query("SELECT COUNT(*) FROM kelola__users WHERE (LOWER(role) IS NULL OR LOWER(role) NOT IN ('admin', 'superadmin')) AND LOWER(gender) = 'laki-laki'")->fetchColumn();
$totalWanita = $db->query("SELECT COUNT(*) FROM kelola__users WHERE (LOWER(role) IS NULL OR LOWER(role) NOT IN ('admin', 'superadmin')) AND LOWER(gender) = 'perempuan'")->fetchColumn();
$totalMustahik = $db->query("SELECT COUNT(*) FROM kelola__users WHERE (LOWER(role) IS NULL OR LOWER(role) NOT IN ('admin', 'superadmin')) AND socio_economic_status = 'Mustahik'")->fetchColumn();
$totalMuzakki = $totalJamaah - $totalMustahik;

// Fetch RT Statistics summary
$rtStats = $db->query("
    SELECT rt, 
           COUNT(*) as total, 
           SUM(CASE WHEN LOWER(gender) = 'laki-laki' THEN 1 ELSE 0 END) as total_pria,
           SUM(CASE WHEN LOWER(gender) = 'perempuan' THEN 1 ELSE 0 END) as total_wanita
    FROM kelola__users 
    WHERE (LOWER(role) IS NULL OR LOWER(role) NOT IN ('admin', 'superadmin'))
      AND rt IS NOT NULL AND rt != ''
    GROUP BY rt 
    ORDER BY CAST(rt AS UNSIGNED) ASC, rt ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Calculate min and max for RT card coloring (cerah/sedikit -> gelap/banyak)
$totalsArray = !empty($rtStats) ? array_column($rtStats, 'total') : [0];
$minTotal = !empty($totalsArray) ? min($totalsArray) : 0;
$maxTotal = !empty($totalsArray) ? max($totalsArray) : 1;

// 8 Distinct Bright Color Palettes (From brightest/lightest to rich bright)
$brightPalettes = [
    // 1. Bright Yellow / Amber (Jumlah Sedikit)
    [
        'card' => 'bg-amber-50 border-amber-200 hover:bg-amber-100/90 text-amber-950 shadow-2xs hover:shadow-md',
        'badge' => 'bg-amber-100 text-amber-900 border-amber-300 font-extrabold',
        'text_count' => 'text-amber-700 font-black',
        'sub_pria' => 'text-blue-700 font-bold',
        'sub_wanita' => 'text-rose-600 font-bold',
        'dot' => 'bg-amber-500'
    ],
    // 2. Bright Sky Blue
    [
        'card' => 'bg-sky-50 border-sky-200 hover:bg-sky-100/90 text-sky-950 shadow-2xs hover:shadow-md',
        'badge' => 'bg-sky-100 text-sky-900 border-sky-300 font-extrabold',
        'text_count' => 'text-sky-700 font-black',
        'sub_pria' => 'text-blue-700 font-bold',
        'sub_wanita' => 'text-pink-600 font-bold',
        'dot' => 'bg-sky-500'
    ],
    // 3. Bright Lime / Yellow-Green
    [
        'card' => 'bg-lime-50 border-lime-200 hover:bg-lime-100/90 text-lime-950 shadow-2xs hover:shadow-md',
        'badge' => 'bg-lime-100 text-lime-900 border-lime-300 font-extrabold',
        'text_count' => 'text-lime-800 font-black',
        'sub_pria' => 'text-emerald-800 font-bold',
        'sub_wanita' => 'text-rose-600 font-bold',
        'dot' => 'bg-lime-500'
    ],
    // 4. Fresh Emerald / Mint Green
    [
        'card' => 'bg-emerald-50 border-emerald-200 hover:bg-emerald-100/90 text-emerald-950 shadow-2xs hover:shadow-md',
        'badge' => 'bg-emerald-100 text-emerald-900 border-emerald-300 font-extrabold',
        'text_count' => 'text-emerald-700 font-black',
        'sub_pria' => 'text-emerald-800 font-bold',
        'sub_wanita' => 'text-rose-600 font-bold',
        'dot' => 'bg-emerald-500'
    ],
    // 5. Bright Cyan / Turquoise
    [
        'card' => 'bg-cyan-50 border-cyan-200 hover:bg-cyan-100/90 text-cyan-950 shadow-2xs hover:shadow-md',
        'badge' => 'bg-cyan-100 text-cyan-900 border-cyan-300 font-extrabold',
        'text_count' => 'text-cyan-700 font-black',
        'sub_pria' => 'text-blue-700 font-bold',
        'sub_wanita' => 'text-pink-600 font-bold',
        'dot' => 'bg-cyan-500'
    ],
    // 6. Bright Orange / Peach
    [
        'card' => 'bg-orange-50 border-orange-200 hover:bg-orange-100/90 text-orange-950 shadow-2xs hover:shadow-md',
        'badge' => 'bg-orange-100 text-orange-900 border-orange-300 font-extrabold',
        'text_count' => 'text-orange-700 font-black',
        'sub_pria' => 'text-blue-700 font-bold',
        'sub_wanita' => 'text-orange-800 font-bold',
        'dot' => 'bg-orange-500'
    ],
    // 7. Soft Rose / Pink
    [
        'card' => 'bg-rose-50 border-rose-200 hover:bg-rose-100/90 text-rose-950 shadow-2xs hover:shadow-md',
        'badge' => 'bg-rose-100 text-rose-900 border-rose-300 font-extrabold',
        'text_count' => 'text-rose-700 font-black',
        'sub_pria' => 'text-blue-700 font-bold',
        'sub_wanita' => 'text-rose-700 font-bold',
        'dot' => 'bg-rose-500'
    ],
    // 8. Rich Bright Purple / Violet (Jumlah Banyak)
    [
        'card' => 'bg-purple-100/80 border-purple-300 hover:bg-purple-200/80 text-purple-950 shadow-xs hover:shadow-md',
        'badge' => 'bg-purple-200 text-purple-950 border-purple-400 font-extrabold',
        'text_count' => 'text-purple-900 font-black',
        'sub_pria' => 'text-indigo-900 font-bold',
        'sub_wanita' => 'text-pink-700 font-bold',
        'dot' => 'bg-purple-600 animate-pulse'
    ]
];

// Map each RT to a rank index (0 for lowest total to 7 for highest total)
$sortedRtStats = $rtStats;
usort($sortedRtStats, fn($a, $b) => $a['total'] <=> $b['total']);
$rtRankMap = [];
foreach ($sortedRtStats as $rankIdx => $statItem) {
    $rtRankMap[$statItem['rt']] = $rankIdx;
}
?>

<div class="py-8 bg-gray-50 flex-1">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Page Header & Banner -->
        <div class="bg-gradient-to-r from-brand-900 via-brand-800 to-brand-700 text-white rounded-3xl p-8 md:p-10 shadow-lg relative overflow-hidden" data-aos="fade-down">
            <div class="absolute right-0 top-0 bottom-0 opacity-10 pointer-events-none flex items-center justify-end pr-8">
                <i data-lucide="users" class="w-80 h-80"></i>
            </div>
            <div class="relative z-10 max-w-3xl space-y-3">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-xs text-brand-100 text-xs font-semibold border border-white/20">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                    <span>Direktori Komunitas Jamaah</span>
                </div>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight leading-tight">
                    Data & Informasi Jamaah Yayasan
                </h1>
                <p class="text-brand-100 text-sm leading-relaxed">
                    Daftar jamaah dan pengurus Yayasan At-Taqwa Palem Pertiwi disajikan secara teratur sesuai hierarki kepengurusan serta distribusi wilayah RT/RW.
                </p>
            </div>
        </div>

        <!-- STATISTIK RINGKASAN JAMAAH -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4" data-aos="fade-up">
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center font-bold shrink-0">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-xs font-semibold text-gray-400 block uppercase tracking-wider">Total Jamaah</span>
                    <span class="text-2xl font-bold text-gray-900"><?= number_format($totalJamaah) ?></span>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold shrink-0">
                    <i data-lucide="heart-handshake" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-xs font-semibold text-gray-400 block uppercase tracking-wider">Muzakki / Munfiq</span>
                    <span class="text-2xl font-bold text-gray-900"><?= number_format($totalMuzakki) ?></span>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold shrink-0">
                    <i data-lucide="hand-heart" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-xs font-semibold text-gray-400 block uppercase tracking-wider">Mustahik Penerima</span>
                    <span class="text-2xl font-bold text-gray-900"><?= number_format($totalMustahik) ?></span>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold shrink-0">
                    <i data-lucide="user-check" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-xs font-semibold text-gray-400 block uppercase tracking-wider">L / P (Demografi)</span>
                    <span class="text-lg font-bold text-gray-900"><span class="text-blue-600"><?= $totalPria ?></span> <span class="text-gray-300">/</span> <span class="text-pink-600"><?= $totalWanita ?></span></span>
                </div>
            </div>
        </div>

        <!-- STATISTIK DISTRIBUSI PER RT (COLORFUL: CERAH/SEDIKIT -> GELAP/BANYAK) -->
        <?php if (!empty($rtStats)): ?>
        <div class="space-y-3" data-aos="fade-up">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-gray-900 flex items-center gap-2">
                    <i data-lucide="bar-chart-3" class="w-4.5 h-4.5 text-brand-600"></i>
                    <span>Distribusi Jamaah Per RT</span>
                </h2>
                <span class="text-xs text-gray-500 font-medium"><?= count($rtStats) ?> Wilayah RT</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                <?php foreach ($rtStats as $stat): 
                    $rank = $rtRankMap[$stat['rt']] ?? 0;
                    $paletteIdx = min($rank, count($brightPalettes) - 1);
                    $style = $brightPalettes[$paletteIdx];
                ?>
                    <a href="<?= BASE_URL ?>/jamaah?rt=<?= urlencode($stat['rt']) ?>&limit=<?= $limit ?>" 
                       class="p-3.5 rounded-2xl border transition-all flex flex-col justify-between group <?= $style['card'] ?> <?= $filterRt === $stat['rt'] ? 'ring-2 ring-brand-500 border-brand-500' : '' ?>">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md border <?= $style['badge'] ?>">RT <?= Security::escape($stat['rt']) ?></span>
                            <span class="w-2 h-2 rounded-full <?= $style['dot'] ?>"></span>
                        </div>
                        <div class="my-2">
                            <div class="text-2xl font-black <?= $style['text_count'] ?>">
                                <?= number_format($stat['total']) ?>
                            </div>
                            <div class="text-[10px] opacity-80 font-medium">Anggota Jamaah</div>
                        </div>
                        <div class="pt-1.5 border-t border-black/10 flex items-center justify-between text-[10px]">
                            <span class="<?= $style['sub_pria'] ?>">♂ <?= $stat['total_pria'] ?></span>
                            <span class="<?= $style['sub_wanita'] ?>">♀ <?= $stat['total_wanita'] ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Filter & Search Controls Container -->
        <div class="bg-white p-6 rounded-2xl shadow-xs border border-gray-100 space-y-4" data-aos="fade-up">
            <form method="GET" action="<?= BASE_URL ?>/jamaah" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Cari Nama Jamaah / Username</label>
                    <div class="relative">
                        <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="search" value="<?= Security::escape($search) ?>" placeholder="Masukkan nama atau username..." class="w-full pl-9 pr-4 py-2 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-brand-500 font-medium">
                    </div>
                </div>

                <!-- FILTER PAGINATION (LIMIT TAMPILKAN JAMAAH PER HALAMAN) -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Tampilkan per Halaman</label>
                    <select name="limit" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-brand-500 font-bold bg-white">
                        <option value="10" <?= $limit === 10 ? 'selected' : '' ?>>Tampilkan 10 Jamaah</option>
                        <option value="20" <?= $limit === 20 ? 'selected' : '' ?>>Tampilkan 20 Jamaah</option>
                        <option value="50" <?= $limit === 50 ? 'selected' : '' ?>>Tampilkan 50 Jamaah</option>
                        <option value="100" <?= $limit === 100 ? 'selected' : '' ?>>Tampilkan 100 Jamaah</option>
                        <option value="0" <?= $limit === 0 ? 'selected' : '' ?>>Semua Jamaah</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Filter RT / RW</label>
                    <div class="grid grid-cols-2 gap-2">
                        <select name="rt" class="w-full px-2.5 py-2 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-brand-500 font-medium bg-white">
                            <option value="">RT (Semua)</option>
                            <?php foreach ($rtList as $rtVal): ?>
                                <option value="<?= Security::escape($rtVal) ?>" <?= $filterRt === $rtVal ? 'selected' : '' ?>>RT <?= Security::escape($rtVal) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select name="rw" class="w-full px-2.5 py-2 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-brand-500 font-medium bg-white">
                            <option value="">RW (Semua)</option>
                            <?php foreach ($rwList as $rwVal): ?>
                                <option value="<?= Security::escape($rwVal) ?>" <?= $filterRw === $rwVal ? 'selected' : '' ?>>RW <?= Security::escape($rwVal) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 bg-brand-600 hover:bg-brand-700 text-white font-semibold py-2 px-4 rounded-xl text-sm transition-all shadow-xs flex items-center justify-center gap-1.5">
                        <i data-lucide="filter" class="w-4 h-4"></i>
                        <span>Terapkan</span>
                    </button>
                    <?php if ($search || $filterRt || $filterRw || $limit !== 20): ?>
                        <a href="<?= BASE_URL ?>/jamaah" class="bg-gray-100 hover:bg-gray-200 text-gray-600 font-semibold py-2 px-3 rounded-xl text-sm transition-colors flex items-center justify-center" title="Reset Filter">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Data Table Container -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
            <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 bg-gray-50/70">
                <div>
                    <h3 class="font-bold text-gray-900 text-base flex items-center gap-2">
                        <i data-lucide="users" class="w-5 h-5 text-brand-600"></i>
                        <span>Daftar Data Jamaah (<?= number_format($totalMatching) ?> Orang)</span>
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5">
                        <?php if ($limit > 0): ?>
                            Menampilkan halaman <?= $page ?> dari <?= $totalPages ?> (<?= min($offset + 1, $totalMatching) ?> - <?= min($offset + $limit, $totalMatching) ?> dari total <?= $totalMatching ?> jamaah)
                        <?php else: ?>
                            Menampilkan seluruh <?= number_format($totalMatching) ?> jamaah
                        <?php endif; ?>
                    </p>
                </div>
            </div>

            <?php if (!empty($jamaahList)): ?>
                <div class="overflow-x-auto w-full">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/70 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                                <th class="px-5 py-3.5 font-semibold" width="4%">No</th>
                                <th class="px-5 py-3.5 font-semibold">Nama Jamaah</th>
                                <th class="px-5 py-3.5 font-semibold">Status</th>
                                <th class="px-5 py-3.5 font-semibold">Jenis Kelamin</th>
                                <th class="px-5 py-3.5 font-semibold text-center">RT</th>
                                <th class="px-5 py-3.5 font-semibold text-center">RW</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            <?php foreach ($jamaahList as $index => $jamaah): ?>
                                <?php 
                                $rLower = strtolower($jamaah['role'] ?? '');
                                $isOrgan = in_array($rLower, ['pembina', 'pengurus', 'pengawas', 'ketua', 'sekretaris', 'bendahara']);
                                $roleBadgeStyle = $isOrgan ? 'bg-indigo-100 text-indigo-800 border-indigo-200' : 'bg-gray-100 text-gray-700 border-gray-200';
                                if ($rLower === 'pembina') $roleBadgeStyle = 'bg-purple-100 text-purple-800 border-purple-200';
                                elseif ($rLower === 'pengawas') $roleBadgeStyle = 'bg-indigo-100 text-indigo-800 border-indigo-200';
                                elseif ($rLower === 'ketua') $roleBadgeStyle = 'bg-amber-100 text-amber-800 border-amber-200';
                                elseif ($rLower === 'sekretaris') $roleBadgeStyle = 'bg-sky-100 text-sky-800 border-sky-200';
                                elseif ($rLower === 'bendahara') $roleBadgeStyle = 'bg-teal-100 text-teal-800 border-teal-200';
                                elseif ($rLower === 'anggota') $roleBadgeStyle = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                                ?>
                                <tr class="hover:bg-gray-50/80 transition-colors">
                                    <td class="px-5 py-4 text-gray-400 text-xs font-mono"><?= ($limit > 0 ? $offset + $index + 1 : $index + 1) ?></td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <?php if (!empty($jamaah['avatar_url'])): ?>
                                                <img src="<?= Security::escape($jamaah['avatar_url']) ?>" alt="Avatar" class="w-10 h-10 rounded-full object-cover border border-gray-200 shrink-0">
                                            <?php else: ?>
                                                <div class="w-10 h-10 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center font-bold text-sm shrink-0 uppercase border border-brand-200">
                                                    <?= mb_substr(!empty($jamaah['full_name']) ? $jamaah['full_name'] : $jamaah['username'], 0, 1) ?>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <div class="font-bold text-gray-900">
                                                    <?= Security::escape(!empty($jamaah['full_name']) ? $jamaah['full_name'] : $jamaah['username']) ?>
                                                </div>
                                                <div class="text-xs text-gray-400 font-mono">@<?= Security::escape($jamaah['username']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full border capitalize <?= $roleBadgeStyle ?>">
                                            <?= Security::escape(ucfirst($jamaah['role'] ?? 'anggota')) ?>
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-gray-700">
                                        <?php if ($jamaah['gender'] === 'Laki-laki'): ?>
                                            <span class="inline-flex items-center gap-1 text-blue-700 font-medium">
                                                <i data-lucide="user" class="w-4 h-4 text-blue-500"></i> Laki-laki
                                            </span>
                                        <?php elseif ($jamaah['gender'] === 'Perempuan'): ?>
                                            <span class="inline-flex items-center gap-1 text-pink-700 font-medium">
                                                <i data-lucide="user" class="w-4 h-4 text-pink-500"></i> Perempuan
                                            </span>
                                        <?php else: ?>
                                            <span class="text-gray-400 italic">- Belum diisi -</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-5 py-4 text-center font-semibold text-gray-800">
                                        <?= !empty($jamaah['rt']) ? Security::escape($jamaah['rt']) : '<span class="text-gray-300 font-normal">-</span>' ?>
                                    </td>
                                    <td class="px-5 py-4 text-center font-semibold text-gray-800">
                                        <?= !empty($jamaah['rw']) ? Security::escape($jamaah['rw']) : '<span class="text-gray-300 font-normal">-</span>' ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION CONTROLS -->
                <?php if ($limit > 0 && $totalPages > 1): ?>
                    <?php
                    $queryParams = $_GET;
                    ?>
                    <div class="px-6 py-4 bg-gray-50/70 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                        <div class="text-gray-500 font-medium">
                            Menampilkan <strong><?= $offset + 1 ?></strong> - <strong><?= min($offset + $limit, $totalMatching) ?></strong> dari <strong><?= $totalMatching ?></strong> Jamaah
                        </div>

                        <div class="flex items-center gap-1">
                            <!-- Previous Page Button -->
                            <?php if ($page > 1): ?>
                                <?php $queryParams['page'] = $page - 1; ?>
                                <a href="<?= BASE_URL ?>/jamaah?<?= http_build_query($queryParams) ?>" class="px-3 py-1.5 rounded-lg border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 font-bold transition-colors">
                                    &laquo; Prev
                                </a>
                            <?php else: ?>
                                <span class="px-3 py-1.5 rounded-lg border border-gray-200 bg-gray-100 text-gray-400 font-bold cursor-not-allowed">
                                    &laquo; Prev
                                </span>
                            <?php endif; ?>

                            <!-- Page Numbers -->
                            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                                <?php if ($p == 1 || $p == $totalPages || ($p >= $page - 2 && $p <= $page + 2)): ?>
                                    <?php $queryParams['page'] = $p; ?>
                                    <a href="<?= BASE_URL ?>/jamaah?<?= http_build_query($queryParams) ?>" class="px-3 py-1.5 rounded-lg border font-bold transition-colors <?= $p == $page ? 'bg-brand-600 text-white border-brand-600 shadow-xs' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-100' ?>">
                                        <?= $p ?>
                                    </a>
                                <?php elseif ($p == 2 || $p == $totalPages - 1): ?>
                                    <span class="px-2 text-gray-400">...</span>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <!-- Next Page Button -->
                            <?php if ($page < $totalPages): ?>
                                <?php $queryParams['page'] = $page + 1; ?>
                                <a href="<?= BASE_URL ?>/jamaah?<?= http_build_query($queryParams) ?>" class="px-3 py-1.5 rounded-lg border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 font-bold transition-colors">
                                    Next &raquo;
                                </a>
                            <?php else: ?>
                                <span class="px-3 py-1.5 rounded-lg border border-gray-200 bg-gray-100 text-gray-400 font-bold cursor-not-allowed">
                                    Next &raquo;
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="text-center py-12 px-4">
                    <i data-lucide="user-x" class="w-12 h-12 mx-auto text-gray-300 mb-3"></i>
                    <h4 class="font-bold text-gray-800 text-base">Tidak Ada Data Jamaah Ditemukan</h4>
                    <p class="text-xs text-gray-500 mt-1">Coba gunakan kata kunci pencarian atau filter yang berbeda.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>
