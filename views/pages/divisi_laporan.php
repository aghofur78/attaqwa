<div class="space-y-6" x-data="appDivisiLaporanData()" x-init="initData()">
    <div class="mb-6 flex justify-between items-center" data-aos="fade-down">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Laporan Program Divisi</h2>
            <p class="text-gray-600 text-sm mt-1">Kelola laporan pertanggungjawaban pelaksanaan program tiap divisi.</p>
        </div>
        <button @click="openModal()" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2 shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i> Unggah Laporan
        </button>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6" data-aos="fade-up">
        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Laporan Bulan Ini</p>
                <div class="flex items-end gap-2">
                    <h3 class="text-2xl font-bold text-gray-800" x-text="stats.bulan_ini">0</h3>
                    <template x-if="stats.bulan_ini >= stats.bulan_lalu">
                        <span class="text-xs text-green-500 font-medium flex items-center mb-1">
                            <i data-lucide="trending-up" class="w-3 h-3 mr-0.5"></i> Naik
                        </span>
                    </template>
                    <template x-if="stats.bulan_ini < stats.bulan_lalu">
                        <span class="text-xs text-red-500 font-medium flex items-center mb-1">
                            <i data-lucide="trending-down" class="w-3 h-3 mr-0.5"></i> Turun
                        </span>
                    </template>
                </div>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center text-blue-600">
                <i data-lucide="bar-chart-2" class="w-6 h-6"></i>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Laporan Bulan Lalu</p>
                <h3 class="text-2xl font-bold text-gray-600" x-text="stats.bulan_lalu">0</h3>
            </div>
            <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center text-gray-500">
                <i data-lucide="history" class="w-6 h-6"></i>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Keseluruhan</p>
                <h3 class="text-2xl font-bold text-gray-800" x-text="stats.total">0</h3>
            </div>
            <div class="w-12 h-12 bg-indigo-50 rounded-full flex items-center justify-center text-indigo-600">
                <i data-lucide="folders" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    <!-- Filter Divisi -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-wrap items-center gap-4" data-aos="fade-up">
        <label class="text-sm font-medium text-gray-700 flex items-center gap-2">
            <i data-lucide="filter" class="w-4 h-4"></i> Filter Divisi:
        </label>
        <select x-model="filterDivisi" @change="applyFilter()" class="border border-gray-300 rounded-md py-1.5 px-3 text-sm focus:outline-none focus:ring-brand-500 focus:border-brand-500 min-w-[200px]">
            <option value="">Semua Divisi</option>
            <template x-for="div in availableDivisi" :key="div">
                <option :value="div" x-text="div"></option>
            </template>
        </select>
        <button x-show="filterDivisi" @click="filterDivisi=''; applyFilter()" class="text-sm text-red-500 hover:text-red-700 hover:underline">Reset</button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
        <div class="p-6">
            <div class="overflow-x-auto w-full">
                <table id="dataTable" class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                            <th class='px-6 py-4 font-medium rounded-tl-lg'>No</th>
<th class='px-6 py-4 font-medium'>Nama Divisi</th>
<th class='px-6 py-4 font-medium'>Tanggal</th>
<th class='px-6 py-4 font-medium'>Judul Program</th>
<th class='px-6 py-4 font-medium'>Deskripsi Singkat</th>
<th class='px-6 py-4 font-medium'>File Laporan</th>
<th class='px-6 py-4 font-medium text-right rounded-tr-lg'>Aksi</th>                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100"></tbody>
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
                 class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full border border-gray-100">
                
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="flex justify-between items-center mb-5 pb-4 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800" x-text="isEdit ? 'Edit Data' : 'Tambah Data'"></h3>
                        <button type="button" @click="closeModal()" class="text-gray-400 hover:text-red-500 transition-colors focus:outline-none">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>
                    <form @submit.prevent="saveData" id="dataForm">
                        <div class="space-y-4">
                            <div><label class='block text-sm font-medium text-gray-700 mb-1'>Nama Divisi</label><input type='text' x-model='formData.divisi_nama' placeholder='Contoh: Divisi Dakwah' required class='block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm'></div>
