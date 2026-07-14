<?php
$role = strtolower(trim($_SESSION['role'] ?? ''));
$can_edit = in_array($role, ['superadmin', 'admin', 'pembina', 'ketua']);
?>
<!-- DEBUG ROLE: '<?= htmlspecialchars($role) ?>', CAN_EDIT: <?= $can_edit ? 'true' : 'false' ?> -->
<div class="space-y-6" x-data="dokumenData('<?= $dokumen_kategori ?>')" x-init="initData()">
    <!-- Include Quill for Rich Text Editor -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

    <div class="flex justify-between items-center no-print" data-aos="fade-down">
        <div>
            <h2 class="text-2xl font-bold text-gray-800"><?= $dokumen_title ?></h2>
            <p class="text-gray-600 text-sm mt-1">Kelola dan baca dokumen <?= $dokumen_title ?>.</p>
        </div>
        <button @click="printPDF()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2 shadow-sm">
            <i data-lucide="printer" class="w-4 h-4"></i>
            Cetak PDF
        </button>
    </div>

    <!-- Print View Container -->
    <div id="print-container" class="hidden print:block p-8 bg-white text-black">
        <h1 class="text-3xl font-bold text-center mb-8 uppercase"><?= $dokumen_title ?></h1>
        <template x-for="(bab, index) in babs" :key="bab.id">
            <div class="mb-8">
                <h2 class="text-xl font-bold mb-4" x-text="'BAB ' + bab.bab_ke + ' - ' + bab.judul_bab"></h2>
                <div class="prose max-w-none print-prose" x-html="bab.konten"></div>
            </div>
        </template>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col md:flex-row min-h-[600px] no-print" data-aos="fade-up" data-aos-delay="100">
        
        <!-- Sidebar Tabs -->
        <div class="w-full md:w-64 bg-gray-50 border-b md:border-b-0 md:border-r border-gray-100 flex flex-col">
            <div class="p-4 border-b border-gray-200">
                <h3 class="font-bold text-gray-700 uppercase tracking-wider text-sm">Daftar Bab</h3>
            </div>
            <div class="flex-1 overflow-y-auto p-2 space-y-1">
                <template x-if="loading">
                    <div class="p-4 text-center text-gray-500">Memuat...</div>
                </template>
                <template x-for="(bab, index) in babs" :key="bab.id">
                    <button @click="selectBab(index)" 
                            :class="{'bg-brand-50 text-brand-700 font-semibold border-brand-500': activeIndex === index, 'text-gray-600 hover:bg-gray-100 border-transparent': activeIndex !== index}"
                            class="w-full text-left px-3 py-3 rounded-lg text-sm transition-colors border-l-4 flex items-center justify-between group">
                        <span class="truncate pr-2" x-text="'BAB ' + bab.bab_ke + ' ' + bab.judul_bab"></span>
                        <i data-lucide="chevron-right" class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" :class="{'opacity-100': activeIndex === index}"></i>
                    </button>
                </template>
            </div>
        </div>

        <!-- Content Area -->
        <div class="flex-1 flex flex-col bg-white">
            <template x-if="activeBab">
                <div class="flex-1 flex flex-col h-full">
                    <!-- Header -->
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-white z-10 sticky top-0">
                        <div>
                            <h3 class="text-xl font-bold text-gray-800" x-text="'BAB ' + activeBab.bab_ke"></h3>
                            <?php if ($can_edit): ?>
                            <div x-show="isEditing" class="mt-2">
                                <input type="text" x-model="editJudul" class="block w-full min-w-[300px] border border-gray-300 rounded-md shadow-sm py-1 px-2 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm font-semibold" placeholder="Judul Bab">
                            </div>
                            <?php endif; ?>
                            <p x-show="!isEditing" class="text-gray-600 font-medium mt-1 uppercase tracking-wide" x-text="activeBab.judul_bab"></p>
                        </div>
                        
                        <?php if ($can_edit): ?>
                        <div class="flex gap-2">
                            <button x-show="!isEditing" @click="startEdit()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1.5 rounded text-sm font-medium transition-colors flex items-center gap-1.5">
                                <i data-lucide="edit-3" class="w-4 h-4"></i> Edit
                            </button>
                            <button x-show="isEditing" @click="cancelEdit()" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-3 py-1.5 rounded text-sm font-medium transition-colors">
                                Batal
                            </button>
                            <button x-show="isEditing" @click="saveData()" :disabled="saving" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-1.5 rounded text-sm font-medium transition-colors flex items-center gap-1.5 disabled:opacity-50">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                <span x-show="!saving">Simpan</span>
                                <span x-show="saving">Menyimpan...</span>
                            </button>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Reader View -->
                    <div x-show="!isEditing" class="p-8 flex-1 overflow-y-auto prose max-w-none">
                        <div x-html="activeBab.konten"></div>
                    </div>

                    <!-- Editor View -->
                    <?php if ($can_edit): ?>
                    <div x-show="isEditing" class="flex-1 flex flex-col h-full bg-gray-50 p-4">
                        <div class="bg-white border border-gray-200 rounded-lg shadow-sm flex-1 flex flex-col overflow-hidden">
                            <div id="quill-editor" class="flex-1 min-h-[400px]"></div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </template>
        </div>
    </div>
