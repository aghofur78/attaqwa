<?php
class Router {
    public function dispatch($url) {
        $url = rtrim($url, '/');
        $url = filter_var($url, FILTER_SANITIZE_URL);
        $urlWithoutQuery = explode('?', $url)[0];
        $urlParts = explode('/', $urlWithoutQuery);
        $moduleList = ['kelola', 'keuangan', 'aset', 'program', 'persuratan', 'ketakmiran', 'kepanitiaan', 'tpq'];
        if (!empty($urlParts[0]) && in_array($urlParts[0], $moduleList) && !empty($urlParts[1])) {
            $controller = $urlParts[1];
            $currentModuleDir = $urlParts[0];
        } else {
            $controller = (!empty($urlParts[0]) && $urlParts[0] !== 'index.php' && $urlParts[0] !== 'index') ? $urlParts[0] : 'home';
            $currentModuleDir = '';
        }
        
        // Load Global Settings and Period Filters
        try {
            $db = Database::getInstance();
            $stmt = $db->query("SELECT setting_key, setting_value FROM kelola__settings");
            $GLOBALS['app_settings'] = [];
            while ($row = $stmt->fetch()) {
                $GLOBALS['app_settings'][$row['setting_key']] = $row['setting_value'];
            }
            
            // Load global periods for the filter
            $db = Database::getInstance();
            $stmt = $db->query("SELECT * FROM kelola__periode ORDER BY tanggal_mulai DESC");
            $all_periods = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($all_periods)) {
                // Insert a default period if empty so UI doesn't break
                $stmt = $db->prepare("INSERT INTO kelola__periode (nama_periode, tanggal_mulai, tanggal_selesai, status) VALUES (?, ?, ?, ?)");
                $stmt->execute(['Periode Default ' . date('Y'), date('Y').'-01-01', (date('Y')+4).'-12-31', 'berjalan']);
                
                $stmt = $db->query("SELECT * FROM kelola__periode ORDER BY tanggal_mulai DESC");
                $all_periods = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            
            $GLOBALS['all_periods'] = $all_periods;
            
            // Set default active period to 'berjalan' if not set
            if (empty($_SESSION['filter_periode_id']) && !empty($GLOBALS['all_periods'])) {
                foreach ($GLOBALS['all_periods'] as $p) {
                    if ($p['status'] === 'berjalan') {
                        $_SESSION['filter_periode_id'] = $p['id'];
                        $_SESSION['filter_periode_status'] = $p['status'];
                        $_SESSION['filter_periode_mulai'] = $p['tanggal_mulai'];
                        $_SESSION['filter_periode_selesai'] = $p['tanggal_selesai'];
                        break;
                    }
                }
            }


        } catch (Exception $e) {
            $GLOBALS['app_settings'] = [];
            $GLOBALS['all_periods'] = [];
        }

        // Handle API routes separately
        if ($controller === 'api') {
            if (!headers_sent()) {
                header('Content-Type: application/json; charset=utf-8');
            }
            ini_set('display_errors', '0');
            error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);

            $apiModule = $urlParts[1] ?? '';
            
            $validApis = ['auth', 'program', 'berita', 'kategori_berita', 'periode', 'settings', 'persuratan', 'set_filter', 'dashboard', 'organ', 'notifications', 'kategori_aset', 'aset', 'kategori_program', 'dokumen', 'users', 'roles', 'keuangan', 'laporan', 'kategori_dana', 'pengurus', 'media', 'kepanitiaan', 'ketakmiran', 'user_sessions', 'tpq'];
            
            if (in_array($apiModule, $validApis)) {
                require_once "api/{$apiModule}.php";
                return;
            }
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'API Endpoint Not Found']);
            return;
        }

        $validRoutes = [
            'dashboard' => 'dashboard.php',
            'login' => 'login.php',
            'register' => 'register.php',
            'page' => 'page.php',
            'halaman' => 'halaman.php',
            'jamaah' => 'jamaah.php',
            'berita' => 'berita.php',
            'kategori_berita' => 'kategori_berita.php',
            'program' => 'program.php',
            'program_kerja' => 'program_kerja.php',
            'periode' => 'periode.php',
            'surat_masuk' => 'surat_masuk.php',
            'surat_keluar' => 'surat_keluar.php',
            'pembuatan_surat' => 'pembuatan_surat.php',
            'settings' => 'settings.php',
            'kategori_aset' => 'kategori_aset.php',
            'aset' => 'aset.php',
            'kategori_program' => 'kategori_program.php',
            'dokumen_ad_art' => 'dokumen_ad_art.php',
            'dokumen_buku_besar' => 'dokumen_buku_besar.php',
            'dokumen_sop' => 'dokumen_sop.php',
            'users' => 'users.php',
            'roles' => 'roles.php',
            'keuangan' => 'keuangan.php',
            'pembina_agenda' => 'pembina_agenda.php',
            'pembina_rapat' => 'pembina_rapat.php',
            'pengawas_konsultasi' => 'pengawas_konsultasi.php',
            'pengawas_catatan' => 'pengawas_catatan.php',
            'bph_rapat' => 'bph_rapat.php',
            'bph_anggaran' => 'bph_anggaran.php',
            'divisi_anggaran' => 'divisi_anggaran.php',
            'divisi_laporan' => 'divisi_laporan.php',
            'kepanitiaan' => 'kepanitiaan.php',
            'kepanitiaan_publik' => 'kepanitiaan_publik.php',
            'ketakmiran' => 'ketakmiran.php',
            'ketakmiran_publik' => 'ketakmiran_publik.php',
            'tpq' => 'tpq.php',
            'tpq_publik' => 'tpq_publik.php',
            'statistik_akses' => 'statistik_akses.php'
        ];

        // Public Routes
        $public_routes = ['home', 'login', 'register', 'page', 'jamaah', 'program_kerja', 'kepanitiaan_publik', 'ketakmiran_publik', 'tpq_publik'];
        
        // Private Routes
        $private_routes = ['dashboard', 'halaman', 'berita', 'kategori_berita', 'pembina', 'pengurus', 'pengawas', 'settings', 'periode', 'surat_masuk', 'surat_keluar', 'pembuatan_surat', 'aset', 'kategori_aset', 'program', 'kategori_program', 'dokumen_ad_art', 'dokumen_buku_besar', 'dokumen_sop', 'users', 'roles', 'keuangan', 'laporan', 'kategori_dana', 'pembina_agenda', 'pembina_rapat', 'pengawas_konsultasi', 'pengawas_catatan', 'bph_rapat', 'bph_anggaran', 'divisi_anggaran', 'divisi_laporan', 'statistik_akses', 'kepanitiaan', 'ketakmiran', 'tpq'];
        
        // Check Authentication & Session Inactivity Timeout
        $isLoggedIn = isset($_SESSION['user_id']);
        $userRole = strtolower($_SESSION['role'] ?? '');

        // 2-minute (120 seconds) inactivity limit for everyone EXCEPT superadmin
        if ($isLoggedIn) {
            $inactivityTimeout = 120; // 2 menit dalam detik
            $currentTime = time();

            if ($userRole !== 'superadmin') {
                if (isset($_SESSION['last_activity']) && ($currentTime - $_SESSION['last_activity']) > $inactivityTimeout) {
                    // Sesi telah berakhir karena 2 menit tanpa aktivitas
                    session_unset();
                    session_destroy();
                    session_start();

                    if ($controller === 'api') {
                        http_response_code(401);
                        echo json_encode([
                            'status' => 'error',
                            'message' => 'Sesi login Anda telah berakhir (2 menit tanpa aktivitas)',
                            'session_expired' => true
                        ]);
                        exit;
                    }

                    header("Location: " . BASE_URL . "/login?expired=1");
                    exit;
                }
            }
            // Perbarui timestamp aktivitas terakhir
            $_SESSION['last_activity'] = time();
        }

        if (in_array($controller, $private_routes) && !$isLoggedIn) {
            header("Location: " . BASE_URL . "/login");
            exit;
        }

        if ($isLoggedIn) {
            if ($userRole === 'superadmin') {
                $allKeys = [
                    'dashboard', 'pengurus', 'pembina', 'pengawas', 'pembina_agenda', 'pembina_rapat', 
                    'pengawas_konsultasi', 'pengawas_catatan', 'bph_rapat', 'bph_anggaran', 'divisi_anggaran', 'divisi_laporan',
                    'dokumen', 'dokumen_ad_art', 'dokumen_buku_besar', 'dokumen_sop',
                    'berita', 'halaman', 'kategori_berita', 'program', 'kategori_program',
                    'aset', 'kategori_aset', 'keuangan', 'kategori_dana', 'laporan',
                    'persuratan', 'surat_masuk', 'surat_keluar', 'pembuatan_surat',
                    'pengaturan', 'users', 'roles', 'periode', 'settings', 'kepanitiaan', 'ketakmiran', 'tpq'
                ];
                foreach ($allKeys as $k) {
                    $_SESSION['permissions'][$k . '_view'] = true;
                    $_SESSION['permissions'][$k . '_manage'] = true;
                }
            } else {
                $db = Database::getInstance();
                $stmtRole = $db->prepare("SELECT permissions FROM kelola__roles WHERE LOWER(role_name) = LOWER(?)");
                $stmtRole->execute([$userRole]);
                $roleData = $stmtRole->fetch();
                if ($roleData && !empty($roleData['permissions'])) {
                    $_SESSION['permissions'] = json_decode($roleData['permissions'], true);
                } else {
                    $_SESSION['permissions'] = [];
                }
            }
        }

        // Allow all logged-in users (including Jamaah & Anggota) to access users controller to edit their own profile
        if (in_array($controller, $private_routes) && $controller !== 'dashboard' && $controller !== 'users') {
            if (!Security::hasPermission($controller, 'view')) {
                header("Location: " . BASE_URL . "/users?edit_self=1");
                exit;
            }
        }

        if (($controller === 'login' || $controller === 'register') && $isLoggedIn) {
            header("Location: " . BASE_URL . "/dashboard");
            exit;
        }

        // Generate Captcha for Login & Registration
        if (($controller === 'login' || $controller === 'register') && empty($_SESSION['captcha_answer'])) {
            $num1 = rand(1, 9);
            $num2 = rand(1, 9);
            $_SESSION['captcha_question'] = "Berapa $num1 + $num2 ?";
            $_SESSION['captcha_answer'] = $num1 + $num2;
        }

        $viewFile = "views/pages/{$controller}.php";
        if (!empty($currentModuleDir) && file_exists("views/pages/{$currentModuleDir}/{$controller}.php")) {
            $viewFile = "views/pages/{$currentModuleDir}/{$controller}.php";
        } elseif (!file_exists($viewFile)) {
            foreach ($moduleList as $mod) {
                if (file_exists("views/pages/{$mod}/{$controller}.php")) {
                    $viewFile = "views/pages/{$mod}/{$controller}.php";
                    break;
                }
            }
        }
        
        if (file_exists($viewFile)) {
            if (in_array($controller, $public_routes)) {
                // Public Layout
                require_once "views/layout/public_header.php";
                require_once $viewFile;
                require_once "views/layout/public_footer.php";
            } else {
                // Private Layout (Admin Dashboard)
                require_once "views/layout/header.php";
                require_once $viewFile;
                require_once "views/layout/footer.php";
            }
        } else {
            http_response_code(404);
            echo "<h1 style='text-align:center; margin-top:50px;'>404 Not Found</h1>";
        }
    }

    private function handleApi($urlParts) {
        header('Content-Type: application/json');
        
        $apiFile = !empty($urlParts[1]) ? $urlParts[1] : '';
        $action = !empty($urlParts[2]) ? $urlParts[2] : '';

        // Authentication for API (except auth endpoints & public endpoints)
        $isPublicGet = (($apiFile === 'kepanitiaan' || $apiFile === 'ketakmiran' || $apiFile === 'tpq') && $_SERVER['REQUEST_METHOD'] === 'GET');
        if ($apiFile !== 'auth' && empty($_SESSION['user_id']) && $action !== 'public_stats' && $action !== 'public_news' && !$isPublicGet) {
            http_response_code(401);
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $apiPath = "api/{$apiFile}.php";
        if (file_exists($apiPath)) {
            require_once $apiPath;
        } else {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'API endpoint not found.']);
        }
    }
}