<div><label class='block text-sm font-medium text-gray-700 mb-1'>Tanggal</label><input type='date' x-model='formData.tanggal' required class='block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm'></div>
<div><label class='block text-sm font-medium text-gray-700 mb-1'>Judul Program</label><input type='text' x-model='formData.judul_program' required class='block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm'></div>
<div><label class='block text-sm font-medium text-gray-700 mb-1'>Deskripsi Singkat</label><textarea x-model='formData.deskripsi' rows='3' class='block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm'></textarea></div>
<div><label class='block text-sm font-medium text-gray-700 mb-1'>File Laporan (PDF)</label><input type='file' id='file_file_laporan' class='block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm'><template x-if='isEdit && formData.existing_file_laporan && typeof formData.existing_file_laporan === "string"'><p class='text-xs text-brand-600 mt-1'>Terdapat file tersimpan. Biarkan kosong jika tidak ingin mengubah.</p></template></div>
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
    let dtTable;
    
    document.addEventListener('alpine:init', () => {
        Alpine.data('appDivisiLaporanData', () => ({
            isModalOpen: false,
            isEdit: false,
            saving: false,
            stats: { bulan_ini: 0, bulan_lalu: 0, total: 0 },
            filterDivisi: '',
            availableDivisi: [],
            formData: {
                id: null,
divisi_nama: '',
tanggal: '',
judul_program: '',
deskripsi: '',
file_laporan: '',

            },
            
            initData() {
                this.loadStats();
                this.initDataTable();
                window.editData = (id) => this.editData(id);
                window.deleteData = (id) => this.deleteData(id);
            },
            
            extractDivisi(data) {
                const divs = new Set();
                data.forEach(item => {
                    if(item.divisi_nama) divs.add(item.divisi_nama);
                });
                this.availableDivisi = Array.from(divs).sort();
            },

            applyFilter() {
                if (dtTable) {
                    // search in divisi column (index 1)
                    dtTable.column(1).search(this.filterDivisi ? '^' + this.filterDivisi + '$' : '', true, false).draw();
                }
            },

            async loadStats() {
                try {
                    const res = await api.get('pengurus?type=divisi_laporan&action=summary');
                    if (res.status === 'success') {
                        this.stats = res.data;
                    }
                } catch(e) {}
            },

            initDataTable() {
                if (dtTable) dtTable.destroy();
                let self = this;
                dtTable = $('#dataTable').DataTable({
                    ajax: {
                        url: (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/api/pengurus?type=divisi_laporan&action=list',
                        dataSrc: function(json) {
                            self.extractDivisi(json.data);
                            return json.data;
                        }
                    },
                    columns: [
                        { data: null, render: (data, type, row, meta) => meta.row + 1 },
{ data: 'divisi_nama' },
{ data: 'tanggal', render: (data) => window.DateFormatter ? window.DateFormatter.masehi(data) : data },
{ data: 'judul_program' },
{ data: 'deskripsi' },
{ data: 'file_laporan', render: (data) => data ? `<a href='<?= BASE_URL ?>/${data}' target='_blank' class='inline-flex items-center gap-1.5 px-3 py-1.5 bg-brand-50 text-brand-700 hover:bg-brand-100 rounded-lg text-xs font-semibold transition-colors'><i data-lucide='file-text' class='w-3.5 h-3.5'></i> Buka Laporan</a>` : '-' },
{ 
        data: 'id', 
        render: (data, type, row) => `
            <div class='flex justify-end gap-2'>
                <button onclick='window.editData(${data})' class='p-1.5 text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors' title='Edit'><i data-lucide='edit' class='w-4 h-4'></i></button>
                <button onclick='window.deleteData(${data})' class='p-1.5 text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition-colors' title='Hapus'><i data-lucide='trash-2' class='w-4 h-4'></i></button>
            </div>
        `
    }                    ],
                      order: [[2, 'desc']],
                    drawCallback: function() { if (typeof lucide !== 'undefined') lucide.createIcons(); }
                });
            },
            
            openModal() {
                this.isEdit = false;
                this.formData = { id: null,
divisi_nama: '',
tanggal: '',
judul_program: '',
deskripsi: '',
file_laporan: '',
 };
                // reset files
                document.querySelectorAll('input[type="file"]').forEach(el => el.value = '');
                this.isModalOpen = true;
            },
            
            closeModal() {
                this.isModalOpen = false;
            },
            
            async editData(id) {
                try {
                    const res = await api.get('pengurus?type=divisi_laporan&action=get&id=' + id);
                    if (res.status === 'success') {
                        this.isEdit = true;
                        this.formData = { ...res.data };
                        
                        // Handle files specifically to copy existing filename to another field
                        for(let k in res.data) {
                            if(k.startsWith('file_')) {
                                this.formData['existing_' + k] = res.data[k];
                            }
                        }
                        
                        this.isModalOpen = true;
                    }
                } catch (err) {
                    Swal.fire('Error', 'Gagal mengambil data', 'error');
                }
            },
            
            async deleteData(id) {
                const result = await Swal.fire({
                    title: 'Hapus data?',
                    text: 'Data yang dihapus tidak dapat dikembalikan!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                });
                
                if (result.isConfirmed) {
                    try {
                        const res = await api.post('pengurus?type=divisi_laporan&action=delete', { id });
                        if (res.status === 'success') {
                            Swal.fire('Terhapus!', 'Data berhasil dihapus.', 'success');
                            dtTable.ajax.reload(null, false);
                            this.loadStats();
                        } else throw new Error(res.message);
                    } catch (err) {
                        Swal.fire('Error', err.message || 'Gagal menghapus data', 'error');
                    }
                }
            },
            
            async saveData() {
                this.saving = true;
                try {
                    const formPayload = new FormData();
                    // Append text fields
                    for (let key in this.formData) {
                        formPayload.append(key, this.formData[key]);
                    }
                    // Append file fields
                    const fileInputs = document.querySelectorAll('input[type="file"]');
                    fileInputs.forEach(input => {
                        if(input.files.length > 0) {
                            const fieldName = input.id.replace('file_', '');
                            formPayload.append(input.id, input.files[0]);
                        }
                    });

                    // Using fetch directly since api.js might send application/json by default
                    const response = await fetch((typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/api/pengurus?type=divisi_laporan&action=save', {
                        method: 'POST',
                        body: formPayload
                    });
                    const res = await response.json();
                    
                    if (res.status === 'success') {
                        Swal.fire('Berhasil', 'Data berhasil disimpan', 'success');
                        this.closeModal();
                        dtTable.ajax.reload(null, false);
                        this.loadStats();
                    } else throw new Error(res.message);
                } catch (err) {
                    Swal.fire('Error', err.message || 'Terjadi kesalahan saat menyimpan', 'error');
                } finally {
                    this.saving = false;
                }
            }
        }));
    });
</script>

