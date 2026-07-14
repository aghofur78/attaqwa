            </main>
            
            <footer class="bg-white p-4 text-center text-sm text-gray-500 border-t">
                &copy; <?= date('Y') ?> Yayasan Attaqwa Palem Pertiwi. All rights reserved.
            </footer>
        </div>
    </div>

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

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js" defer></script>
</body>
</html>
