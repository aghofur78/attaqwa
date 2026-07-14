<div class="space-y-6" x-data="kategoriData()" x-init="initData()">
    
    <div class="flex justify-between items-center" data-aos="fade-down">
        <h2 class="text-2xl font-bold text-gray-800">Kategori Berita</h2>
        <button @click="openModal()" class="bg-brand-600 hover:bg-brand-500 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Kategori</span>
        </button>
    </div>

    <div class="glass p-6 rounded-xl shadow-sm border border-gray-100" data-aos="fade-up" data-aos-delay="100">
        <div x-show="loading" class="space-y-4">
            <div class="skeleton skeleton-text"></div>
            <div class="skeleton skeleton-text"></div>
        </div>

        <div class="overflow-x-auto w-full">
            <table id="kategoriTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="px-6 py-4 font-medium rounded-tl-lg" width="10%">No</th>
                        <th class="px-6 py-4 font-medium" width="35%">Nama Kategori</th>
                        <th class="px-6 py-4 font-medium" width="40%">Deskripsi</th>
                        <th class="px-6 py-4 font-medium text-right rounded-tr-lg" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Form (AlpineJS) -->
    <div x-show="isModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="isModalOpen" x-transition.opacity class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="isModalOpen" 
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 class="inline-block align-bottom bg-white rounded-xl text-left shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                
                <form @submit.prevent="saveData">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 rounded-t-xl overflow-hidden">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" x-text="isEdit ? 'Edit Kategori' : 'Tambah Kategori'"></h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                                <input type="text" x-model="formData.nama_kategori" required class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                                <textarea x-model="formData.deskripsi" rows="3" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 flex justify-end gap-2 rounded-b-xl">
                        <button type="button" @click="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:w-auto sm:text-sm">Batal</button>
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-brand-600 text-base font-medium text-white hover:bg-brand-700 sm:w-auto sm:text-sm" :disabled="saving">
                            <span x-show="!saving">Simpan</span>
                            <span x-show="saving">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let kategoriTable = null;

document.addEventListener('alpine:init', () => {
    Alpine.data('kategoriData', () => ({
        loading: true,
        saving: false,
        isModalOpen: false,
        isEdit: false,
        formData: {
            id: null,
            nama_kategori: '',
            deskripsi: ''
        },

        initData() {
            $(document).ready(() => {
                this.initDataTable();
            });
            window.editKategori = (id, name, desc) => this.editData(id, name, desc);
            window.deleteKategori = (id) => this.deleteData(id);
        },

        initDataTable() {
            kategoriTable = $('#kategoriTable').DataTable({
                ajax: {
                    url: '/attaqwa/api/kategori_berita/list',
                    dataSrc: 'data'
                },
                columns: [
                    { data: null, render: (data, type, row, meta) => meta.row + 1 },
                    { data: 'nama_kategori' },
                    { data: 'deskripsi', render: (data) => data ? data : '<em class="text-gray-400">Tidak ada deskripsi</em>' },
                    { 
                        data: 'id', 
                        className: 'text-center',
                        render: function(data, type, row) {
                            const safeName = row.nama_kategori ? row.nama_kategori.replace(/'/g, "\\'").replace(/\n/g, "\\n").replace(/\r/g, "") : '';
                            const safeDesc = row.deskripsi ? row.deskripsi.replace(/'/g, "\\'").replace(/\n/g, "\\n").replace(/\r/g, "") : '';
                            return `
                                <button onclick="editKategori(${data}, '${safeName}', '${safeDesc}')" class="text-blue-600 hover:text-blue-900 mr-2" title="Edit">
                                    <i data-lucide="edit" class="w-4 h-4 inline"></i>
                                </button>
                                <button onclick="deleteKategori(${data})" class="text-red-600 hover:text-red-900" title="Hapus">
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
                language: { url: '/attaqwa/public/js/i18n/id.json' }
            });
        },

        openModal() {
            this.isModalOpen = true;
            this.isEdit = false;
            this.formData = { id: null, nama_kategori: '', deskripsi: '' };
        },
        closeModal() {
            this.isModalOpen = false;
        },
        editData(id, name, desc) {
            this.formData = { id: id, nama_kategori: name, deskripsi: desc };
            this.isEdit = true;
            this.isModalOpen = true;
        },

        async saveData() {
            this.saving = true;
            try {
                const res = await api.post('kategori_berita/save', this.formData);
                if (res.status === 'success') {
                    Swal.fire({icon: 'success', title: 'Berhasil', text: res.message, timer: 1500, showConfirmButton: false});
                    this.closeModal();
                    // Use setTimeout to ensure modal completes animation before reload
                    setTimeout(() => {
                        kategoriTable.ajax.reload(null, false);
                    }, 200);
                }
            } catch (e) {} finally {
                this.saving = false;
            }
        },

        deleteData(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Kategori yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const res = await api.post('kategori_berita/delete', { id: id });
                        if (res.status === 'success') {
                            Swal.fire('Terhapus!', res.message, 'success');
                            kategoriTable.ajax.reload(null, false);
                        }
                    } catch (e) {}
                }
            });
        }
    }));
});
</script>

