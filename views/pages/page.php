<?php
$db = Database::getInstance();
$id = intval($_GET['id'] ?? 0);
$titleQuery = trim($_GET['title'] ?? $_GET['name'] ?? '');

$pageData = null;
if ($id > 0) {
    $stmt = $db->prepare("SELECT b.*, k.nama_kategori, u.username as penulis 
                          FROM program__berita b 
                          LEFT JOIN program__berita_kategori k ON b.kategori_id = k.id 
                          LEFT JOIN kelola__users u ON b.penulis_id = u.id 
                          WHERE b.id = ? AND b.status = 'publish'");
    $stmt->execute([$id]);
    $pageData = $stmt->fetch();
} elseif ($titleQuery !== '') {
    $cleanTitle = str_replace('-', ' ', $titleQuery);
    $stmt = $db->prepare("SELECT b.*, k.nama_kategori, u.username as penulis 
                          FROM program__berita b 
                          LEFT JOIN program__berita_kategori k ON b.kategori_id = k.id 
                          LEFT JOIN kelola__users u ON b.penulis_id = u.id 
                          WHERE LOWER(b.judul) LIKE LOWER(?) AND b.status = 'publish'");
    $stmt->execute(['%' . $cleanTitle . '%']);
    $pageData = $stmt->fetch();
}

// Fetch all Halaman category pages for sidebar navigation
$allHalamanStmt = $db->query("SELECT b.id, b.judul FROM program__berita b JOIN program__berita_kategori k ON b.kategori_id = k.id WHERE k.nama_kategori = 'Halaman' AND b.status = 'publish' ORDER BY b.id ASC");
$allHalaman = $allHalamanStmt->fetchAll();

if (!$pageData && !empty($allHalaman)) {
    // Default to first page if invalid id or title
    header("Location: " . BASE_URL . "/page?id=" . $allHalaman[0]['id']);
    exit;
}
?>

<div class="py-12 bg-gray-50 flex-1">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if ($pageData): ?>
            <!-- Breadcrumb -->
            <nav class="flex text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="<?= BASE_URL ?>/home" class="hover:text-brand-600 inline-flex items-center gap-1">
                            <i data-lucide="home" class="w-4 h-4"></i>
                            Beranda
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>
                            <span class="ml-1 text-gray-700 font-medium"><?= Security::escape($pageData['nama_kategori'] ?? 'Halaman') ?></span>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>
                            <span class="ml-1 text-brand-600 font-semibold truncate max-w-xs"><?= Security::escape($pageData['judul']) ?></span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Main Article View -->
                <div class="lg:col-span-3">
                    <article class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-10" data-aos="fade-up">
                        <!-- Header -->
                        <div class="border-b border-gray-100 pb-6 mb-6">
                            <div class="flex justify-between items-start flex-wrap gap-2 mb-3">
                                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-50 text-brand-700 text-xs font-semibold border border-brand-200">
                                    <i data-lucide="bookmark" class="w-3.5 h-3.5"></i>
                                    <?= Security::escape($pageData['nama_kategori'] ?? 'Informasi') ?>
                                </div>

                                <?php 
                                $canEditThisPage = !empty($_SESSION['user_id']) && (
                                    $_SESSION['user_id'] == $pageData['penulis_id'] || 
                                    in_array(strtolower($_SESSION['role'] ?? ''), ['superadmin', 'admin', 'ketua', 'pembina', 'pengawas']) ||
                                    Security::hasPermission('halaman', 'manage') ||
                                    Security::hasPermission('berita', 'manage')
                                );
                                ?>
                                <?php if ($canEditThisPage): ?>
                                    <a href="<?= BASE_URL ?>/halaman?edit_id=<?= $pageData['id'] ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-brand-600 text-white hover:bg-brand-700 shadow-sm transition-all hover:shadow">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                        <span>Edit Halaman Ini</span>
                                    </a>
                                <?php endif; ?>
                            </div>

                            <h1 class="text-2xl md:text-4xl font-extrabold text-gray-900 leading-tight mb-4">
                                <?= Security::escape($pageData['judul']) ?>
                            </h1>
                            <div class="flex flex-wrap items-center gap-4 text-xs md:text-sm text-gray-500">
                                <div class="flex items-center gap-1.5">
                                    <i data-lucide="user" class="w-4 h-4 text-brand-500"></i>
                                    <span><?= Security::escape($pageData['penulis'] ?? 'Admin') ?></span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <i data-lucide="calendar" class="w-4 h-4 text-brand-500"></i>
                                    <span><?= date('d F Y', strtotime($pageData['created_at'])) ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Article WYSIWYG Content -->
                        <div class="prose prose-emerald max-w-none text-gray-700 leading-relaxed space-y-4">
                            <?= $pageData['konten'] ?>
                        </div>
                    </article>
                </div>

                <!-- Sidebar Halaman Navigation -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-24" data-aos="fade-up" data-aos-delay="100">
                        <h3 class="font-bold text-gray-900 text-base mb-4 pb-2 border-b border-gray-100 flex items-center gap-2">
                            <i data-lucide="layers" class="w-5 h-5 text-brand-600"></i>
                            Menu Halaman
                        </h3>
                        <ul class="space-y-2">
                            <?php foreach ($allHalaman as $hItem): ?>
                                <li>
                                    <a href="<?= BASE_URL ?>/page?id=<?= $hItem['id'] ?>" 
                                       class="flex items-center justify-between p-3 rounded-xl transition-all text-sm font-medium <?= $hItem['id'] == $pageData['id'] ? 'bg-brand-50 text-brand-700 font-bold border border-brand-200 shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-brand-600' ?>">
                                        <span><?= Security::escape($hItem['judul']) ?></span>
                                        <i data-lucide="chevron-right" class="w-4 h-4 <?= $hItem['id'] == $pageData['id'] ? 'text-brand-600' : 'opacity-40' ?>"></i>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center py-16 bg-white rounded-2xl border border-gray-100 shadow-sm">
                <i data-lucide="file-x" class="w-16 h-16 mx-auto text-gray-300 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Halaman Tidak Ditemukan</h3>
                <p class="text-gray-500 mb-6">Halaman yang Anda cari tidak tersedia atau belum dipublikasikan.</p>
                <a href="<?= BASE_URL ?>/home" class="inline-flex items-center gap-2 bg-brand-600 text-white px-6 py-2.5 rounded-full font-medium hover:bg-brand-700 transition-colors">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Beranda
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
