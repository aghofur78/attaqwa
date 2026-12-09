<div class="space-y-6" x-data="beritaData()" x-init="initData()">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4" data-aos="fade-down">
        <h2 class="text-2xl font-bold text-gray-800">Berita & Publikasi</h2>
        <div class="flex gap-2">
            <?php if(Security::hasPermission('kategori_berita', 'view')): ?>
            <a href="<?= BASE_URL ?>/kategori_berita" class="bg-white border border-gray-200 hover:border-brand-300 hover:bg-brand-50 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 transition-colors shadow-sm">
                <i data-lucide="tags" class="w-4 h-4 text-brand-500"></i> Kelola Kategori
            </a>
            <?php endif; ?>
            <?php if (!in_array($_SESSION['role'] ?? '', ['pembina', 'pengawas'])): ?>
            <button @click="openModal()" class="bg-brand-600 hover:bg-brand-500 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tulis Berita</span>
            </button>
            <?php endif; ?>
        </div>
    </div>

    <div class="glass p-6 rounded-xl shadow-sm border border-gray-100" data-aos="fade-up" data-aos-delay="100">
        <!-- Skeleton Loading -->
        <div x-show="loading" class="space-y-4">
            <div class="skeleton skeleton-text"></div>
            <div class="skeleton skeleton-text"></div>
            <div class="skeleton skeleton-text"></div>
        </div>

        <!-- Filter Bar -->
        <div class="mb-4 flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-gray-100">
            <div class="flex items-center gap-3 w-full sm:w-auto">
                <label class="text-sm font-semibold text-gray-700 flex items-center gap-1.5 shrink-0">
                    <i data-lucide="filter" class="w-4 h-4 text-brand-600"></i>
                    <span>Filter Kategori:</span>
                </label>
                <select x-model="selectedKategori" @change="applyKategoriFilter()" class="border border-gray-300 rounded-lg text-sm px-3 py-1.5 focus:ring-brand-500 focus:border-brand-500 bg-white shadow-sm font-medium text-gray-700 min-w-[200px]">
                    <option value="">Semua Kategori</option>
                    <template x-for="kat in kategoriList" :key="kat.id">
                        <option :value="kat.id" x-text="kat.nama_kategori"></option>
                    </template>
                </select>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto w-full">
            <table id="beritaTable" class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3 font-semibold rounded-tl-lg" width="5%">No</th>
                        <th class="px-4 py-3 font-semibold">Judul Berita</th>
                        <th class="px-4 py-3 font-semibold">Kategori</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Penulis</th>
                        <th class="px-4 py-3 font-semibold">Tanggal</th>
                        <th class="px-4 py-3 font-semibold text-center rounded-tr-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Form (AlpineJS) -->
    <div x-show="isModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div x-show="isModalOpen" x-transition.opacity class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeModal()"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            
            <div x-show="isModalOpen" 
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="inline-block align-bottom bg-white rounded-xl text-left shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                
                <form @submit.prevent="saveData">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 rounded-t-xl overflow-hidden">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" x-text="isEdit ? 'Edit Berita' : 'Tulis Berita Baru'"></h3>
                            <a :href="'/attaqwa/page?id=' + formData.id" target="_blank" x-show="formData.id" class="inline-flex items-center gap-1.5 px-3 py-1.5 border border-emerald-300 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-lg text-xs font-semibold shadow-sm transition-colors" title="Buka Tampilan Publik">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                                <span>Lihat Tampilan Halaman</span>
                            </a>
                        </div>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Berita</label>
                                <input type="text" x-model="formData.judul" required class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                                    <select x-model="formData.kategori_id" required class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm bg-white">
                                        <option value="" disabled>Pilih Kategori</option>
                                        <template x-for="kat in kategoriList" :key="kat.id">
                                            <option :value="kat.id" x-text="kat.nama_kategori"></option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Penulis</label>
                                    <select x-model="formData.penulis_id" required class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm bg-white">
                                        <option value="" disabled>Pilih Penulis</option>
                                        <template x-for="usr in userList" :key="usr.id">
                                            <option :value="usr.id" x-text="usr.username + (usr.role ? ' (' + usr.role + ')' : '')"></option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tgl Publikasi</label>
                                    <input type="date" x-model="formData.created_at" required class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm bg-white">
                                </div>
                                <div x-show="'<?= $_SESSION['role'] ?? '' ?>' !== 'anggota'">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                    <select x-model="formData.status" required class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm bg-white">
                                        <option value="draft">Draft</option>
                                        <option value="publish">Publish</option>
                                    </select>
                                </div>
                                <div x-show="'<?= $_SESSION['role'] ?? '' ?>' === 'anggota'">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                    <div class="px-3 py-2 bg-gray-100 text-gray-600 rounded-md border border-gray-300 text-sm italic">
                                        Menunggu Persetujuan (Draft)
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Quill Editor Container -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Konten Berita</label>
                                <div class="bg-white">
                                    <div id="quillEditor" style="height: 300px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 flex justify-end gap-2 rounded-b-xl">
                        <button type="button" @click="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm">
                            Batal
                        </button>
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-brand-600 text-base font-medium text-white hover:bg-brand-700 focus:outline-none sm:w-auto sm:text-sm" :disabled="saving">
                            <span x-show="!saving">Publikasikan</span>
                            <span x-show="saving">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Include Quill.js Script -->
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

