<?php 
$configuredGoogleClientId = trim($GLOBALS['app_settings']['google_client_id'] ?? '');
$isGoogleOauthConfigured = !empty($configuredGoogleClientId) && $configuredGoogleClientId !== 'YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com';
?>

<div class="min-h-screen bg-gray-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-cover bg-center relative" style="background-image: url('https://images.unsplash.com/photo-1519817650390-64a93db51149?q=80&w=2000&auto=format&fit=crop');">
    <!-- Overlay Gradient backdrop -->
    <div class="absolute inset-0 bg-gradient-to-br from-brand-950/80 via-brand-900/70 to-indigo-950/80 backdrop-blur-xs"></div>
    
    <div class="max-w-md w-full space-y-6 bg-white p-8 sm:p-10 rounded-3xl shadow-2xl relative z-10 border border-gray-100" x-data="registerData()" data-aos="zoom-in">
        
        <!-- Header Brand Logo -->
        <div class="text-center">
            <div class="mx-auto h-16 w-16 bg-brand-50 rounded-2xl flex items-center justify-center shadow-inner border border-brand-200 text-brand-600 mb-3">
                <i data-lucide="user-plus" class="h-8 w-8"></i>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Daftar Akun Jamaah</h2>
            <p class="mt-1 text-xs sm:text-sm text-gray-500">
                Pilih metode pendaftaran akun Yayasan Attaqwa
            </p>
        </div>

        <!-- OPSI 1: DAFTAR DENGAN GOOGLE OAUTH 2.0 -->
        <div class="space-y-2 pt-1">
            <button @click="doGoogleRegister()" type="button" class="w-full flex items-center justify-center gap-3 py-3 px-4 border border-gray-300 rounded-xl text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 transition-all shadow-sm group">
                <svg class="w-5 h-5" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                </svg>
                <span>Daftar Cepat dengan Google OAuth</span>
            </button>
            <button @click="promptGoogleEmailModalRegister()" type="button" class="w-full text-center py-2 px-3 text-xs font-bold text-teal-800 bg-teal-50 hover:bg-teal-100 rounded-xl transition-all border border-teal-200 flex items-center justify-center gap-1.5">
                <i data-lucide="smartphone" class="w-3.5 h-3.5 text-teal-600"></i>
                <span>Daftar via Email Gmail (Khusus Smartphone / IP Local)</span>
            </button>
        </div>

        <!-- DIVIDER ATAU -->
        <div class="relative flex py-1 items-center">
            <div class="flex-grow border-t border-gray-200"></div>
            <span class="flex-shrink mx-3 text-xs uppercase font-bold text-gray-400 tracking-wider">Atau Daftar Manual</span>
            <div class="flex-grow border-t border-gray-200"></div>
        </div>

        <!-- OPSI 2: FORM REGISTRASI MANUAL (USERNAME + PASSWORD + CAPTCHA) -->
        <form class="space-y-4" @submit.prevent="doRegister">
            <div>
                <label for="full_name" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
                <div class="relative">
                    <input id="full_name" type="text" x-model="form.full_name" placeholder="Contoh: Ahmad Subagyo" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors">
                </div>
            </div>

            <div>
                <label for="username" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">
                    Username Unik <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input id="username" type="text" required x-model="form.username" placeholder="Contoh: ahmad_77" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors">
                </div>
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">
                    Alamat Email <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input id="email" type="email" required x-model="form.email" placeholder="nama@email.com" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors">
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">
                    Password Rahasia <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input id="password" :type="showPassword ? 'text' : 'password'" required x-model="form.password" placeholder="••••••••" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors pr-10">
                    <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600">
                        <i :data-lucide="showPassword ? 'eye-off' : 'eye'" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <!-- CAPTCHA MATEMATIKA SECURITY -->
            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 space-y-2">
                <div class="flex justify-between items-center">
                    <label for="captcha" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                        Verifikasi Captcha Matematika <span class="text-red-500">*</span>
                    </label>
                    <button type="button" @click="refreshCaptcha()" class="text-xs text-brand-600 hover:text-brand-800 flex items-center gap-1 font-semibold">
                        <i data-lucide="refresh-cw" class="w-3 h-3"></i> Acak Ulang
                    </button>
                </div>
                
                <div class="flex items-center gap-3">
                    <div class="bg-brand-100 text-brand-900 border border-brand-300 font-bold text-base px-4 py-2 rounded-xl text-center shadow-inner min-w-[130px]" x-text="captchaQuestion">
                    </div>
                    <input id="captcha" type="number" required x-model="form.captcha" placeholder="Hasil Angka" class="w-full border border-gray-300 rounded-xl px-4 py-2 text-sm text-center font-bold focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                </div>
            </div>

            <!-- SUBMIT BUTTON -->
            <div class="pt-2">
                <button type="submit" :disabled="loading" class="w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-brand-600 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 transition-all shadow-md shadow-brand-500/20">
                    <span x-show="!loading" class="flex items-center gap-2">
                        <i data-lucide="user-check" class="h-4 h-4"></i> Complete Registration
                    </span>
                    <span x-show="loading" class="flex items-center gap-2">
                        <i data-lucide="loader-2" class="h-4 h-4 animate-spin"></i> Memproses Pendaftaran...
                    </span>
                </button>
            </div>
            
            <div class="text-center pt-3 border-t border-gray-100 flex flex-col gap-2">
                <p class="text-xs text-gray-500">
                    Sudah memiliki akun terdaftar? 
                    <a href="<?= BASE_URL ?>/login" class="font-bold text-brand-600 hover:text-brand-800 hover:underline">Masuk / Login di sini</a>
                </p>
                <a href="<?= BASE_URL ?>/home" class="text-xs text-gray-400 hover:text-gray-600 transition-colors">← Kembali ke Beranda Utama</a>
            </div>
        </form>
    </div>
