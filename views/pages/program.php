<?php
$db = Database::getInstance();
$kategoriStmt = $db->query("SELECT * FROM program__kategori ORDER BY id ASC");
$kategoriData = $kategoriStmt->fetchAll(PDO::FETCH_ASSOC);
$canManageProgram = Security::hasPermission('program', 'manage');
?>

<!-- ========================================================================= -->
<!-- MANAJEMEN PROGRAM KERJA — DASHBOARD (PRIVATE, REQUIRES LOGIN)            -->
<!-- ========================================================================= -->
<div class="space-y-6" x-data="programData()" x-init="initData()">
    <div class="flex justify-between items-center print:hidden" data-aos="fade-down">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-brand-600 uppercase tracking-wider mb-1">
                <i data-lucide="calendar-check" class="w-4 h-4"></i> Program Kerja Yayasan
            </div>
            <h2 class="text-2xl font-bold text-gray-800">Manajemen Program Kerja</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola data program kerja dan penganggaran kegiatan yayasan.</p>
        </div>
        <div class="flex flex-wrap justify-end gap-2">
            <?php if(Security::hasPermission('kategori_program', 'view')): ?>
            <a href="<?= BASE_URL ?>/kategori_program" class="bg-white border border-gray-200 hover:border-brand-300 hover:bg-brand-50 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 transition-colors shadow-sm">
                <i data-lucide="tags" class="w-4 h-4 text-brand-500"></i> Kelola Kategori
            </a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>/program_kerja" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-brand-600 hover:text-brand-800 bg-brand-50 hover:bg-brand-100 border border-brand-200 px-3 py-2 rounded-xl transition-colors">
                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                <span>Lihat Halaman Publik</span>
            </a>
            <button onclick="printReport()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg flex items-center gap-2 transition-colors shadow-sm border border-gray-200 print:hidden">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span class="font-medium text-sm hidden sm:inline">Cetak PDF</span>
            </button>
            <?php if ($canManageProgram): ?>
            <button @click="openModal()" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors shadow-sm print:hidden">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span class="font-medium text-sm">Tambah Program</span>
            </button>
            <?php endif; ?>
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

        <!-- Table Data Program -->
        <div class="overflow-x-auto w-full">
            <table id="programTable" class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3 font-semibold rounded-tl-lg" width="5%">No</th>
                        <th class="px-4 py-3 font-semibold">Nama Program</th>
                        <th class="px-4 py-3 font-semibold">Kategori</th>
                        <th class="px-4 py-3 font-semibold">PIC</th>
                        <th class="px-4 py-3 font-semibold text-right">Anggaran</th>
                        <th class="px-4 py-3 font-semibold">Tgl Pelaksanaan</th>
                        <th class="px-4 py-3 font-semibold text-center">Status</th>
                        <th class="px-4 py-3 font-semibold text-center rounded-tr-lg print:hidden">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100 font-medium"></tbody>
            </table>
        </div>
    </div>

    <!-- Modal Form Program -->
    <div x-show="isModalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="isModalOpen" x-transition.opacity class="fixed inset-0 bg-gray-900 bg-opacity-50" @click="closeModal()"></div>
        
        <div x-show="isModalOpen" x-transition.scale class="bg-white rounded-xl shadow-xl max-w-lg w-full p-6 relative z-10 space-y-4">
            <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <h3 class="font-bold text-lg text-gray-800" x-text="isEdit ? 'Edit Program Kerja' : 'Tambah Program Kerja'"></h3>
                <button type="button" @click="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form @submit.prevent="saveProgram()" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::generateCSRFToken()) ?>">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Program <span class="text-red-500">*</span></label>
                    <input type="text" x-model="formData.nama_program" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-brand-500 focus:border-brand-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Program <span class="text-red-500">*</span></label>
                    <select x-model="formData.kategori_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-brand-500 focus:border-brand-500 bg-white">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategoriData as $kat): ?>
                            <option value="<?= $kat['id'] ?>"><?= htmlspecialchars($kat['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select x-model="formData.status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-brand-500 focus:border-brand-500 bg-white">
                            <option value="rencana">Rencana</option>
                            <option value="berjalan">Berjalan</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Target Anggaran (Rp)</label>
                        <input type="number" step="0.01" x-model="formData.anggaran" placeholder="0" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Penanggung Jawab (PIC)</label>
                        <input type="text" x-model="formData.pic" placeholder="Nama Koordinator" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tgl Pelaksanaan</label>
                        <input type="date" x-model="formData.tanggal_pelaksanaan" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan / Deskripsi Program</label>
                    <textarea x-model="formData.keterangan" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-brand-500 focus:border-brand-500"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-gray-100">
                    <button type="button" @click="closeModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 font-medium hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700 flex items-center gap-1" :disabled="saving">
                        <span x-text="saving ? 'Menyimpan...' : 'Simpan Data'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let programTable = null;

document.addEventListener('alpine:init', () => {
    Alpine.data('programData', () => ({
        loading: true,
        saving: false,
        isModalOpen: false,
        isEdit: false,
        filterKategori: '',
        filterStatus: '',
        formData: {
            id: null,
            nama_program: '',
            kategori_id: '',
            status: 'rencana',
            anggaran: 0,
            pic: '',
            tanggal_pelaksanaan: '',
            keterangan: ''
        },

        initData() {
            $(document).ready(() => {
                this.initDataTable();
            });
            window.editProgram = (id) => this.editProgram(id);
            window.deleteProgram = (id) => this.deleteProgram(id);
        },

        initDataTable() {
            programTable = $('#programTable').DataTable({
                ajax: {
                    url: (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/api/program/list',
                    data: (d) => {
                        d.kategori_id = this.filterKategori;
                        d.status = this.filterStatus;
                    },
                    dataSrc: 'data'
                },
                columns: [
                    { data: null, render: (d, t, r, m) => m.row + 1 },
                    { data: 'nama_program', render: d => `<div class="font-bold text-gray-900">${d}</div>` },
                    { data: 'nama_kategori_program', render: d => `<span class="bg-gray-100 text-gray-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">${d || 'Umum'}</span>` },
                    { data: 'pic', render: d => d || '-' },
                    { data: 'anggaran', className: 'text-right font-mono', render: d => d ? 'Rp ' + parseFloat(d).toLocaleString('id-ID') : '-' },
                    { data: 'tanggal_pelaksanaan', render: d => d ? new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) : '-' },
                    { 
                        data: 'status',
                        className: 'text-center',
                        render: d => {
                            if (d === 'berjalan') return '<span class="bg-blue-100 text-blue-800 text-xs px-2.5 py-0.5 rounded-full font-semibold">Berjalan</span>';
                            if (d === 'selesai') return '<span class="bg-emerald-100 text-emerald-800 text-xs px-2.5 py-0.5 rounded-full font-semibold">Selesai</span>';
                            return '<span class="bg-amber-100 text-amber-800 text-xs px-2.5 py-0.5 rounded-full font-semibold">Rencana</span>';
                        }
                    },
                    {
                        data: 'id',
                        className: 'text-center print:hidden',
                        render: function(data) {
                            return `
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="<?= BASE_URL ?>/kepanitiaan?id=${data}" class="p-1.5 text-emerald-600 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 rounded-lg transition-colors" title="Kelola Panitia & Laporan Terbuka"><i data-lucide="users-2" class="w-4 h-4"></i></a>
                                    <button onclick="editProgram(${data})" class="p-1.5 text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors" title="Edit Program"><i data-lucide="edit" class="w-4 h-4"></i></button>
                                    <button onclick="deleteProgram(${data})" class="p-1.5 text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 rounded-lg transition-colors" title="Hapus Program"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                </div>
                            `;
                        }
                    }
                ],
                drawCallback: () => lucide.createIcons()
            });
        },

        reloadTable() {
            if (programTable) programTable.ajax.reload();
        },

        openModal() {
            this.resetForm();
            this.isEdit = false;
            this.isModalOpen = true;
        },

        closeModal() {
            this.isModalOpen = false;
        },

        resetForm() {
            this.formData = {
                id: null,
                nama_program: '',
                kategori_id: '',
                status: 'rencana',
                anggaran: 0,
                pic: '',
                tanggal_pelaksanaan: '',
                keterangan: ''
            };
        },

        async editProgram(id) {
            try {
                const res = await api.get(`program/get?id=${id}`);
                if (res.status === 'success') {
                    this.formData = res.data;
                    this.isEdit = true;
                    this.isModalOpen = true;
                }
            } catch(e) {}
        },

        async saveProgram() {
            this.saving = true;
            try {
                const res = await api.post('program/save', this.formData);
                if (res.status === 'success') {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: res.message, showConfirmButton: false, timer: 1500 });
                    this.closeModal();
                    this.reloadTable();
                } else {
                    Swal.fire('Gagal', res.message, 'error');
                }
            } catch(e) {} finally {
                this.saving = false;
            }
        },

        deleteProgram(id) {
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
                            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: res.message, showConfirmButton: false, timer: 1500 });
                            this.reloadTable();
                        }
                    } catch (e) {}
                }
            });
        }
    }));
});

function printReport() {
    if (programTable) {
        let originalLength = programTable.page.len();
        programTable.page.len(-1).draw();
        setTimeout(() => {
            window.print();
            programTable.page.len(originalLength).draw();
        }, 500);
    } else {
        window.print();
    }
}
</script>
