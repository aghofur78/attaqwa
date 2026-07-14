<div class="space-y-6" x-data="usersData()" x-init="initData()">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4" data-aos="fade-down">
        <h2 class="text-2xl font-bold text-gray-800">Manajemen Pengguna</h2>
        <div class="flex flex-wrap gap-2">
            <?php if (($_SESSION['role'] ?? '') === 'superadmin'): ?>
            <a href="/attaqwa/roles" class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors shadow-sm">
                <i data-lucide="shield-check" class="w-4 h-4"></i>
                <span class="hidden sm:inline">Kelola Hak Akses Role</span>
            </a>
            <?php endif; ?>
            <button @click="openImportModal()" class="bg-white border border-brand-200 text-brand-700 hover:bg-brand-50 hover:border-brand-300 px-4 py-2 rounded-lg flex items-center gap-2 transition-colors shadow-sm">
                <i data-lucide="upload" class="w-4 h-4"></i>
                <span class="hidden sm:inline">Import CSV</span>
            </button>
            <button @click="openModal()" class="bg-brand-600 hover:bg-brand-500 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span class="hidden sm:inline">Tambah Pengguna</span>
            </button>
        </div>
    </div>

    <div class="glass p-6 rounded-xl shadow-sm border border-gray-100" data-aos="fade-up" data-aos-delay="100">
        <div x-show="loading" class="space-y-4">
            <div class="skeleton skeleton-text"></div>
            <div class="skeleton skeleton-text"></div>
            <div class="skeleton skeleton-text"></div>
        </div>

        <div x-show="!loading" style="display: none;" class="overflow-x-auto w-full">
            <table id="usersTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="px-6 py-4 font-medium rounded-tl-lg" width="5%">No</th>
                        <th class="px-6 py-4 font-medium">Username</th>
                        <th class="px-6 py-4 font-medium">Role</th>
                        <th class="px-6 py-4 font-medium">Tanggal Dibuat</th>
                        <th class="px-6 py-4 font-medium text-right rounded-tr-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100"></tbody>
            </table>
        </div>
    </div>

    <!-- Modal Pengguna -->
    <div x-show="isModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="isModalOpen" x-transition.opacity class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="isModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-xl text-left shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                
                <form @submit.prevent="saveData">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 rounded-t-xl">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" x-text="isEdit ? 'Edit Pengguna' : 'Tambah Pengguna Baru'"></h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                                <input type="text" x-model="formData.username" required placeholder="Contoh: ahmad" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Password
                                    <span x-show="isEdit" class="text-xs text-gray-500 font-normal">(Kosongkan jika tidak ingin mengubah)</span>
                                </label>
                                <input type="password" x-model="formData.password" :required="!isEdit" placeholder="Masukkan password" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                                <select x-model="formData.role" required class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm bg-white">
                                    <option value="" disabled>Pilih Role</option>
                                    <template x-for="r in rolesList" :key="r.role_name">
                                        <option :value="r.role_name" x-text="r.role_name"></option>
                                    </template>
                                </select>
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

    <!-- Modal Import -->
    <div x-show="isImportModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="isImportModalOpen" x-transition.opacity class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeImportModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="isImportModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-xl text-left shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                
                <form @submit.prevent="importData">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 rounded-t-xl">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Import Pengguna dari CSV</h3>
                        
                        <div class="space-y-4">
                            <div class="p-4 bg-blue-50 border border-blue-100 rounded-lg text-sm text-blue-800">
                                <p class="mb-2"><strong>Petunjuk:</strong></p>
                                <ul class="list-disc pl-5 mb-3 space-y-1">
                                    <li>Gunakan format CSV yang sesuai.</li>
                                    <li>Kolom yang diperlukan: username, password, role.</li>
                                    <li>Pastikan role yang dimasukkan ada pada daftar role sistem.</li>
                                </ul>
                                <a href="/attaqwa/api/users/download_template" class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 font-medium">
                                    <i data-lucide="download" class="w-4 h-4"></i>
                                    Unduh Template CSV
                                </a>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih File CSV</label>
                                <input type="file" id="importFile" accept=".csv" required class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 flex justify-end gap-2 rounded-b-xl">
                        <button type="button" @click="closeImportModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm">Batal</button>
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-brand-600 text-base font-medium text-white hover:bg-brand-700 focus:outline-none sm:w-auto sm:text-sm" :disabled="importing">
                            <span x-show="!importing">Mulai Import</span>
                            <span x-show="importing">Memproses...</span>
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
        isModalOpen: false,
        isImportModalOpen: false,
        isEdit: false,
        rolesList: [],
        
        formData: {
            id: null,
            username: '',
            password: '',
            role: ''
        },

        initData() {
            this.fetchRoles();
            $(document).ready(() => {
                this.initDataTable();
            });
            window.editUser = (id) => this.editData(id);
            window.deleteUser = (id) => this.deleteData(id);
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
            dtTable = $('#usersTable').DataTable({
                ajax: {
                    url: '/attaqwa/api/users/list',
                    dataSrc: 'data'
                },
                columns: [
                    { data: null, render: (data, type, row, meta) => meta.row + 1 },
                    { data: 'username', render: data => `<span class="font-semibold text-gray-900">${data}</span>` },
                    { 
                        data: 'role',
                        render: data => `<span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded-full capitalize">${data}</span>`
                    },
                    { data: 'created_at' },
                    { 
                        data: 'id', 
                        className: 'text-center',
                        render: function(data, type, row) {
                            return `
                                <button onclick="editUser(${data})" class="text-blue-600 hover:text-blue-900 mr-2" title="Edit">
                                    <i data-lucide="edit" class="w-4 h-4 inline"></i>
                                </button>
                                <button onclick="deleteUser(${data})" class="text-red-600 hover:text-red-900" title="Hapus">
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
                        if (usersTable) usersTable.columns.adjust().draw(false);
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

        openImportModal() {
            this.isImportModalOpen = true;
            document.getElementById('importFile').value = '';
        },

        closeImportModal() {
            this.isImportModalOpen = false;
        },

        resetForm() {
            this.formData = { id: null, username: '', password: '', role: '' };
        },

        async editData(id) {
            try {
                const res = await api.get(`users/get?id=${id}`);
                if (res.status === 'success') {
                    this.formData = {
                        id: res.data.id,
                        username: res.data.username,
                        password: '', // do not fill password
                        role: res.data.role
                    };
                    this.isEdit = true;
                    this.isModalOpen = true;
                }
            } catch(e) {}
        },

        async saveData() {
            this.saving = true;
            try {
                const res = await api.post('users/save', this.formData);
                if (res.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1500, showConfirmButton: false });
                    this.closeModal();
                    dtTable.ajax.reload(null, false);
                } else {
                    Swal.fire('Gagal!', res.message, 'error');
                }
            } catch (e) {} finally {
                this.saving = false;
            }
        },

        async importData() {
            const fileInput = document.getElementById('importFile');
            if (!fileInput.files.length) {
                Swal.fire('Perhatian', 'Silakan pilih file terlebih dahulu', 'warning');
                return;
            }

            this.importing = true;
            
            // Getting CSRF token from meta tag
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            const formData = new FormData();
            formData.append('file', fileInput.files[0]);
            formData.append('csrf_token', csrfToken);

            try {
                const response = await fetch('/attaqwa/api/users/import', {
                    method: 'POST',
                    body: formData
                });
                const res = await response.json();
                
                if (res.status === 'success') {
                    Swal.fire('Selesai', res.message, 'success');
                    this.closeImportModal();
                    dtTable.ajax.reload(null, false);
                } else {
                    Swal.fire('Gagal!', res.message, 'error');
                }
            } catch (error) {
                Swal.fire('Gagal!', 'Terjadi kesalahan sistem saat upload file', 'error');
            } finally {
                this.importing = false;
            }
        },

        deleteData(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data pengguna akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const res = await api.post('users/delete', { id: id });
                        if (res.status === 'success') {
                            Swal.fire('Terhapus!', res.message, 'success');
                            dtTable.ajax.reload(null, false);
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

