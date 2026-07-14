<div class="min-h-screen bg-gray-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-cover bg-center relative" style="background-image: url('https://images.unsplash.com/photo-1519817650390-64a93db51149?q=80&w=2000&auto=format&fit=crop');">
    <!-- Overlay -->
    <div class="absolute inset-0 bg-brand-900 bg-opacity-60"></div>
    
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-2xl shadow-2xl relative z-10" x-data="loginData()" data-aos="zoom-in">
        <div>
            <div class="mx-auto h-16 w-16 bg-brand-100 rounded-full flex items-center justify-center shadow-inner border-2 border-brand-500">
                <i data-lucide="shield-check" class="h-8 w-8 text-brand-600"></i>
            </div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">Login Dasbor</h2>
            <p class="mt-2 text-center text-sm text-gray-500">
                Sistem Informasi Yayasan
            </p>
        </div>
        <form class="mt-8 space-y-6" @submit.prevent="doLogin">
            <div class="rounded-md shadow-sm -space-y-px">
                <div>
                    <label for="username" class="sr-only">Username</label>
                    <input id="username" type="text" required x-model="form.username" class="appearance-none rounded-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-brand-500 focus:border-brand-500 focus:z-10 sm:text-sm" placeholder="Username">
                </div>
                <div>
                    <label for="password" class="sr-only">Password</label>
                    <input id="password" type="password" required x-model="form.password" class="appearance-none rounded-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-brand-500 focus:border-brand-500 focus:z-10 sm:text-sm" placeholder="Password">
                </div>
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg border-2 border-dashed border-gray-300">
                <label for="captcha" class="block text-sm font-bold text-gray-700 mb-2 text-center">
                    Pertanyaan Keamanan: <span class="text-xl text-brand-700 mx-2 bg-brand-100 px-3 py-1 rounded" x-text="captchaQuestion"></span>
                </label>
                <input id="captcha" type="number" required x-model="form.captcha" class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-brand-500 focus:border-brand-500 focus:z-10 sm:text-sm text-center font-bold text-lg" placeholder="Ketik Jawaban Angka Di Sini">
            </div>

            <div>
                <button type="submit" :disabled="loading" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-brand-600 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 transition-colors shadow-lg">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <i data-lucide="log-in" class="h-5 w-5 text-brand-500 group-hover:text-brand-400" x-show="!loading"></i>
                        <i data-lucide="loader-2" class="h-5 w-5 text-brand-500 animate-spin" style="display: none;" x-show="loading"></i>
                    </span>
                    <span x-show="!loading">Masuk</span>
                    <span x-show="loading">Memproses...</span>
                </button>
            </div>
            
            <div class="text-center mt-4">
                <a href="/attaqwa/" class="text-sm text-brand-200 hover:text-white transition-colors">← Kembali ke Beranda</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('loginData', () => ({
        loading: false,
        captchaQuestion: '<?= Security::escape($_SESSION['captcha_question'] ?? '') ?>',
        form: {
            username: '',
            password: '',
            captcha: ''
        },
        
        async doLogin() {
            this.loading = true;
            try {
                const res = await api.post('auth/login', this.form);
                if (res.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = '/attaqwa/dashboard';
                    });
                }
            } catch (e) {
                // api.js handles Swal, but we might need to update captcha if returned
                this.form.captcha = '';
            } finally {
                this.loading = false;
            }
        }
    }));
});
</script>