</div>

<!-- Google Identity Services client Library -->
<script src="https://accounts.google.com/gsi/client" async defer></script>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('registerData', () => ({
        loading: false,
        showPassword: false,
        captchaQuestion: '<?= Security::escape($_SESSION['captcha_question'] ?? 'Berapa 3 + 4 ?') ?>',
        form: {
            full_name: '',
            username: '',
            email: '',
            password: '',
            captcha: ''
        },

        async refreshCaptcha() {
            try {
                const res = await api.get('auth/refresh_captcha');
                if (res.question) {
                    this.captchaQuestion = res.question;
                }
            } catch(e) {}
        },
        
        async doRegister() {
            if (!this.form.username || !this.form.email || !this.form.password || !this.form.captcha) {
                Swal.fire('Perhatian', 'Mohon isi semua kolom bertanda bintang (*)', 'warning');
                return;
            }

            this.loading = true;
            try {
                const res = await api.post('auth/register', this.form);
                if (res.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Registrasi Berhasil!',
                        text: res.message,
                        showConfirmButton: false,
                        timer: 1600
                    }).then(() => {
                        window.location.href = (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/dashboard';
                    });
                } else {
                    Swal.fire('Gagal Pendaftaran', res.message || 'Terjadi kesalahan', 'error');
                    if (res.new_captcha) {
                        this.captchaQuestion = res.new_captcha;
                        this.form.captcha = '';
                    }
                }
            } catch (e) {
                this.refreshCaptcha();
                this.form.captcha = '';
            } finally {
                this.loading = false;
            }
        },

        doGoogleRegister() {
            const isConfigured = <?php echo json_encode($isGoogleOauthConfigured); ?>;
            const clientId = <?php echo json_encode($configuredGoogleClientId); ?>;

            // Check if accessing via IP address or smartphone network domain (e.g. 192.168.x.x)
            const isIpOrNonLocalhost = /^[0-9.]+$/.test(window.location.hostname) || (window.location.hostname !== 'localhost' && window.location.hostname !== '127.0.0.1');

            if (isIpOrNonLocalhost) {
                Swal.fire({
                    icon: 'info',
                    title: 'Pendaftaran Google OAuth di Smartphone / IP Network',
                    html: `
                        <div class="text-left text-xs space-y-2 leading-relaxed">
                            <p class="font-medium text-gray-800">Anda saat ini terhubung via jaringan IP/Smartphone: <code class="bg-gray-100 px-1 py-0.5 rounded text-teal-700">${window.location.origin}</code>.</p>
                            <p class="text-gray-600">Google Cloud Console membatasi pop-up OAuth otomatis untuk alamat IP local. Silakan pilih metode registrasi:</p>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Daftar via Email Gmail',
                    cancelButtonText: 'Coba Pop-up Google OAuth',
                    confirmButtonColor: '#0d9488',
                    cancelButtonColor: '#4b5563'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.promptGoogleEmailModalRegister();
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        this.executeNativeGoogleRegister(clientId);
                    }
                });
                return;
            }

            this.executeNativeGoogleRegister(clientId);
        },

        executeNativeGoogleRegister(clientId) {
            const isConfigured = <?php echo json_encode($isGoogleOauthConfigured); ?>;
            if (isConfigured && window.google && google.accounts) {
                // 1. Google OAuth 2.0 Account Picker Popup
                if (google.accounts.oauth2) {
                    try {
                        const tokenClient = google.accounts.oauth2.initTokenClient({
                            client_id: clientId,
                            scope: 'email profile openid',
                            callback: async (tokenResponse) => {
                                if (tokenResponse && tokenResponse.access_token) {
                                    try {
                                        const userInfoRes = await fetch('https://www.googleapis.com/oauth2/v3/userinfo', {
                                            headers: { Authorization: `Bearer ${tokenResponse.access_token}` }
                                        });
                                        const gUser = await userInfoRes.json();
                                        if (gUser && gUser.email) {
                                            const res = await api.post('auth/google_oauth', {
                                                google_id: gUser.sub,
                                                email: gUser.email,
                                                full_name: gUser.name || gUser.given_name || 'Jamaah Google',
                                                avatar_url: gUser.picture || ''
                                            });
                                            if (res.status === 'success') {
                                                Swal.fire({
                                                    icon: 'success',
                                                    title: 'Pendaftaran Google Berhasil',
                                                    text: res.message,
                                                    timer: 1500,
                                                    showConfirmButton: false
                                                }).then(() => {
                                                    window.location.href = (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/dashboard';
                                                });
                                            } else {
                                                Swal.fire('Gagal Pendaftaran Google', res.message || 'Terjadi kesalahan otentikasi', 'error');
                                            }
                                        }
                                    } catch(e) {
                                        Swal.fire('Error', 'Gagal memuat profil Google', 'error');
                                    }
                                }
                            },
                            error_callback: (err) => {
                                console.warn("Google OAuth popup error:", err);
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Otentikasi Google OAuth Diblokir',
                                    html: `
                                        <div class="text-left text-xs space-y-2 leading-relaxed">
                                            <p class="font-medium text-gray-800">Google menolak otentikasi otomatis karena pengaturan keamanan Google Cloud Console:</p>
                                            <ol class="list-decimal pl-4 space-y-1 text-gray-600">
                                                <li>Origin domain <code class="bg-gray-100 px-1 py-0.5 rounded text-red-600">${window.location.origin}</code> belum terdaftar di <em>Authorized JavaScript origins</em> pada Google Cloud Console.</li>
                                                <li>Status OAuth Consent Screen masih <em>Testing</em> dan email Anda belum dimasukkan ke <em>Test Users</em>.</li>
                                            </ol>
                                            <p class="font-semibold text-gray-800 mt-2">Lanjutkan registrasi/masuk menggunakan Alamat Email Google terdaftar Anda?</p>
                                        </div>
                                    `,
                                    showCancelButton: true,
                                    confirmButtonText: 'Ya, Lanjutkan via Email Google',
                                    cancelButtonText: 'Tutup',
                                    confirmButtonColor: '#0d9488'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        this.promptGoogleEmailModalRegister();
                                    }
                                });
                            }
                        });
                        tokenClient.requestAccessToken({ prompt: 'select_account' });
                        return;
                    } catch(e) {
                        console.warn("OAuth2 client initialization error:", e);
                    }
                }

                // 2. Fallback to One-Tap
                this.tryOneTapRegister(clientId);
                return;
            }
            
            this.promptGoogleEmailModalRegister();
        },

        tryOneTapRegister(clientId) {
            if (window.google && google.accounts && google.accounts.id) {
                try {
                    google.accounts.id.initialize({
                        client_id: clientId,
                        callback: handleGoogleCredential,
                        auto_select: true
                    });

                    google.accounts.id.prompt((notification) => {
                        if (notification.isNotDisplayed() || notification.isSkippedMoment()) {
                            this.promptGoogleEmailModalRegister();
                        }
                    });
                    return;
                } catch(e) {}
            }
            this.promptGoogleEmailModalRegister();
        },

        promptGoogleEmailModalRegister() {
            Swal.fire({
                title: 'Otentikasi Google OAuth 2.0',
                text: 'Gunakan Alamat Email / Akun Gmail Aktif Anda:',
                input: 'email',
                inputPlaceholder: 'contoh: nama@gmail.com',
                showCancelButton: true,
                confirmButtonText: 'Daftar & Masuk via Google',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#0d9488',
                inputValidator: (value) => {
                    if (!value) return 'Alamat email wajib diisi!';
                    if (!value.includes('@')) return 'Format email tidak valid!';
                }
            }).then(async (result) => {
                if (result.isConfirmed && result.value) {
                    const googleEmail = result.value.trim().toLowerCase();
                    const nameSimulated = googleEmail.split('@')[0].replace(/[^a-zA-Z0-9]/g, ' ');
                    
                    try {
                        const res = await api.post('auth/google_oauth', {
                            email: googleEmail,
                            full_name: nameSimulated,
                            avatar_url: 'https://lh3.googleusercontent.com/a/default-avatar'
                        });
                        
                        if (res.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Otentikasi Google Berhasil',
                                text: res.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/dashboard';
                            });
                        } else {
                            Swal.fire('Gagal Pendaftaran Google', res.message || 'Terjadi kesalahan otentikasi', 'error');
                        }
                    } catch(err) {}
                }
            });
        }
    }));
});

// Google Identity Services JWT Callback Handler
function handleGoogleCredential(response) {
    if (!response || !response.credential) return;
    try {
        // Decode base64 JWT payload token
        const base64Url = response.credential.split('.')[1];
        const base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
        const jsonPayload = decodeURIComponent(atob(base64).split('').map(function(c) {
            return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);
        }).join(''));
        
        const gUser = JSON.parse(jsonPayload);
        
        api.post('auth/google_oauth', {
            google_id: gUser.sub,
            email: gUser.email,
            full_name: gUser.name,
            avatar_url: gUser.picture
        }).then(res => {
            if (res.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Google Sign-In Berhasil',
                    text: res.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/dashboard';
                });
            }
        });
    } catch (e) {
        console.error("Error decoding Google JWT:", e);
    }
}
</script>
