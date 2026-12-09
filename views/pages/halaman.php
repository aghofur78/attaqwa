<?php
$db = Database::getInstance();
$katStmt = $db->query("SELECT id FROM program__berita_kategori WHERE LOWER(nama_kategori) = 'halaman'");
$halamanKatId = $katStmt->fetchColumn() ?: 6;
$canManageHalaman = Security::hasPermission('halaman', 'manage') || Security::hasPermission('berita', 'manage');
?>
<div class="space-y-6" x-data="halamanAdminData()" x-init="initData()">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-aos="fade-down">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Manajemen Halaman Statis</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola isi informasi penting seperti Tentang Kami, Hubungi Kami, Donasi, dan halaman publik lainnya.</p>
        </div>
        <?php if ($canManageHalaman): ?>
        <button @click="openModal()" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2.5 rounded-xl font-semibold flex items-center gap-2 transition-all shadow-md shrink-0">
            <i data-lucide="plus" class="w-5 h-5"></i>
            <span>Tambah Halaman Baru</span>
        </button>
        <?php endif; ?>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-xs border border-gray-200/80" data-aos="fade-up" data-aos-delay="100">
        <!-- Skeleton Loading -->
        <div x-show="loading" class="space-y-4 py-4">
            <div class="skeleton skeleton-text"></div>
            <div class="skeleton skeleton-text"></div>
            <div class="skeleton skeleton-text"></div>
        </div>

        <div x-show="!loading" style="display: none;" class="overflow-x-auto w-full">
            <table id="halamanTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/70 text-gray-600 text-xs font-bold uppercase tracking-wider border-b border-gray-100">
                        <th class="px-5 py-4 rounded-tl-xl" width="5%">No</th>
                        <th class="px-5 py-4">Judul Halaman</th>
                        <th class="px-5 py-4">Status Publikasi</th>
                        <th class="px-5 py-4">Penulis / Pengubah</th>
                        <th class="px-5 py-4">Terakhir Diperbarui</th>
                        <th class="px-5 py-4 text-center rounded-tr-xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100 font-medium"></tbody>
            </table>
        </div>
    </div>

    <!-- Modal Form Editor Halaman -->
    <div x-show="isModalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="isModalOpen" x-transition.opacity class="fixed inset-0 bg-gray-900/60 backdrop-blur-xs" @click="closeModal()"></div>

        <div x-show="isModalOpen" x-transition.scale class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] flex flex-col relative z-10 overflow-hidden border border-gray-100">
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/80">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-brand-100 text-brand-700 flex items-center justify-center font-bold">
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-base" x-text="isEdit ? 'Edit Konten Halaman' : 'Tambah Halaman Baru'"></h3>
                </div>
                <button type="button" @click="closeModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-200/60 transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <form @submit.prevent="saveHalaman()" class="p-6 overflow-y-auto flex-1 space-y-5">
                <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::generateCSRFToken()) ?>">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Judul Halaman <span class="text-red-500">*</span>
                        </label>
                        <input type="text" x-model="formData.judul" required placeholder="Contoh: Tentang Kami, Hubungi Kami, Donasi" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 font-medium transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Status Publikasi <span class="text-red-500">*</span>
                        </label>
                        <select x-model="formData.status" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 font-medium transition-colors">
                            <option value="publish">Publish (Tampil)</option>
                            <option value="draft">Draft (Disembunyikan)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Isi Konten Halaman <span class="text-red-500">*</span>
                    </label>
                    <div class="border border-gray-300 rounded-xl overflow-hidden">
                        <div id="editor-container" class="h-64 bg-white"></div>
                    </div>
                    <p class="text-[11px] text-gray-400 mt-1">Anda dapat memformat teks, menambahkan daftar bullet, tabel, atau tautan gambar pada isi konten.</p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="closeModal()" class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 font-semibold hover:bg-gray-50 text-sm transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm transition-all shadow-sm flex items-center gap-2" :disabled="saving">
                        <i data-lucide="save" class="w-4 h-4" x-show="!saving"></i>
                        <span x-text="saving ? 'Menyimpan...' : 'Simpan Halaman'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Include Quill Editor CDN -->
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

