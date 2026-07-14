<?php
class Router {
    public function dispatch($url) {
        $url = rtrim($url, '/');
        $url = filter_var($url, FILTER_SANITIZE_URL);
        $urlWithoutQuery = explode('?', $url)[0];
        $urlParts = explode('/', $urlWithoutQuery);

        $controller = !empty($urlParts[0]) ? $urlParts[0] : 'home';
        
        // Load Global Settings and Period Filters
        try {
            $db = Database::getInstance();
            $stmt = $db->query("SELECT setting_key, setting_value FROM settings");
            $GLOBALS['app_settings'] = [];
            while ($row = $stmt->fetch()) {
                $GLOBALS['app_settings'][$row['setting_key']] = $row['setting_value'];
            }
            
            // Load global periods for the filter
            $db = Database::getInstance();
            $stmt = $db->query("SELECT * FROM periode_kepengurusan ORDER BY tanggal_mulai DESC");
            $all_periods = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($all_periods)) {
                // Insert a default period if empty so UI doesn't break
                $stmt = $db->prepare("INSERT INTO periode_kepengurusan (nama_periode, tanggal_mulai, tanggal_selesai, status) VALUES (?, ?, ?, ?)");
                $stmt->execute(['Periode Default ' . date('Y'), date('Y').'-01-01', (date('Y')+4).'-12-31', 'berjalan']);
                
                $stmt = $db->query("SELECT * FROM periode_kepengurusan ORDER BY tanggal_mulai DESC");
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
            $apiModule = $urlParts[1] ?? '';
            
            $validApis = ['auth', 'program', 'berita', 'kategori_berita', 'periode', 'settings', 'persuratan', 'set_filter', 'dashboard', 'organ', 'notifications', 'kategori_aset', 'aset', 'kategori_program', 'dokumen', 'users', 'roles', 'keuangan', 'laporan', 'kategori_dana', 'pengurus'];
            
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
            'page' => 'page.php',
            'berita' => 'berita.php',
            'kategori_berita' => 'kategori_berita.php',
            'program' => 'program.php',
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
            'divisi_laporan' => 'divisi_laporan.php'
        ];

        // Public Routes
        $public_routes = ['home', 'login', 'page'];
        
        // Private Routes
        $private_routes = ['dashboard', 'program', 'berita', 'kategori_berita', 'pembina', 'pengurus', 'pengawas', 'settings', 'periode', 'surat_masuk', 'surat_keluar', 'pembuatan_surat', 'aset', 'kategori_aset', 'kategori_program', 'dokumen_ad_art', 'dokumen_buku_besar', 'dokumen_sop', 'users', 'roles', 'keuangan', 'laporan', 'kategori_dana', 'pembina_agenda', 'pembina_rapat', 'pengawas_konsultasi', 'pengawas_catatan', 'bph_rapat', 'bph_anggaran', 'divisi_anggaran', 'divisi_laporan'];
        
        // Check Authentication
        $isLoggedIn = isset($_SESSION['user_id']);
        $userRole = $_SESSION['role'] ?? '';

        if (in_array($controller, $private_routes) && !$isLoggedIn) {
            header("Location: /attaqwa/login");
            exit;
        }

        if ($isLoggedIn && empty($_SESSION['permissions'])) {
            $db = Database::getInstance();
            if ($userRole === 'superadmin') {
                $keys = ['dokumen', 'berita', 'program', 'aset', 'keuangan', 'persuratan', 'pengurus', 'pengaturan'];
                foreach ($keys as $k) {
                    $_SESSION['permissions'][$k . '_view'] = true;
                    $_SESSION['permissions'][$k . '_manage'] = true;
                }
            } else {
                $stmtRole = $db->prepare("SELECT permissions FROM roles WHERE role_name = ?");
                $stmtRole->execute([$userRole]);
                $roleData = $stmtRole->fetch();
                if ($roleData && !empty($roleData['permissions'])) {
                    $_SESSION['permissions'] = json_decode($roleData['permissions'], true);
                }
            }
        }

        $perms = $_SESSION['permissions'] ?? [];
        $hasView = function($menuKey) use ($perms) {
            return !empty($perms[$menuKey . '_view']);
        };
        
        $menuMap = [
            'dokumen_ad_art' => 'dokumen',
            'dokumen_buku_besar' => 'dokumen',
            'dokumen_sop' => 'dokumen',
            'berita' => 'berita',
            'kategori_berita' => 'berita',
            'program' => 'program',
            'kategori_program' => 'program',
            'aset' => 'aset',
            'kategori_aset' => 'aset',
            'keuangan' => 'keuangan',
            'laporan' => 'keuangan',
            'kategori_dana' => 'keuangan',
            'surat_masuk' => 'persuratan',
            'surat_keluar' => 'persuratan',
            'pembuatan_surat' => 'persuratan',
            'pembina' => 'pengurus',
            'pengurus' => 'pengurus',
            'pengawas' => 'pengurus',
            'settings' => 'pengaturan',
            'periode' => 'pengaturan',
            'users' => 'pengaturan',
            'roles' => 'pengaturan',
            'pembina_agenda' => 'pengurus',
            'pembina_rapat' => 'pengurus',
            'pengawas_konsultasi' => 'pengurus',
            'pengawas_catatan' => 'pengurus',
            'bph_rapat' => 'pengurus',
            'bph_anggaran' => 'pengurus',
            'divisi_anggaran' => 'pengurus',
            'divisi_laporan' => 'pengurus'
        ];

        if (in_array($controller, $private_routes) && $controller !== 'dashboard') {
            $menuKey = $menuMap[$controller] ?? null;
            if ($menuKey && !$hasView($menuKey)) {
                http_response_code(403);
                echo "<h1 style='text-align:center; margin-top:50px;'>403 Forbidden</h1><p style='text-align:center;'>Anda tidak memiliki akses ke halaman ini.</p>";
                exit;
            }
        }

        if ($controller === 'login' && $isLoggedIn) {
            header("Location: /attaqwa/dashboard");
            exit;
        }

        // Generate Captcha for Login
        if ($controller === 'login' && empty($_SESSION['captcha_answer'])) {
            $num1 = rand(1, 9);
            $num2 = rand(1, 9);
            $_SESSION['captcha_question'] = "Berapa $num1 + $num2 ?";
            $_SESSION['captcha_answer'] = $num1 + $num2;
        }

        $validPages = ['dashboard', 'program', 'keuangan', 'berita', 'kategori_berita', 'users', 'roles', 'settings', 'periode', 'pembina', 'pengurus', 'pengawas', 'aset', 'kategori_aset', 'laporan', 'kategori_dana'];
        
        if (in_array($controller, $validPages)) {
            $viewFile = "views/pages/{$controller}.php";
            $activeOrgan = $controller; 
        } else {
            $viewFile = "views/pages/{$controller}.php";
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

        // Authentication for API (except auth endpoints)
        if ($apiFile !== 'auth' && empty($_SESSION['user_id']) && $action !== 'public_stats' && $action !== 'public_news') {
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
