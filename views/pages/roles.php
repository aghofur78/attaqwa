<div class="space-y-6" x-data="rolesData()" x-init="initData()">
    
    <!-- TAMPILAN 1: DAFTAR ROLE (TABLE VIEW) -->
    <div x-show="viewMode === 'list'" class="space-y-6" data-aos="fade-up">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Manajemen Peran & Hak Akses (Role System)</h2>
                <p class="text-sm text-gray-500 mt-1">Konfigurasi hak akses secara mendalam pada tingkat menu utama dan sub-menu untuk setiap peran pengguna.</p>
            </div>
            <button @click="openCreateForm()" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2.5 rounded-xl font-semibold flex items-center gap-2 transition-all shadow-md hover:shadow-lg shrink-0">
                <i data-lucide="shield-plus" class="w-5 h-5"></i>
                <span>Tambah Role Baru</span>
            </button>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-xs border border-gray-200/80">
            <div x-show="loading" class="space-y-4 py-4">
                <div class="skeleton skeleton-text"></div>
                <div class="skeleton skeleton-text"></div>
                <div class="skeleton skeleton-text"></div>
            </div>

            <div x-show="!loading" style="display: none;" class="overflow-x-auto w-full">
                <table id="rolesTable" class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/70 text-gray-600 text-xs font-bold uppercase tracking-wider border-b border-gray-100">
                            <th class="px-6 py-4 rounded-tl-xl" width="5%">No</th>
                            <th class="px-6 py-4">Nama Role</th>
                            <th class="px-6 py-4">Deskripsi / Keterangan</th>
                            <th class="px-6 py-4 text-center rounded-tr-xl">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100 font-medium"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAMPILAN 2: FORM HAK AKSES FULL PAGE (FULL-PAGE FORM VIEW) -->
    <div x-show="viewMode === 'form'" style="display: none;" class="space-y-6" data-aos="fade-up">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <button type="button" @click="switchToList()" class="w-10 h-10 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 flex items-center justify-center transition-colors">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                </button>
                <div>
                    <h2 class="text-2xl font-bold text-gray-900" x-text="isEdit ? 'Konfigurasi Hak Akses Role' : 'Buat Role Pengguna Baru'"></h2>
                    <p class="text-xs text-gray-500">Tentukan izin akses menu utama dan sub-menu secara rinci</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button type="button" @click="switchToList()" class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 font-semibold hover:bg-gray-50 text-sm transition-colors">
                    Batal
                </button>
                <button type="button" @click="saveData()" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm transition-all shadow-sm flex items-center gap-2" :disabled="saving">
                    <i data-lucide="save" class="w-4 h-4" x-show="!saving"></i>
                    <span x-text="saving ? 'Menyimpan...' : 'Simpan Hak Akses'"></span>
                </button>
            </div>
        </div>

        <form @submit.prevent="saveData()" class="space-y-6">
            <!-- KARTU 1: INFORMASI UMUM ROLE -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200/80 shadow-xs space-y-4">
                <h3 class="text-base font-bold text-gray-900 flex items-center gap-2 border-b border-gray-100 pb-3">
                    <i data-lucide="shield-check" class="w-5 h-5 text-brand-600"></i>
                    <span>Identitas Utama Role</span>
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Nama Kode Role <span class="text-red-500">*</span>
                        </label>
                        <input type="text" x-model="formData.role_name" required :readonly="isEdit && formData.role_name === 'superadmin'" placeholder="Contoh: pengurus_keuangan, pembina_umum" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 font-mono transition-colors">
                        <p class="text-[11px] text-gray-400 mt-1">Gunakan huruf kecil tanpa spasi (boleh gunakan karakter `_`)</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Deskripsi Peran
                        </label>
                        <input type="text" x-model="formData.description" placeholder="Contoh: Hak akses mengelola jurnal kas dan laporan keuangan" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors">
                    </div>
                </div>
            </div>

            <!-- KARTU 2: MATRIKS HAK AKSES SUB-MENU -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200/80 shadow-xs space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 pb-4">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                            <i data-lucide="layers" class="w-5 h-5 text-brand-600"></i>
                            <span>Matriks Pengaturan Hak Akses Sub-Menu</span>
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5">Centang <strong>Lihat</strong> untuk izin membaca dan <strong>Kelola</strong> untuk hak akses manipulasi data (tambah/edit/hapus).</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" @click="toggleSelectAll(true)" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition-colors">
                            ✓ Centang Semua Hak Akses
                        </button>
                        <button type="button" @click="toggleSelectAll(false)" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-gray-50 text-gray-600 hover:bg-gray-100 border border-gray-200 transition-colors">
                            ✕ Hapus Semua Pilihan
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <template x-for="group in menuGroups" :key="group.key">
                        <div class="border border-gray-200 rounded-2xl bg-gray-50/50 p-5 space-y-4 hover:border-brand-300 transition-colors">
                            <!-- Header Kelompok Menu Utama -->
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 pb-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-brand-100 text-brand-700 flex items-center justify-center shrink-0">
                                        <i :data-lucide="group.icon" class="w-4 h-4"></i>
                                    </div>
                                    <h4 class="font-bold text-sm text-gray-900" x-text="group.label"></h4>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <label class="flex items-center gap-1.5 cursor-pointer bg-white px-2.5 py-1 rounded-md border border-gray-200 text-xs font-medium text-gray-700 shadow-2xs hover:bg-gray-50">
                                        <input type="checkbox" :checked="isGroupAllChecked(group, 'view')" @change="toggleGroupCheck(group, 'view', $event.target.checked)" class="w-3.5 h-3.5 rounded text-brand-600 focus:ring-brand-500 border-gray-300">
                                        <span>Semua Lihat</span>
                                    </label>
                                    <label class="flex items-center gap-1.5 cursor-pointer bg-white px-2.5 py-1 rounded-md border border-gray-200 text-xs font-medium text-gray-700 shadow-2xs hover:bg-gray-50">
                                        <input type="checkbox" :checked="isGroupAllChecked(group, 'manage')" @change="toggleGroupCheck(group, 'manage', $event.target.checked)" class="w-3.5 h-3.5 rounded text-brand-600 focus:ring-brand-500 border-gray-300">
                                        <span>Semua Kelola</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Single Toggle Induk Utama & Submenu Items -->
                            <div class="space-y-2">
                                <!-- Induk Menu Utama Toggle -->
                                <div class="flex items-center justify-between p-2.5 bg-brand-50/60 rounded-xl border border-brand-100/80">
                                    <span class="text-xs font-bold text-brand-950 flex items-center gap-1.5">
                                        <i data-lucide="folder-key" class="w-3.5 h-3.5 text-brand-600"></i>
                                        Izin Utama Induk Modul (<span x-text="group.key"></span>)
                                    </span>
                                    <div class="flex items-center gap-4">
                                        <label class="flex items-center gap-1.5 cursor-pointer">
                                            <input type="checkbox" x-model="formData.permissions[group.key + '_view']" class="w-4 h-4 rounded text-brand-600 focus:ring-brand-500 border-gray-300">
                                            <span class="text-xs font-semibold text-gray-700">Lihat</span>
                                        </label>
                                        <label class="flex items-center gap-1.5 cursor-pointer">
                                            <input type="checkbox" x-model="formData.permissions[group.key + '_manage']" class="w-4 h-4 rounded text-brand-600 focus:ring-brand-500 border-gray-300">
                                            <span class="text-xs font-semibold text-gray-700">Kelola</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Submenu Items -->
                                <template x-for="sub in group.submenus" :key="sub.key">
                                    <div class="flex items-center justify-between p-2.5 bg-white rounded-xl border border-gray-100 hover:border-gray-200 transition-colors">
                                        <div class="flex items-center gap-2">
                                            <i data-lucide="corner-down-right" class="w-3.5 h-3.5 text-gray-400"></i>
                                            <span class="text-xs font-medium text-gray-800" x-text="sub.label"></span>
                                        </div>
                                        <div class="flex items-center gap-4">
                                            <label class="flex items-center gap-1.5 cursor-pointer">
                                                <input type="checkbox" x-model="formData.permissions[sub.key + '_view']" @change="onSubmenuCheckChange(group.key, sub.key, 'view')" class="w-4 h-4 rounded text-brand-600 focus:ring-brand-500 border-gray-300">
                                                <span class="text-xs text-gray-600">Lihat</span>
                                            </label>
                                            <label class="flex items-center gap-1.5 cursor-pointer">
                                                <input type="checkbox" x-model="formData.permissions[sub.key + '_manage']" @change="onSubmenuCheckChange(group.key, sub.key, 'manage')" class="w-4 h-4 rounded text-brand-600 focus:ring-brand-500 border-gray-300">
                                                <span class="text-xs text-gray-600">Kelola</span>
                                            </label>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- FOOTER TOMBOL SIMPAN -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                <button type="button" @click="switchToList()" class="px-6 py-2.5 rounded-xl border border-gray-300 text-gray-700 font-semibold hover:bg-gray-50 text-sm transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-8 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm transition-all shadow-md hover:shadow-lg flex items-center gap-2" :disabled="saving">
                    <i data-lucide="save" class="w-4.5 h-4.5" x-show="!saving"></i>
                    <span x-text="saving ? 'Menyimpan...' : 'Simpan Hak Akses Role'"></span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    let dtTable = null;
    
    Alpine.data('rolesData', () => ({
        loading: true,
        saving: false,
        viewMode: 'list', // 'list' or 'form'
        isEdit: false,
        
        formData: {
            id: null,
            role_name: '',
            description: '',
            permissions: {}
        },
        
        menuGroups: [
            {
                key: 'dashboard',
                label: 'Dashboard Utama',
                icon: 'layout-dashboard',
                submenus: [
                    { key: 'dashboard', label: 'Ringkasan Statistik & Grafik' }
                ]
            },
            {
                key: 'pengurus',
                label: 'Organ Yayasan & Kepengurusan',
                icon: 'users-round',
                submenus: [
                    { key: 'pembina', label: 'Struktur Pembina' },
                    { key: 'pengurus', label: 'Susunan Pengurus BPH' },
                    { key: 'pengawas', label: 'Struktur Pengawas' },
                    { key: 'pembina_agenda', label: 'Agenda Pembina' },
                    { key: 'pembina_rapat', label: 'Rapat Pembina' },
                    { key: 'pengawas_konsultasi', label: 'Konsultasi Pengawas' },
                    { key: 'pengawas_catatan', label: 'Catatan Pengawas' },
                    { key: 'bph_rapat', label: 'Rapat BPH' },
                    { key: 'bph_anggaran', label: 'Anggaran BPH' },
                    { key: 'divisi_anggaran', label: 'Anggaran Divisi' },
                    { key: 'divisi_laporan', label: 'Laporan Divisi' }
                ]
            },
            {
                key: 'dokumen',
                label: 'Dokumen & Legalitas Yayasan',
                icon: 'file-text',
                submenus: [
                    { key: 'dokumen_ad_art', label: 'AD / ART Yayasan' },
                    { key: 'dokumen_buku_besar', label: 'Buku Besar Keorganisasian' },
                    { key: 'dokumen_sop', label: 'SOP & Regulasi Internal' }
                ]
            },
            {
                key: 'berita',
                label: 'Berita & Publikasi Artikel',
                icon: 'newspaper',
                submenus: [
                    { key: 'berita', label: 'Daftar Berita & Pengumuman' },
                    { key: 'halaman', label: 'Halaman Statis (Tentang Kami, Donasi, dll)' },
                    { key: 'kategori_berita', label: 'Kategori Berita' }
                ]
            },
            {
                key: 'program',
                label: 'Program Kerja & Kepanitiaan',
                icon: 'calendar-range',
                submenus: [
                    { key: 'program', label: 'Daftar Program & Kegiatan' },
                    { key: 'kategori_program', label: 'Kategori Program' },
                    { key: 'kepanitiaan', label: 'Control Center Kepanitiaan' }
                ]
            },
            {
                key: 'aset',
                label: 'Aset & Inventaris Yayasan',
                icon: 'box',
                submenus: [
                    { key: 'aset', label: 'Daftar Aset & Sarpras' },
                    { key: 'kategori_aset', label: 'Kategori Aset' }
                ]
            },
            {
                key: 'keuangan',
                label: 'Keuangan & Akuntansi Nonlaba',
                icon: 'wallet',
                submenus: [
                    { key: 'keuangan', label: 'Transksasi Penerimaan/Pengeluaran' },
                    { key: 'kategori_dana', label: 'Kategori Dana & Bagan Akun' },
                    { key: 'laporan', label: 'Laporan Keuangan' }
                ]
            },
            {
                key: 'persuratan',
                label: 'Persuratan & Tata Usaha',
                icon: 'mail',
                submenus: [
                    { key: 'surat_masuk', label: 'Surat Masuk' },
                    { key: 'surat_keluar', label: 'Surat Keluar' },
                    { key: 'pembuatan_surat', label: 'Pembuatan Surat Otomatis' }
                ]
            },
            {
                key: 'pengaturan',
                label: 'Manajemen Pengguna & Pengaturan',
                icon: 'settings',
                submenus: [
                    { key: 'users', label: 'Data Pengguna / Jamaah / Pengurus' },
                    { key: 'roles', label: 'Role & Hak Akses' },
                    { key: 'periode', label: 'Periode Kepengurusan' },
                    { key: 'settings', label: 'Pengaturan Sistem / Google OAuth' }
                ]
            }
        ],

        initData() {
            $(document).ready(() => {
                this.initDataTable();
            });
            window.editRole = (id) => this.editData(id);
            window.deleteRole = (id) => this.deleteData(id);
        },

        initDataTable() {
            dtTable = $('#rolesTable').DataTable({
                ajax: {
                    url: '/attaqwa/api/roles/list',
                    dataSrc: 'data'
                },
                columns: [
                    { data: null, render: (data, type, row, meta) => meta.row + 1 },
                    { data: 'role_name', render: data => `<span class="font-bold text-gray-900 uppercase font-mono tracking-wide text-xs bg-gray-100 px-2.5 py-1 rounded border border-gray-200">${data}</span>` },
                    { data: 'description', render: data => data ? `<span class="text-gray-600">${data}</span>` : '<span class="text-gray-400 italic">Tanpa deskripsi</span>' },
                    { 
                        data: 'id', 
                        className: 'text-center',
                        render: function(data, type, row) {
                            return `
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="editRole(${data})" class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 font-semibold text-xs transition-colors flex items-center gap-1">
                                        <i data-lucide="edit" class="w-3.5 h-3.5 inline"></i>
                                        <span>Atur Hak Akses</span>
                                    </button>
                                    ${row.role_name === 'superadmin' ? '' : `
                                    <button onclick="deleteRole(${data})" class="p-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 transition-colors" title="Hapus Role">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5 inline"></i>
                                    </button>`}
                                </div>
                            `;
                        }
                    }
                ],
                drawCallback: function() {
                    lucide.createIcons();
                },
                initComplete: () => {
                    this.loading = false;
                    setTimeout(() => {
                        if (dtTable) dtTable.columns.adjust().draw(false);
                    }, 100);
                },
                language: { url: '/attaqwa/public/js/i18n/id.json' }
            });
        },

        openCreateForm() {
            this.resetForm();
            this.isEdit = false;
            this.viewMode = 'form';
            window.scrollTo({ top: 0, behavior: 'smooth' });
            setTimeout(() => lucide.createIcons(), 50);
        },

        switchToList() {
            this.viewMode = 'list';
            if (dtTable) dtTable.ajax.reload(null, false);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        resetForm() {
            this.formData = { 
                id: null, 
                role_name: '', 
                description: '',
                permissions: {}
            };
            this.menuGroups.forEach(group => {
                this.formData.permissions[group.key + '_view'] = false;
                this.formData.permissions[group.key + '_manage'] = false;
                group.submenus.forEach(sub => {
                    this.formData.permissions[sub.key + '_view'] = false;
                    this.formData.permissions[sub.key + '_manage'] = false;
                });
            });
        },

        async editData(id) {
            try {
                const res = await api.get(`roles/get?id=${id}`);
                if (res.status === 'success') {
                    this.formData = res.data;
                    this.formData.permissions = res.data.permissions ? JSON.parse(res.data.permissions) : {};
                    
                    // Ensure all groups and submenus exist in object
                    this.menuGroups.forEach(group => {
                        if (this.formData.permissions[group.key + '_view'] === undefined) this.formData.permissions[group.key + '_view'] = false;
                        if (this.formData.permissions[group.key + '_manage'] === undefined) this.formData.permissions[group.key + '_manage'] = false;
                        group.submenus.forEach(sub => {
                            if (this.formData.permissions[sub.key + '_view'] === undefined) this.formData.permissions[sub.key + '_view'] = false;
                            if (this.formData.permissions[sub.key + '_manage'] === undefined) this.formData.permissions[sub.key + '_manage'] = false;
                        });
                    });

                    this.isEdit = true;
                    this.viewMode = 'form';
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    setTimeout(() => lucide.createIcons(), 50);
                }
            } catch(e) {
                Swal.fire('Error', 'Gagal memuat rincian role', 'error');
            }
        },

        onSubmenuCheckChange(groupKey, subKey, type) {
            if (type === 'manage' && this.formData.permissions[subKey + '_manage']) {
                // Managing auto-enables viewing
                this.formData.permissions[subKey + '_view'] = true;
                this.formData.permissions[groupKey + '_view'] = true;
            } else if (type === 'view' && this.formData.permissions[subKey + '_view']) {
                // Viewing auto-enables parent group viewing
                this.formData.permissions[groupKey + '_view'] = true;
            }
        },

        isGroupAllChecked(group, type) {
            const parentKey = group.key + '_' + type;
            if (!this.formData.permissions[parentKey]) return false;
            return group.submenus.every(sub => !!this.formData.permissions[sub.key + '_' + type]);
        },

        toggleGroupCheck(group, type, isChecked) {
            this.formData.permissions[group.key + '_' + type] = isChecked;
            group.submenus.forEach(sub => {
                this.formData.permissions[sub.key + '_' + type] = isChecked;
                if (type === 'manage' && isChecked) {
                    this.formData.permissions[sub.key + '_view'] = true;
                    this.formData.permissions[group.key + '_view'] = true;
                }
            });
        },

        toggleSelectAll(status) {
            this.menuGroups.forEach(group => {
                this.formData.permissions[group.key + '_view'] = status;
                this.formData.permissions[group.key + '_manage'] = status;
                group.submenus.forEach(sub => {
                    this.formData.permissions[sub.key + '_view'] = status;
                    this.formData.permissions[sub.key + '_manage'] = status;
                });
            });
        },

        async saveData() {
            this.saving = true;
            try {
                const res = await api.post('roles/save', this.formData);
                if (res.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Berhasil Disimpan', text: res.message, timer: 1500, showConfirmButton: false });
                    this.switchToList();
                } else {
                    Swal.fire('Gagal!', res.message, 'error');
                }
            } catch (e) {
                Swal.fire('Error', 'Terjadi kesalahan sistem saat menyimpan role', 'error');
            } finally {
                this.saving = false;
            }
        },

        deleteData(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data role yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const res = await api.post('roles/delete', { id: id });
                        if (res.status === 'success') {
                            Swal.fire('Terhapus!', res.message, 'success');
                            if (dtTable) dtTable.ajax.reload(null, false);
                        } else {
                            Swal.fire('Gagal!', res.message || 'Terjadi kesalahan', 'error');
                        }
                    } catch (e) {
                        Swal.fire('Gagal!', 'Tidak dapat menghapus data role', 'error');
                    }
                }
            });
        }
    }));
});
</script>
