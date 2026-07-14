<?php
// Halaman Kategori Dana ISAK 35
?>
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Kategori Dana (ISAK 35)</h2>
        <p class="text-sm text-gray-500 mt-1">Kelola daftar kategori kas berdasarkan pembatasan dana.</p>
    </div>
</div>

<div x-data="kategoriApp()" class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                <i data-lucide="tags" class="w-5 h-5 text-brand-500"></i> Kategori Dana (ISAK 35)
            </h3>
            <button @click="openKatModal()" class="bg-brand-50 text-brand-600 hover:bg-brand-100 px-3 py-1.5 rounded-lg text-xs font-medium flex items-center gap-1">
                <i data-lucide="plus" class="w-3 h-3"></i> Tambah
            </button>
        </div>
        <div class="overflow-x-auto w-full">
            <table id="tableKategori" class="w-full text-left border-collapse" style="width: 100% !important;">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="px-6 py-4 font-medium rounded-tl-lg">ID</th>
                        <th class="px-6 py-4 font-medium">Nama Kategori</th>
                        <th class="px-6 py-4 font-medium">Jenis (ISAK 35)</th>
                        <th class="px-6 py-4 font-medium text-right rounded-tr-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100"></tbody>
            </table>
        </div>
    </div>

    <!-- Modal Kategori Dana -->
    <div x-show="showKatModal" style="display: none;" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center print:hidden">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6" @click.away="showKatModal = false">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Tambah Kategori Dana</h3>
            <form @submit.prevent="saveKategori()">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                        <input type="text" x-model="formKat.nama_kategori" required class="w-full rounded-lg border-gray-300 border px-3 py-2 focus:border-brand-500 focus:ring-brand-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis ISAK 35</label>
                        <select x-model="formKat.jenis" class="w-full rounded-lg border-gray-300 border px-3 py-2 focus:border-brand-500 focus:ring-brand-500">
                            <option value="tanpa_pembatasan">Tanpa Pembatasan</option>
                            <option value="dengan_pembatasan">Dengan Pembatasan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                        <textarea x-model="formKat.keterangan" rows="3" class="w-full rounded-lg border-gray-300 border px-3 py-2 focus:border-brand-500 focus:ring-brand-500"></textarea>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" @click="showKatModal = false" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm bg-brand-600 hover:bg-brand-700 text-white rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function kategoriApp() {
    return {
        formKat: { nama_kategori: '', jenis: 'tanpa_pembatasan', keterangan: '' },
        showKatModal: false,
        dtKategori: null,
        
        init() {
            this.$nextTick(() => {
                this.initDT();
            });
        },

        initDT() {
            let self = this;
            this.dtKategori = $('#tableKategori').DataTable({
                autoWidth: false,
                ajax: {
                    url: '/attaqwa/api/keuangan/list_kategori_dana',
                    type: 'POST',
                    data: function(d) {
                        d.csrf_token = api.csrfToken;
                    },
                    dataSrc: function(json) {
                        return json.data || [];
                    }
                },
                columns: [
                    { data: 'id', className: 'font-mono text-xs text-gray-500' },
                    { data: 'nama_kategori' },
                    { 
                        data: 'jenis',
                        render: function(data) {
                            if (data === 'tanpa_pembatasan') return '<span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs">Tanpa Pembatasan</span>';
                            if (data === 'dengan_pembatasan') return '<span class="px-2 py-1 bg-purple-100 text-purple-700 rounded-full text-xs">Dengan Pembatasan</span>';
                            return data;
                        }
                    },
                    {
                        data: 'id',
                        orderable: false,
                        className: 'text-right',
                        render: function(data, type, row) {
                            return `
                                <div class="flex justify-end gap-2">
                                    <button onclick="window.deleteKat(${data})" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            `;
                        }
                    }
                ],
                order: [[0, 'desc']],
                language: { url: '/attaqwa/public/js/i18n/id.json' },
                drawCallback: function() {
                    if (window.lucide) { lucide.createIcons(); }
                }
            });

            window.deleteKat = async (id) => {
                let confirm = await Swal.fire({
                    title: 'Hapus Kategori?',
                    text: "Data yang dihapus tidak bisa dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    confirmButtonText: 'Ya, Hapus!'
                });
                
                if (confirm.isConfirmed) {
                    let res = await api.post('keuangan/delete_kategori_dana', { id: id });
                    if (res && res.status === 'success') {
                        self.dtKategori.ajax.reload(null, false);
                        Swal.fire('Terhapus', 'Kategori berhasil dihapus', 'success');
                    }
                }
            };
        },

        openKatModal() {
            this.formKat = { nama_kategori: '', jenis: 'tanpa_pembatasan', keterangan: '' };
            this.showKatModal = true;
        },

        async saveKategori() {
            let res = await api.post('keuangan/add_kategori_dana', this.formKat);
            if (res && res.status === 'success') {
                this.showKatModal = false;
                this.dtKategori.ajax.reload(null, false);
                Swal.fire({icon:'success', title:'Tersimpan', toast:true, position:'top-end', showConfirmButton:false, timer:1500});
            }
        }
    }
}
</script>

