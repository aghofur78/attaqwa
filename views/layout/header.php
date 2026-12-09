<?php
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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yayasan Attaqwa Palem Pertiwi</title>
    
    <!-- Meta untuk CSRF Token (dibaca oleh JS) -->
    <meta name="csrf-token" content="<?= Security::escape(Security::generateCSRFToken()) ?>">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        window.BASE_URL = '<?= defined("BASE_URL") ? BASE_URL : "" ?>';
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

    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/v/dt/dt-2.0.7/datatables.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/attaqwa/public/css/style.css?v=<?= time() ?>">
    <style>
        body { font-family: 'Outfit', sans-serif; font-size: 15px; }
        @media print {
            @page {
                size: landscape;
                margin: 15mm;
            }
            html, body { height: auto !important; overflow: visible !important; position: static !important; }
            .h-screen { height: auto !important; min-height: 0 !important; }
            .overflow-hidden, .overflow-y-auto, .overflow-x-hidden, .overflow-x-auto { overflow: visible !important; }
            aside, header, nav, footer, .print\:hidden,
            .dt-search, .dt-length, .dt-info, .dt-paging,
            .dataTables_filter, .dataTables_length, .dataTables_info, .dataTables_paginate {
                display: none !important;
            }
            .print\:block { display: block !important; }
            .print\:flex { display: flex !important; }
            main, .content, #main-content { 
                display: block !important; 
                margin: 0 !important; 
                padding: 0 !important; 
                width: 100% !important; 
                max-width: 100% !important; 
                position: static !important;
            }
            body { background-color: white !important; }
            /* Make sure table scales properly */
            table { width: 100% !important; page-break-inside: auto; }
            tr { page-break-inside: avoid; page-break-after: auto; }
            thead { display: table-header-group; }
            tfoot { display: table-footer-group; }
            .bg-white { box-shadow: none !important; border: none !important; }
        }
    </style>
    
    <!-- DataTables JS (Must be before Alpine because Alpine uses jQuery in initData) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
    <script src="https://cdn.datatables.net/v/dt/dt-2.0.7/datatables.min.js" defer></script>

    <!-- Custom JS (Must be before Alpine so global api object is ready) -->
    <script src="/attaqwa/public/js/api.js?v=<?= time() ?>" defer></script>
    <script src="/attaqwa/public/js/app.js?v=<?= time() ?>" defer></script>

    <!-- Alpine.js with Plugins -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    
    <!-- Quill CSS & JS for Universal WYSIWYG Editor -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
    <script src="/attaqwa/public/js/media-selector.js?v=<?= time() ?>"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest" defer></script>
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
<body class="bg-gray-50 text-gray-800 font-sans antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024, isMobile: window.innerWidth < 1024 }" @resize.window="isMobile = window.innerWidth < 1024; if(!isMobile) sidebarOpen = true;">

    <div class="flex h-screen overflow-hidden relative">
        
        <!-- Mobile Overlay -->
        <div x-show="sidebarOpen && isMobile" style="display: none;" @click="sidebarOpen = false" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-30 lg:hidden" x-transition.opacity></div>

        <!-- Sidebar -->
        <aside class="bg-brand-900 text-white w-64 transition-transform duration-300 ease-in-out z-40 flex flex-col h-screen"
               :class="{
                   'translate-x-0': sidebarOpen, 
                   '-translate-x-full': !sidebarOpen,
                   'fixed inset-y-0 left-0 shadow-2xl': isMobile,
                   'relative flex-shrink-0': !isMobile && sidebarOpen,
                   'fixed': !isMobile && !sidebarOpen
               } text-left">
            <div class="p-6 flex items-center justify-between border-b border-brand-800">
                <?php 
                $displayStyle = $GLOBALS['app_settings']['logo_display_style'] ?? 'keduanya'; 
                $bgColor = $GLOBALS['app_settings']['logo_bg_color'] ?? 'transparent';
                $bgClass = $bgColor === 'white' ? 'bg-white rounded p-1.5 shadow-sm' : 'drop-shadow-sm';
                ?>
                <div class="flex items-center gap-3 <?= $displayStyle === 'logo_saja' ? 'w-full justify-center' : 'max-w-[200px]' ?>">
                    <?php if(!empty($GLOBALS['app_settings']['logo_url']) && in_array($displayStyle, ['keduanya', 'logo_saja'])): ?>
                        <img src="/attaqwa/<?= Security::escape($GLOBALS['app_settings']['logo_url']) ?>" alt="Logo" class="<?= $displayStyle === 'logo_saja' ? 'w-full h-auto max-h-20 object-contain ' . $bgClass : 'w-10 h-10 object-contain shrink-0 ' . $bgClass ?>">
                    <?php endif; ?>
                    
                    <?php if(in_array($displayStyle, ['keduanya', 'nama_saja'])): ?>
                    <h1 class="text-xs font-extrabold tracking-wider leading-snug uppercase text-brand-100 line-clamp-2" title="<?= Security::escape($GLOBALS['app_settings']['nama_yayasan'] ?? 'YAYASAN') ?>">
                        <?= Security::escape($GLOBALS['app_settings']['nama_yayasan'] ?? 'YAYASAN') ?>
                    </h1>
                    <?php endif; ?>
                </div>
                <button @click="sidebarOpen = false" class="lg:hidden text-gray-300 hover:text-white text-left">
                    <i data-lucide="x"></i>
                </button>
            </div>
                    <?php
            $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $menuGroup = '';
            // Note: Remove /pengawas and /pembina generic match if it interferes, or just ensure specific ones are matched correctly.
            // Actually, /pengawas_catatan will match /pengawas if it's placed earlier. Let's make the kelola match more specific or put persuratan first.
            // Let's just remove /pengawas and /pembina from kelola if they aren't used for anything else. But wait, there might be pengawas.php or pembina.php for master data.
            // So let's check for /pengawas_catatan specifically in persuratan BEFORE checking for /pengawas in kelola? 
            // Better: just put the persuratan block before kelola, or explicitly remove /pengawas_catatan from matching kelola.
            if (strpos($currentPath, '/persuratan') !== false || strpos($currentPath, '/surat_') !== false || strpos($currentPath, '/pembuatan_surat') !== false) $menuGroup = 'kesekretariatan';
            elseif (strpos($currentPath, '/pembina_agenda') !== false || strpos($currentPath, '/pembina_rapat') !== false || strpos($currentPath, '/pengawas_konsultasi') !== false || strpos($currentPath, '/pengawas_catatan') !== false || strpos($currentPath, '/bph_rapat') !== false) $menuGroup = 'koordinasi';
            elseif (strpos($currentPath, '/dokumen_') !== false) $menuGroup = 'dokumen';
            elseif (strpos($currentPath, '/kelola') !== false || strpos($currentPath, '/users') !== false || strpos($currentPath, '/roles') !== false || strpos($currentPath, '/settings') !== false || strpos($currentPath, '/periode') !== false || strpos($currentPath, '/pembina') !== false || strpos($currentPath, '/pengawas') !== false || strpos($currentPath, '/statistik_akses') !== false) $menuGroup = 'kelola';
            elseif (strpos($currentPath, '/keuangan') !== false || strpos($currentPath, '/laporan') !== false || strpos($currentPath, '/kategori_dana') !== false || strpos($currentPath, '/bph_anggaran') !== false || strpos($currentPath, '/divisi_anggaran') !== false || strpos($currentPath, '/aset') !== false || strpos($currentPath, '/kategori_aset') !== false) $menuGroup = 'keuangan';
            elseif (strpos($currentPath, '/program') !== false || strpos($currentPath, '/berita') !== false || strpos($currentPath, '/halaman') !== false || strpos($currentPath, '/kategori_program') !== false || strpos($currentPath, '/kategori_berita') !== false) $menuGroup = 'program';
            elseif (strpos($currentPath, '/ketakmiran') !== false) $menuGroup = 'ketakmiran';
            elseif (strpos($currentPath, '/kepanitiaan') !== false) $menuGroup = 'kepanitiaan';
            elseif (strpos($currentPath, '/tpq') !== false) $menuGroup = 'tpq';
            ?>
            <?php
            $perms = $_SESSION['permissions'] ?? [];
            $canViewMenu = function($key) use ($perms) {
                return Security::hasPermission($key, 'view');
            };
            ?>
            <nav class="mt-4 px-4 space-y-2 flex-1 overflow-y-auto pb-6" x-data="{ activeMenu: '<?= $menuGroup ?>' }">

                <!-- 1. DASHBOARD -->
                <?php if($canViewMenu('dashboard')): ?>
                <a href="<?= BASE_URL ?>/dashboard" class="flex items-center gap-3 px-4 py-2.5 rounded-lg <?= $currentPath === '/attaqwa/dashboard' || $currentPath === '/attaqwa/' ? 'bg-brand-600 text-white font-semibold' : 'text-gray-300 hover:bg-brand-800 hover:text-white' ?> transition-colors">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span>Dashboard</span>
                </a>
                <?php endif; ?>
                <div class="border-t border-brand-700/50 my-2 mx-4"></div>

                <!-- MODUL DOKUMEN -->
                <?php if($canViewMenu('dokumen') || $canViewMenu('dokumen_sop') || $canViewMenu('dokumen_ad_art') || $canViewMenu('dokumen_buku_besar')): ?>
                <div class="pt-1">
                    <button @click="activeMenu = activeMenu === 'dokumen' ? '' : 'dokumen'" class="w-full flex items-center justify-between px-4 py-2 text-xs font-bold text-brand-300 uppercase tracking-wider hover:bg-brand-800 rounded-lg transition-colors focus:outline-none text-left">
                        <span class="flex items-center gap-2">
                            <i data-lucide="folder-open" class="w-4 h-4 text-rose-400"></i> Dokumen
                        </span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" :class="{'rotate-180': activeMenu === 'dokumen'}"></i>
                    </button>
                    <div x-show="activeMenu === 'dokumen'" x-collapse.duration.200ms class="space-y-1 mt-1 pl-3 border-l-2 border-brand-800 ml-3">
                        <?php if($canViewMenu('dokumen') || $canViewMenu('dokumen_sop')): ?>
                        <a href="<?= BASE_URL ?>/dokumen_sop" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors text-left <?= strpos($currentPath, '/dokumen_sop') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="book-open" class="w-4 h-4"></i>
                            <span>Dokumen SOP & Legalitas</span>
                        </a>
                        <?php endif; ?>
                        <?php if($canViewMenu('dokumen') || $canViewMenu('dokumen_ad_art')): ?>
                        <a href="<?= BASE_URL ?>/dokumen_ad_art" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors text-left <?= strpos($currentPath, '/dokumen_ad_art') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="scroll-text" class="w-4 h-4"></i>
                            <span>AD/ART Yayasan</span>
                        </a>
                        <?php endif; ?>
                        <?php if($canViewMenu('dokumen') || $canViewMenu('dokumen_buku_besar')): ?>
                        <a href="<?= BASE_URL ?>/dokumen_buku_besar" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors text-left <?= strpos($currentPath, '/dokumen_buku_besar') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="book" class="w-4 h-4"></i>
                            <span>Buku Besar & Jurnal</span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- MODUL PENGURUS -->
                <?php if($canViewMenu('pembina_agenda') || $canViewMenu('pembina_rapat') || $canViewMenu('bph_rapat') || $canViewMenu('pengawas_konsultasi') || $canViewMenu('pengawas_catatan')): ?>
                <div class="pt-1">
                    <button @click="activeMenu = activeMenu === 'koordinasi' ? '' : 'koordinasi'" class="w-full flex items-center justify-between px-4 py-2 text-xs font-bold text-brand-300 uppercase tracking-wider hover:bg-brand-800 rounded-lg transition-colors focus:outline-none text-left">
                        <span class="flex items-center gap-2">
                            <i data-lucide="network" class="w-4 h-4 text-amber-400"></i> Pengurus
                        </span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" :class="{'rotate-180': activeMenu === 'koordinasi'}"></i>
                    </button>
                    <div x-show="activeMenu === 'koordinasi'" x-collapse.duration.200ms class="space-y-1 mt-1 pl-3 border-l-2 border-brand-800 ml-3">
                        <?php if($canViewMenu('pembina_agenda')): ?>
                        <a href="<?= BASE_URL ?>/pembina_agenda" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors text-left <?= strpos($currentPath, '/pembina_agenda') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="calendar" class="w-4 h-4 text-amber-400"></i>
                            <span>Agenda Pembina</span>
                        </a>
                        <?php endif; ?>
                        
                        <?php if($canViewMenu('pembina_rapat')): ?>
                        <a href="<?= BASE_URL ?>/pembina_rapat" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors text-left <?= strpos($currentPath, '/pembina_rapat') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="award" class="w-4 h-4 text-amber-400"></i>
                            <span>Rapat Dewan Pembina</span>
                        </a>
                        <?php endif; ?>

                        <?php if($canViewMenu('bph_rapat')): ?>
                        <a href="<?= BASE_URL ?>/bph_rapat" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors text-left <?= strpos($currentPath, '/bph_rapat') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="users" class="w-4 h-4 text-blue-400"></i>
                            <span>Rapat BPH</span>
                        </a>
                        <?php endif; ?>

                        <?php if($canViewMenu('pengawas_konsultasi')): ?>
                        <a href="<?= BASE_URL ?>/pengawas_konsultasi" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors text-left <?= strpos($currentPath, '/pengawas_konsultasi') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="message-square" class="w-4 h-4 text-emerald-400"></i>
                            <span>Konsultasi Pengawas</span>
                        </a>
                        <?php endif; ?>
                        
                        <?php if($canViewMenu('pengawas_catatan')): ?>
                        <a href="<?= BASE_URL ?>/pengawas_catatan" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors text-left <?= strpos($currentPath, '/pengawas_catatan') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="clipboard-check" class="w-4 h-4 text-emerald-400"></i>
                            <span>Catatan Pengawas</span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="border-t border-brand-700/50 my-2 mx-4"></div>

                <!-- MODUL KEUANGAN & ASET -->
                <?php if($canViewMenu('keuangan') || $canViewMenu('kategori_dana') || $canViewMenu('laporan') || $canViewMenu('aset') || $canViewMenu('bph_anggaran') || $canViewMenu('divisi_anggaran')): ?>
                <div class="pt-1">
                    <button @click="activeMenu = activeMenu === 'keuangan' ? '' : 'keuangan'" class="w-full flex items-center justify-between px-4 py-2 text-xs font-bold text-brand-300 uppercase tracking-wider hover:bg-brand-800 rounded-lg transition-colors focus:outline-none text-left">
                        <span class="flex items-center gap-2">
                            <i data-lucide="wallet" class="w-4 h-4 text-amber-400"></i> Keuangan & Aset
                        </span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" :class="{'rotate-180': activeMenu === 'keuangan'}"></i>
                    </button>
                    <div x-show="activeMenu === 'keuangan'" x-collapse.duration.200ms class="space-y-1 mt-1 pl-3 border-l-2 border-brand-800 ml-3">
                        <?php if($canViewMenu('keuangan')): ?>
                        <a href="<?= BASE_URL ?>/keuangan" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors <?= strpos($currentPath, '/keuangan') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="coins" class="w-4 h-4"></i>
                            <span>Kas & Utang Piutang</span>
                        </a>
                        <?php endif; ?>
                        <?php if($canViewMenu('bph_anggaran') || $canViewMenu('divisi_anggaran')): ?>
                        <a href="<?= BASE_URL ?>/bph_anggaran" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors <?= strpos($currentPath, '/bph_anggaran') !== false || strpos($currentPath, '/divisi_anggaran') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                            <span>Pengajuan Anggaran (RAB)</span>
                        </a>
                        <?php endif; ?>
                        <?php if($canViewMenu('laporan')): ?>
                        <a href="<?= BASE_URL ?>/laporan" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors <?= strpos($currentPath, '/laporan') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="pie-chart" class="w-4 h-4"></i>
                            <span>Laporan Keuangan</span>
                        </a>
                        <?php endif; ?>
                        <?php if($canViewMenu('aset')): ?>
                        <a href="<?= BASE_URL ?>/aset" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors <?= strpos($currentPath, '/aset') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="boxes" class="w-4 h-4"></i>
                            <span>Aset & Inventaris</span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- MODUL KESEKRETARIATAN -->
                <?php if($canViewMenu('persuratan') || $canViewMenu('surat_masuk') || $canViewMenu('surat_keluar') || $canViewMenu('pembuatan_surat')): ?>
                <div class="pt-1">
                    <button @click="activeMenu = activeMenu === 'kesekretariatan' ? '' : 'kesekretariatan'" class="w-full flex items-center justify-between px-4 py-2 text-xs font-bold text-brand-300 uppercase tracking-wider hover:bg-brand-800 rounded-lg transition-colors focus:outline-none text-left">
                        <span class="flex items-center gap-2">
                            <i data-lucide="mail-check" class="w-4 h-4 text-purple-400"></i> Kesekretariatan
                        </span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" :class="{'rotate-180': activeMenu === 'kesekretariatan'}"></i>
                    </button>
                    <div x-show="activeMenu === 'kesekretariatan'" x-collapse.duration.200ms class="space-y-1 mt-1 pl-3 border-l-2 border-brand-800 ml-3">
                        <?php if($canViewMenu('persuratan') || $canViewMenu('surat_masuk')): ?>
                        <a href="<?= BASE_URL ?>/surat_masuk" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors text-left <?= strpos($currentPath, '/surat_masuk') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="inbox" class="w-4 h-4"></i>
                            <span>Surat Masuk</span>
                        </a>
                        <?php endif; ?>
                        <?php if($canViewMenu('persuratan') || $canViewMenu('surat_keluar')): ?>
                        <a href="<?= BASE_URL ?>/surat_keluar" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors text-left <?= strpos($currentPath, '/surat_keluar') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>Surat Keluar</span>
                        </a>
                        <?php endif; ?>
                        <?php if($canViewMenu('persuratan') || $canViewMenu('pembuatan_surat')): ?>
                        <a href="<?= BASE_URL ?>/pembuatan_surat" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-emerald-300 hover:bg-brand-700/60 hover:text-white text-sm font-semibold transition-colors text-left <?= strpos($currentPath, '/pembuatan_surat') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="file-signature" class="w-4 h-4 text-emerald-400"></i>
                            <span>Generator Surat</span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- MODUL PROGRAM KERJA -->
                <?php if($canViewMenu('program') || $canViewMenu('kategori_program') || $canViewMenu('berita') || $canViewMenu('kategori_berita') || $canViewMenu('halaman')): ?>
                <div class="pt-1">
                    <button @click="activeMenu = activeMenu === 'program' ? '' : 'program'" class="w-full flex items-center justify-between px-4 py-2 text-xs font-bold text-brand-300 uppercase tracking-wider hover:bg-brand-800 rounded-lg transition-colors focus:outline-none text-left">
                        <span class="flex items-center gap-2">
                            <i data-lucide="calendar-range" class="w-4 h-4 text-sky-400"></i> Program Kerja
                        </span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" :class="{'rotate-180': activeMenu === 'program'}"></i>
                    </button>
                    <div x-show="activeMenu === 'program'" x-collapse.duration.200ms class="space-y-1 mt-1 pl-3 border-l-2 border-brand-800 ml-3">
                        <?php if($canViewMenu('program')): ?>
                        <a href="<?= BASE_URL ?>/program" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors <?= strpos($currentPath, '/program') !== false && strpos($currentPath, '/kategori_program') === false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="calendar-check" class="w-4 h-4"></i>
                            <span>Program Kerja Yayasan</span>
                        </a>
                        <?php endif; ?>
                        <?php if($canViewMenu('berita')): ?>
                        <a href="<?= BASE_URL ?>/berita" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors <?= strpos($currentPath, '/berita') !== false && strpos($currentPath, '/kategori_berita') === false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="newspaper" class="w-4 h-4"></i>
                            <span>Berita & Publikasi</span>
                        </a>
                        <?php endif; ?>
                        <?php if($canViewMenu('halaman')): ?>
                        <a href="<?= BASE_URL ?>/halaman" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors <?= strpos($currentPath, '/halaman') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="file-text" class="w-4 h-4"></i>
                            <span>Halaman Info Publik</span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="border-t border-brand-700/50 my-2 mx-4"></div>

                <!-- MODUL UNIT OPERASIONAL KHUSUS -->
                <?php if($canViewMenu('ketakmiran') || $canViewMenu('kepanitiaan') || $canViewMenu('tpq')): ?>
                <div class="pt-1">
                    <button @click="activeMenu = activeMenu === 'ketakmiran' || activeMenu === 'kepanitiaan' || activeMenu === 'tpq' ? '' : 'ketakmiran'" class="w-full flex items-center justify-between px-4 py-2 text-xs font-bold text-emerald-400 uppercase tracking-wider hover:bg-brand-800 rounded-lg transition-colors focus:outline-none text-left">
                        <span class="flex items-center gap-2">
                            <i data-lucide="landmark" class="w-4 h-4 text-emerald-400"></i> Unit Operasional
                        </span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" :class="{'rotate-180': activeMenu === 'ketakmiran' || activeMenu === 'kepanitiaan' || activeMenu === 'tpq'}"></i>
                    </button>
                    <div x-show="activeMenu === 'ketakmiran' || activeMenu === 'kepanitiaan' || activeMenu === 'tpq'" x-collapse.duration.200ms class="space-y-1 mt-1 pl-3 border-l-2 border-emerald-700/60 ml-3">
                        <?php if($canViewMenu('ketakmiran')): ?>
                        <a href="<?= BASE_URL ?>/ketakmiran" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-emerald-200 hover:bg-brand-700/60 hover:text-white text-sm font-semibold transition-colors <?= strpos($currentPath, '/ketakmiran') !== false ? 'bg-emerald-700 text-white' : '' ?>">
                            <i data-lucide="building-2" class="w-4 h-4 text-emerald-400"></i>
                            <span>Ketakmiran Masjid</span>
                        </a>
                        <?php endif; ?>
                        <?php if($canViewMenu('kepanitiaan')): ?>
                        <a href="<?= BASE_URL ?>/kepanitiaan" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-emerald-200 hover:bg-brand-700/60 hover:text-white text-sm font-semibold transition-colors <?= strpos($currentPath, '/kepanitiaan') !== false ? 'bg-emerald-700 text-white' : '' ?>">
                            <i data-lucide="users-2" class="w-4 h-4 text-emerald-400"></i>
                            <span>Kepanitiaan Event</span>
                        </a>
                        <?php endif; ?>
                        <?php if($canViewMenu('tpq')): ?>
                        <a href="<?= BASE_URL ?>/tpq" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-emerald-200 hover:bg-brand-700/60 hover:text-white text-sm font-semibold transition-colors <?= strpos($currentPath, '/tpq') !== false ? 'bg-emerald-700 text-white' : '' ?>">
                            <i data-lucide="book-open" class="w-4 h-4 text-emerald-400"></i>
                            <span>Taman Pendidikan Al-Qur'an</span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="border-t border-brand-700/50 my-2 mx-4"></div>

                <!-- MODUL PENGATURAN -->
                <?php if($canViewMenu('pengaturan') || $canViewMenu('users') || $canViewMenu('roles') || $canViewMenu('settings') || $canViewMenu('periode') || $canViewMenu('pengurus')): ?>
                <div class="pt-1">
                    <button @click="activeMenu = activeMenu === 'kelola' ? '' : 'kelola'" class="w-full flex items-center justify-between px-4 py-2 text-xs font-bold text-brand-300 uppercase tracking-wider hover:bg-brand-800 rounded-lg transition-colors focus:outline-none text-left">
                        <span class="flex items-center gap-2">
                            <i data-lucide="shield-check" class="w-4 h-4 text-brand-400"></i> Pengaturan
                        </span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" :class="{'rotate-180': activeMenu === 'kelola'}"></i>
                    </button>
                    <div x-show="activeMenu === 'kelola'" x-collapse.duration.200ms class="space-y-1 mt-1 pl-3 border-l-2 border-brand-800 ml-3">
                        <?php if($canViewMenu('periode')): ?>
                        <a href="<?= BASE_URL ?>/periode" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors text-left <?= strpos($currentPath, '/periode') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="calendar" class="w-4 h-4"></i>
                            <span>Periode Kepengurusan</span>
                        </a>
                        <?php endif; ?>
                        <?php if($canViewMenu('settings')): ?>
                        <a href="<?= BASE_URL ?>/settings" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors text-left <?= strpos($currentPath, '/settings') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="sliders" class="w-4 h-4"></i>
                            <span>Pengaturan Umum</span>
                        </a>
                        <?php endif; ?>
                        <?php if($canViewMenu('users')): ?>
                        <a href="<?= BASE_URL ?>/users" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors text-left <?= strpos($currentPath, '/users') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="users" class="w-4 h-4"></i>
                            <span>Manajemen Pengguna</span>
                        </a>
                        <?php endif; ?>
                        <?php if($canViewMenu('roles')): ?>
                        <a href="<?= BASE_URL ?>/roles" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors text-left <?= strpos($currentPath, '/roles') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="key-round" class="w-4 h-4"></i>
                            <span>Hak Akses</span>
                        </a>
                        <?php endif; ?>
                        <?php if($canViewMenu('statistik_akses')): ?>
                        <a href="<?= BASE_URL ?>/statistik_akses" class="flex items-center gap-2.5 px-3 py-1.5 rounded-md text-gray-300 hover:bg-brand-700/60 hover:text-white text-sm transition-colors text-left <?= strpos($currentPath, '/statistik_akses') !== false ? 'bg-brand-700 text-white font-medium' : '' ?>">
                            <i data-lucide="activity" class="w-4 h-4 text-emerald-400"></i>
                            <span>Log Sistem</span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

            </nav>
            
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col h-screen overflow-hidden">
            <!-- Top Navbar -->
            <header class="bg-white shadow-sm z-10 flex items-center justify-between px-6 py-4">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-brand-600 focus:outline-none text-left">
                        <i data-lucide="menu"></i>
                    </button>
                    <h2 class="text-xl font-semibold text-gray-800" id="pageTitle">Dashboard</h2>
                    <a href="/attaqwa/home" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-brand-600 hover:text-brand-800 bg-brand-50 hover:bg-brand-100 border border-brand-200 px-2.5 py-1 rounded-full transition-colors text-left">
                        <i data-lucide="external-link" class="w-3 h-3"></i>
                        <span>Tampilan Home</span>
                    </a>
                </div>
                
                <div class="flex items-center gap-4">
                    <!-- Global Period Filter -->
                    <div class="hidden md:flex items-center gap-2" x-data="{
                        selectedPeriod: '<?= $_SESSION['filter_periode_id'] ?? '' ?>',
                        updateFilter() {
                            api.post('set_filter', {
                                periode_id: this.selectedPeriod
                            }).then(res => {
                                if(res.status === 'success') window.location.reload();
                            });
                        }
                    }">
                        <select x-model="selectedPeriod" @change="updateFilter()" class="text-sm border border-gray-200 rounded-lg py-1.5 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 bg-white shadow-sm font-medium text-gray-700">
                            <optgroup label="Tahun Berjalan">
                                <?php foreach($GLOBALS['all_periods'] ?? [] as $p): if($p['status'] === 'berjalan'): ?>
                                    <option value="<?= $p['id'] ?>">
                                        <?= htmlspecialchars($p['nama_periode']) ?>
                                    </option>
                                <?php endif; endforeach; ?>
                            </optgroup>
                            <optgroup label="Tahun Sebelumnya (Arsip)">
                                <?php foreach($GLOBALS['all_periods'] ?? [] as $p): if($p['status'] === 'arsip'): ?>
                                    <option value="<?= $p['id'] ?>">
                                        <?= htmlspecialchars($p['nama_periode']) ?>
                                    </option>
                                <?php endif; endforeach; ?>
                            </optgroup>
                            <optgroup label="Tahun Berikutnya (Rencana)">
                                <?php foreach($GLOBALS['all_periods'] ?? [] as $p): if($p['status'] === 'rencana'): ?>
                                    <option value="<?= $p['id'] ?>">
                                        <?= htmlspecialchars($p['nama_periode']) ?>
                                    </option>
                                <?php endif; endforeach; ?>
                            </optgroup>
                        </select>
                    </div>

                    <div class="hidden md:flex items-center gap-2 text-sm text-brand-700 bg-brand-50 font-medium px-4 py-1.5 rounded-full border border-brand-100">
                        <i data-lucide="calendar" class="w-4 h-4"></i>
                        <span id="headerTodayDate"><?= function_exists('getKemenagDateString') ? getKemenagDateString() : '29 Muharram 1448 H / ' . date('j F Y') ?></span>
                    </div>
                    
                    <!-- Notifications -->
                    <div class="relative" x-data="notifData()" @click.away="notifOpen = false">
                        <button @click="toggleNotif()" class="relative text-gray-500 hover:text-brand-600 focus:outline-none transition-colors text-left">
                            <i data-lucide="bell"></i>
                            <span x-show="unreadCount > 0" x-text="unreadCount" class="absolute -top-1.5 -right-1.5 w-4 h-4 bg-red-500 text-white text-[9px] font-bold flex items-center justify-center rounded-full border border-white shadow-sm" style="display: none;"></span>
                        </button>
                        
                        <div x-show="notifOpen" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden z-50">
                            <div class="px-4 py-3 border-b border-gray-50 bg-gray-50 flex justify-between items-center">
                                <h3 class="font-semibold text-gray-800 text-sm">Notifikasi</h3>
                                <button x-show="unreadCount > 0" @click.stop="markAllRead()" class="text-xs text-brand-600 hover:text-brand-700 font-medium">Tandai dibaca</button>
                            </div>
                            <div class="max-h-80 overflow-y-auto">
                                <template x-if="notifications.length === 0">
                                    <div class="p-6 text-center text-sm text-gray-500 flex flex-col items-center">
                                        <i data-lucide="bell-off" class="w-8 h-8 text-gray-300 mb-2"></i>
                                        Belum ada notifikasi
                                    </div>
                                </template>
                                <template x-for="notif in notifications" :key="notif.id">
                                    <a :href="notif.link" @click="markRead(notif.id)" class="block px-4 py-3 border-b border-gray-50 hover:bg-gray-50 transition-colors" :class="notif.is_read == 1 ? 'opacity-70' : 'bg-brand-50/30' text-left">
                                        <div class="flex justify-between items-start mb-1">
                                            <p class="text-sm font-semibold text-gray-800" :class="notif.is_read == 0 ? 'text-brand-900' : ''" x-text="notif.title"></p>
                                            <span x-show="notif.is_read == 0" class="w-2 h-2 bg-brand-500 rounded-full mt-1.5 flex-shrink-0"></span>
                                        </div>
                                        <p class="text-xs text-gray-600 line-clamp-2 leading-relaxed" x-text="notif.message"></p>
                                        <p class="text-[10px] text-gray-400 mt-2 flex items-center gap-1">
                                            <i data-lucide="clock" class="w-3 h-3"></i>
                                            <span x-text="notif.time_ago"></span>
                                        </p>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </div>
                    <div class="relative" x-data="{ profileOpen: false }">
                        <button @click="profileOpen = !profileOpen" @click.away="profileOpen = false" class="focus:outline-none flex items-center gap-2 text-left">
                            <div class="w-10 h-10 rounded-full bg-brand-100 border-2 border-brand-500 flex items-center justify-center text-brand-600 font-bold uppercase transition-transform hover:scale-105" title="Profil Pengguna">
                                <?= substr($_SESSION['username'] ?? 'A', 0, 1) ?>
                            </div>
                        </button>
                        <div x-show="profileOpen" style="display: none;" x-transition class="absolute right-0 mt-2 w-52 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50">
                            <div class="px-4 py-2 border-b border-gray-100 mb-1">
                                <p class="text-sm font-bold text-gray-800 truncate"><?= htmlspecialchars($_SESSION['username'] ?? 'User') ?></p>
                                <p class="text-xs text-brand-700 font-semibold capitalize"><?= htmlspecialchars($_SESSION['role'] ?? 'Role') ?></p>
                            </div>
                            <a href="/attaqwa/users?edit_self=1" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-700 flex items-center gap-2 transition-colors border-b border-gray-50">
                                <i data-lucide="user-cog" class="w-4 h-4 text-brand-600"></i>
                                <span class="font-medium">Edit Profil Pengguna</span>
                            </a>
                            <button onclick="logoutApp()" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2 transition-colors">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                                <span>Keluar (Logout)</span>
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <script>
            function notifData() {
                return {
                    notifOpen: false,
                    unreadCount: 0,
                    notifications: [],
                    
                    init() {
                        this.fetchNotifs();
                        setInterval(() => this.fetchNotifs(), 30000);
                    },
                    
                    async fetchNotifs() {
                        try {
                            const res = await api.get('notifications/list');
                            if (res && res.status === 'success') {
                                this.notifications = res.data;
                                this.unreadCount = this.notifications.filter(n => n.is_read == 0).length;
                                setTimeout(() => lucide.createIcons(), 10);
                            }
                        } catch (e) {}
                    },
                    
                    toggleNotif() {
                        this.notifOpen = !this.notifOpen;
                    },
                    
                    async markRead(id) {
                        try {
                            await api.post('notifications/mark_read', { id: id });
                        } catch (e) {}
                    },
                    
                    async markAllRead() {
                        try {
                            await api.post('notifications/mark_read_all', {});
                            this.unreadCount = 0;
                            this.notifications.forEach(n => n.is_read = 1);
                        } catch (e) {}
                    }
                }
            }

            function logoutApp() {
                Swal.fire({
                    title: 'Yakin ingin keluar?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Keluar!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        api.post('auth/logout', {}).then(() => {
                            window.location.href = '/attaqwa/login';
                        });
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', () => {
                // Scroll sidebar so the active menu item is visible
                setTimeout(() => {
                    const activeItem = document.querySelector('nav a.bg-brand-700\\/50, nav a.bg-brand-600');
                    if (activeItem) {
                        activeItem.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }, 150); // slight delay to allow AlpineJS x-collapse to finish expanding
            });

            // Client-side Session Inactivity Monitoring (2 Minutes / 120s for Non-Superadmin)
            <?php if (isset($_SESSION['user_id']) && strtolower($_SESSION['role'] ?? '') !== 'superadmin'): ?>
            (function() {
                const INACTIVITY_TIME = 120 * 1000; // 2 menit (120.000 ms)
                let inactivityTimer = null;
                let isLoggedOut = false;

                function resetInactivityTimer() {
                    if (isLoggedOut) return;
                    clearTimeout(inactivityTimer);
                    inactivityTimer = setTimeout(() => {
                        isLoggedOut = true;
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Sesi Login Berakhir',
                                text: 'Sesi Anda telah berakhir secara otomatis karena 2 menit tanpa aktivitas.',
                                confirmButtonText: 'OK, Login Kembali',
                                allowOutsideClick: false,
                                confirmButtonColor: '#059669'
                            }).then(() => {
                                window.location.href = '/attaqwa/login?expired=1';
                            });
                        } else {
                            alert('Sesi Anda telah berakhir secara otomatis karena 2 menit tanpa aktivitas.');
                            window.location.href = '/attaqwa/login?expired=1';
                        }
                    }, INACTIVITY_TIME);
                }

                const activityEvents = ['mousemove', 'mousedown', 'keydown', 'touchstart', 'scroll', 'click'];
                activityEvents.forEach(evt => window.addEventListener(evt, resetInactivityTimer, { passive: true }));
                
                resetInactivityTimer();
            })();
            <?php endif; ?>
            </script>

            <!-- Main Content Area (Scrollable) -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                <!-- Page content will be injected here -->
