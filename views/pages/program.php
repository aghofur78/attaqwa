<?php
$db = Database::getInstance();
$kategoriStmt = $db->query("SELECT * FROM kategori_program ORDER BY id ASC");
$kategoriData = $kategoriStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="space-y-6" x-data="programData()" x-init="initData()">
    <div class="flex justify-between items-center print:hidden" data-aos="fade-down">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Manajemen Program</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola data program kerja dan anggaran.</p>
        </div>
        <div class="flex gap-2">
            <button onclick="printReport()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg flex items-center gap-2 transition-colors shadow-sm border border-gray-200 print:hidden">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span class="font-medium text-sm hidden sm:inline">Cetak PDF</span>
            </button>
            <button @click="openModal()" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors shadow-sm print:hidden">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span class="font-medium text-sm">Tambah Program</span>
            </button>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100" data-aos="fade-up" data-aos-delay="100">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-start mb-6 gap-4">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 print:hidden">
                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium text-gray-700 whitespace-nowrap">Filter Kategori:</label>
                    <select x-model="filterKategori" @change="reloadTable()" class="block w-48 border border-gray-300 bg-white rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                        <option value="">-- Semua --</option>
                        <?php foreach ($kategoriData as $kat): ?>
                            <option value="<?= $kat['id'] ?>" data-name="<?= htmlspecialchars($kat['nama_kategori']) ?>"><?= htmlspecialchars($kat['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium text-gray-700 whitespace-nowrap">Status:</label>
                    <select x-model="filterStatus" @change="reloadTable()" class="block w-40 border border-gray-300 bg-white rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                        <option value="">-- Semua --</option>
                        <option value="rencana">Rencana</option>
                        <option value="berjalan">Berjalan</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Kop Surat untuk Print -->
        <div class="hidden print:block mb-8">
            <div class="text-center border-b-4 border-gray-800 pb-4 mb-6">
                <h1 class="text-3xl font-bold uppercase tracking-wider text-gray-900">Yayasan Attaqwa Palem Pertiwi</h1>
                <p class="text-sm text-gray-700 mt-1">Sekretariat: Perum Palem Pertiwi, Menganti, Gresik</p>
                <p class="text-sm text-gray-700">Email: info@attaqwa.org | Telp: (031) XXXXXXXX</p>
            </div>
            <div class="text-center mb-6">
                <h2 class="text-xl font-bold text-gray-900 uppercase underline">Laporan Program & Anggaran</h2>
                <p class="text-sm text-gray-700 mt-1" x-show="filterKategori">Divisi: <span x-text="getKategoriName()"></span></p>
            </div>
        </div>

        <div class="overflow-x-auto w-full">
            <table id="programTable" class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="px-6 py-4 font-medium rounded-tl-lg">No</th>
                        <th class="px-6 py-4 font-medium">Nama Program</th>
                        <th class="px-6 py-4 font-medium">Kategori</th>
                        <th class="px-6 py-4 font-medium">PIC</th>
                        <th class="px-6 py-4 font-medium">Pelaksanaan</th>
                        <th class="px-6 py-4 font-medium">Status</th>
                        <th class="px-6 py-4 font-medium text-right">Anggaran</th>
                        <th class="px-6 py-4 font-medium text-right rounded-tr-lg print:hidden">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                </tbody>
                <tfoot>
                    <tr class="bg-gray-50 text-gray-800 font-bold border-t-2 border-gray-200">
                        <td colspan="6" class="px-6 py-4" style="text-align: right !important;">TOTAL ANGGARAN:</td>
                        <td class="px-6 py-4 whitespace-nowrap" style="text-align: right !important;" x-text="'Rp ' + formatTotal(totalAnggaran)"></td>
                        <td class="px-6 py-4 print:hidden"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Signature area for Print -->
        <div class="hidden print:flex mt-12 px-10" :class="getSignatureLayout().isSingle ? 'justify-end' : 'justify-between'">
            <div class="text-center mt-6" x-show="!getSignatureLayout().isSingle">
                <p class="mb-24" x-text="getSignatureLayout().leftLabel"></p>
                <p class="font-bold underline">_________________________</p>
                <p class="mt-1" x-html="getSignatureLayout().leftTitle"></p>
            </div>
            <div class="text-center">
                <p class="mb-1" x-text="'Gresik, ' + new Date().toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'})"></p>
                <p class="mb-24" x-text="getSignatureLayout().rightLabel"></p>
                <p class="font-bold underline">_________________________</p>
                <p class="mt-1" x-html="getSignatureLayout().rightTitle"></p>
            </div>
        </div>
    </div>

    <!-- Modal Form -->
    <div x-show="isModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Backdrop -->
            <div x-show="isModalOpen" x-transition.opacity class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity backdrop-blur-sm" @click="closeModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            
            <div x-show="isModalOpen" 
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full border border-gray-100">
                
                <form @submit.prevent="saveData">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="flex justify-between items-center mb-5 pb-4 border-b border-gray-100">
                            <h3 class="text-lg font-bold text-gray-800" x-text="isEdit ? 'Edit Program' : 'Tambah Program'"></h3>
                            <button type="button" @click="closeModal()" class="text-gray-400 hover:text-red-500 transition-colors">
                                <i data-lucide="x" class="w-5 h-5"></i>
                            </button>
                        </div>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Program</label>
                                <input type="text" x-model="formData.nama_program" required placeholder="Contoh: Santunan Yatim" class="block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                                    <select x-model.number="formData.kategori_id" required class="block w-full border border-gray-300 bg-white rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                                        <option value="">-- Pilih Kategori --</option>
                                        <?php foreach ($kategoriData as $kat): ?>
                                            <option value="<?= $kat['id'] ?>"><?= htmlspecialchars($kat['nama_kategori']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                    <select x-model="formData.status" required class="block w-full border border-gray-300 bg-white rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                                        <option value="rencana">Rencana</option>
                                        <option value="berjalan">Berjalan</option>
                                        <option value="selesai">Selesai</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">PIC (Penanggung Jawab)</label>
                                    <input type="text" x-model="formData.pic" placeholder="Nama PIC" class="block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pelaksanaan</label>
                                    <input type="date" x-model="formData.tanggal_pelaksanaan" class="block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Anggaran (Rupiah)</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">Rp</span>
                                    </div>
                                    <input type="text" x-model="displayAnggaran" @input="formatRupiah($event)" required placeholder="0" class="block w-full pl-10 border border-gray-300 rounded-lg py-2 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Masukkan angka tanpa titik/koma. Otomatis diformat.</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi / Detail Program</label>
                                <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
                                    <div id="quillProgramEditor" class="min-h-[220px]"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 flex justify-end gap-2">
                        <button type="button" @click="closeModal()" class="w-full sm:w-auto inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:text-sm transition-colors">
                            Batal
                        </button>
                        <button type="submit" class="w-full sm:w-auto inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-brand-600 text-base font-medium text-white hover:bg-brand-700 focus:outline-none sm:text-sm transition-colors" :disabled="saving">
                            <span x-show="!saving">Simpan Program</span>
                            <span x-show="saving">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let programTable = null;
let programQuill = null;

document.addEventListener('alpine:init', () => {
    Alpine.data('programData', () => ({
        saving: false,
        isModalOpen: false,
        isEdit: false,
        kategoriList: [],
        displayAnggaran: '',
        filterKategori: '',
        filterStatus: '',
        totalAnggaran: 0,
        formData: {
            id: null,
            nama_program: '',
            kategori_id: '',
            status: 'rencana',
            anggaran: 0,
            keterangan: '',
            pic: '',
            tanggal_pelaksanaan: ''
        },

        async initData() {
            $(document).ready(() => {
                this.initDataTable();
            });
            
            window.editProgram = (id) => this.editData(id);
            window.deleteProgram = (id) => this.deleteData(id);
        },

        initDataTable() {
            programTable = $('#programTable').DataTable({
                ajax: {
                    url: '/attaqwa/api/program/list',
                    data: function(d) {
                        // The Alpine data might not be directly accessible via "this" inside DataTables scope depending on binding.
                        // So we grab it from the DOM element or we can just read the Alpine instance.
                        const app = Alpine.$data(document.querySelector('[x-data="programData()"]'));
                        d.kategori_id = app.filterKategori;
                        d.status = app.filterStatus;
                    },
                    dataSrc: 'data'
                },
                columns: [
                    { data: null, render: (data, type, row, meta) => `<span class="text-gray-500">${meta.row + 1}</span>`, className: 'px-6 py-4' },
                    { data: 'nama_program', render: data => `<span class="font-medium text-gray-800">${data}</span>`, className: 'px-6 py-4' },
                    { data: 'nama_kategori_program', render: data => `<span class="text-gray-600">${data || '-'}</span>`, className: 'px-6 py-4' },
                    { data: 'pic', render: data => `<span class="text-gray-600">${data || '-'}</span>`, className: 'px-6 py-4' },
                    { 
                        data: 'tanggal_pelaksanaan', 
                        render: data => data ? `<span class="text-gray-600">${new Date(data).toLocaleDateString('id-ID', {day:'numeric',month:'short',year:'numeric'})}</span>` : '-', 
                        className: 'px-6 py-4' 
                    },
                    { 
                        data: 'status',
                        className: 'px-6 py-4',
                        render: function(data) {
                            const statusMap = {
                                'rencana': 'bg-gray-100 text-gray-700',
                                'berjalan': 'bg-blue-100 text-blue-700',
                                'selesai': 'bg-green-100 text-green-700'
                            };
                            const colorClass = statusMap[data] || 'bg-gray-100 text-gray-700';
                            return `<span class="px-2.5 py-1 text-xs rounded-full font-medium capitalize ${colorClass}">${data}</span>`;
                        }
                    },
                    { 
                        data: 'anggaran',
                        className: 'px-6 py-4 text-right font-medium text-gray-700',
                        render: function(data) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(data || 0);
                        }
                    },
                    { 
                        data: 'id', 
                        className: 'px-6 py-4 text-right print:hidden',
                        render: function(data) {
                            return `
                                <div class="flex justify-end gap-2">
                                    <button onclick="editProgram(${data})" class="text-blue-500 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 p-1.5 rounded transition-colors" title="Edit">
                                        <i data-lucide="edit" class="w-4 h-4"></i>
                                    </button>
                                    <button onclick="deleteProgram(${data})" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-1.5 rounded transition-colors" title="Hapus">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            `;
                        }
                    }
                ],
                language: { url: '/attaqwa/public/js/i18n/id.json' },
                drawCallback: function() { 
                    lucide.createIcons();
                    
                    // Hitung total anggaran dari data yang difilter/tampil saat ini
                    let api = this.api();
                    let total = api.column(6, { search: 'applied' }).data().reduce((a, b) => {
                        return (parseFloat(a) || 0) + (parseFloat(b) || 0);
                    }, 0);
                    
                    const app = Alpine.$data(document.querySelector('[x-data="programData()"]'));
                    app.totalAnggaran = total;
                }
            });
        },

        // Helper to format total anggaran for display
        formatTotal(value) {
            return new Intl.NumberFormat('id-ID').format(value || 0);
        },

        // Helper to format Rupiah in the input text field
        formatRupiah(event) {
            let value = event.target.value.replace(/[^,\d]/g, '').toString();
            if (!value) {
                this.displayAnggaran = '';
                this.formData.anggaran = 0;
                return;
            }
            // Parse to raw number
            const rawValue = parseInt(value.replace(/\./g, ''), 10);
            this.formData.anggaran = isNaN(rawValue) ? 0 : rawValue;
            this.displayAnggaran = new Intl.NumberFormat('id-ID').format(this.formData.anggaran);
        },

        async openModal() {
            this.isModalOpen = true;
            this.isEdit = false;
            this.resetForm();
            setTimeout(() => {
                if (!programQuill) programQuill = WYSIWYG.createEditor('#quillProgramEditor');
                if (programQuill) programQuill.root.innerHTML = '';
            }, 100);
        },

        closeModal() {
            this.isModalOpen = false;
        },

        reloadTable() {
            if (programTable) {
                programTable.ajax.reload();
            }
        },

        getKategoriName() {
            if (!this.filterKategori) return '(Semua Divisi)';
            const select = document.querySelector('select[x-model="filterKategori"]');
            if (select && select.options[select.selectedIndex]) {
                return select.options[select.selectedIndex].getAttribute('data-name') || '(Semua Divisi)';
            }
            return '';
        },

        getSignatureLayout() {
            let layout = {
                isSingle: false,
                leftLabel: 'Mengetahui,',
                leftTitle: 'Ketua Yayasan',
                rightLabel: 'Tertanda,',
                rightTitle: 'Sekretaris Yayasan'
            };

            if (!this.filterKategori) {
                return layout;
            }

            const catName = this.getKategoriName().toLowerCase();

            if (catName.includes('pembina') || catName.includes('penasehat') || catName.includes('pengawas')) {
                layout.isSingle = true;
                let dewanType = 'Pembina';
                if (catName.includes('penasehat')) dewanType = 'Penasehat';
                if (catName.includes('pengawas')) dewanType = 'Pengawas';
                
                layout.rightTitle = 'Ketua Dewan ' + dewanType;
            } else {
                layout.rightTitle = 'Ketua Bidang ' + this.getKategoriName();
            }

            return layout;
        },

        resetForm() {
            this.formData = { id: null, nama_program: '', kategori_id: '', status: 'rencana', anggaran: 0, keterangan: '', pic: '', tanggal_pelaksanaan: '' };
            this.displayAnggaran = '';
        },

        async editData(id) {
            try {
                const res = await api.get(`program/get?id=${id}`);
                if (res.status === 'success') {
                    this.formData = {
                        id: res.data.id,
                        nama_program: res.data.nama_program,
                        kategori_id: parseInt(res.data.kategori_id),
                        status: res.data.status,
                        anggaran: parseFloat(res.data.anggaran) || 0,
                        keterangan: res.data.keterangan || '',
                        pic: res.data.pic || '',
                        tanggal_pelaksanaan: res.data.tanggal_pelaksanaan || ''
                    };
                    this.displayAnggaran = new Intl.NumberFormat('id-ID').format(this.formData.anggaran);
                    this.isEdit = true;
                    this.isModalOpen = true;
                    setTimeout(() => {
                        if (!programQuill) programQuill = WYSIWYG.createEditor('#quillProgramEditor');
                        if (programQuill) programQuill.clipboard.dangerouslyPasteHTML(this.formData.keterangan || '');
                    }, 100);
                }
            } catch(e) {
                console.error(e);
            }
        },

        async saveData() {
            if (!this.formData.kategori_id) {
                Swal.fire('Peringatan', 'Silakan pilih Kategori Program.', 'warning');
                return;
            }

            this.saving = true;
            if (programQuill) {
                this.formData.keterangan = programQuill.root.innerHTML;
            }
            try {
                const res = await api.post('program/save', this.formData);
                if (res.status === 'success') {
                    Swal.fire({
                        toast: true, position: 'top-end', icon: 'success',
                        title: res.message, showConfirmButton: false, timer: 1500
                    });
                    this.closeModal();
                    programTable.ajax.reload(null, false);
                } else {
                    Swal.fire('Gagal', res.message || 'Terjadi kesalahan', 'error');
                }
            } catch (e) {
                console.error(e);
            } finally {
                this.saving = false;
            }
        },

        deleteData(id) {
            Swal.fire({
                title: 'Hapus Program?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const res = await api.post('program/delete', { id: id });
                        if (res.status === 'success') {
                            Swal.fire({
                                toast: true, position: 'top-end', icon: 'success',
                                title: res.message, showConfirmButton: false, timer: 1500
                            });
                            programTable.ajax.reload(null, false);
                        }
                    } catch (e) {}
                }
            });
        }
    }));
});
    function printReport() {
        if (programTable) {
            // Simpan state pagination saat ini
            let originalLength = programTable.page.len();
            // Tampilkan semua baris
            programTable.page.len(-1).draw();
            
            // Tunggu render selesai baru print
            setTimeout(() => {
                window.print();
                // Kembalikan ke pagination semula
                programTable.page.len(originalLength).draw();
            }, 500);
        } else {
            window.print();
        }
    }
</script>