<script>
document.addEventListener('alpine:init', () => {
    let beritaTable = null;
    let quillEditor = null;
    
    Alpine.data('beritaData', () => ({
        loading: true,
        saving: false,
        isModalOpen: false,
        currentUserId: <?= $_SESSION['user_id'] ?? 1 ?>,
        userList: [],
        kategoriList: [],
        selectedKategori: '',
        formData: {
            id: null,
            judul: '',
            konten: '',
            kategori_id: 1,
            penulis_id: <?= $_SESSION['user_id'] ?? 1 ?>,
            status: 'publish',
            created_at: new Date().toISOString().split('T')[0]
        },

        async initData() {
            // Load kategori & users initially
            await Promise.all([this.loadKategori(), this.loadUsers()]);
            
            $(document).ready(() => {
                this.initDataTable();
            });
            
            window.editBerita = (id) => this.editData(id);
            window.deleteBerita = (id) => this.deleteData(id);

            // Auto open edit modal if edit_id is passed in URL query
            const urlParams = new URLSearchParams(window.location.search);
            const editId = urlParams.get('edit_id');
            if (editId) {
                setTimeout(() => {
                    this.editData(editId);
                }, 300);
            }
        },

        async loadKategori() {
            try {
                const res = await api.get('kategori_berita/list');
                if (res && res.data && Array.isArray(res.data)) {
                    this.kategoriList = res.data;
                    if (this.kategoriList.length > 0 && !this.formData.kategori_id) {
                        this.formData.kategori_id = this.kategoriList[0].id;
                    }
                }
            } catch(e) { console.error("Gagal memuat kategori:", e); }
        },

        applyKategoriFilter() {
            if (beritaTable) {
                const url = this.selectedKategori 
                    ? `/attaqwa/api/berita/list?kategori_id=${this.selectedKategori}` 
                    : '/attaqwa/api/berita/list';
                beritaTable.ajax.url(url).load();
            }
        },

        async loadUsers() {
            try {
                const res = await api.get('users/list');
                if (res && res.data && Array.isArray(res.data)) {
                    this.userList = res.data;
                }
            } catch(e) { console.error("Gagal memuat pengguna:", e); }
        },

        initQuill() {
            if (!quillEditor) {
                quillEditor = WYSIWYG.createEditor('#quillEditor');
            }
        },

        initDataTable() {
            beritaTable = $('#beritaTable').DataTable({
                ajax: {
                    url: (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/api/berita/list',
                    dataSrc: 'data'
                },
                columns: [
                    { data: null, render: (data, type, row, meta) => meta.row + 1 },
                    { 
                        data: 'judul',
                        render: function(data) {
                            return `<span class="font-medium text-gray-800">${data}</span>`;
                        }
                    },
                    { data: 'kategori', render: data => data || '-' },
                    { 
                        data: 'status',
                        render: function(data) {
                            let color = data === 'publish' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800';
                            return `<span class="px-2 py-1 text-xs rounded-full font-medium ${color} capitalize">${data}</span>`;
                        }
                    },
                    { data: 'penulis' },
                    { 
                        data: 'created_at',
                        render: function(data) {
                            return window.DateFormatter ? window.DateFormatter.masehi(data) : data;
                        }
                    },
                    { 
                        data: 'id', 
                        className: 'text-center',
                        render: function(data, type, row) {
                            const role = '<?= $_SESSION['role'] ?? '' ?>';
                            const userId = <?= $_SESSION['user_id'] ?? 0 ?>;
                            
                            const viewBtn = `<a href="<?= BASE_URL ?>/page?id=${data}" target="_blank" class="text-emerald-600 hover:text-emerald-900 mr-2" title="Lihat Tampilan Halaman"><i data-lucide="eye" class="w-4 h-4 inline"></i></a>`;

                            if (role === 'pembina' || role === 'pengawas') return viewBtn;
                            
                            // Jika bukan admin/superadmin, hanya bisa aksi berita sendiri
                            if (['bph', 'divisi', 'anggota'].includes(role) && row.penulis_id != userId) {
                                return viewBtn;
                            }

                            return `
                                ${viewBtn}
                                <button onclick="editBerita(${data})" class="text-blue-600 hover:text-blue-900 mr-2" title="Edit">
                                    <i data-lucide="edit" class="w-4 h-4 inline"></i>
                                </button>
                                <button onclick="deleteBerita(${data})" class="text-red-600 hover:text-red-900" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4 inline"></i>
                                </button>
                            `;
                        }
                    }
                ],
                drawCallback: function() {
                    lucide.createIcons();
                },
                initComplete: () => {
                    this.loading = false;
                },
                order: [[5, 'desc']]
            });
        },

        async openModal() {
            if (this.kategoriList.length === 0) await this.loadKategori();
            if (this.userList.length === 0) await this.loadUsers();
            this.isModalOpen = true;
            this.isEdit = false;
            this.resetForm();
            setTimeout(() => {
                this.initQuill();
                if (quillEditor) quillEditor.root.innerHTML = '';
            }, 100);
        },

        closeModal() {
            this.isModalOpen = false;
        },

        resetForm() {
            const today = new Date().toISOString().split('T')[0];
            this.formData = { 
                id: null, 
                judul: '', 
                konten: '', 
                kategori_id: this.kategoriList.length > 0 ? this.kategoriList[0].id : 1, 
                penulis_id: this.currentUserId,
                status: 'publish',
                created_at: today
            };
        },

        async editData(id) {
            try {
                if (this.kategoriList.length === 0) await this.loadKategori();
                if (this.userList.length === 0) await this.loadUsers();
                const res = await api.get(`berita/get?id=${id}`);
                if (res.status === 'success') {
                    this.formData = res.data;
                    if (!this.formData.penulis_id) {
                        this.formData.penulis_id = this.currentUserId;
                    }
                    if (this.formData.created_at) {
                        this.formData.created_at = this.formData.created_at.substring(0, 10);
                    } else {
                        this.formData.created_at = new Date().toISOString().split('T')[0];
                    }
                    this.isEdit = true;
                    this.isModalOpen = true;
                    
                    setTimeout(() => {
                        this.initQuill();
                        if (quillEditor) quillEditor.clipboard.dangerouslyPasteHTML(this.formData.konten);
                    }, 100);
                }
            } catch(e) { console.error(e); }
        },

        async saveData() {
            this.saving = true;
            
            // Get HTML from Quill
            this.formData.konten = quillEditor.root.innerHTML;

            try {
                const res = await api.post('berita/save', this.formData);
                if (res.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    this.closeModal();
                    beritaTable.ajax.reload(null, false);
                }
            } catch (e) {} finally {
                this.saving = false;
            }
        },

        deleteData(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Berita yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const res = await api.post('berita/delete', { id: id });
                        if (res.status === 'success') {
                            Swal.fire('Terhapus!', res.message, 'success');
                            beritaTable.ajax.reload(null, false);
                        }
                    } catch (e) {}
                }
            });
        }
    }));
});
</script>

