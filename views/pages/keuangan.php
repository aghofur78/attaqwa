<?php
$db = Database::getInstance();
$kategoriStmt = $db->query("SELECT * FROM keuangan__kategori_dana ORDER BY jenis, nama_kategori");
$kategoriData = $kategoriStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Sistem Keuangan ISAK 35</h2>
        <p class="text-gray-600 text-sm mt-1">Kelola kas, utang piutang, dan cetak laporan keuangan sesuai standar ISAK 35.</p>
    </div>
    <div class="flex gap-2">
        <?php if(Security::hasPermission('kategori_dana', 'view')): ?>
        <a href="<?= BASE_URL ?>/kategori_dana" class="bg-white border border-gray-200 hover:border-brand-300 hover:bg-brand-50 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 transition-colors shadow-sm">
            <i data-lucide="tags" class="w-4 h-4 text-brand-500"></i> Kelola Kategori
        </a>
        <?php endif; ?>
    </div>
</div>

<div x-data="keuanganApp()" class="space-y-6">
    
    <!-- Tab Navigation -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-2 flex space-x-2 overflow-x-auto print:hidden">
        <template x-for="tab in tabs" :key="tab.id">
            <button @click="switchTab(tab.id)" 
                    :class="activeTab === tab.id ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-gray-500 hover:bg-gray-50'"
                    class="px-4 py-2 rounded-lg text-sm whitespace-nowrap transition-colors flex items-center gap-2">
                <i :data-lucide="tab.icon" class="w-4 h-4"></i>
                <span x-text="tab.label"></span>
            </button>
        </template>
    </div>

    <!-- TAB 2: Input Kas Harian -->
    <div x-show="activeTab === 'kas'" style="display: none;" class="space-y-6 print:hidden">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                <h3 class="text-lg font-bold text-gray-800">Transaksi Kas Harian</h3>
                <div class="flex flex-wrap gap-2">
                    <button @click="downloadTemplateKas()" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 transition-colors">
                        <i data-lucide="download" class="w-4 h-4"></i> Template CSV
                    </button>
                    <label class="bg-brand-50 hover:bg-brand-100 text-brand-700 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 transition-colors cursor-pointer border border-brand-200">
                        <i data-lucide="upload" class="w-4 h-4"></i> Import CSV
                        <input type="file" accept=".csv" class="hidden" @change="importKas($event)">
                    </label>
                    <button @click="openKasModal()" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 transition-colors">
                        <i data-lucide="plus" class="w-4 h-4"></i> Catat Transaksi
                    </button>
                </div>
            </div>
            
            <div class="overflow-x-auto w-full">
                <table id="tableKas" x-ignore class="w-full text-left border-collapse" style="width: 100% !important;">
                    <thead>
                        <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                            <th class="px-6 py-4 font-medium rounded-tl-lg">Tanggal</th>
                            <th class="px-6 py-4 font-medium">Jenis</th>
                            <th class="px-6 py-4 font-medium">Kategori</th>
                            <th class="px-6 py-4 font-medium">Keterangan</th>
                            <th class="px-6 py-4 font-medium text-right">Nominal (Rp)</th>
                            <th class="px-6 py-4 font-medium text-right rounded-tr-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 3: Utang Piutang -->
    <div x-show="activeTab === 'utang_piutang'" style="display: none;" class="space-y-6 print:hidden">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                <h3 class="text-lg font-bold text-gray-800">Catatan Utang & Piutang</h3>
                <div class="flex flex-wrap gap-2">
                    <button @click="openUPModal()" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 transition-colors">
                        <i data-lucide="plus" class="w-4 h-4"></i> Tambah Data
                    </button>
                </div>
            </div>
            
            <div class="overflow-x-auto w-full">
                <table id="tableUP" x-ignore class="w-full text-left border-collapse" style="width: 100% !important;">
                    <thead>
                        <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                            <th class="px-6 py-4 font-medium rounded-tl-lg">Tanggal</th>
                            <th class="px-6 py-4 font-medium">Jenis</th>
                            <th class="px-6 py-4 font-medium">Keterangan</th>
                            <th class="px-6 py-4 font-medium text-right">Nominal (Rp)</th>
                            <th class="px-6 py-4 font-medium">Status</th>
                            <th class="px-6 py-4 font-medium text-right rounded-tr-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Kas -->
    <div x-show="showKasModal" style="display: none;" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center print:hidden">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-lg p-6" @click.away="showKasModal = false">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Catat Transaksi Kas</h3>
            <form @submit.prevent="saveKas()">
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                            <input type="date" x-model="formKas.tanggal" required class="w-full rounded-lg border-gray-300 border px-3 py-2 focus:border-brand-500 focus:ring-brand-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Transaksi</label>
                            <select x-model="formKas.jenis" required class="w-full rounded-lg border-gray-300 border px-3 py-2 focus:border-brand-500 focus:ring-brand-500">
                                <option value="">-- Pilih --</option>
                                <option value="pemasukan">Pemasukan</option>
                                <option value="pengeluaran">Pengeluaran</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Dana</label>
                        <select x-model.number="formKas.kategori_dana_id" class="w-full rounded-lg border-gray-300 border px-3 py-2 focus:border-brand-500 focus:ring-brand-500">
                            <option value="">-- Pilih Kategori (Opsional untuk Pengeluaran) --</option>
                            <?php foreach ($kategoriData as $kat): ?>
                                <option value="<?= $kat['id'] ?>"><?= htmlspecialchars($kat['nama_kategori']) ?> (<?= htmlspecialchars(str_replace('_', ' ', $kat['jenis'])) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp)</label>
                        <input type="text" x-model="formKas.nominal" @input="formatRupiah($event, 'formKas', 'nominal')" required class="w-full rounded-lg border-gray-300 border px-3 py-2 focus:border-brand-500 focus:ring-brand-500 font-bold text-lg" placeholder="0">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan / Uraian</label>
                        <textarea x-model="formKas.keterangan" rows="2" required class="w-full rounded-lg border-gray-300 border px-3 py-2 focus:border-brand-500 focus:ring-brand-500"></textarea>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" @click="showKasModal = false" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm bg-brand-600 hover:bg-brand-700 text-white rounded-lg">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Utang Piutang -->
    <div x-show="showUPModal" style="display: none;" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center print:hidden">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6" @click.away="showUPModal = false">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Catat Utang / Piutang</h3>
            <form @submit.prevent="saveUP()">
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                            <input type="date" x-model="formUP.tanggal" required class="w-full rounded-lg border-gray-300 border px-3 py-2 focus:border-brand-500 focus:ring-brand-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis</label>
                            <select x-model="formUP.jenis" required class="w-full rounded-lg border-gray-300 border px-3 py-2 focus:border-brand-500 focus:ring-brand-500">
                                <option value="utang">Utang (Kewajiban)</option>
                                <option value="piutang">Piutang (Hak)</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp)</label>
                        <input type="text" x-model="formUP.nominal" @input="formatRupiah($event, 'formUP', 'nominal')" required class="w-full rounded-lg border-gray-300 border px-3 py-2 focus:border-brand-500 focus:ring-brand-500 font-bold text-lg" placeholder="0">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan / Kepada</label>
                        <textarea x-model="formUP.keterangan" rows="2" required class="w-full rounded-lg border-gray-300 border px-3 py-2 focus:border-brand-500 focus:ring-brand-500"></textarea>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" @click="showUPModal = false" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm bg-brand-600 hover:bg-brand-700 text-white rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function keuanganApp() {
    return {
        tabs: [
            { id: 'kas', label: 'Kas Harian', icon: 'arrow-left-right' },
            { id: 'utang_piutang', label: 'Utang & Piutang', icon: 'credit-card' }
        ],
        activeTab: 'kas',
        
        formKas: { tanggal: new Date().toISOString().split('T')[0], jenis: '', kategori_dana_id: '', nominal: '', keterangan: '' },
        formUP: { tanggal: new Date().toISOString().split('T')[0], jenis: 'utang', nominal: '', keterangan: '' },
        
        showKasModal: false,
        showUPModal: false,
        
        dtKas: null,
        dtUP: null,

        switchTab(tabId) {
            this.activeTab = tabId;
            this.$nextTick(() => {
                if (this.dtKas) this.dtKas.columns.adjust();
                if (this.dtUP) this.dtUP.columns.adjust();
                if (typeof AOS !== 'undefined') AOS.refresh();
            });
        },

        init() {
            this.$nextTick(() => {
                this.initDT();
            });
        },
        
        formatCurrency(num) {
            return Number(num || 0).toLocaleString('id-ID');
        },
        
        formatRupiah(e, form, field) {
            let val = e.target.value.replace(/[^,\d]/g, '').toString();
            let split = val.split(',');
            let sisa = split[0].length % 3;
            let rupiah = split[0].substr(0, sisa);
            let ribuan = split[0].substr(sisa).match(/\d{3}/gi);
            if(ribuan){
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            this[form][field] = rupiah;
        },

        initDT() {
            let self = this;
            if ($.fn.DataTable.isDataTable('#tableKas')) {
                $('#tableKas').DataTable().destroy();
            }
            this.dtKas = $('#tableKas').DataTable({
                autoWidth: false,
                ajax: {
                    url: (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/api/keuangan/list_kas',
                    type: 'POST',
                    data: function(d) { d.csrf_token = api.csrfToken; },
                    dataSrc: function(json) { return json.data || []; }
                },
                columns: [
                    { data: 'tanggal' },
                    { data: 'jenis', render: function(data) {
                        return data == 'pemasukan' 
                            ? '<span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs uppercase">Pemasukan</span>'
                            : '<span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs uppercase">Pengeluaran</span>';
                    }},
                    { data: 'nama_kategori', render: function(data, type, row) {
                        if (!data) return '-';
                        let badge = '';
                        if (row.jenis_dana == 'tanpa_pembatasan') {
                            badge = '<span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-[10px]">Tanpa Pembatasan</span>';
                        } else if (row.jenis_dana == 'dengan_pembatasan') {
                            badge = '<span class="px-2 py-0.5 bg-purple-100 text-purple-700 rounded-full text-[10px]">Dengan Pembatasan</span>';
                        }
                        return `<div class="font-medium text-gray-800">${data}</div><div class="mt-1">${badge}</div>`;
                    }},
                    { data: 'keterangan' },
                    { data: 'nominal', className: 'text-right font-medium', render: function(data) {
                        return Number(data).toLocaleString('id-ID');
                    }},
                    { data: 'id', className: 'text-right', render: function(data, type, row) {
                        return `<div class="flex justify-end gap-2"><button onclick="window.deleteKas(${data})" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-1.5 rounded transition-colors" title="Hapus"><i data-lucide="trash-2" class="w-4 h-4"></i></button></div>`;
                    }}
                ],
                order: [[0, 'desc']],
                drawCallback: function() {
                    if (window.lucide) { lucide.createIcons(); }
                }
            });
            
            window.deleteKas = async (id) => {
                if (confirm('Yakin ingin menghapus transaksi ini?')) {
                    let res = await api.post('keuangan/delete_kas', {id: id});
                    if (res.status === 'success') {
                        self.dtKas.ajax.reload(null, false);
                    }
                }
            };
            
            if ($.fn.DataTable.isDataTable('#tableUP')) {
                $('#tableUP').DataTable().destroy();
            }
            this.dtUP = $('#tableUP').DataTable({
                autoWidth: false,
                ajax: {
                    url: (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/api/keuangan/list_utang_piutang',
                    type: 'POST',
                    data: function(d) { d.csrf_token = api.csrfToken; },
                    dataSrc: function(json) { return json.data || []; }
                },
                columns: [
                    { data: 'tanggal' },
                    { data: 'jenis', render: function(data) {
                        return data == 'utang' 
                            ? '<span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Utang (Kewajiban)</span>'
                            : '<span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Piutang (Hak)</span>';
                    }},
                    { data: 'keterangan' },
                    { data: 'nominal', className: 'text-right font-medium', render: function(data) {
                        return Number(data).toLocaleString('id-ID');
                    }},
                    { data: 'status', render: function(data, type, row) {
                        let btnText = data == 'lunas' ? 'Lunas' : 'Belum Lunas';
                        let btnColor = data == 'lunas' ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700 hover:bg-orange-200 cursor-pointer';
                        return `<button onclick="window.updateStatusUP(${row.id}, '${data}')" class="px-2 py-1 rounded-full text-xs font-medium transition-colors ${btnColor}" ${data == 'lunas' ? 'disabled' : ''}>${btnText}</button>`;
                    }},
                    { data: 'id', className: 'text-right', render: function(data, type, row) {
                        return data ? `<div class="flex justify-end gap-2"><button onclick="window.deleteUP(${data})" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-1.5 rounded transition-colors" title="Hapus"><i data-lucide="trash-2" class="w-4 h-4"></i></button></div>` : '';
                    }}
                ],
                order: [[0, 'desc']],
                drawCallback: function() {
                    if (window.lucide) { lucide.createIcons(); }
                }
            });

            window.updateStatusUP = async (id, currentStatus) => {
                if (currentStatus === 'lunas') return;
                let confirm = await Swal.fire({
                    title: 'Tandai Lunas?',
                    text: "Apakah utang/piutang ini sudah diselesaikan?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    confirmButtonText: 'Ya, Lunas!'
                });
                
                if (confirm.isConfirmed) {
                    let res = await api.post('keuangan/update_status_up', { id: id, status: 'lunas' });
                    if (res.status === 'success') {
                        self.dtUP.ajax.reload(null, false);
                        Swal.fire('Berhasil', 'Status berhasil diperbarui', 'success');
                    }
                }
            };
            
            // Delete UP is not fully implemented in API yet, skipping UI for it to avoid errors if missing, 
            // wait, it is rendered in columns. I'll mock it if missing.
            window.deleteUP = async (id) => {
                Swal.fire('Info', 'Fitur hapus belum tersedia di API (atau silakan ditambahkan).', 'info');
            };
        },

        async downloadTemplateKas() {
            window.location.href = (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/api/keuangan/download_template_kas';
        },

        async importKas(event) {
            let file = event.target.files[0];
            if (!file) return;
            
            let formData = new FormData();
            formData.append('file', file);
            formData.append('csrf_token', api.csrfToken);
            
            try {
                let res = await fetch((typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/api/keuangan/import_kas', {
                    method: 'POST',
                    body: formData
                });
                res = await res.json();
                
                if (res.status === 'success') {
                    this.dtKas.ajax.reload();
                    Swal.fire('Berhasil', res.message, 'success');
                } else {
                    Swal.fire('Gagal', res.message, 'error');
                }
            } catch (e) {
                Swal.fire('Gagal', 'Terjadi kesalahan sistem', 'error');
            }
            event.target.value = '';
        },

        openKasModal() { this.formKas = { tanggal: new Date().toISOString().split('T')[0], jenis: '', kategori_dana_id: '', nominal: '', keterangan: '' }; this.showKasModal = true; },
        async saveKas() {
            try {
                let res = await api.post('keuangan/add_kas', this.formKas);
                if (res.status === 'success') {
                    this.showKasModal = false;
                    this.dtKas.ajax.reload();
                    Swal.fire({icon:'success', title:'Tersimpan', toast:true, position:'top-end', showConfirmButton:false, timer:1500});
                }
            } catch(e) { alert(e.message); }
        },

        openUPModal() { this.formUP = { tanggal: new Date().toISOString().split('T')[0], jenis: 'utang', nominal: '', keterangan: '' }; this.showUPModal = true; },
        async saveUP() {
            let res = await api.post('keuangan/add_utang_piutang', this.formUP);
            if (res.status === 'success') {
                this.showUPModal = false;
                this.dtUP.ajax.reload(null, false);
                Swal.fire({icon:'success', title:'Tersimpan', toast:true, position:'top-end', showConfirmButton:false, timer:1500});
            }
        }
    }
}
</script>

