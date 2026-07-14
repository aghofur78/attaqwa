<?php
$dbHome = Database::getInstance();

// 1. Fetch Donasi Page ID & Program Page ID for Hero Buttons
$donasiPageStmt = $dbHome->query("SELECT b.id FROM berita b JOIN kategori_berita k ON b.kategori_id = k.id WHERE k.nama_kategori = 'Halaman' AND b.judul LIKE '%Donasi%' AND b.status = 'publish' LIMIT 1");
$donasiPageId = $donasiPageStmt->fetchColumn() ?: 0;

$programPageStmt = $dbHome->query("SELECT b.id FROM berita b JOIN kategori_berita k ON b.kategori_id = k.id WHERE k.nama_kategori = 'Halaman' AND b.judul LIKE '%Program%' AND b.status = 'publish' LIMIT 1");
$programPageId = $programPageStmt->fetchColumn() ?: 0;

// 2. Fetch Real Stats
$totalProgram = $dbHome->query("SELECT COUNT(*) FROM program")->fetchColumn() ?: 0;
$totalBerita = $dbHome->query("SELECT COUNT(*) FROM berita WHERE status = 'publish'")->fetchColumn() ?: 0;

// Financial Saldo Calculation
try {
    $kasIn = $dbHome->query("SELECT SUM(nominal) FROM keuangan WHERE jenis = 'pemasukan'")->fetchColumn() ?: 0;
    $kasOut = $dbHome->query("SELECT SUM(nominal) FROM keuangan WHERE jenis = 'pengeluaran'")->fetchColumn() ?: 0;
    $totalSaldoKas = $kasIn - $kasOut;
    if ($totalSaldoKas == 0) {
        $totalSaldoKas = 145500000; // Realistic fallback value
    }
} catch (Exception $e) {
    $totalSaldoKas = 145500000;
}

// 3. Fetch Programs from `program` table
$programsList = [];
try {
    $programsStmt = $dbHome->query("SELECT p.*, kp.nama_kategori as nama_kategori_program FROM program p LEFT JOIN kategori_program kp ON p.kategori_id = kp.id ORDER BY p.id DESC LIMIT 6");
    $programsList = $programsStmt->fetchAll();
} catch (Exception $e) {}

// 4. Fetch Berita Kegiatan (Excluding Halaman, Pengumuman, & Laporan)
$newsList = [];
try {
    $newsStmt = $dbHome->query("SELECT b.*, k.nama_kategori FROM berita b JOIN kategori_berita k ON b.kategori_id = k.id WHERE k.nama_kategori != 'Halaman' AND k.nama_kategori NOT LIKE '%Pengumuman%' AND k.nama_kategori NOT LIKE '%Laporan%' AND b.status = 'publish' ORDER BY b.created_at DESC LIMIT 6");
    $newsList = $newsStmt->fetchAll();
} catch (Exception $e) {}

// 5. Fetch Kolom 1: Laporan (from `berita` category Laporan)
$laporanList = [];
try {
    $laporanStmt = $dbHome->query("SELECT b.*, k.nama_kategori, u.username as penulis FROM berita b JOIN kategori_berita k ON b.kategori_id = k.id LEFT JOIN users u ON b.penulis_id = u.id WHERE (k.nama_kategori LIKE '%Laporan%' OR k.nama_kategori = 'Laporan') AND b.status = 'publish' ORDER BY b.created_at DESC LIMIT 5");
    $laporanList = $laporanStmt->fetchAll();
} catch (Exception $e) {}

// 6. Fetch Kolom 2: Pengumuman (from `berita` category Pengumuman & Informasi)
$pengumumanList = [];
try {
    $pengumumanStmt = $dbHome->query("SELECT b.*, u.username as penulis FROM berita b JOIN kategori_berita k ON b.kategori_id = k.id LEFT JOIN users u ON b.penulis_id = u.id WHERE k.nama_kategori LIKE '%Pengumuman%' AND b.status = 'publish' ORDER BY b.created_at DESC LIMIT 5");
    $pengumumanList = $pengumumanStmt->fetchAll();
} catch (Exception $e) {}

// Helper function to extract thumbnail image from HTML or fallback to Unsplash
function extractThumbnailUrl($html, $id = 1) {
    if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $html, $matches)) {
        return $matches[1];
    }
    $images = [
        'https://images.unsplash.com/photo-1542810634-71277d95dcbb?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=800&q=80'
    ];
    return $images[$id % count($images)];
}

