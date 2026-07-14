<?php
require_once 'core/Database.php';

try {
    $db = Database::getInstance();
    
    // 1. Tambah kolom permissions di tabel roles
    echo "Adding permissions column to roles table...\n";
    $check_column = $db->query("SHOW COLUMNS FROM `roles` LIKE 'permissions'");
    if (!$check_column->fetch()) {
        $db->exec("ALTER TABLE `roles` ADD COLUMN `permissions` TEXT NULL AFTER `description`");
        echo "Column permissions added.\n";
    } else {
        echo "Column permissions already exists.\n";
    }

    // 2. Tambah kolom status di tabel berita
    echo "Adding status column to berita table...\n";
    $check_column_berita = $db->query("SHOW COLUMNS FROM `berita` LIKE 'status'");
    if (!$check_column_berita->fetch()) {
        $db->exec("ALTER TABLE `berita` ADD COLUMN `status` ENUM('draft', 'published', 'rejected') DEFAULT 'published' AFTER `penulis_id`");
        echo "Column status added to berita.\n";
    } else {
        echo "Column status already exists in berita.\n";
    }

    // Default permissions logic
    function makePerms($v_dok=0,$m_dok=0, $v_ber=0,$m_ber=0, $v_prog=0,$m_prog=0, $v_ast=0,$m_ast=0, $v_keu=0,$m_keu=0, $v_sur=0,$m_sur=0, $v_peng=0,$m_peng=0, $v_set=0,$m_set=0) {
        return json_encode([
            'dokumen_view' => (bool)$v_dok, 'dokumen_manage' => (bool)$m_dok,
            'berita_view' => (bool)$v_ber, 'berita_manage' => (bool)$m_ber,
            'program_view' => (bool)$v_prog, 'program_manage' => (bool)$m_prog,
            'aset_view' => (bool)$v_ast, 'aset_manage' => (bool)$m_ast,
            'keuangan_view' => (bool)$v_keu, 'keuangan_manage' => (bool)$m_keu,
            'persuratan_view' => (bool)$v_sur, 'persuratan_manage' => (bool)$m_sur,
            'pengurus_view' => (bool)$v_peng, 'pengurus_manage' => (bool)$m_peng,
            'pengaturan_view' => (bool)$v_set, 'pengaturan_manage' => (bool)$m_set,
        ]);
    }

    $perms = [
        'superadmin' => makePerms(1,1, 1,1, 1,1, 1,1, 1,1, 1,1, 1,1, 1,1),
        'admin'      => makePerms(1,1, 1,1, 1,1, 1,1, 1,1, 1,1, 1,1, 0,0), // Admin no settings access
        'pembina'    => makePerms(1,1, 1,0, 1,0, 1,0, 1,0, 1,0, 1,1, 0,0), // Read 6, Full Dokumen & Pengurus
        'pengawas'   => makePerms(1,1, 1,0, 1,0, 1,0, 1,0, 1,0, 1,1, 0,0), // Read 6, Full Dokumen & Pengurus
        'anggota'    => makePerms(0,0, 1,1, 0,0, 0,0, 0,0, 0,0, 0,0, 0,0), // Can manage berita (as draft)
        'divisi'     => makePerms(0,0, 1,1, 1,1, 0,0, 1,1, 0,0, 0,0, 0,0), // Berita, Program, Keuangan
        'bendahara'  => makePerms(0,0, 0,0, 0,0, 0,0, 1,1, 0,0, 0,0, 0,0), // Keuangan full
        'sekretaris' => makePerms(0,0, 0,0, 0,0, 0,0, 0,0, 1,1, 0,0, 0,0), // Persuratan full
        'ketua'      => makePerms(1,1, 1,1, 1,1, 1,1, 1,1, 1,1, 1,1, 0,0)  // Ketua = Admin equivalent
    ];

    echo "Updating role permissions in database...\n";
    $stmt = $db->prepare("UPDATE `roles` SET permissions = ? WHERE role_name = ?");
    foreach ($perms as $role_name => $json_perms) {
        $stmt->execute([$json_perms, $role_name]);
    }

    echo "Migration RBAC completed successfully!\n";
} catch (Exception $e) {
    die("Error during migration: " . $e->getMessage() . "\n");
}
