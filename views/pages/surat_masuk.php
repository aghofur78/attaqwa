<div x-data="suratMasukData()" x-init="initData()" class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4" data-aos="fade-down">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Arsip Surat Masuk</h2>
            <p class="text-gray-500 text-sm mt-1">Kelola arsip surat yang diterima oleh yayasan.</p>
        </div>
        <?php if(in_array($_SESSION['role'] ?? '', ['superadmin', 'admin'])): ?>
        <button @click="openModal()" class="bg-brand-600 hover:bg-brand-500 text-white px-4 py-2.5 rounded-lg flex items-center gap-2 text-sm font-medium transition-colors shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Surat Masuk
        </button>
        <?php endif; ?>
    </div>

    <!-- Data Table Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <h3 class="font-semibold text-gray-700">Daftar Surat Masuk</h3>
        </div>
        
        <!-- Skeleton Loader -->
        <div x-show="loading" class="p-6 space-y-4">
            <div class="skeleton skeleton-text"></div>
            <div class="skeleton skeleton-text"></div>
            <div class="skeleton skeleton-text short"></div>
        </div>

        <!-- Table -->
        <div x-show="!loading" style="display: none;" class="overflow-x-auto w-full">
            <table id="suratMasukTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="px-6 py-4 font-medium rounded-tl-lg">No</th>
                        <th class="px-6 py-4 font-medium">Nomor Surat</th>
                        <th class="px-6 py-4 font-medium">Pengirim</th>
                        <th class="px-6 py-4 font-medium">Perihal</th>
                        <th class="px-6 py-4 font-medium">Tgl Surat / Terima</th>
                        <th class="px-6 py-4 font-medium">Lampiran</th>
                        <th class="px-6 py-4 font-medium text-right rounded-tr-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    <template x-for="(item, index) in items" :key="item.id">
                        <tr class="bg-white border-b hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 font-medium text-gray-900" x-text="index + 1"></td>
                            <td class="px-6 py-4 font-medium text-brand-600" x-text="item.nomor_surat"></td>
                            <td class="px-6 py-4" x-text="item.pengirim"></td>
                            <td class="px-6 py-4" x-text="item.perihal"></td>
                            <td class="px-6 py-4">
                                <div class="text-xs">
                                    <div class="text-gray-800 font-medium" x-text="item.tanggal_surat"></div>
                                    <div class="text-gray-500" x-text="'Diterima: ' + item.tanggal_terima"></div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <template x-if="item.file_lampiran">
                                    <a :href="(defined('BASE_URL') ? BASE_URL : '') . '/public/uploads/surat/' + item.file_lampiran" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-brand-50 text-brand-700 text-xs font-medium hover:bg-brand-100 transition-colors">
                                        <i data-lucide="paperclip" class="w-3 h-3"></i> Lihat
                                    </a>
                                </template>
                                <template x-if="!item.file_lampiran">
                                    <span class="text-xs text-gray-400 italic">Tidak ada</span>
                                </template>
                            </td>
                            <td class="px-6 py-4">
                                <?php if(in_array($_SESSION['role'] ?? '', ['superadmin', 'admin'])): ?>
                                <div class="flex items-center gap-3">
                                    <button @click="editItem(item)" class="text-blue-600 hover:text-blue-800 transition-colors" title="Edit">
                                        <i data-lucide="edit" class="w-4 h-4"></i>
                                    </button>
                                    <button @click="deleteItem(item.id)" class="text-red-600 hover:text-red-800 transition-colors" title="Hapus">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                                <?php else: ?>
                                <span class="text-gray-400 text-xs italic">Read Only</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <?php if(in_array($_SESSION['role'] ?? '', ['superadmin', 'admin'])): ?>
    <!-- Modal Form -->
    <div x-show="isModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div x-show="isModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity" aria-hidden="true" @click="closeModal()"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Modal panel -->
            <div x-show="isModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                
                <form @submit.prevent="saveItem" id="suratMasukForm">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="flex justify-between items-center mb-5 border-b border-gray-100 pb-3">
                            <h3 class="text-lg leading-6 font-bold text-gray-900" id="modal-title" x-text="form.id ? 'Edit Surat Masuk' : 'Tambah Surat Masuk'"></h3>
                            <button type="button" @click="closeModal()" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                                <i data-lucide="x" class="w-5 h-5"></i>
                            </button>
                        </div>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Surat <span class="text-red-500">*</span></label>
                                <input type="text" x-model="form.nomor_surat" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm py-2 px-3 border">
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Surat <span class="text-red-500">*</span></label>
                                    <input type="date" x-model="form.tanggal_surat" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm py-2 px-3 border">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Terima <span class="text-red-500">*</span></label>
                                    <input type="date" x-model="form.tanggal_terima" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm py-2 px-3 border">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Pengirim / Instansi <span class="text-red-500">*</span></label>
                                <input type="text" x-model="form.pengirim" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm py-2 px-3 border">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Perihal <span class="text-red-500">*</span></label>
                                <textarea x-model="form.perihal" required rows="2" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm py-2 px-3 border"></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Upload Lampiran (PDF/JPG)</label>
                                <input type="file" @change="handleFile($event)" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 border border-gray-300 rounded-lg">
                                <p class="text-xs text-gray-500 mt-1" x-show="form.id && form.file_lampiran">Biarkan kosong jika tidak ingin mengubah file saat ini.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse rounded-b-xl border-t border-gray-100">
                        <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-brand-600 text-base font-medium text-white hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors" :disabled="submitting">
                            <span x-show="!submitting">Simpan Arsip</span>
                            <span x-show="submitting">Menyimpan...</span>
                        </button>
                        <button type="button" @click="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('suratMasukData', () => ({
        items: [],
        loading: true,
        isModalOpen: false,
        submitting: false,
        formFile: null,
        dataTable: null,
        form: {
            id: null,
            nomor_surat: '',
            tanggal_surat: '',
            tanggal_terima: '',
            pengirim: '',
            perihal: '',
            file_lampiran: ''
        },

        async initData() {
            await this.fetchData();
            
            // Listen to global filter changes
            window.addEventListener('filter-updated', async () => {
                this.loading = true;
                if(this.dataTable) {
                    this.dataTable.destroy();
                    this.dataTable = null;
                }
                await this.fetchData();
            });
        },

        async fetchData() {
            try {
                const res = await api.get('persuratan/list_masuk');
                this.items = res.data || [];
            } catch (e) {
                console.error(e);
            } finally {
                this.initDataTable();
            }
        },

        initDataTable() {
            this.$nextTick(() => {
                if (this.dataTable) {
                    this.dataTable.destroy();
                }
                this.dataTable = $('#suratMasukTable').DataTable({
                    responsive: true,
                    pageLength: 10,
                    initComplete: () => {
                        this.loading = false;
                        lucide.createIcons();
                    }
                });
            });
        },

        openModal() {
            this.form = { id: null, nomor_surat: '', tanggal_surat: '', tanggal_terima: '', pengirim: '', perihal: '', file_lampiran: '' };
            this.formFile = null;
            document.getElementById('suratMasukForm').reset();
            this.isModalOpen = true;
        },

        closeModal() {
            this.isModalOpen = false;
        },

        editItem(item) {
            this.form = { ...item };
            this.formFile = null;
            document.getElementById('suratMasukForm').reset();
            this.isModalOpen = true;
        },
        
        handleFile(event) {
            this.formFile = event.target.files[0];
        },

        async saveItem() {
            this.submitting = true;
            try {
                // Must use FormData because of file upload
                const formData = new FormData();
                formData.append('csrf_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
                if (this.form.id) formData.append('id', this.form.id);
                formData.append('nomor_surat', this.form.nomor_surat);
                formData.append('tanggal_surat', this.form.tanggal_surat);
                formData.append('tanggal_terima', this.form.tanggal_terima);
                formData.append('pengirim', this.form.pengirim);
                formData.append('perihal', this.form.perihal);
                if (this.formFile) {
                    formData.append('file_lampiran', this.formFile);
                }

                const response = await fetch((typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/api/persuratan/save_masuk', {
                    method: 'POST',
                    body: formData
                });
                
                const res = await response.json();

                if (res.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    this.closeModal();
                    
                    this.loading = true;
                    if(this.dataTable) this.dataTable.destroy();
                    await this.fetchData();
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            } catch (e) {
                Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            } finally {
                this.submitting = false;
            }
        },

        async deleteItem(id) {
            const result = await Swal.fire({
                title: 'Hapus Arsip?',
                text: "Data surat masuk dan filenya akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!'
            });

            if (result.isConfirmed) {
                try {
                    const res = await api.post('persuratan/delete_masuk', { id: id });
                    if (res.status === 'success') {
                        Swal.fire('Terhapus!', 'Surat masuk telah dihapus.', 'success');
                        
                        this.loading = true;
                        if(this.dataTable) this.dataTable.destroy();
                        await this.fetchData();
                    }
                } catch (e) {
                    Swal.fire('Error', 'Gagal menghapus arsip.', 'error');
                }
            }
        }
    }));
});
</script>

