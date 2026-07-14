<div class="space-y-6" x-data="periodeData()" x-init="initData()">
    
    <div class="flex justify-between items-center" data-aos="fade-down">
        <h2 class="text-2xl font-bold text-gray-800">Periode Kepengurusan</h2>
        <button @click="openModal()" class="bg-brand-600 hover:bg-brand-500 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Periode</span>
        </button>
    </div>

    <div class="glass p-6 rounded-xl shadow-sm border border-gray-100" data-aos="fade-up" data-aos-delay="100">
        <div x-show="loading" class="space-y-4">
            <div class="skeleton skeleton-text"></div>
            <div class="skeleton skeleton-text"></div>
            <div class="skeleton skeleton-text"></div>
        </div>

        <div x-show="!loading" style="display: none;" class="overflow-x-auto w-full">
            <table id="periodeTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="px-6 py-4 font-medium rounded-tl-lg" width="5%">No</th>
                        <th class="px-6 py-4 font-medium">Nama Periode</th>
                        <th class="px-6 py-4 font-medium">Tanggal Mulai</th>
                        <th class="px-6 py-4 font-medium">Tanggal Selesai</th>
                        <th class="px-6 py-4 font-medium">Status</th>
                        <th class="px-6 py-4 font-medium text-right rounded-tr-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100"></tbody>
            </table>
        </div>
    </div>

    <!-- Modal Periode -->
    <div x-show="isModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="isModalOpen" x-transition.opacity class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="isModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-xl text-left shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                
                <form @submit.prevent="saveData">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 rounded-t-xl">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" x-text="isEdit ? 'Edit Periode' : 'Tambah Periode Baru'"></h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Periode</label>
                                <input type="text" x-model="formData.nama_periode" required placeholder="Contoh: Periode 2024 - 2027" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                                    <input type="date" x-model="formData.tanggal_mulai" required class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
                                    <input type="date" x-model="formData.tanggal_selesai" required class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                <select x-model="formData.status" required class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm bg-white">
                                    <option value="rencana">Rencana</option>
                                    <option value="berjalan">Tahun Berjalan (Aktif)</option>
                                    <option value="arsip">Arsip (Berlalu)</option>
                                </select>
                                <p class="text-xs text-gray-500 mt-1">Mengaktifkan "Tahun Berjalan" akan mengarsipkan periode aktif sebelumnya secara otomatis.</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 flex justify-end gap-2 rounded-b-xl">
                        <button type="button" @click="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm">Batal</button>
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
    let dtTable = null;
    
    Alpine.data('periodeData', () => ({
        loading: true,
        saving: false,
        isModalOpen: false,
        isEdit: false,
        
        formData: {
            id: null,
            nama_periode: '',
            tanggal_mulai: '',
            tanggal_selesai: '',
            status: 'rencana'
        },

        initData() {
            $(document).ready(() => {
                this.initDataTable();
            });
            window.editPeriode = (id) => this.editData(id);
            window.deletePeriode = (id) => this.deleteData(id);
        },

        initDataTable() {
            dtTable = $('#periodeTable').DataTable({
                ajax: {
                    url: '/attaqwa/api/periode/list',
                    dataSrc: 'data'
                },
                columns: [
                    { data: null, render: (data, type, row, meta) => meta.row + 1 },
                    { data: 'nama_periode', render: data => `<span class="font-semibold text-gray-900">${data}</span>` },
                    { data: 'tanggal_mulai' },
                    { data: 'tanggal_selesai' },
                    { 
                        data: 'status',
                        render: function(data) {
                            let color = data === 'berjalan' ? 'bg-green-100 text-green-800' : 
                                       (data === 'arsip' ? 'bg-gray-100 text-gray-800' : 'bg-yellow-100 text-yellow-800');
                            return `<span class="px-2 py-1 text-xs rounded-full font-medium ${color} capitalize">${data}</span>`;
                        }
                    },
                    { 
                        data: 'id', 
                        className: 'text-center',
                        render: function(data, type, row) {
                            return `
                                <button onclick="editPeriode(${data})" class="text-blue-600 hover:text-blue-900 mr-2" title="Edit">
                                    <i data-lucide="edit" class="w-4 h-4 inline"></i>
                                </button>
                                <button onclick="deletePeriode(${data})" class="text-red-600 hover:text-red-900" title="Hapus">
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
                    setTimeout(() => {
                        if (periodeTable) periodeTable.columns.adjust().draw(false);
                    }, 100);
                },
                language: { url: '/attaqwa/public/js/i18n/id.json' }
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
            this.formData = { id: null, nama_periode: '', tanggal_mulai: '', tanggal_selesai: '', status: 'rencana' };
        },

        async editData(id) {
            try {
                const res = await api.get(`periode/get?id=${id}`);
                if (res.status === 'success') {
                    this.formData = res.data;
                    this.isEdit = true;
                    this.isModalOpen = true;
                }
            } catch(e) {}
        },

        async saveData() {
            this.saving = true;
            try {
                const res = await api.post('periode/save', this.formData);
                if (res.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1500, showConfirmButton: false });
                    this.closeModal();
                    dtTable.ajax.reload(null, false);
                    
                    if (this.formData.status === 'berjalan') {
                        setTimeout(() => window.location.reload(), 1500);
                    }
                }
            } catch (e) {} finally {
                this.saving = false;
            }
        },

        deleteData(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data periode yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const res = await api.post('periode/delete', { id: id });
                        if (res.status === 'success') {
                            Swal.fire('Terhapus!', res.message, 'success');
                            dtTable.ajax.reload(null, false);
                        } else {
                            Swal.fire('Gagal!', res.message || 'Terjadi kesalahan', 'error');
                        }
                    } catch (e) {
                        Swal.fire('Gagal!', 'Tidak dapat menghapus data yang berelasi', 'error');
                    }
                }
            });
        }
    }));
});
</script>

