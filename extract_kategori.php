<?php
$c = file_get_contents('views/pages/keuangan.php');

// 1. Extract Kategori Dana HTML block
$startKat = '<!-- Kategori Dana -->';
$endKat = '<!-- TAB 2: Input Kas Harian -->';
$pos1 = strpos($c, $startKat);
$pos2 = strpos($c, $endKat);
$htmlKat = substr($c, $pos1, $pos2 - $pos1 - 24); // Remove some closing div tags

// Remove it from keuangan.php, and fix grid to not be grid-cols-2 anymore
$c = substr($c, 0, $pos1) . '</div>' . substr($c, $pos2);
$c = str_replace('<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">', '<div>', $c);

// 2. Extract Modal Kategori
$startModal = '<!-- Modal Kategori Dana -->';
$endModal = '<!-- Modal Input Kas -->';
$pos3 = strpos($c, $startModal);
$pos4 = strpos($c, $endModal);
$htmlModal = substr($c, $pos3, $pos4 - $pos3);
$c = substr($c, 0, $pos3) . substr($c, $pos4);

// 3. Extract Alpine Methods for Kategori
// We need to copy `listKategori: [],`, `formKat: {...}`, `openKatModal`, `saveKategori`, `deleteKategori`, `initDT` for tableKategori
$alpineKat = '
    function kategoriApp() {
        return {
            formKat: { nama_kategori: \'\', jenis: \'tanpa_pembatasan\', keterangan: \'\' },
            isEditKat: false,
            editKatId: null,
            showKatModal: false,
            dtKategori: null,
            
            init() {
                this.$nextTick(() => {
                    this.initDT();
                });
            },

            initDT() {
                let self = this;
                this.dtKategori = $(\'#tableKategori\').DataTable({
                    ajax: {
                        url: \'/attaqwa/api/keuangan/list_kategori\',
                        type: \'POST\',
                        data: function(d) {
                            d.csrf_token = api.csrfToken;
                        }
                    },
                    columns: [
                        { data: \'id\' },
                        { data: \'nama_kategori\' },
                        { 
                            data: \'jenis\',
                            render: function(data) {
                                if (data === \'tanpa_pembatasan\') return \'<span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs font-semibold">Tanpa Pembatasan</span>\';
                                if (data === \'dengan_pembatasan\') return \'<span class="bg-purple-100 text-purple-700 px-2 py-1 rounded text-xs font-semibold">Dengan Pembatasan</span>\';
                                return data;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            className: \'text-right\',
                            render: function(data, type, row) {
                                return `
                                    <div class="flex justify-end gap-2">
                                        <button class="btn-edit-kat p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" data-id="${row.id}" data-nama="${row.nama_kategori}" data-jenis="${row.jenis}" data-ket="${row.keterangan || \'\'}">
                                            <i data-lucide="edit" class="w-4 h-4"></i>
                                        </button>
                                        <button class="btn-delete-kat p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition-colors" data-id="${row.id}">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                `;
                            }
                        }
                    ],
                    order: [[0, \'desc\']],
                    drawCallback: function() {
                        lucide.createIcons();
                    }
                });

                $(\'#tableKategori\').on(\'click\', \'.btn-edit-kat\', function() {
                    self.openKatModal(true, $(this).data());
                });
                $(\'#tableKategori\').on(\'click\', \'.btn-delete-kat\', function() {
                    self.deleteKategori($(this).data(\'id\'));
                });
            },

            openKatModal(isEdit = false, data = null) {
                this.isEditKat = isEdit;
                if (isEdit && data) {
                    this.editKatId = data.id;
                    this.formKat = {
                        nama_kategori: data.nama,
                        jenis: data.jenis,
                        keterangan: data.ket
                    };
                } else {
                    this.editKatId = null;
                    this.formKat = { nama_kategori: \'\', jenis: \'tanpa_pembatasan\', keterangan: \'\' };
                }
                this.showKatModal = true;
            },

            async saveKategori() {
                let url = this.isEditKat ? \'keuangan/update_kategori\' : \'keuangan/save_kategori\';
                let payload = { ...this.formKat };
                if (this.isEditKat) payload.id = this.editKatId;

                let res = await api.post(url, payload);
                if (res && res.status === \'success\') {
                    this.showKatModal = false;
                    this.dtKategori.ajax.reload();
                    Swal.fire(\'Berhasil\', \'Kategori dana disimpan\', \'success\');
                }
            },

            async deleteKategori(id) {
                let confirm = await Swal.fire({
                    title: \'Hapus Kategori?\',
                    text: "Data yang dihapus tidak bisa dikembalikan!",
                    icon: \'warning\',
                    showCancelButton: true,
                    confirmButtonColor: \'#ef4444\',
                    confirmButtonText: \'Ya, Hapus!\'
                });
                
                if (confirm.isConfirmed) {
                    let res = await api.post(\'keuangan/delete_kategori\', { id: id });
                    if (res && res.status === \'success\') {
                        this.dtKategori.ajax.reload();
                        Swal.fire(\'Terhapus\', \'Kategori berhasil dihapus\', \'success\');
                    }
                }
            }
        }
    }
';

$kategoriPage = '<?php
// Halaman Kategori Dana ISAK 35
?>
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Kategori Dana (ISAK 35)</h2>
        <p class="text-sm text-gray-500 mt-1">Kelola daftar kategori kas berdasarkan pembatasan dana.</p>
    </div>
</div>

<div x-data="kategoriApp()" class="space-y-6">
    ' . $htmlKat . '
    ' . $htmlModal . '
</div>

<script>
' . $alpineKat . '
</script>
';

file_put_contents('views/pages/kategori_dana.php', $kategoriPage);

// Remove listKategori, dtKategori from keuanganApp
$c = preg_replace('/listKategori:\s*\[\],/', '', $c);
$c = preg_replace('/formKat:\s*\{.*?\},/s', '', $c);
$c = preg_replace('/isEditKat:\s*false,/', '', $c);
$c = preg_replace('/editKatId:\s*null,/', '', $c);
$c = preg_replace('/showKatModal:\s*false,/', '', $c);

// Remove the Kategori datatable initialization from initDT
$c = preg_replace('/this\.dtKategori\s*=\s*\$\(\'#tableKategori\'\)\.DataTable\(\{.*?(?=\s*this\.dtKas)/s', '', $c);

// Rename tab Setup & Kategori to Setup Saldo
$c = str_replace("{ id: 'setup', label: 'Setup & Kategori', icon: 'settings' },", "{ id: 'setup', label: 'Setup Saldo', icon: 'settings' },", $c);

// Replace leftover openKatModal, saveKategori, deleteKategori from keuangan.php
$c = preg_replace('/openKatModal\(.*?\)\s*\{.*?\}(?=\s*async saveKategori)/s', '', $c);
$c = preg_replace('/async saveKategori\(\)\s*\{.*?\}(?=\s*async deleteKategori)/s', '', $c);
$c = preg_replace('/async deleteKategori\(id\)\s*\{.*?\}(?=\s*openKasModal)/s', '', $c);

file_put_contents('views/pages/keuangan.php', $c);
echo "UI Extracted";
