<?php
try {
    $dbHeader = Database::getInstance();
    $navPagesStmt = $dbHeader->query("SELECT b.id, b.judul FROM program__berita b JOIN program__berita_kategori k ON b.kategori_id = k.id WHERE k.nama_kategori = 'Halaman' AND b.status = 'publish' ORDER BY b.id ASC");
    $publicNavPages = $navPagesStmt->fetchAll();
} catch (Exception $e) {
    $publicNavPages = [];
}

if (!function_exists('getKemenagDateString')) {
    function getKemenagDateString($time = null) {
        $time = $time ?: time();
        $dt = new DateTime();
        $dt->setTimestamp($time);

        $masehiMonths = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $d = intval($dt->format('j'));
        $m = intval($dt->format('n'));
        $y = intval($dt->format('Y'));
        $masehiStr = "$d " . ($masehiMonths[$m] ?? '') . " $y";

        // Try IntlDateFormatter with islamic-civil calendar (Bimas Islam standard)
        if (class_exists('IntlDateFormatter')) {
            try {
                $fmt = new IntlDateFormatter("id_ID@calendar=islamic-civil", IntlDateFormatter::FULL, IntlDateFormatter::NONE, 'Asia/Jakarta', IntlDateFormatter::TRADITIONAL);
                if ($fmt) {
                    $hijriStr = $fmt->format($dt);
                    if (preg_match('/(\d+)\s+([^\d]+)\s+(\d+)/u', $hijriStr, $matches)) {
                        $hDay = $matches[1];
                        $hMonthRaw = trim($matches[2]);
                        $hYear = $matches[3];

                        $monthMap = [
                            'Muharram' => 'Muharram', 'Safar' => 'Safar',
                            'Rabiʻ I' => 'Rabiul Awal', 'Rabi\'ul-awal' => 'Rabiul Awal', 'Rabiul Awal' => 'Rabiul Awal',
                            'Rabiʻ II' => 'Rabiul Akhir', 'Rabi\'ul-akhir' => 'Rabiul Akhir', 'Rabiul Akhir' => 'Rabiul Akhir',
                            'Jumada I' => 'Jumadil Awal', 'Jumadil-awal' => 'Jumadil Awal', 'Jumadil Awal' => 'Jumadil Awal',
                            'Jumada II' => 'Jumadil Akhir', 'Jumadil-akhir' => 'Jumadil Akhir', 'Jumadil Akhir' => 'Jumadil Akhir',
                            'Rajab' => 'Rajab', 'Shaʻban' => 'Sya\'ban', 'Sya\'ban' => 'Sya\'ban',
                            'Ramadan' => 'Ramadhan', 'Ramadhan' => 'Ramadhan', 'Shawwal' => 'Syawal', 'Syawal' => 'Syawal',
                            'Dhuʻl-Qiʻdah' => 'Zulqa\'dah', 'Dzulqa\'dah' => 'Zulqa\'dah', 'Zulqa\'dah' => 'Zulqa\'dah',
                            'Dhuʻl-Hijjah' => 'Zulhijjah', 'Dzulhijjah' => 'Zulhijjah', 'Zulhijjah' => 'Zulhijjah'
                        ];
                        $hMonth = $monthMap[$hMonthRaw] ?? $hMonthRaw;
                        return "$hDay $hMonth $hYear H / $masehiStr";
                    }
                }
            } catch (Exception $e) {}
        }

        // Fallback Dirjen Bimas Islam Civil Hijri algorithm
        $julian = intval((1461 * ($y + 4800 + intval(($m - 14) / 12))) / 4) +
                  intval((367 * ($m - 2 - 12 * (intval(($m - 14) / 12)))) / 12) -
                  intval((3 * (intval(($y + 4900 + intval(($m - 14) / 12)) / 100))) / 4) +
                  $d - 32075;

        $daysPassed = $julian - 1948440;
        $hYear = intval((30 * $daysPassed + 10646) / 10631);
        $daysInYear = $daysPassed - intval((10631 * $hYear - 10646) / 30);
        
        $hMonth = intval(floor(($daysInYear + 0.5) / 29.530588)) + 1;
        if ($hMonth > 12) $hMonth = 12;
        if ($hMonth < 1) $hMonth = 1;
        
        $daysInMonths = intval(floor(($hMonth - 1) * 29.530588));
        $hDay = intval($daysInYear - $daysInMonths) + 1;

        if ($hDay <= 0) {
            $hMonth -= 1;
            if ($hMonth < 1) {
                $hMonth = 12;
                $hYear -= 1;
            }
            $hDay = 29;
        }

        $hijriMonths = [
            1 => 'Muharram', 'Safar', 'Rabiul Awal', 'Rabiul Akhir', 
            'Jumadil Awal', 'Jumadil Akhir', 'Rajab', 'Sya\'ban', 
            'Ramadhan', 'Syawal', 'Zulqa\'dah', 'Zulhijjah'
        ];
        
        $monthName = $hijriMonths[$hMonth] ?? 'Muharram';
        return "$hDay $monthName $hYear H / $masehiStr";
    }
}
$todayDateStr = getKemenagDateString();
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Security::escape($GLOBALS['app_settings']['nama_yayasan'] ?? 'Yayasan At-Taqwa') ?></title>
    
    <meta name="csrf-token" content="<?= Security::escape(Security::generateCSRFToken()) ?>">
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            500: '#14b8a6',
                            600: '#0d9488',
                            900: '#134e4a',
                        }
                    }
                }
            }
        }
    </script>
    
    <script>
        window.BASE_URL = <?= json_encode(BASE_URL) ?>;
    </script>
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css?v=<?= time() ?>">
    <style>
        body { font-family: 'Outfit', sans-serif; font-size: 15px; }
    </style>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    <script src="https://unpkg.com/lucide@latest" defer></script>
    
    <!-- Quill CSS for rendering content -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    
    <script src="<?= BASE_URL ?>/public/js/api.js?v=<?= time() ?>" defer></script>
    <script src="<?= BASE_URL ?>/public/js/app.js?v=<?= time() ?>" defer></script>
    <script>
        function createDataTable(listName) {
            return {
                page: 1,
                perPage: 10,
                get paginatedList() {
                    let list = this[listName] || [];
                    let start = (this.page - 1) * this.perPage;
                    return list.slice(start, start + parseInt(this.perPage));
                },
                get totalPages() {
                    let list = this[listName] || [];
                    return Math.ceil(list.length / this.perPage) || 1;
                },
                get totalData() {
                    return (this[listName] || []).length;
                },
                nextPage() {
                    if (this.page < this.totalPages) this.page++;
                },
                prevPage() {
                    if (this.page > 1) this.page--;
                }
            };
        }
    </script>
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-800 flex flex-col min-h-screen">
    <!-- Top Date Bar -->
    <div class="bg-brand-900 text-brand-50 text-xs py-1.5 px-4 block">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-2">
                <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                <span id="headerTodayDate"><?= $todayDateStr ?></span>
            </div>
            <div class="flex gap-4">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="<?= BASE_URL ?>/dashboard" class="hover:text-white transition-colors font-medium flex items-center gap-1">
                        <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
                        <span>Dashboard System</span>
                    </a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/register" class="hover:text-white transition-colors font-medium flex items-center gap-1">
                        <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                        <span>Daftar Jamaah</span>
                    </a>
                    <a href="<?= BASE_URL ?>/login" class="hover:text-white transition-colors font-medium flex items-center gap-1">
                        <i data-lucide="log-in" class="w-3.5 h-3.5"></i>
                        <span>Login</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Navbar -->
    <nav class="bg-white/95 backdrop-blur-md sticky top-0 w-full z-50 border-b border-gray-100 shadow-sm transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- 1. Logo & Judul Yayasan mengarah ke Home (Logo Memenuhi Tinggi Navbar) -->
                <a href="<?= BASE_URL ?>/home" class="flex-shrink-0 flex items-center gap-3 cursor-pointer h-16 py-0 my-0 hover:opacity-90 transition-opacity">
                    <?php 
                    $displayStyle = $GLOBALS['app_settings']['logo_display_style'] ?? 'keduanya';
                    $bgColor = $GLOBALS['app_settings']['logo_bg_color'] ?? 'transparent';
                    $bgClass = $bgColor === 'white' ? 'bg-white p-0 shadow-sm' : 'drop-shadow-sm';
                    ?>
                    <?php if(!empty($GLOBALS['app_settings']['logo_url']) && in_array($displayStyle, ['keduanya', 'logo_saja'])): ?>
                        <img src="<?= BASE_URL ?>/<?= Security::escape($GLOBALS['app_settings']['logo_url']) ?>" alt="Logo" class="h-16 max-h-full py-0 my-0 object-contain <?= $bgClass ?>">
                    <?php else: ?>
                        <div class="bg-brand-600 p-2 rounded-lg text-white my-auto">
                            <i data-lucide="moon-star" class="h-6 w-6"></i>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(in_array($displayStyle, ['keduanya', 'nama_saja'])): ?>
                    <span class="font-bold text-xl tracking-tight text-gray-900 my-auto"><?= Security::escape($GLOBALS['app_settings']['nama_yayasan'] ?? 'Yayasan At-Taqwa') ?></span>
                    <?php endif; ?>
                </a>
                
                <!-- 2. Desktop Menu Navbar (Program, Kepanitiaan, Ketakmiran, & Data Jamaah) -->
                <div class="hidden md:flex space-x-6 items-center">
                    <a href="<?= BASE_URL ?>/home" class="text-gray-700 hover:text-brand-600 font-medium transition-colors">Beranda</a>
                    <a href="<?= BASE_URL ?>/program_kerja" class="text-gray-700 hover:text-brand-600 font-medium transition-colors">Program</a>
                    <a href="<?= BASE_URL ?>/kepanitiaan_publik" class="text-gray-700 hover:text-brand-600 font-medium transition-colors">Kepanitiaan</a>
                    <a href="<?= BASE_URL ?>/ketakmiran_publik" class="text-gray-700 hover:text-brand-600 font-medium transition-colors">Ketakmiran</a>
                    <a href="<?= BASE_URL ?>/tpq_publik" class="text-gray-700 hover:text-brand-600 font-medium transition-colors">TPQ</a>
                    <a href="<?= BASE_URL ?>/jamaah" class="text-gray-700 hover:text-brand-600 font-medium transition-colors">Data Jamaah</a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center" x-data="{ mobileMenuOpen: false }">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-600 hover:text-gray-900 focus:outline-none">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>

                    <!-- Mobile Dropdown -->
                    <div x-show="mobileMenuOpen" @click.away="mobileMenuOpen = false" x-transition class="absolute top-16 right-0 left-0 bg-white border-b border-gray-200 shadow-lg p-4 space-y-3 z-50">
                        <a href="<?= BASE_URL ?>/home" class="block text-gray-700 hover:text-brand-600 font-medium py-1">Beranda</a>
                        <a href="<?= BASE_URL ?>/program_kerja" class="block text-gray-700 hover:text-brand-600 font-medium py-1">Program</a>
                        <a href="<?= BASE_URL ?>/kepanitiaan_publik" class="block text-gray-700 hover:text-brand-600 font-medium py-1">Kepanitiaan</a>
                        <a href="<?= BASE_URL ?>/ketakmiran_publik" class="block text-gray-700 hover:text-brand-600 font-medium py-1">Ketakmiran</a>
                        <a href="<?= BASE_URL ?>/tpq_publik" class="block text-gray-700 hover:text-brand-600 font-medium py-1">TPQ</a>
                        <a href="<?= BASE_URL ?>/jamaah" class="block text-gray-700 hover:text-brand-600 font-medium py-1">Data Jamaah</a>
                        <div class="pt-2 border-t border-gray-100">
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="<?= BASE_URL ?>/dashboard" class="block text-center px-4 py-2 text-sm font-medium rounded-lg text-white bg-brand-600 shadow-sm">
                                    Dashboard Admin
                                </a>
                            <?php else: ?>
                                <a href="<?= BASE_URL ?>/login" class="block text-center px-4 py-2 text-sm font-medium rounded-lg text-brand-600 bg-brand-50 border border-brand-200">
                                    Admin Login
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
