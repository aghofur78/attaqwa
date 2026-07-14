<?php
try {
    $dbFooter = Database::getInstance();
    $footerPagesStmt = $dbFooter->query("SELECT b.id, b.judul FROM berita b JOIN kategori_berita k ON b.kategori_id = k.id WHERE k.nama_kategori = 'Halaman' AND b.status = 'publish' ORDER BY b.id ASC");
    $publicFooterPages = $footerPagesStmt->fetchAll();
} catch (Exception $e) {
    $publicFooterPages = [];
}
?>
    <footer class="bg-gray-900 text-gray-200 py-12 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Brand Info (Logo Dihilangkan Sesuai Permintaan) -->
                <div class="md:col-span-2">
                    <div class="mb-4">
                        <span class="font-extrabold text-xl tracking-tight text-white"><?= Security::escape($GLOBALS['app_settings']['nama_yayasan'] ?? 'Yayasan At-Taqwa') ?></span>
                    </div>
                    <p class="text-sm text-gray-300 mb-6 max-w-sm font-normal leading-relaxed">
                        <?= Security::escape($GLOBALS['app_settings']['deskripsi_yayasan'] ?? 'Berdedikasi untuk kemaslahatan umat melalui program-program sosial, kemanusiaan, dan keagamaan yang transparan dan profesional.') ?>
                    </p>
                </div>
                
                <!-- Quick Links: Dynamic Halaman Category Links -->
                <div>
                    <h3 class="text-white font-bold text-base mb-4 tracking-wide">Tautan Cepat</h3>
                    <ul class="space-y-2 text-sm text-gray-300">
                        <li><a href="/attaqwa/home" class="hover:text-white transition-colors">Beranda</a></li>
                        <?php foreach($publicFooterPages as $footerPage): ?>
                            <li>
                                <a href="/attaqwa/page?id=<?= $footerPage['id'] ?>" class="hover:text-white transition-colors">
                                    <?= Security::escape($footerPage['judul']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                        <li><a href="/attaqwa/login" class="hover:text-white transition-colors">Portal Pengurus</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h3 class="text-white font-bold text-base mb-4 tracking-wide">Hubungi Kami</h3>
                    <ul class="space-y-3 text-sm text-gray-300">
                        <li class="flex items-start gap-3">
                            <i data-lucide="map-pin" class="h-5 w-5 text-brand-400 flex-shrink-0 mt-0.5"></i>
                            <span class="text-gray-300"><?= Security::escape($GLOBALS['app_settings']['alamat'] ?? 'Jl. Masjid At-Taqwa No. 01, Kompleks Pusat Dakwah Yayasan.') ?></span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i data-lucide="phone" class="h-5 w-5 text-brand-400 flex-shrink-0"></i>
                            <span class="text-gray-300"><?= Security::escape($GLOBALS['app_settings']['telepon'] ?? '0812-3456-7890') ?></span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i data-lucide="mail" class="h-5 w-5 text-brand-400 flex-shrink-0"></i>
                            <span class="text-gray-300"><?= Security::escape($GLOBALS['app_settings']['email'] ?? 'sekretariat@attaqwa.or.id') ?></span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-12 pt-8 text-sm text-center flex flex-col items-center justify-center gap-3">
                <p class="text-gray-300 text-center">&copy; <?= date('Y') ?> <?= Security::escape($GLOBALS['app_settings']['nama_yayasan'] ?? 'Yayasan At-Taqwa') ?>. Seluruh Hak Cipta Dilindungi.</p>
                <div class="flex justify-center space-x-4">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors"><i data-lucide="facebook" class="h-5 w-5"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors"><i data-lucide="twitter" class="h-5 w-5"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors"><i data-lucide="instagram" class="h-5 w-5"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button (Transparent Glassmorphism) -->
    <button id="btnBackToTop" onclick="scrollToTop()" class="fixed bottom-6 right-6 z-50 opacity-0 pointer-events-none scale-90 transition-all duration-300 bg-brand-600/40 hover:bg-brand-600/90 backdrop-blur-md text-white border border-white/20 p-3 rounded-full shadow-xl hover:scale-110 group focus:outline-none" title="Kembali ke Atas">
        <i data-lucide="chevron-up" class="w-6 h-6 transform group-hover:-translate-y-0.5 transition-transform"></i>
    </button>

    <script>
    function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    window.addEventListener('scroll', function() {
        const btn = document.getElementById('btnBackToTop');
        if (!btn) return;
        if (window.scrollY > 300) {
            btn.classList.remove('opacity-0', 'pointer-events-none', 'scale-90');
            btn.classList.add('opacity-100', 'scale-100');
        } else {
            btn.classList.remove('opacity-100', 'scale-100');
            btn.classList.add('opacity-0', 'pointer-events-none', 'scale-90');
        }
    });
    </script>
    
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js" defer></script>
</body>
</html>
