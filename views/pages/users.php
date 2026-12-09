<div class="space-y-6" x-data="usersData()" x-init="initData()">
    
    <!-- Header Page Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-gray-200/60 pb-5" data-aos="fade-down">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-brand-600 uppercase tracking-wider mb-1">
                <i data-lucide="shield-check" class="w-4 h-4"></i> Organ & Data Jamaah Yayasan Attaqwa
            </div>
            <h2 class="text-2xl font-bold text-gray-900 tracking-tight" x-text="isEditSelf ? 'Edit Profil & Identitas Diri Saya' : (viewMode === 'list' ? 'Manajemen Pengguna & Sosial Ekonomi Jamaah' : (isEdit ? 'Edit Profil Pengguna' : 'Tambah Pengguna Baru'))"></h2>
            <p class="text-sm text-gray-500 mt-0.5" x-text="isEditSelf ? 'Lengkapi dan perbarui data identitas pribadi, kontak, domisili, dan otentikasi akun Anda.' : (viewMode === 'list' ? 'Kelola akun otentikasi, peran organ yayasan, profil sosial ekonomi jamaah, dan catatan internal pengurus.' : 'Lengkapi data identitas, otentikasi Google/Sistem, profil ekonomi, serta catatan khusus pengurus.')"></p>
        </div>

        <div class="flex flex-wrap gap-2">
            <!-- Action Buttons for List View -->
            <template x-if="viewMode === 'list' && canManageUsers">
                <div class="flex items-center gap-2">
                    <?php if (($_SESSION['role'] ?? '') === 'superadmin'): ?>
                    <a href="<?= BASE_URL ?>/roles" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl flex items-center gap-2 text-sm font-medium transition-all shadow-sm">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                        <span class="hidden sm:inline">Kelola Hak Akses Role</span>
                    </a>
                    <?php endif; ?>
                    <button @click="openImportModal()" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-4 py-2 rounded-xl flex items-center gap-2 text-sm font-medium transition-all shadow-sm">
                        <i data-lucide="upload" class="w-4 h-4"></i>
                        <span class="hidden sm:inline">Import CSV</span>
                    </button>
                    <button @click="openCreateForm()" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2.5 rounded-xl flex items-center gap-2 text-sm font-semibold transition-all shadow-md shadow-brand-500/20">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                        <span>Tambah Pengguna</span>
                    </button>
                </div>
            </template>

            <!-- Action Button for Form View -->
            <template x-if="viewMode === 'form'">
                <button @click="switchToList()" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 px-4 py-2.5 rounded-xl flex items-center gap-2 text-sm font-medium transition-all shadow-sm">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span x-text="canManageUsers ? 'Kembali ke Daftar Pengguna' : 'Kembali ke Dashboard'"></span>
                </button>
            </template>
        </div>
    </div>

    <!-- VIEW MODE 1: DAFTAR PENGGUNA (TABEL & KPI) -->
    <div x-show="viewMode === 'list'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6">
        
        <!-- Quick Stats Summary Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-xs font-medium text-gray-400 block uppercase">Total Jamaah</span>
                    <span class="text-2xl font-bold text-gray-800" x-text="stats.total">0</span>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                    <i data-lucide="heart-handshake" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-xs font-medium text-gray-400 block uppercase">Muzakki / Donatur</span>
                    <span class="text-2xl font-bold text-gray-800" x-text="stats.muzakki">0</span>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                    <i data-lucide="hand-heart" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-xs font-medium text-gray-400 block uppercase">Mustahik Penerima</span>
                    <span class="text-2xl font-bold text-gray-800" x-text="stats.mustahik">0</span>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                    <i data-lucide="award" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-xs font-medium text-gray-400 block uppercase">Organ Yayasan</span>
                    <span class="text-2xl font-bold text-gray-800" x-text="stats.organ">0</span>
                </div>
            </div>
        </div>

        <!-- Filter Controls & Data Table Container -->
        <div class="glass p-6 rounded-2xl shadow-sm border border-gray-100 space-y-4">
            
            <!-- Table Header Filters -->
            <div class="flex flex-col sm:flex-row justify-between gap-3 pb-2 border-b border-gray-100">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-semibold text-gray-700">Filter Status Ekonomi:</span>
                    <select x-model="filterStatus" @change="applyFilter()" class="border border-gray-300 rounded-lg text-xs py-1.5 px-3 bg-white focus:ring-brand-500 focus:border-brand-500">
                        <option value="">Semua Status</option>
                        <option value="Muzakki">Muzakki</option>
                        <option value="Munfiq">Munfiq</option>
                        <option value="Mustahik">Mustahik</option>
                    </select>
                </div>
                <div class="text-xs text-gray-400 self-center">
                    Menampilkan data pengguna terintegrasi sosial ekonomi & catatan pengurus
                </div>
            </div>

            <!-- Loading Spinner Skeleton -->
            <div x-show="loading" class="space-y-4 py-6">
                <div class="skeleton skeleton-text h-8 w-full"></div>
                <div class="skeleton skeleton-text h-8 w-full"></div>
                <div class="skeleton skeleton-text h-8 w-full"></div>
            </div>

            <!-- Data Table -->
            <div x-show="!loading" style="display: none;" class="overflow-x-auto w-full">
                <table id="usersTable" class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/70 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                            <th class="px-5 py-3.5 font-semibold rounded-tl-xl" width="4%">No</th>
                            <th class="px-5 py-3.5 font-semibold">Pengguna & Demografi</th>
                            <th class="px-5 py-3.5 font-semibold">Kontak & NIK</th>
                            <th class="px-5 py-3.5 font-semibold">Peran Organ</th>
                            <th class="px-5 py-3.5 font-semibold">Status Ekonomi & Mustahik</th>
                            <th class="px-5 py-3.5 font-semibold">Catatan Pengurus</th>
                            <th class="px-5 py-3.5 font-semibold text-center rounded-tr-xl" width="12%">Aksi (CRUD)</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- VIEW MODE 2: FORM CRUD PENGGUNA (LANGSUNG DITERAPKAN DI HALAMAN / BUKAN MODAL) -->
    <div x-show="viewMode === 'form'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-98" x-transition:enter-end="opacity-100 scale-100" style="display: none;" class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        
        <div class="bg-gradient-to-r from-brand-700 via-brand-600 to-indigo-700 px-6 py-4 text-white flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur flex items-center justify-center text-white">
                    <i data-lucide="user-cog" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-bold text-lg leading-tight" x-text="isEditSelf ? 'Edit Profil & Identitas Saya' : (isEdit ? 'Edit Form Pengguna: ' + (formData.full_name || formData.username) : 'Form Pengisian Data Pengguna Baru')"></h3>
                    <p class="text-xs text-brand-100">Pengisian terintegrasi skema sosial ekonomi, Organ Yayasan, & Catatan Khusus Pengurus</p>
                </div>
            </div>
            <span class="text-xs bg-white/20 px-3 py-1 rounded-full text-white font-medium" x-text="isEditSelf ? 'Mode Profil Saya' : (isEdit ? 'Mode Edit Langsung' : 'Mode Tambah Baru')"></span>
        </div>

        <form @submit.prevent="saveData" class="p-6 sm:p-8 space-y-8">
            
            <!-- SECTION A: INFORMASI AKUN & OTENTIKASI -->
            <div class="space-y-4 bg-gray-50/70 p-5 sm:p-6 rounded-2xl border border-gray-200/80">
                <div class="flex items-center gap-2 pb-2 border-b border-gray-200 text-brand-700">
                    <i data-lucide="key-round" class="w-5 h-5"></i>
                    <h4 class="font-bold text-base text-gray-900">A. Akses Akun & Otentikasi Google / Sistem</h4>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Username <span class="text-red-500">*</span>
                        </label>
                        <input id="username_input" type="text" x-model="formData.username" required placeholder="Contoh: ahmad_attaqwa" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors font-bold text-gray-900 bg-white">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Alamat Email (Google OAuth)</span>
                            <span x-show="isEdit && !formData.email" class="inline-flex items-center gap-1 text-[11px] font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200 cursor-pointer" onclick="document.getElementById('email_input').focus()">⚠️ Belum diisi</span>
                        </label>
                        <input id="email_input" type="email" x-model="formData.email" placeholder="contoh: user@gmail.com" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors bg-white">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Google Sub ID (OAuth)</span>
                            <span x-show="isEdit && !formData.google_id" class="text-[11px] font-normal text-gray-400">(Belum terhubung)</span>
                        </label>
                        <input id="google_id_input" type="text" x-model="formData.google_id" :disabled="userRole !== 'superadmin'" placeholder="ID Otentikasi Google" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors bg-gray-50/70 disabled:bg-gray-100 disabled:text-gray-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Password 
                            <span x-show="isEdit" class="text-xs font-normal text-gray-400">(Biarkan kosong jika tidak diubah)</span>
                            <span x-show="!isEdit" class="text-red-500">*</span>
                        </label>
                        <input type="password" x-model="formData.password" :required="!isEdit" placeholder="••••••••" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors bg-white">
                    </div>

                    <div x-show="isPengurusUser">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Peran Hak Akses System / Organ <span class="text-red-500">*</span>
                        </label>
                        <select x-model="formData.role" :disabled="formData.id == currentUserId && userRole !== 'superadmin'" :required="isPengurusUser" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors font-semibold disabled:bg-gray-100 disabled:text-gray-500">
                            <option value="" disabled>Pilih Hak Akses / Role</option>
                            <template x-for="r in rolesList" :key="r.role_name">
                                <option :value="r.role_name" x-text="r.role_name + (['pembina','pengurus','pengawas'].includes(r.role_name) ? ' [Organ Yayasan]' : '')"></option>
                            </template>
                        </select>
                        <span x-show="formData.id == currentUserId && userRole !== 'superadmin'" class="text-[11px] font-medium text-amber-700 block mt-1">🔒 Perubahan role diri sendiri hanya dapat dilakukan oleh Superadmin</span>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Avatar / Foto Profile (URL)</span>
                            <span x-show="isEdit && !formData.avatar_url" class="text-[11px] font-normal text-gray-400">(Belum ada URL)</span>
                        </label>
                        <input id="avatar_url_input" type="url" x-model="formData.avatar_url" placeholder="https://..." class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors bg-white">
                    </div>
                </div>
            </div>

            <!-- SECTION B: DEMOGRAFI & DATA PRIBADI JAMAAH -->
            <div class="space-y-4 bg-gray-50/70 p-5 sm:p-6 rounded-2xl border border-gray-200/80">
                <div class="flex items-center gap-2 pb-2 border-b border-gray-200 text-brand-700">
                    <i data-lucide="id-card" class="w-5 h-5"></i>
                    <h4 class="font-bold text-base text-gray-900">B. Demografi & Data Identitas Jamaah</h4>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Nama Lengkap (Sesuai KTP)</span>
                            <span x-show="isEdit && !formData.full_name" class="inline-flex items-center gap-1 text-[11px] font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200 cursor-pointer" onclick="document.getElementById('full_name_input').focus()">⚠️ Belum diisi</span>
                        </label>
                        <input id="full_name_input" type="text" x-model="formData.full_name" placeholder="Contoh: H. Ahmad Subardjo" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors font-medium bg-white">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>NIK (16 Digit KTP)</span>
                            <span x-show="isEdit && !formData.nik" class="inline-flex items-center gap-1 text-[11px] font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200 cursor-pointer" onclick="document.getElementById('nik_input').focus()">⚠️ Belum diisi</span>
                        </label>
                        <input id="nik_input" type="text" x-model="formData.nik" maxlength="16" placeholder="3201..." class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors font-mono bg-white">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Nomor Telepon / WhatsApp</span>
                            <span x-show="isEdit && !formData.phone_number" class="inline-flex items-center gap-1 text-[11px] font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200 cursor-pointer" onclick="document.getElementById('phone_input').focus()">⚠️ Belum ada</span>
                        </label>
                        <input id="phone_input" type="text" x-model="formData.phone_number" placeholder="0812..." class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors font-medium bg-white">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Tanggal Lahir</span>
                            <span x-show="isEdit && !formData.birth_date" class="text-[11px] font-normal text-gray-400">(Belum diisi)</span>
                        </label>
                        <input id="birth_date_input" type="date" x-model="formData.birth_date" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors bg-white">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Jenis Kelamin</span>
                            <span x-show="isEdit && !formData.gender" class="text-[11px] font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded">⚠️ Pilih</span>
                        </label>
                        <select id="gender_input" x-model="formData.gender" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Status Pernikahan</span>
                            <span x-show="isEdit && !formData.marital_status" class="text-[11px] font-normal text-gray-400">(Belum dipilih)</span>
                        </label>
                        <select id="marital_status_input" x-model="formData.marital_status" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors">
                            <option value="">Pilih Status</option>
                            <option value="Belum Menikah">Belum Menikah</option>
                            <option value="Menikah">Menikah</option>
                            <option value="Janda/Duda">Janda/Duda</option>
                        </select>
                    </div>

                    <!-- ALAMAT SESUAI KK & DOMISILI -->
                    <div class="md:col-span-3">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Alamat Sesuai KK (Kartu Keluarga)</span>
                            <span x-show="isEdit && !formData.address_kk" class="inline-flex items-center gap-1 text-[11px] font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200 cursor-pointer" onclick="document.getElementById('address_kk_input')?.focus()">⚠️ Belum ada Alamat KK</span>
                        </label>
                        <textarea id="address_kk_input" x-model="formData.address_kk" rows="2" placeholder="Masukkan alamat lengkap sesuai dokumen Kartu Keluarga..." class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors bg-white"></textarea>
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Alamat Domisili (Tempat Tinggal Saat Ini)</span>
                            <span x-show="isEdit && !formData.address_domicile" class="inline-flex items-center gap-1 text-[11px] font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200 cursor-pointer" onclick="document.getElementById('address_domicile_input')?.focus()">⚠️ Belum ada Domisili</span>
                        </label>
                        <textarea id="address_domicile_input" x-model="formData.address_domicile" rows="2" placeholder="Masukkan alamat domisili tempat tinggal saat ini..." class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors bg-white"></textarea>
                    </div>

                    <!-- RINCIAN WILAYAH: RT, RW, KELURAHAN, KECAMATAN, KABUPATEN/KOTA -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>RT</span>
                            <span x-show="isEdit && !formData.rt" class="text-[11px] font-normal text-gray-400">(Belum diisi)</span>
                        </label>
                        <input id="rt_input" type="text" x-model="formData.rt" placeholder="Contoh: 001" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors bg-white">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>RW</span>
                            <span x-show="isEdit && !formData.rw" class="text-[11px] font-normal text-gray-400">(Belum diisi)</span>
                        </label>
                        <input id="rw_input" type="text" x-model="formData.rw" placeholder="Contoh: 005" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors bg-white">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Kelurahan / Desa</span>
                            <span x-show="isEdit && !formData.kelurahan" class="text-[11px] font-normal text-gray-400">(Belum diisi)</span>
                        </label>
                        <input id="kelurahan_input" type="text" x-model="formData.kelurahan" placeholder="Contoh: Palem Pertiwi" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors bg-white">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Kecamatan</span>
                            <span x-show="isEdit && !formData.kecamatan" class="text-[11px] font-normal text-gray-400">(Belum diisi)</span>
                        </label>
                        <input id="kecamatan_input" type="text" x-model="formData.kecamatan" placeholder="Contoh: Menganti" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors bg-white">
                    </div>

                    <div class="md:col-span-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Kabupaten / Kota</span>
                            <span x-show="isEdit && !formData.kabupaten_kota" class="text-[11px] font-normal text-gray-400">(Belum diisi)</span>
                        </label>
                        <input id="kabupaten_kota_input" type="text" x-model="formData.kabupaten_kota" placeholder="Contoh: Kabupaten Gresik" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors bg-white">
                    </div>

                    <!-- SOCIAL DEMOGRAPHIC FIELDS IN SECTION B -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Pendidikan Terakhir</span>
                            <span x-show="isEdit && !formData.education_last" class="text-[11px] font-normal text-gray-400">(Belum dipilih)</span>
                        </label>
                        <select x-model="formData.education_last" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-brand-500">
                            <option value="">Pilih Pendidikan</option>
                            <option value="SD">SD/MI</option>
                            <option value="SMP">SMP/MTs</option>
                            <option value="SMA/SMK">SMA/SMK/MA</option>
                            <option value="D3">Diploma 3 (D3)</option>
                            <option value="S1">Sarjana (S1)</option>
                            <option value="S2">Magister (S2)</option>
                            <option value="S3">Doktor (S3)</option>
                            <option value="Tidak Sekolah">Tidak Sekolah</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Pekerjaan / Profesi</span>
                            <span x-show="isEdit && !formData.profession" class="text-[11px] font-normal text-gray-400">(Belum diisi)</span>
                        </label>
                        <input id="profession_input" type="text" x-model="formData.profession" placeholder="Contoh: Karyawan Swasta, Guru" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 bg-white">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Kisaran Penghasilan per Bulan</span>
                            <span x-show="isEdit && !formData.income_range" class="text-[11px] font-normal text-gray-400">(Belum dipilih)</span>
                        </label>
                        <select x-model="formData.income_range" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-brand-500">
                            <option value="">Pilih Rentang Penghasilan</option>
                            <option value="< 1 Juta">&lt; Rp 1.000.000</option>
                            <option value="1 - 3 Juta">Rp 1.000.000 - Rp 3.000.000</option>
                            <option value="3 - 5 Juta">Rp 3.000.000 - Rp 5.000.000</option>
                            <option value="5 - 10 Juta">Rp 5.000.000 - Rp 10.000.000</option>
                            <option value="> 10 Juta">&gt; Rp 10.000.000</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Jumlah Tanggungan Keluarga</label>
                        <input type="number" min="0" x-model="formData.dependent_count" placeholder="0" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 font-bold bg-white">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Status Kepemilikan Rumah</span>
                            <span x-show="isEdit && !formData.house_ownership" class="text-[11px] font-normal text-gray-400">(Belum dipilih)</span>
                        </label>
                        <select x-model="formData.house_ownership" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-brand-500">
                            <option value="">Pilih Status Rumah</option>
                            <option value="Milik Sendiri">Milik Sendiri</option>
                            <option value="Sewa/Kontrak">Sewa / Kontrak</option>
                            <option value="Numpang/Menumpang">Numpang / Keluarga</option>
                            <option value="Rumah Dinas">Rumah Dinas</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- SECTION C: PROFIL SOSIAL EKONOMI (HANYA UNTUK PENGURUS & AMIL) -->
            <div x-show="isPengurusUser" x-transition class="space-y-4 bg-emerald-50/40 p-5 sm:p-6 rounded-2xl border border-emerald-100">
                <div class="flex items-center gap-2 pb-2 border-b border-emerald-200/60 text-emerald-800">
                    <i data-lucide="coins" class="w-5 h-5"></i>
                    <h4 class="font-bold text-base text-gray-900">C. Profil Klasifikasi Sosial Ekonomi (Muzakki / Munfiq / Mustahik)</h4>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Status Sosial Ekonomi <span class="text-red-500">*</span>
                        </label>
                        <select x-model="formData.socio_economic_status" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors font-bold">
                            <option value="Muzakki">Muzakki (Wajib Zakat)</option>
                            <option value="Munfiq">Munfiq (Pemberi Infaq/Sedekah)</option>
                            <option value="Mustahik">Mustahik (Penerima Manfaat)</option>
                        </select>
                    </div>

                    <!-- Kategori Mustahik (Muncul Kondisional Jika Status Ekonomi Mustahik) -->
                    <div x-show="formData.socio_economic_status === 'Mustahik'" x-transition class="md:col-span-2 bg-amber-50/80 p-3.5 rounded-xl border border-amber-200">
                        <label class="block text-sm font-bold text-amber-900 mb-1.5 flex items-center justify-between">
                            <span>Kategori Mustahik 8 Asnaf (Khusus Mustahik) <span class="text-red-500">*</span></span>
                            <span x-show="isEdit && !formData.mustahik_category" class="text-[11px] font-bold text-red-600 bg-white px-2 py-0.5 rounded border border-red-300">⚠️ Wajib Pilih 8 Asnaf</span>
                        </label>
                        <select x-model="formData.mustahik_category" :required="formData.socio_economic_status === 'Mustahik'" class="w-full border border-amber-300 rounded-lg px-4 py-2 text-sm bg-white text-gray-800 focus:ring-2 focus:ring-amber-500 font-semibold">
                            <option value="">-- Pilih 8 Asnaf Mustahik --</option>
                            <option value="Fakir">Fakir (Tidak Memiliki Harta/Penghasilan Cukup)</option>
                            <option value="Miskin">Miskin (Memiliki Harta tapi Tidak Mencukupi Kebutuhan Pokok)</option>
                            <option value="Amil">Amil (Pengelola Penyaluran ZIS Yayasan)</option>
                            <option value="Mualaf">Mualaf (Orang yang Baru Masuk Islam)</option>
                            <option value="Riqab">Riqab (Memerdekakan Hamba/Pemberekonomian)</option>
                            <option value="Gharim">Gharim (Orang Terbelit Hutang Kebutuhan Pokok)</option>
                            <option value="Fisabilillah">Fisabilillah (Pejuang di Jalan Allah/Pendidikan Islam)</option>
                            <option value="Ibnu Sabil">Ibnu Sabil (Musafir Kehabisan Bekal/Pendidikan)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- SECTION D: CATATAN KETERANGAN CUSTOM KHUSUS KETUA & SUPERADMIN -->
            <div x-show="isKetuaUser" x-transition class="space-y-4 bg-indigo-50/50 p-5 sm:p-6 rounded-2xl border border-indigo-100">
                <div class="flex items-center justify-between pb-2 border-b border-indigo-200/60">
                    <div class="flex items-center gap-2 text-indigo-900">
                        <i data-lucide="notebook-pen" class="w-5 h-5 text-indigo-600"></i>
                        <h4 class="font-bold text-base">D. Keterangan Custom Internal Pengurus</h4>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-1 flex items-center justify-between">
                        <span>Catatan & Keterangan Pengurus Yayasan</span>
                    </label>
                    <p class="text-xs text-gray-500 mb-2">Catatan internal ini dikelola secara terbatas oleh Ketua Yayasan & Superadmin mengenai rekam jejak, bantuan rutin, atau verifikasi lapangan.</p>
                    
                    <textarea id="admin_notes_input" x-model="formData.admin_notes" rows="3" placeholder="Masukkan catatan pengurus mengenai rekam jejak, bantuan rutin, atau verifikasi lapangan..." class="w-full border border-indigo-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 bg-white shadow-sm transition-colors font-medium text-gray-900"></textarea>
                </div>
            </div>

            <!-- Form Action Footer -->
            <div class="pt-6 border-t border-gray-100 flex items-center justify-end gap-3">
                <button type="button" @click="switchToList()" class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 text-sm font-semibold transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-7 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-bold shadow-md shadow-brand-500/20 transition-all flex items-center gap-2" :disabled="saving">
                    <i data-lucide="save" class="w-4 h-4" x-show="!saving"></i>
                    <span x-show="!saving" x-text="isEdit ? 'Simpan Perubahan Pengguna' : 'Daftarkan Pengguna Baru'"></span>
                    <span x-show="saving">Menyimpan Ke Database...</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Import CSV Modal -->
    <div x-show="isImportModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="isImportModalOpen" x-transition.opacity class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="closeImportModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="isImportModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" class="inline-block align-bottom bg-white rounded-2xl text-left shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full overflow-hidden">
                
                <form @submit.prevent="importData">
                    <div class="bg-white px-6 pt-6 pb-4">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                <i data-lucide="file-spreadsheet" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Import Pengguna via CSV</h3>
                                <p class="text-xs text-gray-500">Unggah berkas CSV berisi data jamaah atau pengurus</p>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="p-4 bg-blue-50/80 border border-blue-100 rounded-xl text-xs text-blue-900 space-y-2">
                                <p><strong>Petunjuk Format CSV:</strong></p>
                                <ul class="list-disc pl-4 space-y-1">
                                    <li>Kolom wajib: <code>username, password, role</code>.</li>
                                    <li>Kolom opsional: <code>full_name, email, nik, phone_number, socio_economic_status, mustahik_category, admin_notes</code>.</li>
                                </ul>
                                <div class="pt-1">
                                    <a href="<?= BASE_URL ?>/api/users/download_template" class="inline-flex items-center gap-1.5 text-blue-700 font-bold hover:underline">
                                        <i data-lucide="download" class="w-3.5 h-3.5"></i> Unduh Template CSV Resmi
                                    </a>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Pilih Berkas CSV</label>
                                <input type="file" id="importFile" accept=".csv" required class="block w-full border border-gray-300 rounded-xl py-2 px-3 text-xs text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-3 flex justify-end gap-2 border-t border-gray-100">
                        <button type="button" @click="closeImportModal()" class="px-4 py-2 border border-gray-300 rounded-xl text-xs font-semibold text-gray-700 hover:bg-gray-100">Batal</button>
                        <button type="submit" class="px-5 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-xl text-xs font-bold shadow-sm" :disabled="importing">
                            <span x-show="!importing">Mulai Unggah</span>
                            <span x-show="importing">Memproses CSV...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    let dtTable = null;
    
    Alpine.data('usersData', () => ({
        loading: true,
        saving: false,
        importing: false,
        viewMode: 'list', // 'list' or 'form'
        isImportModalOpen: false,
        isEdit: false,
        isEditSelf: false,
        filterStatus: '',
        currentUserId: <?= (int)($_SESSION['user_id'] ?? 0) ?>,
        userRole: <?php echo json_encode(strtolower($_SESSION['role'] ?? '')); ?>,
        canManageUsers: <?php echo json_encode(Security::hasPermission('users', 'view') || in_array(strtolower($_SESSION['role'] ?? ''), ['superadmin', 'admin', 'pembina', 'pengurus', 'pengawas', 'ketua', 'sekretaris', 'bendahara'])); ?>,
        isPengurusUser: <?php echo json_encode(in_array(strtolower($_SESSION['role'] ?? ''), ['superadmin', 'admin', 'pembina', 'pengurus', 'pengawas', 'ketua', 'sekretaris', 'bendahara'])); ?>,
        isKetuaUser: <?php echo json_encode(in_array(strtolower($_SESSION['role'] ?? ''), ['superadmin', 'ketua'])); ?>,
        stats: {
            total: 0,
            muzakki: 0,
            mustahik: 0,
            organ: 0
        },
        
        formData: {
            id: null,
            username: '',
            email: '',
            google_id: '',
            password: '',
            role: 'anggota',
            full_name: '',
            avatar_url: '',
            phone_number: '',
            nik: '',
            birth_date: '',
            gender: '',
            address_kk: '',
            address_domicile: '',
            rt: '',
            rw: '',
            kelurahan: '',
            kecamatan: '',
            kabupaten_kota: '',
            marital_status: '',
            education_last: '',
            profession: '',
            income_range: '',
            dependent_count: 0,
            socio_economic_status: 'Muzakki',
            mustahik_category: '',
            house_ownership: '',
            admin_notes: ''
        },

        initData() {
            this.fetchRoles();
            
            const urlParams = new URLSearchParams(window.location.search);
            const isEditSelfParam = urlParams.get('edit_self') === '1';

            if (!this.canManageUsers || isEditSelfParam) {
                this.isEditSelf = true;
                if (this.currentUserId > 0) {
                    this.openEditForm(this.currentUserId);
                }
            } else {
                $(document).ready(() => {
                    this.initDataTable();
                });
            }

            window.editUserDirect = (id) => this.openEditForm(id);
            window.deleteUserDirect = (id) => this.deleteData(id);
        },

        async fetchRoles() {
            try {
                const res = await api.get('roles/list');
                if (res.status === 'success' || res.data) {
                    this.rolesList = res.data;
                }
            } catch(e) {}
        },

        initDataTable() {
            const self = this;
            if (dtTable) {
                try { dtTable.destroy(); } catch(e) {}
            }
            dtTable = $('#usersTable').DataTable({
                ajax: {
                    url: (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/api/users/list',
                    dataSrc: (json) => {
                        const list = (json && json.data) ? json.data : [];
                        self.rawUsersData = list;
                        self.calculateStats(list);
                        self.loading = false;
                        return list;
                    }
                },
                columns: [
                    { data: null, render: (data, type, row, meta) => meta.row + 1 },
                    { 
                        data: null,
                        render: (data, type, row) => {
                            const u = row || data || {};
                            const name = u.full_name || u.username || 'User';
                            const email = u.email ? `<div class="text-xs text-gray-500">${u.email}</div>` : '';
                            const uname = u.username ? `@${u.username}` : '';
                            const initials = (name || 'US').substring(0, 2).toUpperCase();
                            return `
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-brand-100 text-brand-700 font-bold flex items-center justify-center text-xs">
                                        ${initials}
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900">${name}</div>
                                        <div class="text-xs text-gray-400">${uname}</div>
                                        ${email}
                                    </div>
                                </div>
                            `;
                        }
                    },
                    { 
                        data: null,
                        render: (data, type, row) => {
                            const u = row || data || {};
                            const phone = u.phone_number || '-';
                            const nik = u.nik ? `<div class="text-xs text-gray-400 font-mono">NIK: ${u.nik}</div>` : '';
                            return `<div><span class="text-xs text-gray-700 font-medium">${phone}</span>${nik}</div>`;
                        }
                    },
                    { 
                        data: 'role',
                        render: data => {
                            const r = data || 'anggota';
                            const isOrgan = ['pembina', 'pengurus', 'pengawas'].includes(r.toLowerCase());
                            const color = isOrgan ? 'bg-indigo-100 text-indigo-800 border-indigo-200' : 'bg-gray-100 text-gray-700 border-gray-200';
                            return `<span class="px-2.5 py-1 text-xs font-semibold rounded-full border capitalize ${color}">${r}</span>`;
                        }
                    },
                    {
                        data: null,
                        render: (data, type, row) => {
                            const u = row || data || {};
                            const status = u.socio_economic_status || 'Muzakki';
                            let badge = '';
                            if (status === 'Mustahik') {
                                const cat = u.mustahik_category ? ` (${u.mustahik_category})` : '';
                                badge = `<span class="px-2.5 py-1 bg-amber-100 text-amber-800 border border-amber-200 text-xs font-bold rounded-full">Mustahik${cat}</span>`;
                            } else if (status === 'Munfiq') {
                                badge = `<span class="px-2.5 py-1 bg-blue-100 text-blue-800 border border-blue-200 text-xs font-bold rounded-full">Munfiq</span>`;
                            } else {
                                badge = `<span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold rounded-full">Muzakki</span>`;
                            }
                            return badge;
                        }
                    },
                    {
                        data: 'admin_notes',
                        render: data => {
                            if (!data) return `<span class="text-xs text-gray-300 italic">-</span>`;
                            return `<div class="text-xs text-gray-600 max-w-xs truncate bg-indigo-50/50 p-1.5 rounded border border-indigo-100/60" title="${data}">${data}</div>`;
                        }
                    },
                    { 
                        data: 'id', 
                        className: 'text-center',
                        render: function(data) {
                            return `
                                <div class="flex items-center justify-center gap-1">
                                    <button onclick="editUserDirect(${data})" class="px-3 py-1.5 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-lg text-xs font-semibold transition-colors flex items-center gap-1" title="Edit Pengguna Langsung">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5 inline"></i> Edit
                                    </button>
                                    <button onclick="deleteUserDirect(${data})" class="px-2 py-1.5 text-red-600 hover:bg-red-50 rounded-lg text-xs font-semibold transition-colors" title="Hapus">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5 inline"></i>
                                    </button>
                                </div>
                            `;
                        }
                    }
                ],
                drawCallback: function() {
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                },
                initComplete: () => {
                    self.loading = false;
                }
            });
        },

        calculateStats(list) {
            this.stats.total = list.length;
            this.stats.muzakki = list.filter(u => !u.socio_economic_status || u.socio_economic_status === 'Muzakki' || u.socio_economic_status === 'Munfiq').length;
            this.stats.mustahik = list.filter(u => u.socio_economic_status === 'Mustahik').length;
            this.stats.organ = list.filter(u => ['pembina', 'pengurus', 'pengawas'].includes((u.role||'').toLowerCase())).length;
        },

        applyFilter() {
            if (!dtTable) return;
            if (this.filterStatus) {
                dtTable.column(4).search(this.filterStatus).draw();
            } else {
                dtTable.column(4).search('').draw();
            }
        },

        openCreateForm() {
            this.resetForm();
            this.isEdit = false;
            this.viewMode = 'form';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        async openEditForm(id) {
            try {
                const res = await api.get(`users/get?id=${id}`);
                if (res.status === 'success' && res.data) {
                    const u = res.data;
                    this.formData = {
                        id: u.id,
                        username: u.username || '',
                        email: u.email || '',
                        google_id: u.google_id || '',
                        password: '', // Kosongkan password saat edit
                        role: u.role || 'anggota',
                        full_name: u.full_name || '',
                        avatar_url: u.avatar_url || '',
                        phone_number: u.phone_number || '',
                        nik: u.nik || '',
                        birth_date: u.birth_date || '',
                        gender: u.gender || '',
                        address_kk: u.address_kk || u.address_domicile || '',
                        address_domicile: u.address_domicile || '',
                        rt: u.rt || '',
                        rw: u.rw || '',
                        kelurahan: u.kelurahan || '',
                        kecamatan: u.kecamatan || '',
                        kabupaten_kota: u.kabupaten_kota || '',
                        marital_status: u.marital_status || '',
                        education_last: u.education_last || '',
                        profession: u.profession || '',
                        income_range: u.income_range || '',
                        dependent_count: u.dependent_count || 0,
                        socio_economic_status: u.socio_economic_status || 'Muzakki',
                        mustahik_category: u.mustahik_category || '',
                        house_ownership: u.house_ownership || '',
                        admin_notes: u.admin_notes || ''
                    };
                    this.isEdit = true;
                    this.viewMode = 'form'; // LANGSUNG BUKA HALAMAN FORM, BUKAN MODAL!
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            } catch(e) {
                Swal.fire('Error', 'Gagal memuat detail data pengguna', 'error');
            }
        },

        switchToList() {
            if (!this.canManageUsers || (this.isEditSelf && !this.canManageUsers)) {
                window.location.href = (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/dashboard';
                return;
            }
            this.isEditSelf = false;
            this.viewMode = 'list';
            if (dtTable) dtTable.ajax.reload(null, false);
        },

        openImportModal() {
            this.isImportModalOpen = true;
            const fileInput = document.getElementById('importFile');
            if (fileInput) fileInput.value = '';
        },

        closeImportModal() {
            this.isImportModalOpen = false;
        },

        resetForm() {
            this.formData = {
                id: null,
                username: '',
                email: '',
                google_id: '',
                password: '',
                role: 'anggota',
                full_name: '',
                avatar_url: '',
                phone_number: '',
                nik: '',
                birth_date: '',
                gender: '',
                address_kk: '',
                address_domicile: '',
                rt: '',
                rw: '',
                kelurahan: '',
                kecamatan: '',
                kabupaten_kota: '',
                marital_status: '',
                education_last: '',
                profession: '',
                income_range: '',
                dependent_count: 0,
                socio_economic_status: 'Muzakki',
                mustahik_category: '',
                house_ownership: '',
                admin_notes: ''
            };
        },

        async saveData() {
            this.saving = true;
            try {
                const res = await api.post('users/save', this.formData);
                if (res.status === 'success') {
                    Swal.fire({ 
                        icon: 'success', 
                        title: this.isEditSelf ? 'Profil Berhasil Diperbarui' : 'Berhasil Disimpan', 
                        text: res.message, 
                        timer: 1800, 
                        showConfirmButton: false 
                    });
                    if (!this.canManageUsers) {
                        setTimeout(() => { window.location.href = (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/dashboard'; }, 1800);
                    } else {
                        this.switchToList();
                    }
                } else {
                    Swal.fire('Gagal Menyimpan!', res.message, 'error');
                }
            } catch (e) {
                Swal.fire('Gagal!', 'Terjadi kesalahan sistem saat menyimpan data', 'error');
            } finally {
                this.saving = false;
            }
        },

        async importData() {
            const fileInput = document.getElementById('importFile');
            if (!fileInput || !fileInput.files.length) {
                Swal.fire('Perhatian', 'Silakan pilih berkas CSV terlebih dahulu', 'warning');
                return;
            }

            this.importing = true;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            const formData = new FormData();
            formData.append('file', fileInput.files[0]);
            formData.append('csrf_token', csrfToken);

            try {
                const response = await fetch((typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/api/users/import', {
                    method: 'POST',
                    body: formData
                });
                const res = await response.json();
                
                if (res.status === 'success') {
                    Swal.fire('Selesai Import', res.message, 'success');
                    this.closeImportModal();
                    if (dtTable) dtTable.ajax.reload(null, false);
                } else {
                    Swal.fire('Gagal Import!', res.message, 'error');
                }
            } catch (error) {
                Swal.fire('Gagal!', 'Terjadi kesalahan saat mengunggah berkas CSV', 'error');
            } finally {
                this.importing = false;
            }
        },

        deleteData(id) {
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Data pengguna beserta akun otentikasi akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus Data',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const res = await api.post('users/delete', { id: id });
                        if (res.status === 'success') {
                            Swal.fire('Terhapus!', res.message, 'success');
                            if (dtTable) dtTable.ajax.reload(null, false);
                        } else {
                            Swal.fire('Gagal!', res.message || 'Terjadi kesalahan', 'error');
                        }
                    } catch (e) {
                        Swal.fire('Gagal!', 'Tidak dapat menghapus data pengguna', 'error');
                    }
                }
            });
        }
    }));
});
</script>
