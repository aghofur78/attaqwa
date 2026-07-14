<div class="space-y-6" x-data="organData('<?= $activeOrgan ?>')" x-init="initData()">
    
    <div class="flex justify-between items-center" data-aos="fade-down">
        <h2 class="text-2xl font-bold text-gray-800 capitalize">Dewan <?= $activeOrgan ?></h2>
        <button @click="openModal()" class="bg-brand-600 hover:bg-brand-500 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Data</span>
        </button>
    </div>

    <div class="glass p-6 rounded-xl shadow-sm border border-gray-100" data-aos="fade-up" data-aos-delay="100">
        <!-- Skeleton Loading -->
        <div x-show="loading" class="space-y-4">
            <div class="skeleton skeleton-text"></div>
            <div class="skeleton skeleton-text"></div>
            <div class="skeleton skeleton-text"></div>
        </div>

        <!-- Table -->
        <div x-show="!loading" style="display: none;" class="overflow-x-auto w-full">
            <table id="organTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="px-6 py-4 font-medium rounded-tl-lg">No</th>
                        <th class="px-6 py-4 font-medium">Nama Lengkap</th>
                        <th class="px-6 py-4 font-medium">Jabatan</th>
                        <th class="px-6 py-4 font-medium">Kontak</th>
                        <th class="px-6 py-4 font-medium text-right rounded-tr-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    <!-- Populated by DataTables -->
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
                 class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                
                <form @submit.prevent="saveData">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" x-text="isEdit ? 'Edit Data' : 'Tambah Data'"></h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                                <input type="text" x-model="formData.nama" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jabatan</label>
                                <input type="text" x-model="formData.jabatan" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kontak (Opsional)</label>
                                <input type="text" x-model="formData.kontak" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 flex justify-end gap-2">
                        <button type="button" @click="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm">
                            Batal
                        </button>
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-brand-600 text-base font-medium text-white hover:bg-brand-700 focus:outline-none sm:w-auto sm:text-sm" :disabled="saving">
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
document.addEventListener('alpine:init', () => {
    Alpine.data('organData', (tipe) => ({
        tipe: tipe,
        loading: true,
        saving: false,
        isModalOpen: false,
        isEdit: false,
        dataTable: null,
        formData: {
            id: null,
            nama: '',
            jabatan: '',
            kontak: ''
        },

        initData() {
            // Document ready for DataTables
            $(document).ready(() => {
                this.initDataTable();
            });
            
            // Set global function for action buttons inside DataTable
            window.editOrgan = (id) => this.editData(id);
            window.deleteOrgan = (id) => this.deleteData(id);
        },

        initDataTable() {
            this.dataTable = $('#organTable').DataTable({
                ajax: {
                    url: '/attaqwa/api/organ/list?tipe=' + this.tipe,
                    dataSrc: 'data'
                },
                columns: [
                    { data: null, render: (data, type, row, meta) => meta.row + 1 },
                    { data: 'nama' },
                    { data: 'jabatan' },
                    { data: 'kontak' },
                    { 
                        data: 'id', 
                        className: 'text-center',
                        render: function(data) {
                            return `
                                <button onclick="editOrgan(${data})" class="text-blue-600 hover:text-blue-900 mr-2" title="Edit">
                                    <i data-lucide="edit" class="w-4 h-4 inline"></i>
                                </button>
                                <button onclick="deleteOrgan(${data})" class="text-red-600 hover:text-red-900" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4 inline"></i>
                                </button>
                            `;
                        }
                    }
                ],
                drawCallback: function() {
                    lucide.createIcons(); // Re-init icons when table redraws
                },
                initComplete: () => {
                    this.loading = false;
                },
                language: {
                    url: '/attaqwa/public/js/i18n/id.json'
                }
            });
        },

        openModal() {
            this.isModalOpen = true;
            this.isEdit = false;
            this.resetForm();
        },

        closeModal() {
            this.isModalOpen = false;
        },

        resetForm() {
            this.formData = { id: null, nama: '', jabatan: '', kontak: '' };
        },

        async editData(id) {
            try {
                const res = await api.get(`organ/get?id=${id}`);
                if (res.status === 'success') {
                    this.formData = res.data;
                    this.isEdit = true;
                    this.isModalOpen = true;
                }
            } catch(e) {
                // handled by api.js global catch
            }
        },

        async saveData() {
            this.saving = true;
            const payload = { ...this.formData, tipe: this.tipe };
            
            try {
                const res = await api.post('organ/save', payload);
                if (res.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    this.closeModal();
                    this.dataTable.ajax.reload(null, false);
                }
            } catch (e) {
                // handled by api.js
            } finally {
                this.saving = false;
            }
        },

        deleteData(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const res = await api.post('organ/delete', { id: id });
                        if (res.status === 'success') {
                            Swal.fire('Terhapus!', res.message, 'success');
                            this.dataTable.ajax.reload(null, false);
                        }
                    } catch (e) {
                        // handled by api.js
                    }
                }
            });
        }
    }));
});
</script>