</div>

<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .no-print {
            display: none !important;
        }
        #print-container, #print-container * {
            visibility: visible;
        }
        #print-container {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .print-prose {
            font-family: serif;
            line-height: 1.6;
        }
        .print-prose h3, .print-prose h4 { margin-top: 1rem; margin-bottom: 0.5rem; }
        .print-prose p { margin-bottom: 1rem; }
    }
</style>

<script>
    let quill = null;

    document.addEventListener('alpine:init', () => {
        Alpine.data('dokumenData', (kategori) => ({
            kategori: kategori,
            loading: true,
            saving: false,
            babs: [],
            activeIndex: 0,
            isEditing: false,
            editJudul: '',
            
            get activeBab() {
                return this.babs.length > 0 ? this.babs[this.activeIndex] : null;
            },

            async initData() {
                try {
                    const res = await api.get(`dokumen/list?kategori=${this.kategori}`);
                    if (res.status === 'success') {
                        this.babs = res.data;
                        setTimeout(() => lucide.createIcons(), 50);
                    }
                } catch(e) {} finally {
                    this.loading = false;
                }
            },

            selectBab(index) {
                if (this.isEditing) {
                    Swal.fire({
                        title: 'Batal mengedit?',
                        text: "Perubahan Anda belum disimpan.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Pindah Bab',
                        cancelButtonText: 'Tetap disini'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.isEditing = false;
                            this.activeIndex = index;
                        }
                    });
                } else {
                    this.activeIndex = index;
                }
            },

            startEdit() {
                this.isEditing = true;
                this.editJudul = this.activeBab.judul_bab;
                
                this.$nextTick(() => {
                    if (!quill) {
                        quill = WYSIWYG.createEditor('#quill-editor');
                    }
                    quill.root.innerHTML = this.activeBab.konten || '';
                });
            },

            cancelEdit() {
                this.isEditing = false;
            },

            async saveData() {
                if (!this.editJudul.trim()) {
                    Swal.fire('Error', 'Judul Bab tidak boleh kosong!', 'error');
                    return;
                }
                
                this.saving = true;
                const htmlContent = quill.root.innerHTML;
                
                try {
                    const payload = {
                        id: this.activeBab.id,
                        judul_bab: this.editJudul,
                        konten: htmlContent
                    };
                    
                    const res = await api.post('dokumen/save', payload);
                    if (res.status === 'success') {
                        this.activeBab.judul_bab = this.editJudul;
                        this.activeBab.konten = htmlContent;
                        this.isEditing = false;
                        
                        Swal.fire({
                            toast: true, position: 'top-end', icon: 'success',
                            title: res.message, showConfirmButton: false, timer: 1500
                        });
                    } else {
                        Swal.fire('Gagal', res.message || 'Gagal menyimpan dokumen', 'error');
                    }
                } catch(e) {
                    Swal.fire('Gagal', e.message || 'Terjadi kesalahan sistem', 'error');
                } finally {
                    this.saving = false;
                }
            },
            
            printPDF() {
                if (this.isEditing) {
                    Swal.fire('Peringatan', 'Harap simpan atau batalkan mode edit sebelum mencetak.', 'warning');
                    return;
                }
                window.print();
            }
        }));
    });
</script>
