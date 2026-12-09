<?php
$db = Database::getInstance();
$kategoriStmt = $db->query("SELECT * FROM aset__kategori ORDER BY id ASC");
$kategoriData = $kategoriStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="space-y-6" x-data="asetData()" x-init="initData()">
<div class="mb-6 flex justify-between items-center" data-aos="fade-down">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Daftar Aset</h2>
        <p class="text-gray-600 text-sm mt-1">Kelola data inventaris dan aset yayasan.</p>
    </div>
    <div class="flex gap-2">
        <?php if(Security::hasPermission('kategori_aset', 'view')): ?>
        <a href="<?= BASE_URL ?>/kategori_aset" class="bg-white border border-gray-200 hover:border-brand-300 hover:bg-brand-50 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 transition-colors shadow-sm">
            <i data-lucide="tags" class="w-4 h-4 text-brand-500"></i> Kelola Kategori
        </a>
        <?php endif; ?>
        <button @click="openModal()" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2 shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tambah Aset
        </button>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
    <div class="p-6">
        <div class="overflow-x-auto w-full">
            <table id="asetTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="px-6 py-4 font-medium rounded-tl-lg">Nomor Aset</th>
                        <th class="px-6 py-4 font-medium">Nama Aset</th>
                        <th class="px-6 py-4 font-medium">Kategori</th>
                        <th class="px-6 py-4 font-medium">Kondisi</th>
                        <th class="px-6 py-4 font-medium">Lokasi</th>
                        <th class="px-6 py-4 font-medium text-right">Nilai Perolehan</th>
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
        
        <div x-show="isModalOpen" x-transition.opacity class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity backdrop-blur-sm" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div x-show="isModalOpen" 
             x-transition:enter="ease-out duration-300" 
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
             x-transition:leave="ease-in duration-200" 
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
             @click.away="closeModal()"
             class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl w-full border border-gray-100">
            
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="flex justify-between items-center mb-5 pb-4 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800" id="modal-title" x-text="isEdit ? 'Edit Data Aset' : 'Tambah Data Aset'"></h3>
                    <button @click="closeModal()" class="text-gray-400 hover:text-red-500 transition-colors focus:outline-none">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <form @submit.prevent="saveData" id="asetForm">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Aset/Barang</label>
                            <input type="text" x-model="formData.nama_aset" required class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                            <select x-model="formData.kategori_id" required :disabled="isEdit" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm bg-white disabled:bg-gray-100 disabled:cursor-not-allowed">
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($kategoriData as $kat): ?>
                                    <option value="<?= $kat['id'] ?>"><?= htmlspecialchars($kat['kode_kategori'] . ' - ' . $kat['nama_kategori']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p x-show="!isEdit" class="text-[10px] text-gray-400 mt-1">Nomor aset akan di-generate otomatis berdasarkan kategori.</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi</label>
                            <select x-model="formData.kondisi" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm bg-white">
                                <option value="Baik">Baik</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Rusak Berat">Rusak Berat</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Penyimpanan</label>
                            <input type="text" x-model="formData.lokasi" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm" placeholder="Contoh: Ruang Tata Usaha">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Perolehan</label>
                            <input type="date" x-model="formData.tanggal_perolehan" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Taksiran Harga Perolehan (Opsional)</label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">Rp</span>
                                </div>
                                <input type="text" x-model="displayHarga" @input="formatRupiah" class="block w-full border border-gray-300 rounded-md pl-10 py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm" placeholder="0">
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Tambahan (Opsional)</label>
                            <textarea x-model="formData.keterangan" rows="2" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="bg-gray-50 px-4 py-3 sm:px-6 flex flex-row-reverse sm:gap-2">
                <button type="button" @click="saveData()" :disabled="saving" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-brand-600 text-base font-medium text-white hover:bg-brand-700 focus:outline-none sm:w-auto sm:text-sm transition-colors disabled:opacity-50">
                    <span x-show="!saving">Simpan Data</span>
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
    let asetTable;
    
    document.addEventListener('alpine:init', () => {
        Alpine.data('asetData', () => ({
            isModalOpen: false,
            isEdit: false,
            saving: false,
            formData: {
                id: null,
                kategori_id: '',
                nama_aset: '',
                kondisi: 'Baik',
                lokasi: '',
                tanggal_perolehan: new Date().toISOString().split('T')[0],
                harga: 0,
                keterangan: ''
            },
            displayHarga: '',

            async initData() {
                $(document).ready(() => {
                    this.initDataTable();
                });
                
                window.editAset = (id) => this.editData(id);
                window.deleteAset = (id) => this.deleteData(id);
            },

            initDataTable() {
                asetTable = $('#asetTable').DataTable({
                    ajax: {
                        url: (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/api/aset/list',
                        dataSrc: 'data'
                    },
                    columns: [
                        { data: 'nomor_aset', render: data => `<span class="bg-blue-50 text-blue-700 border border-blue-200 px-2 py-1 rounded text-xs font-mono font-bold">${data}</span>` },
                        { data: 'nama_aset', render: (data, type, row) => `<div class="font-medium text-gray-800">${data}</div><div class="text-[10px] text-gray-400 mt-0.5">${row.keterangan || ''}</div>` },
                        { data: 'nama_kategori' },
                        { 
                            data: 'kondisi', 
                            render: data => {
                                let colors = {
                                    'Baik': 'bg-green-100 text-green-700',
                                    'Rusak Ringan': 'bg-yellow-100 text-yellow-700',
                                    'Rusak Berat': 'bg-red-100 text-red-700'
                                };
                                return `<span class="px-2 py-1 rounded text-xs font-medium ${colors[data] || 'bg-gray-100 text-gray-700'}">${data}</span>`;
                            }
                        },
                        { data: 'lokasi', render: data => data || '-' },
                        { 
                            data: 'harga', 
                            className: 'text-right',
                            render: data => data ? 'Rp ' + new Intl.NumberFormat('id-ID').format(data) : '-'
                        },
                        { 
                            data: 'id',
                            className: 'text-right',
                            render: function(data) {
                                return `
                                    <div class="flex justify-end gap-2">
                                        <button onclick="editAset(${data})" class="text-blue-500 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 p-1.5 rounded transition-colors" title="Edit">
                                            <i data-lucide="edit" class="w-4 h-4"></i>
                                        </button>
                                        <button onclick="deleteAset(${data})" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-1.5 rounded transition-colors" title="Hapus">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                `;
                            }
                        }
                    ],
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
                this.formData = { 
                    id: null, 
                    kategori_id: '', 
                    nama_aset: '', 
                    kondisi: 'Baik', 
                    lokasi: '', 
                    tanggal_perolehan: new Date().toISOString().split('T')[0], 
                    harga: 0, 
                    keterangan: '' 
                };
                this.displayHarga = '';
            },

            formatRupiah(event) {
                let value = event.target.value.replace(/[^,\d]/g, '').toString();
                if (!value) {
                    this.displayHarga = '';
                    this.formData.harga = 0;
                    return;
                }
                const rawValue = parseInt(value.replace(/\./g, ''), 10);
                this.formData.harga = isNaN(rawValue) ? 0 : rawValue;
                this.displayHarga = new Intl.NumberFormat('id-ID').format(this.formData.harga);
            },

            async editData(id) {
                try {
                    const res = await api.get(`aset/get?id=${id}`);
                    if (res.status === 'success') {
                        this.formData = {
                            id: res.data.id,
                            kategori_id: res.data.kategori_id,
                            nama_aset: res.data.nama_aset,
                            kondisi: res.data.kondisi,
                            lokasi: res.data.lokasi,
                            tanggal_perolehan: res.data.tanggal_perolehan,
                            harga: parseInt(res.data.harga) || 0,
                            keterangan: res.data.keterangan
                        };
                        this.displayHarga = this.formData.harga ? new Intl.NumberFormat('id-ID').format(this.formData.harga) : '';
                        this.isEdit = true;
                        this.isModalOpen = true;
                    }
                } catch(e) {}
            },

            async saveData() {
                if (!this.formData.kategori_id || !this.formData.nama_aset) {
                    Swal.fire('Error', 'Kategori dan Nama Aset wajib diisi!', 'error');
                    return;
                }
                
                this.saving = true;
                
                try {
                    const res = await api.post('aset/save', this.formData);

                    if (res.status === 'success') {
                        this.closeModal();
                        asetTable.ajax.reload(null, false);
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
                    title: 'Hapus Aset?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!'
                });

                if (result.isConfirmed) {
                    try {
                        const res = await api.post('aset/delete', { id: id });
                        if (res.status === 'success') {
                            asetTable.ajax.reload(null, false);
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



