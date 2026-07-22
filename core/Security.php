<?php
class Security {
    public static function generateCSRFToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCSRFToken($token) {
        if (isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
            return true;
        }
        return false;
    }

    public static function escape($string) {
        if ($string === null) return '';
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }

    public static function hasPermission($key, $type = 'view') {
        $role = strtolower($_SESSION['role'] ?? '');
        if ($role === 'superadmin') return true;
        
        $perms = $_SESSION['permissions'] ?? [];
        if (!empty($perms[$key . '_' . $type])) return true;

        $menuMap = [
            'dokumen_ad_art' => 'dokumen', 'dokumen_buku_besar' => 'dokumen', 'dokumen_sop' => 'dokumen',
            'berita' => 'berita', 'kategori_berita' => 'berita', 'halaman' => 'berita',
            'program' => 'program', 'kategori_program' => 'program',
            'aset' => 'aset', 'kategori_aset' => 'aset',
            'keuangan' => 'keuangan', 'laporan' => 'keuangan', 'kategori_dana' => 'keuangan',
            'surat_masuk' => 'persuratan', 'surat_keluar' => 'persuratan', 'pembuatan_surat' => 'persuratan',
            'pembina' => 'pengurus', 'pengurus' => 'pengurus', 'pengawas' => 'pengurus',
            'pembina_agenda' => 'pengurus', 'pembina_rapat' => 'pengurus',
            'pengawas_konsultasi' => 'pengurus', 'pengawas_catatan' => 'pengurus',
            'bph_rapat' => 'pengurus', 'bph_anggaran' => 'pengurus',
            'divisi_anggaran' => 'pengurus', 'divisi_laporan' => 'pengurus',
            'settings' => 'pengaturan', 'periode' => 'pengaturan', 'users' => 'pengaturan', 'roles' => 'pengaturan',
            'kepanitiaan' => 'kepanitiaan',
            'statistik_akses' => 'pengaturan'
        ];

        $parentKey = $menuMap[$key] ?? null;
        if ($parentKey && !empty($perms[$parentKey . '_' . $type])) return true;

        return false;
    }
}
