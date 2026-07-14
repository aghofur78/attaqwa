<div class="space-y-6" x-data="kategoriAsetData()" x-init="initData()">
<div class="mb-6 flex justify-between items-center" data-aos="fade-down">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Kategori Aset</h2>
        <p class="text-gray-600 text-sm mt-1">Kelola daftar kategori dan format kode penomoran aset.</p>
    </div>
    <button @click="openModal()" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2 shadow-sm">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Tambah Kategori
    </button>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
    <div class="p-6">
        <div class="overflow-x-auto w-full">
            <table id="kategoriTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="px-6 py-4 font-medium rounded-tl-lg">No</th>
                        <th class="px-6 py-4 font-medium">Kode Kategori</th>
                        <th class="px-6 py-4 font-medium">Nama Kategori</th>
                        <th class="px-6 py-4 font-medium">Keterangan</th>
                        <th class="px-6 py-4 font-medium text-right rounded-tr-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    <!-- DataTables will populate this -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Form -->
<div x-show="isModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        
        <!-- Backdrop -->
        <div x-show="isModalOpen" x-transition.opacity class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity backdrop-blur-sm" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <!-- Modal Panel -->
        <div x-show="isModalOpen" 
             x-transition:enter="ease-out duration-300" 
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
             x-transition:leave="ease-in duration-200" 
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
             @click.away="closeModal()"
             class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full border border-gray-100">
            
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="flex justify-between items-center mb-5 pb-4 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800" id="modal-title" x-text="isEdit ? 'Edit Kategori Aset' : 'Tambah Kategori Aset'"></h3>
                    <button @click="closeModal()" class="text-gray-400 hover:text-red-500 transition-colors focus:outline-none">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <form @submit.prevent="saveData" id="kategoriForm">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kode Kategori</label>
                            <input type="text" x-model="formData.kode_kategori" required class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm" placeholder="Contoh: ELK (untuk Elektronik)">
                            <p class="text-[10px] text-gray-400 mt-1">Kode ini digunakan sebagai format pemberian nomor aset otomatis.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                            <input type="text" x-model="formData.nama_kategori" required class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan (Opsional)</label>
                            <textarea x-model="formData.keterangan" rows="3" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="bg-gray-50 px-4 py-3 sm:px-6 flex flex-row-reverse sm:gap-2">
                <button type="button" @click="saveData()" :disabled="saving" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-brand-600 text-base font-medium text-white hover:bg-brand-700 focus:outline-none sm:w-auto sm:text-sm transition-colors disabled:opacity-50">
                    <span x-show="!saving">Simpan</span>
                    <span x-show="saving">Menyimpan...</span>
                </button>
                <button type="button" @click="closeModal()" :disabled="saving" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm transition-colors">
                    Batal
                </button>
            </div>
        </div>
    </div>
</div>

</div>

<script>
    let kategoriTable;
    
    document.addEventListener('alpine:init', () => {
        Alpine.data('kategoriAsetData', () => ({
            isModalOpen: false,
            isEdit: false,
            saving: false,
            formData: {
                id: null,
                kode_kategori: '',
                nama_kategori: '',
                keterangan: ''
            },

            initData() {
                $(document).ready(() => {
                    this.initDataTable();
                });
                
                window.editKategoriAset = (id) => this.editData(id);
                window.deleteKategoriAset = (id) => this.deleteData(id);
            },

            initDataTable() {
                kategoriTable = $('#kategoriTable').DataTable({
                    ajax: {
                        url: '/attaqwa/api/kategori_aset/list',
                        dataSrc: 'data'
                    },
                    columns: [
                        { data: null, render: (data, type, row, meta) => meta.row + 1, width: '5%' },
                        { data: 'kode_kategori', render: data => `<span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs font-mono font-bold">${data}</span>` },
                        { data: 'nama_kategori' },
                        { data: 'keterangan', render: data => data || '-' },
                        { 
                            data: 'id',
                            className: 'text-right',
                            render: function(data) {
                                return `
                                    <div class="flex justify-end gap-2">
                                        <button onclick="editKategoriAset(${data})" class="text-blue-500 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 p-1.5 rounded transition-colors" title="Edit">
                                            <i data-lucide="edit" class="w-4 h-4"></i>
                                        </button>
                                        <button onclick="deleteKategoriAset(${data})" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-1.5 rounded transition-colors" title="Hapus">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                `;
                            }
                        }
                    ],
                    language: { url: '/attaqwa/public/js/i18n/id.json' },
                    drawCallback: function() { lucide.createIcons(); }
                });
            },

            openModal() {
                this.isModalOpen = true;
                this.isEdit = false;
                this.resetForm();
            },

            closeModal() {
                this.isModalOpen = false;
                setTimeout(() => this.resetForm(), 300);
            },

            resetForm() {
                this.formData = { id: null, kode_kategori: '', nama_kategori: '', keterangan: '' };
            },

            async editData(id) {
                try {
                    const res = await api.get(`kategori_aset/get?id=${id}`);
                    if (res.status === 'success') {
                        this.formData = res.data;
                        this.isEdit = true;
                        this.isModalOpen = true;
                    }
                } catch(e) {}
            },

            async saveData() {
                if (!this.formData.kode_kategori || !this.formData.nama_kategori) {
                    Swal.fire('Error', 'Kode dan Nama Kategori wajib diisi!', 'error');
                    return;
                }
                
                this.saving = true;
                
                try {
                    const res = await api.post('kategori_aset/save', this.formData);

                    if (res.status === 'success') {
                        this.closeModal();
                        kategoriTable.ajax.reload(null, false);
                        Swal.fire({
                            toast: true, position: 'top-end', icon: 'success',
                            title: res.message, showConfirmButton: false, timer: 1500
                        });
                    } else {
                        Swal.fire('Gagal', res.message, 'error');
                    }
                } catch(e) {
                    Swal.fire('Error', 'Terjadi kesalahan sistem.', 'error');
                } finally {
                    this.saving = false;
                }
            },

            async deleteData(id) {
                const result = await Swal.fire({
                    title: 'Hapus Kategori?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!'
                });

                if (result.isConfirmed) {
                    try {
                        const res = await api.post('kategori_aset/delete', { id: id });
                        if (res.status === 'success') {
                            kategoriTable.ajax.reload(null, false);
                            Swal.fire({
                                toast: true, position: 'top-end', icon: 'success',
                                title: res.message, showConfirmButton: false, timer: 1500
                            });
                        }
                    } catch(e) {}
                }
            }
        }));
    });
</script>



