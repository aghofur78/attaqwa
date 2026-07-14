<?php
try {
    $dbHeader = Database::getInstance();
    $navPagesStmt = $dbHeader->query("SELECT b.id, b.judul FROM berita b JOIN kategori_berita k ON b.kategori_id = k.id WHERE k.nama_kategori = 'Halaman' AND b.status = 'publish' ORDER BY b.id ASC");
    $publicNavPages = $navPagesStmt->fetchAll();
} catch (Exception $e) {
    $publicNavPages = [];
}

if (!function_exists('getKemenagDateString')) {
    function getKemenagDateString($time = null) {
        $time = $time ?: time();
        $d = intval(date('j', $time));
        $m = intval(date('n', $time));
        $y = intval(date('Y', $time));

        $masehiMonths = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $masehiStr = "$d " . ($masehiMonths[$m] ?? '') . " $y";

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
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="/attaqwa/public/css/style.css?v=<?= time() ?>">
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    <script src="https://unpkg.com/lucide@latest" defer></script>
    
    <!-- Quill CSS for rendering content -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    
    <script src="/attaqwa/public/js/api.js?v=<?= time() ?>" defer></script>
    <script src="/attaqwa/public/js/app.js?v=<?= time() ?>" defer></script>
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
                    <a href="/attaqwa/dashboard" class="hover:text-white transition-colors font-medium flex items-center gap-1">
                        <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
                        <span>Dashboard Admin</span>
                    </a>
                <?php else: ?>
                    <a href="/attaqwa/login" class="hover:text-white transition-colors font-medium flex items-center gap-1">
                        <i data-lucide="log-in" class="w-3.5 h-3.5"></i>
                        <span>Admin Login</span>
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
                <a href="/attaqwa/home" class="flex-shrink-0 flex items-center gap-3 cursor-pointer h-16 py-0 my-0 hover:opacity-90 transition-opacity">
                    <?php 
                    $displayStyle = $GLOBALS['app_settings']['logo_display_style'] ?? 'keduanya';
                    $bgColor = $GLOBALS['app_settings']['logo_bg_color'] ?? 'transparent';
                    $bgClass = $bgColor === 'white' ? 'bg-white p-0 shadow-sm' : 'drop-shadow-sm';
                    ?>
                    <?php if(!empty($GLOBALS['app_settings']['logo_url']) && in_array($displayStyle, ['keduanya', 'logo_saja'])): ?>
                        <img src="/attaqwa/<?= Security::escape($GLOBALS['app_settings']['logo_url']) ?>" alt="Logo" class="h-16 max-h-full py-0 my-0 object-contain <?= $bgClass ?>">
                    <?php else: ?>
                        <div class="bg-brand-600 p-2 rounded-lg text-white my-auto">
                            <i data-lucide="moon-star" class="h-6 w-6"></i>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(in_array($displayStyle, ['keduanya', 'nama_saja'])): ?>
                    <span class="font-bold text-xl tracking-tight text-gray-900 my-auto"><?= Security::escape($GLOBALS['app_settings']['nama_yayasan'] ?? 'Yayasan At-Taqwa') ?></span>
                    <?php endif; ?>
                </a>
                
                <!-- 2. Desktop Menu Navbar (Dari Kategori Berita "Halaman") -->
                <div class="hidden md:flex space-x-6 items-center">
                    <a href="/attaqwa/home" class="text-gray-700 hover:text-brand-600 font-medium transition-colors">Beranda</a>
                    <?php foreach($publicNavPages as $navItem): ?>
                        <a href="/attaqwa/page?id=<?= $navItem['id'] ?>" class="text-gray-700 hover:text-brand-600 font-medium transition-colors"><?= Security::escape($navItem['judul']) ?></a>
                    <?php endforeach; ?>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center" x-data="{ mobileMenuOpen: false }">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-600 hover:text-gray-900 focus:outline-none">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>

                    <!-- Mobile Dropdown -->
                    <div x-show="mobileMenuOpen" @click.away="mobileMenuOpen = false" x-transition class="absolute top-16 right-0 left-0 bg-white border-b border-gray-200 shadow-lg p-4 space-y-3">
                        <a href="/attaqwa/home" class="block text-gray-700 hover:text-brand-600 font-medium py-1">Beranda</a>
                        <?php foreach($publicNavPages as $navItem): ?>
                            <a href="/attaqwa/page?id=<?= $navItem['id'] ?>" class="block text-gray-700 hover:text-brand-600 font-medium py-1"><?= Security::escape($navItem['judul']) ?></a>
                        <?php endforeach; ?>
                        <div class="pt-2 border-t border-gray-100">
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="/attaqwa/dashboard" class="block text-center px-4 py-2 text-sm font-medium rounded-lg text-white bg-brand-600 shadow-sm">
                                    Dashboard Admin
                                </a>
                            <?php else: ?>
                                <a href="/attaqwa/login" class="block text-center px-4 py-2 text-sm font-medium rounded-lg text-brand-600 bg-brand-50 border border-brand-200">
                                    Admin Login
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
