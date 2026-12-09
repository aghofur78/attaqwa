<div x-data="settingsData()" x-init="loadSettings()" class="w-full space-y-6">
    <div class="mb-6 flex justify-between items-end" data-aos="fade-down">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Pengaturan Sistem</h2>
            <p class="text-gray-500 text-sm mt-1">Konfigurasi dinamis profil yayasan, administrasi, dan preferensi aplikasi.</p>
        </div>
        <div class="flex items-center gap-2">
            <span x-show="!canManage" class="bg-amber-100 text-amber-800 text-xs font-semibold px-3 py-1.5 rounded-lg border border-amber-200">Mode Lihat (Tanpa Izin Ubah)</span>
            <button x-show="canManage" @click="saveSettings()" class="bg-brand-600 hover:bg-brand-500 text-white px-5 py-2 rounded-lg flex items-center gap-2 shadow-sm font-medium transition-colors" :disabled="saving">
                <i data-lucide="save" class="w-4 h-4" x-show="!saving"></i>
                <i data-lucide="loader-2" class="w-4 h-4 animate-spin" x-show="saving" style="display:none;"></i>
                <span x-text="saving ? 'Menyimpan...' : 'Simpan Perubahan'"></span>
            </button>
        </div>
    </div>

    <!-- Tabs Container -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up">
        
        <div class="border-b border-gray-200 bg-gray-50/50 p-2">
            <nav class="-mb-px flex space-x-4 px-4" aria-label="Tabs">
                <button @click="activeTab = 'umum'" 
                        :class="activeTab === 'umum' ? 'bg-white border-gray-200 text-brand-600 shadow-sm' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="border rounded-t-lg px-4 py-3 font-medium text-sm transition-all flex items-center gap-2">
                    <i data-lucide="building-2" class="w-4 h-4"></i> Umum
                </button>
                <button @click="activeTab = 'administrasi'" 
                        :class="activeTab === 'administrasi' ? 'bg-white border-gray-200 text-brand-600 shadow-sm' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="border rounded-t-lg px-4 py-3 font-medium text-sm transition-all flex items-center gap-2">
                    <i data-lucide="file-text" class="w-4 h-4"></i> Administrasi
                </button>
                <button @click="activeTab = 'keuangan'" 
                        :class="activeTab === 'keuangan' ? 'bg-white border-gray-200 text-brand-600 shadow-sm' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="border rounded-t-lg px-4 py-3 font-medium text-sm transition-all flex items-center gap-2">
                    <i data-lucide="wallet" class="w-4 h-4"></i> Keuangan
                </button>
                <button @click="activeTab = 'oauth'" 
                        :class="activeTab === 'oauth' ? 'bg-white border-gray-200 text-brand-600 shadow-sm' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="border rounded-t-lg px-4 py-3 font-medium text-sm transition-all flex items-center gap-2">
                    <i data-lucide="key" class="w-4 h-4"></i> Google OAuth SSO
                </button>
                <a href="<?= BASE_URL ?>/statistik_akses" 
                   class="border border-emerald-200 bg-emerald-50/70 hover:bg-emerald-100/80 text-emerald-800 rounded-t-lg px-4 py-3 font-bold text-sm transition-all flex items-center gap-2 ml-auto">
                    <i data-lucide="activity" class="w-4 h-4 text-emerald-600"></i>
                    <span>Statistik Akses & Sesi Online</span>
                </a>
            </nav>
        </div>

        <div class="p-6 md:p-8">
            <!-- Skeleton Loader -->
            <div x-show="loading" class="space-y-6">
                <div class="skeleton skeleton-text"></div>
                <div class="skeleton skeleton-text"></div>
                <div class="skeleton skeleton-text short"></div>
            </div>

            <!-- Tab Content -->
            <div x-show="!loading" style="display:none;">
                
                <!-- UMUM -->
                <div x-show="activeTab === 'umum'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-95">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Yayasan</label>
                                <input type="text" x-model="settings.nama_yayasan" class="block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:ring-brand-500 focus:border-brand-500">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Logo URL / Unggah (Maks 200 KB)</label>
                                <input type="text" x-model="settings.logo_url" placeholder="URL Gambar / Path Lokal" class="block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:ring-brand-500 focus:border-brand-500 mb-2">
                                <div class="flex items-center gap-2">
                                    <label for="logoUpload" class="cursor-pointer bg-gray-100 border border-gray-300 hover:bg-gray-200 text-gray-700 px-3 py-1.5 rounded text-sm font-medium transition-colors shrink-0">
                                        Pilih File Lokal
                                    </label>
                                    <button type="button" @click="openGallery()" class="bg-gray-100 border border-gray-300 hover:bg-gray-200 text-gray-700 px-3 py-1.5 rounded text-sm font-medium transition-colors shrink-0">
                                        Galeri Server
                                    </button>
                                    <span class="text-xs text-gray-500 truncate w-32" x-text="logoFileName">Tidak ada file yang dipilih</span>
                                    <input type="file" id="logoUpload" accept="image/png, image/jpeg, image/webp, image/svg+xml" class="hidden" @change="onLogoChange($event)">
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="flex-1">
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Gaya Tampilan Sidebar</label>
                                    <select x-model="settings.logo_display_style" class="block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:ring-brand-500 focus:border-brand-500">
                                        <option value="keduanya">Logo dan Nama Yayasan</option>
                                        <option value="logo_saja">Logo Saja</option>
                                        <option value="nama_saja">Nama Yayasan Saja</option>
                                    </select>
                                </div>
                                <div class="flex-1">
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Latar Belakang Logo</label>
                                    <select x-model="settings.logo_bg_color" class="block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:ring-brand-500 focus:border-brand-500">
                                        <option value="transparent">Transparan (Bawaan)</option>
                                        <option value="white">Putih (Kontras)</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Email Kontak</label>
                                <input type="email" x-model="settings.email" class="block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:ring-brand-500 focus:border-brand-500">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Telepon</label>
                                <input type="text" x-model="settings.telepon" class="block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:ring-brand-500 focus:border-brand-500">
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi Singkat / Visi</label>
                                <textarea x-model="settings.deskripsi_yayasan" rows="4" class="block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:ring-brand-500 focus:border-brand-500"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Lengkap</label>
                                <textarea x-model="settings.alamat" rows="3" class="block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:ring-brand-500 focus:border-brand-500"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ADMINISTRASI -->
                <div x-show="activeTab === 'administrasi'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-95">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <h4 class="text-md font-bold text-gray-800 mb-3 border-b pb-2">Pengaturan Kop Surat</h4>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Yayasan (Kop)</label>
                                <input type="text" x-model="settings.kop_yayasan" placeholder="YAYASAN AT-TAQWA" class="block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:ring-brand-500 focus:border-brand-500">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat (Kop)</label>
                                <textarea x-model="settings.kop_alamat" rows="2" class="block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:ring-brand-500 focus:border-brand-500"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Kontak (Kop)</label>
                                <input type="text" x-model="settings.kop_kontak" placeholder="Telp: 0812... | Email: ..." class="block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:ring-brand-500 focus:border-brand-500">
                            </div>
                        </div>

                        <div class="space-y-4">
                            <h4 class="text-md font-bold text-gray-800 mb-3 border-b pb-2">Penomoran Surat</h4>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Format Penomoran</label>
                                <input type="text" x-model="settings.format_nomor_surat" placeholder="[NOMOR]/[KODE]/YYS/[BULAN]/[TAHUN]" class="block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:ring-brand-500 focus:border-brand-500 font-mono text-sm">
                                <div class="mt-2 text-xs text-gray-500 space-y-1">
                                    <p>Variabel yang tersedia (huruf besar):</p>
                                    <ul class="list-disc pl-4">
                                        <li><code>[NOMOR]</code> : Nomor urut otomatis</li>
                                        <li><code>[KODE]</code> : Kode surat (misal: SK, SP, UDG)</li>
                                        <li><code>[BULAN]</code> : Bulan (angka romawi I - XII)</li>
                                        <li><code>[TAHUN]</code> : Tahun berjalan (misal: 2026)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KEUANGAN -->
                <div x-show="activeTab === 'keuangan'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-95">
                    <div class="w-full space-y-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Rekening Donasi Utama</label>
                            <input type="text" x-model="settings.rekening_donasi" placeholder="Misal: BSI 123456789 a.n Yayasan At-Taqwa" class="block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:ring-brand-500 focus:border-brand-500">
                        </div>
                        
                        <div class="p-6 text-center border-2 border-dashed border-gray-200 rounded-xl bg-gray-50 mt-6">
                            <i data-lucide="lock" class="w-8 h-8 mx-auto text-gray-400 mb-2"></i>
                            <p class="text-sm text-gray-500">Konfigurasi limit anggaran dan persetujuan bertingkat sedang dikembangkan.</p>
                        </div>
                    </div>
                </div>

                <!-- GOOGLE OAUTH SSO INTEGRATION -->
                <div x-show="activeTab === 'oauth'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-95" class="space-y-6">
                    <div class="bg-blue-50 border border-blue-200 p-4 rounded-xl text-blue-900 text-sm space-y-2">
                        <div class="flex items-center gap-2 font-bold">
                            <i data-lucide="info" class="w-5 h-5 text-blue-600"></i>
                            <span>Petunjuk Pengaturan Google OAuth 2.0</span>
                        </div>
                        <p class="text-xs leading-relaxed">
                            Google OAuth 2.0 memungkinkan jamaah dan pengurus masuk secara aman menggunakan akun Google/Gmail mereka tanpa perlu mengingat password tambahan.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-800 mb-1">Google OAuth Client ID</label>
                                <input type="text" x-model="settings.google_client_id" placeholder="1234567890-xxx.apps.googleusercontent.com" class="block w-full border border-gray-300 rounded-lg shadow-sm py-2.5 px-3 focus:ring-brand-500 focus:border-brand-500 font-mono text-xs">
                                <p class="text-xs text-gray-400 mt-1">Client ID resmi yang didapatkan dari Google Cloud Console API & Services.</p>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-800 mb-1">Google OAuth Client Secret (Opsional)</label>
                                <input type="password" x-model="settings.google_client_secret" placeholder="GOCSPX-xxxxxxxxxxxxxxxx" class="block w-full border border-gray-300 rounded-lg shadow-sm py-2.5 px-3 focus:ring-brand-500 focus:border-brand-500 font-mono text-xs">
                                <p class="text-xs text-gray-400 mt-1">Kunci rahasia backend untuk verifikasi payload token.</p>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-5 rounded-xl border border-gray-200 space-y-3">
                            <h5 class="font-bold text-gray-800 text-sm flex items-center gap-2">
                                <i data-lucide="list-checks" class="w-4 h-4 text-brand-600"></i> Parameter Google Console:
                            </h5>
                            <ul class="text-xs text-gray-600 space-y-2 list-disc pl-4">
                                <li>
                                    <strong>Authorized JavaScript Origins:</strong><br>
                                    <code class="bg-gray-200 px-1.5 py-0.5 rounded text-gray-800" x-text="window.location.origin"></code>
                                </li>
                                <li>
                                    <strong>Authorized Redirect URIs:</strong><br>
                                    <code class="bg-gray-200 px-1.5 py-0.5 rounded text-gray-800" x-text="window.location.origin + '/attaqwa/login'"></code>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Gallery Modal -->
    <div x-show="isGalleryOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="isGalleryOpen" x-transition.opacity class="fixed inset-0 bg-gray-900 bg-opacity-50" @click="isGalleryOpen = false"></div>
        <div x-show="isGalleryOpen" x-transition.scale class="bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-[80vh] flex flex-col relative z-10 overflow-hidden">
            <div class="p-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
                <h3 class="font-bold text-lg text-gray-800">Galeri Logo Tersimpan</h3>
                <button type="button" @click="isGalleryOpen = false" class="text-gray-400 hover:text-gray-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div class="p-4 overflow-y-auto flex-1 bg-gray-50">
                <div x-show="galleryLoading" class="text-center py-8">
                    <i data-lucide="loader-2" class="w-8 h-8 animate-spin mx-auto text-brand-500"></i>
                    <p class="mt-2 text-gray-500">Memuat gambar...</p>
                </div>
                <div x-show="!galleryLoading && galleryLogos.length === 0" class="text-center py-8">
                    <p class="text-gray-500">Belum ada logo yang tersimpan di server.</p>
                </div>
                <div x-show="!galleryLoading && galleryLogos.length > 0" class="grid grid-cols-3 sm:grid-cols-4 gap-4">
                    <template x-for="logo in galleryLogos" :key="logo.path">
                        <div @click="selectFromGallery(logo.path)" class="cursor-pointer border-2 border-transparent hover:border-brand-500 rounded-lg overflow-hidden bg-white shadow-sm hover:shadow transition-all group relative aspect-square p-2 flex items-center justify-center" title="Pilih logo ini">
                            <img :src="logo.url" class="max-w-full max-h-full object-contain drop-shadow-sm">
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('settingsData', () => ({
        canManage: <?php echo json_encode(Security::hasPermission('settings', 'manage')); ?>,
        loading: true,
        saving: false,
        activeTab: 'umum',
        isGalleryOpen: false,
        galleryLoading: false,
        galleryLogos: [],
        settings: {
            nama_yayasan: '',
            deskripsi_yayasan: '',
            alamat: '',
            telepon: '',
            email: '',
            logo_url: '',
            rekening_donasi: '',
            kop_yayasan: '',
            kop_alamat: '',
            kop_kontak: '',
            format_nomor_surat: '',
            logo_display_style: 'keduanya',
            logo_bg_color: 'transparent',
            google_client_id: '',
            google_client_secret: ''
        },

        logoFileName: 'Tidak ada file yang dipilih',

        onLogoChange(e) {
            const file = e.target.files[0];
            if (file) {
                if (file.size > 200 * 1024) {
                    Swal.fire('Peringatan', 'Ukuran file melebihi 200 KB', 'warning');
                    e.target.value = '';
                    this.logoFileName = 'Tidak ada file yang dipilih';
                    return;
                }
                this.logoFileName = file.name;
            } else {
                this.logoFileName = 'Tidak ada file yang dipilih';
            }
        },

        async openGallery() {
            this.isGalleryOpen = true;
            this.galleryLoading = true;
            try {
                const res = await api.get('settings/list_logos');
                if (res.status === 'success') {
                    this.galleryLogos = res.data;
                }
            } catch(e) {} finally {
                this.galleryLoading = false;
                setTimeout(() => lucide.createIcons(), 50);
            }
        },

        selectFromGallery(path) {
            this.settings.logo_url = path;
            this.logoFileName = 'Menggunakan dari Galeri';
            // clear the file input
            const fileInput = document.getElementById('logoUpload');
            if(fileInput) fileInput.value = '';
            this.isGalleryOpen = false;
        },

        async loadSettings() {
            try {
                const res = await api.get('settings/load');
                if (res.status === 'success') {
                    // Merge loaded settings into local state
                    this.settings = { ...this.settings, ...res.data };
                }
            } catch(e) {} finally {
                this.loading = false;
            }
        },

        async saveSettings() {
            this.saving = true;
            try {
                const formData = new FormData();
                formData.append('csrf_token', api.csrfToken);
                
                for (const key in this.settings) {
                    formData.append(key, this.settings[key]);
                }

                const fileInput = document.getElementById('logoUpload');
                if (fileInput && fileInput.files[0]) {
                    formData.append('logo_file', fileInput.files[0]);
                }

                const response = await fetch((typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/api/settings/save', {
                    method: 'POST',
                    body: formData
                });
                
                const res = await response.json();
                
                if (!response.ok) {
                    throw new Error(res.message || 'Gagal menyimpan pengaturan');
                }

                if (res.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Pengaturan Disimpan',
                        text: 'Tampilan global yayasan telah diperbarui!',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload(); // Reload to reflect changes globally in PHP
                    });
                }
            } catch(e) {
                Swal.fire('Error', e.message, 'error');
            } finally {
                this.saving = false;
            }
        }
    }));
});
</script>