<script>
document.addEventListener('alpine:init', () => {
    let dtTable = null;
    let quillEditor = null;
    const halamanKatId = <?= $halamanKatId ?>;
    const canManage = <?= json_encode($canManageHalaman) ?>;

    Alpine.data('halamanAdminData', () => ({
        loading: true,
        saving: false,
        isModalOpen: false,
        isEdit: false,
        
        formData: {
            id: null,
            judul: '',
            konten: '',
            kategori_id: halamanKatId,
            status: 'publish'
        },

        initData() {
            $(document).ready(() => {
                this.initDataTable();
            });
            window.editHalaman = (id) => this.editHalaman(id);
            window.deleteHalaman = (id) => this.deleteHalaman(id);

            // Check if edit_id is passed in URL query
            const urlParams = new URLSearchParams(window.location.search);
            const editId = urlParams.get('edit_id');
            if (editId) {
                setTimeout(() => this.editHalaman(editId), 300);
            }
        },

        initQuill() {
            if (!quillEditor) {
                quillEditor = new Quill('#editor-container', {
                    theme: 'snow',
                    placeholder: 'Tuliskan isi konten halaman lengkap di sini...',
                    modules: {
                        toolbar: [
                            [{ 'header': [1, 2, 3, false] }],
                            ['bold', 'italic', 'underline', 'strike'],
                            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                            [{ 'color': [] }, { 'background': [] }],
                            [{ 'align': [] }],
                            ['link', 'clean']
                        ]
                    }
                });
            }
        },

        initDataTable() {
            dtTable = $('#halamanTable').DataTable({
                ajax: {
                    url: (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/api/berita/list',
                    dataSrc: (json) => {
                        return (json.data || []).filter(item => item.kategori_id == halamanKatId || item.nama_kategori === 'Halaman');
                    }
                },
                columns: [
                    { data: null, render: (d, t, r, m) => m.row + 1 },
                    { 
                        data: 'judul', 
                        render: (data, type, row) => `<div class="font-bold text-gray-900">${data}</div>` 
                    },
                    { 
                        data: 'status', 
                        render: (data) => data === 'publish' 
                            ? `<span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs px-2.5 py-1 rounded-full font-semibold">Publish</span>`
                            : `<span class="bg-amber-50 text-amber-700 border border-amber-200 text-xs px-2.5 py-1 rounded-full font-semibold">Draft</span>`
                    },
                    { data: 'penulis', render: d => d || 'Admin' },
                    { 
                        data: 'created_at', 
                        render: d => d ? new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) : '-' 
                    },
                    { 
                        data: 'id', 
                        className: 'text-center',
                        render: function(data, type, row) {
                            return `
                                <div class="flex items-center justify-center gap-2">
                                    <a href="<?= BASE_URL ?>/page?id=${data}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 text-xs font-semibold flex items-center gap-1 transition-colors" title="Lihat Tampilan Publik">
                                        <i data-lucide="external-link" class="w-3.5 h-3.5 inline"></i>
                                        <span>Lihat</span>
                                    </a>
                                    ${canManage ? `
                                    <button onclick="editHalaman(${data})" class="px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 font-semibold text-xs transition-colors flex items-center gap-1">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5 inline"></i>
                                        <span>Edit</span>
                                    </button>
                                    <button onclick="deleteHalaman(${data})" class="p-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 transition-colors" title="Hapus Halaman">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5 inline"></i>
                                    </button>` : ''}
                                </div>
                            `;
                        }
                    }
                ],
                drawCallback: () => lucide.createIcons(),
                initComplete: () => {
                    this.loading = false;
                    setTimeout(() => dtTable && dtTable.columns.adjust().draw(false), 100);
                }
            });
        },

        openModal() {
            this.resetForm();
            this.isEdit = false;
            this.isModalOpen = true;
            this.$nextTick(() => {
                this.initQuill();
                if (quillEditor) quillEditor.root.innerHTML = '';
                lucide.createIcons();
            });
        },

        closeModal() {
            this.isModalOpen = false;
        },

        resetForm() {
            this.formData = {
                id: null,
                judul: '',
                konten: '',
                kategori_id: halamanKatId,
                status: 'publish'
            };
        },

        async editHalaman(id) {
            try {
                const res = await api.get(`berita/get?id=${id}`);
                if (res.status === 'success') {
                    this.formData = {
                        id: res.data.id,
                        judul: res.data.judul,
                        konten: res.data.konten || '',
                        kategori_id: res.data.kategori_id || halamanKatId,
                        status: res.data.status || 'publish'
                    };
                    this.isEdit = true;
                    this.isModalOpen = true;
                    this.$nextTick(() => {
                        this.initQuill();
                        if (quillEditor) quillEditor.root.innerHTML = this.formData.konten;
                        lucide.createIcons();
                    });
                }
            } catch(e) {
                Swal.fire('Error', 'Gagal memuat rincian halaman', 'error');
            }
        },

        async saveHalaman() {
            if (quillEditor) {
                this.formData.konten = quillEditor.root.innerHTML;
            }
            if (!this.formData.judul || !this.formData.konten) {
                Swal.fire('Perhatian', 'Judul dan isi konten wajib diisi', 'warning');
                return;
            }

            this.saving = true;
            try {
                const res = await api.post('berita/save', this.formData);
                if (res.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Berhasil Disimpan', text: res.message, timer: 1500, showConfirmButton: false });
                    this.closeModal();
                    if (dtTable) dtTable.ajax.reload(null, false);
                } else {
                    Swal.fire('Gagal!', res.message, 'error');
                }
            } catch(e) {
                Swal.fire('Error', 'Terjadi kesalahan sistem saat menyimpan halaman', 'error');
            } finally {
                this.saving = false;
            }
        },

        deleteHalaman(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Halaman ini akan dihapus dari daftar!",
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
                            if (dtTable) dtTable.ajax.reload(null, false);
                        } else {
                            Swal.fire('Gagal!', res.message || 'Terjadi kesalahan', 'error');
                        }
                    } catch(e) {
                        Swal.fire('Gagal!', 'Tidak dapat menghapus halaman', 'error');
                    }
                }
            });
        }
    }));
});
</script>