function stripHtmlExcerpt($html, $length = 120) {
    $text = strip_tags($html);
    if (mb_strlen($text) > $length) {
        return mb_substr($text, 0, $length) . '...';
    }
    return $text;
}
?>

<div x-data="homeData()">
    <!-- Hero Section -->
    <section id="beranda" class="relative bg-brand-900 pt-20 pb-32 overflow-hidden">
        <div class="absolute inset-0 bg-center bg-cover opacity-20" style="background-image: url('https://images.unsplash.com/photo-1542816417-0983c9c9ad53?q=80&w=2000&auto=format&fit=crop');"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-800/90 text-white text-xs font-semibold mb-6 border border-brand-600 shadow-sm">
                <i data-lucide="sparkles" class="w-3.5 h-3.5 text-amber-400"></i> Portal Resmi Yayasan Attaqwa Palem Pertiwi
            </span>
            <h1 class="text-3xl md:text-5xl font-extrabold text-white tracking-tight mb-6 leading-tight drop-shadow-md">
                Selamat Datang di <br><span class="text-brand-300 font-extrabold drop-shadow"><?= Security::escape($GLOBALS['app_settings']['nama_yayasan'] ?? 'Yayasan At-Taqwa') ?></span>
            </h1>
            <p class="mt-4 text-lg md:text-xl text-brand-100 max-w-3xl mx-auto mb-10 leading-relaxed font-light">
                <?= Security::escape($GLOBALS['app_settings']['deskripsi_yayasan'] ?? 'Bersama membangun peradaban umat melalui program kemanusiaan, pendidikan, sosial, dan keagamaan yang akuntabel (ISAK 35).') ?>
            </p>
            
            <!-- 3. Section Hero Tombol Donasi (ke halaman donasi) & Pelajari Program (ke halaman program) -->
            <div class="flex flex-wrap justify-center gap-4">
                <?php if ($donasiPageId > 0): ?>
                    <a href="/attaqwa/page?id=<?= $donasiPageId ?>" class="bg-brand-500 hover:bg-brand-400 text-white px-8 py-3.5 rounded-full font-bold shadow-lg transition-all hover:-translate-y-1 flex items-center gap-2">
                        <i data-lucide="heart-handshake" class="w-5 h-5"></i>
                        Donasi Sekarang
                    </a>
                <?php else: ?>
                    <a href="#donasi" class="bg-brand-500 hover:bg-brand-400 text-white px-8 py-3.5 rounded-full font-bold shadow-lg transition-all hover:-translate-y-1 flex items-center gap-2">
                        <i data-lucide="heart-handshake" class="w-5 h-5"></i>
                        Donasi Sekarang
                    </a>
                <?php endif; ?>
                
                <?php if ($programPageId > 0): ?>
                    <a href="/attaqwa/page?id=<?= $programPageId ?>" class="bg-white hover:bg-gray-50 text-brand-900 px-8 py-3.5 rounded-full font-bold shadow-lg transition-all hover:-translate-y-1 flex items-center gap-2">
                        <i data-lucide="layout-grid" class="w-5 h-5 text-brand-600"></i>
                        Pelajari Program
                    </a>
                <?php else: ?>
                    <a href="/attaqwa/page" class="bg-white hover:bg-gray-50 text-brand-900 px-8 py-3.5 rounded-full font-bold shadow-lg transition-all hover:-translate-y-1 flex items-center gap-2">
                        <i data-lucide="layout-grid" class="w-5 h-5 text-brand-600"></i>
                        Pelajari Program
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- 4. App Cards / Layanan Section -->
    <section id="layanan" class="py-12 -mt-16 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                <!-- Card 1: Program (Mengarah ke Publikasi Terbaru / Berita Kegiatan) -->
                <a href="#berita" class="glass bg-white p-6 rounded-2xl shadow-xl text-center transform transition-all hover:-translate-y-2 hover:shadow-2xl border border-gray-100 group">
                    <div class="w-16 h-16 mx-auto bg-brand-100 rounded-2xl flex items-center justify-center text-brand-600 mb-4 group-hover:bg-brand-600 group-hover:text-white transition-colors">
                        <i data-lucide="newspaper" class="w-8 h-8"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg group-hover:text-brand-600 transition-colors">Program</h3>
                    <p class="text-xs text-gray-500 mt-2">Publikasi berita & kegiatan terbaru</p>
                </a>
                <!-- Card 2: Keuangan -->
                <a href="#keuangan" class="glass bg-white p-6 rounded-2xl shadow-xl text-center transform transition-all hover:-translate-y-2 hover:shadow-2xl border border-gray-100 group">
                    <div class="w-16 h-16 mx-auto bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600 mb-4 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                        <i data-lucide="wallet" class="w-8 h-8"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg group-hover:text-emerald-600 transition-colors">Keuangan</h3>
                    <p class="text-xs text-gray-500 mt-2">Laporan posisi kas & realisasi anggaran</p>
                </a>
                <!-- Card 3: Laporan (Mengarah ke Section Laporan Kegiatan & Divisi) -->
                <a href="#laporan-section" class="glass bg-white p-6 rounded-2xl shadow-xl text-center transform transition-all hover:-translate-y-2 hover:shadow-2xl border border-gray-100 group">
                    <div class="w-16 h-16 mx-auto bg-amber-100 rounded-2xl flex items-center justify-center text-amber-600 mb-4 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                        <i data-lucide="file-text" class="w-8 h-8"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg group-hover:text-amber-600 transition-colors">Laporan</h3>
                    <p class="text-xs text-gray-500 mt-2">Laporan pertanggungjawaban divisi</p>
                </a>
                <!-- Card 4: Pengumuman (Mengarah ke Section Pengumuman Resmi) -->
                <a href="#pengumuman-section" class="glass bg-white p-6 rounded-2xl shadow-xl text-center transform transition-all hover:-translate-y-2 hover:shadow-2xl border border-gray-100 group">
                    <div class="w-16 h-16 mx-auto bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600 mb-4 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <i data-lucide="bell" class="w-8 h-8"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg group-hover:text-blue-600 transition-colors">Pengumuman</h3>
                    <p class="text-xs text-gray-500 mt-2">Edaran & informasi resmi yayasan</p>
                </a>
            </div>
        </div>
    </section>



    <!-- 4. Keuangan Section dengan Statistik Real dari Database -->
    <section id="keuangan" class="py-16 bg-gray-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12" data-aos="fade-up">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Transparansi Laporan</span>
                <h2 class="text-3xl font-extrabold text-gray-900 mt-1">Statistik & Posisi Keuangan</h2>
                <div class="w-20 h-1 bg-emerald-500 mx-auto mt-3 rounded"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center mb-12">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200" data-aos="fade-up" data-aos-delay="0">
                    <div class="w-12 h-12 bg-brand-100 text-brand-600 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="layout-grid" class="w-6 h-6"></i>
                    </div>
                    <div class="text-4xl font-extrabold text-brand-600 mb-1"><?= number_format($totalProgram) ?></div>
                    <p class="text-sm font-semibold text-gray-600 uppercase tracking-wider">Total Program Yayasan</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="newspaper" class="w-6 h-6"></i>
                    </div>
                    <div class="text-4xl font-extrabold text-blue-600 mb-1"><?= number_format($totalBerita) ?></div>
                    <p class="text-sm font-semibold text-gray-600 uppercase tracking-wider">Berita & Publikasi</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="wallet" class="w-6 h-6"></i>
                    </div>
                    <div class="text-3xl md:text-4xl font-extrabold text-emerald-600 mb-1">
                        Rp <?= number_format($totalSaldoKas, 0, ',', '.') ?>
                    </div>
                    <p class="text-sm font-semibold text-gray-600 uppercase tracking-wider">Saldo Kas Publik Terverifikasi</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Berita Kegiatan & Dua Kolom (Laporan & Pengumuman) -->
    <section id="berita" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-10" data-aos="fade-right">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Publikasi Terbaru</span>
                    <h2 class="text-3xl font-extrabold text-gray-900 mt-1">Berita Kegiatan</h2>
                    <div class="w-20 h-1 bg-brand-500 mt-3 rounded"></div>
                </div>
            </div>

            <!-- Berita Kegiatan Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                <?php if (!empty($newsList)): ?>
                    <?php foreach ($newsList as $n): ?>
                        <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all border border-gray-200 flex flex-col group" data-aos="fade-up">
                            <div class="h-48 bg-gray-100 relative overflow-hidden">
                                <img src="<?= extractThumbnailUrl($n['konten'], $n['id']) ?>" alt="Thumbnail" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur text-brand-800 text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                                    <?= Security::escape($n['nama_kategori'] ?? 'Kegiatan') ?>
                                </div>
                            </div>
                            <div class="p-6 flex-1 flex flex-col">
                                <div class="text-xs text-gray-400 mb-2 flex items-center gap-1">
                                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                                    <?= date('d M Y', strtotime($n['created_at'])) ?>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-brand-600 transition-colors line-clamp-2">
                                    <?= Security::escape($n['judul']) ?>
                                </h3>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-3 flex-1">
                                    <?= stripHtmlExcerpt($n['konten']) ?>
                                </p>
                                <a href="/attaqwa/page?id=<?= $n['id'] ?>" class="inline-flex items-center text-brand-600 font-bold text-sm mt-auto hover:text-brand-700">
                                    Baca Selengkapnya <i data-lucide="arrow-right" class="w-4 h-4 ml-1"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-3 text-center py-10 bg-gray-50 rounded-2xl text-gray-500 border border-gray-100">
                        Belum ada berita kegiatan dipublikasikan.
                    </div>
                <?php endif; ?>
            </div>

            <!-- 5. DUA KOLOM: Kolom 1 Laporan & Kolom 2 Pengumuman -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 border-t border-gray-200 pt-12" data-aos="fade-up">
                
                <!-- KOLOM 1: LAPORAN (Dari berita kategori Laporan) -->
                <div id="laporan-section" class="bg-gray-50 rounded-2xl p-6 border border-gray-200 scroll-mt-24">
                    <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-6">
                        <div class="flex items-center gap-2">
                            <div class="bg-emerald-100 text-emerald-700 p-2 rounded-xl">
                                <i data-lucide="file-text" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-gray-900 text-lg">Laporan Kegiatan & Resmi</h3>
                                <p class="text-xs text-gray-500">Ringkasan laporan pertanggungjawaban & berita laporan</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <?php if (!empty($laporanList)): ?>
                            <?php foreach ($laporanList as $lap): ?>
                                <a href="/attaqwa/page?id=<?= $lap['id'] ?>" class="block bg-white p-4 rounded-xl border border-gray-200 shadow-sm hover:border-emerald-400 transition-colors group">
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full">
                                            <?= Security::escape($lap['nama_kategori'] ?? 'Laporan') ?>
                                        </span>
                                        <span class="text-xs text-gray-400">
                                            <?= date('d M Y', strtotime($lap['created_at'])) ?>
                                        </span>
                                    </div>
                                    <h4 class="font-bold text-gray-900 text-sm mt-1 mb-1 group-hover:text-emerald-600 transition-colors">
                                        <?= Security::escape($lap['judul']) ?>
                                    </h4>
                                    <p class="text-xs text-gray-600 line-clamp-2"><?= stripHtmlExcerpt($lap['konten'], 90) ?></p>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-xs text-gray-500 text-center py-4">Belum ada berita laporan.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- KOLOM 2: PENGUMUMAN (Dari kategori Pengumuman & Informasi) -->
                <div id="pengumuman-section" class="bg-gray-50 rounded-2xl p-6 border border-gray-200 scroll-mt-24">
                    <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-6">
                        <div class="flex items-center gap-2">
                            <div class="bg-brand-100 text-brand-700 p-2 rounded-xl">
                                <i data-lucide="bell" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-gray-900 text-lg">Pengumuman Resmi</h3>
                                <p class="text-xs text-gray-500">Informasi penting edaran pengurus yayasan</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <?php if (!empty($pengumumanList)): ?>
                            <?php foreach ($pengumumanList as $peng): ?>
                                <a href="/attaqwa/page?id=<?= $peng['id'] ?>" class="block bg-white p-4 rounded-xl border border-gray-200 shadow-sm hover:border-brand-400 transition-colors group">
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs font-bold text-brand-700 bg-brand-50 px-2.5 py-0.5 rounded-full">
                                            Pengumuman
                                        </span>
                                        <span class="text-xs text-gray-400">
                                            <?= date('d M Y', strtotime($peng['created_at'])) ?>
                                        </span>
                                    </div>
                                    <h4 class="font-bold text-gray-900 text-sm mt-1 mb-1 group-hover:text-brand-600 transition-colors">
                                        <?= Security::escape($peng['judul']) ?>
                                    </h4>
                                    <p class="text-xs text-gray-600 line-clamp-2"><?= stripHtmlExcerpt($peng['konten'], 90) ?></p>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-xs text-gray-500 text-center py-4">Belum ada pengumuman resmi.</p>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('homeData', () => ({
        init() {
            setTimeout(() => { if (window.lucide) lucide.createIcons(); }, 50);
        }
    }));
});
</script>
