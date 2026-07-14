<?php
$role = strtolower(trim($_SESSION['role'] ?? ''));
$can_edit = in_array($role, ['superadmin', 'admin', 'pembina', 'ketua']);
?>
<div class="space-y-6" x-data="sopApp()" x-init="initData()">
    <!-- Include Quill for Rich Text Editor -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

    <!-- Page Header & PDF Print Button -->
    <div class="flex justify-between items-center no-print" data-aos="fade-down">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Standar Operational Procedure (SOP)</h2>
            <p class="text-gray-600 text-sm mt-1">Pedoman standar operasional tata kelola Keuangan dan Administrasi Yayasan At-Taqwa.</p>
        </div>
        <button @click="printPDF()" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2 shadow-sm">
            <i data-lucide="printer" class="w-4 h-4"></i>
            Cetak PDF
        </button>
    </div>

    <!-- Tab Selection Bar -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-2 flex space-x-2 no-print" data-aos="fade-up">
        <button @click="switchTab('sop_keuangan', 'SOP Keuangan Yayasan')" 
                :class="activeTab === 'sop_keuangan' ? 'bg-brand-50 text-brand-700 font-semibold border-brand-200' : 'text-gray-600 hover:bg-gray-50 border-transparent'"
                class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all flex items-center gap-2 border">
            <i data-lucide="wallet" class="w-4 h-4 text-brand-600"></i>
            <span>SOP Keuangan</span>
        </button>
        <button @click="switchTab('sop_administrasi', 'SOP Administrasi & Keorganisasian')" 
                :class="activeTab === 'sop_administrasi' ? 'bg-brand-50 text-brand-700 font-semibold border-brand-200' : 'text-gray-600 hover:bg-gray-50 border-transparent'"
                class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all flex items-center gap-2 border">
            <i data-lucide="clipboard-list" class="w-4 h-4 text-brand-600"></i>
            <span>SOP Administrasi</span>
        </button>
    </div>

    <!-- Printable PDF Container -->
    <div id="print-container" class="hidden print:block p-8 bg-white text-black">
        <h1 class="text-3xl font-bold text-center mb-2 uppercase" x-text="docTitle"></h1>
        <p class="text-center text-gray-500 mb-8 border-b pb-4">YAYASAN AT-TAQWA - STANDAR OPERATIONAL PROCEDURE</p>
        <template x-for="(bab, index) in babs" :key="bab.id">
            <div class="mb-8">
                <h2 class="text-xl font-bold mb-4 border-b pb-1" x-text="'BAB ' + bab.bab_ke + ' - ' + bab.judul_bab"></h2>
                <div class="prose max-w-none print-prose" x-html="bab.konten"></div>
            </div>
        </template>
    </div>

    <!-- Main Content Container (Tabs + Chapters Sidebar + Reader/Editor) -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col md:flex-row min-h-[600px] no-print" data-aos="fade-up" data-aos-delay="100">
        
        <!-- Sidebar Chapters list -->
        <div class="w-full md:w-72 bg-gray-50/70 border-b md:border-b-0 md:border-r border-gray-100 flex flex-col">
            <div class="p-4 border-b border-gray-200 flex justify-between items-center bg-gray-100/50">
                <h3 class="font-bold text-gray-700 uppercase tracking-wider text-xs flex items-center gap-1.5">
                    <i data-lucide="book-marked" class="w-4 h-4 text-brand-600"></i>
                    Daftar Bab / Sub-SOP
                </h3>
            </div>
            <div class="flex-1 overflow-y-auto p-2 space-y-1">
                <template x-if="loading">
                    <div class="p-6 text-center text-sm text-gray-500 flex items-center justify-center gap-2">
                        <i data-lucide="loader-2" class="w-4 h-4 animate-spin text-brand-600"></i>
                        <span>Memuat dokumen...</span>
                    </div>
                </template>
                <template x-if="!loading && babs.length === 0">
                    <div class="p-6 text-center text-xs text-gray-400">
                        Belum ada bab tersimpan dalam dokumen ini.
                    </div>
                </template>
                <template x-for="(bab, index) in babs" :key="bab.id">
                    <button @click="selectBab(index)" 
                            :class="{'bg-white text-brand-700 font-semibold shadow-sm border-brand-500': activeIndex === index, 'text-gray-600 hover:bg-white/80 border-transparent': activeIndex !== index}"
                            class="w-full text-left px-3.5 py-3 rounded-lg text-sm transition-all border-l-4 flex items-center justify-between group">
                        <span class="truncate pr-2" x-text="'BAB ' + bab.bab_ke + ': ' + bab.judul_bab"></span>
                        <i data-lucide="chevron-right" class="w-4 h-4 shrink-0 transition-opacity" :class="{'opacity-100 text-brand-600': activeIndex === index, 'opacity-0 group-hover:opacity-60': activeIndex !== index}"></i>
                    </button>
                </template>
            </div>
        </div>

        <!-- Content Area (Viewer / Editor) -->
        <div class="flex-1 flex flex-col bg-white">
            <template x-if="activeBab">
                <div class="flex-1 flex flex-col h-full">
                    <!-- Chapter Header & Action Buttons -->
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-white z-10 sticky top-0">
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-brand-50 text-brand-700 text-xs font-semibold mb-1">
                                <span x-text="'BAB ' + activeBab.bab_ke"></span>
                            </div>
                            <?php if ($can_edit): ?>
                            <div x-show="isEditing" class="mt-2">
                                <input type="text" x-model="editJudul" class="block w-full min-w-[320px] border border-gray-300 rounded-md shadow-sm py-1.5 px-3 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm font-semibold" placeholder="Judul Bab">
                            </div>
                            <?php endif; ?>
                            <h3 x-show="!isEditing" class="text-xl font-bold text-gray-800 mt-0.5" x-text="activeBab.judul_bab"></h3>
                        </div>
                        
                        <?php if ($can_edit): ?>
                        <div class="flex gap-2">
                            <button x-show="!isEditing" @click="startEdit()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3.5 py-1.5 rounded-lg text-sm font-medium transition-colors flex items-center gap-1.5 shadow-sm">
                                <i data-lucide="edit-3" class="w-4 h-4"></i> Edit Bab
                            </button>
                            <button x-show="isEditing" @click="cancelEdit()" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-3.5 py-1.5 rounded-lg text-sm font-medium transition-colors">
                                Batal
                            </button>
                            <button x-show="isEditing" @click="saveData()" :disabled="saving" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-1.5 rounded-lg text-sm font-medium transition-colors flex items-center gap-1.5 disabled:opacity-50 shadow-sm">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                <span x-text="saving ? 'Menyimpan...' : 'Simpan Bab'"></span>
                            </button>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Reader View Mode -->
                    <div x-show="!isEditing" class="p-8 flex-1 overflow-y-auto prose max-w-none">
                        <div x-html="activeBab.konten"></div>
                    </div>

                    <!-- Editor View Mode -->
                    <?php if ($can_edit): ?>
                    <div x-show="isEditing" class="flex-1 flex flex-col h-full bg-gray-50 p-4">
                        <div class="bg-white border border-gray-200 rounded-lg shadow-sm flex-1 flex flex-col overflow-hidden">
                            <div id="quill-sop-editor" class="flex-1 min-h-[420px]"></div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </template>
            <template x-if="!activeBab && !loading">
                <div class="flex-1 flex items-center justify-center p-12 text-center text-gray-400">
                    <div>
                        <i data-lucide="file-x-2" class="w-12 h-12 mx-auto mb-3 opacity-40"></i>
                        <p class="text-base font-medium">Pilih bab dari daftar di sebelah kiri untuk membaca konten SOP.</p>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

<style>
    @media print {
        body * { visibility: hidden; }
        .no-print { display: none !important; }
        #print-container, #print-container * { visibility: visible; }
        #print-container { position: absolute; left: 0; top: 0; width: 100%; }
        .print-prose { font-family: serif; line-height: 1.6; }
        .print-prose h3, .print-prose h4 { margin-top: 1rem; margin-bottom: 0.5rem; }
        .print-prose p { margin-bottom: 1rem; }
    }
</style>

<script>
    let sopQuill = null;

    document.addEventListener('alpine:init', () => {
        Alpine.data('sopApp', () => ({
            activeTab: 'sop_keuangan',
            docTitle: 'SOP Keuangan Yayasan',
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
                await this.loadDocument(this.activeTab);
            },

            async switchTab(kategori, title) {
                if (this.isEditing) {
                    const confirm = await Swal.fire({
                        title: 'Batal Mengedit?',
                        text: "Perubahan pada bab ini belum disimpan.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Pindah Tab',
                        cancelButtonText: 'Tetap di sini'
                    });
                    if (!confirm.isConfirmed) return;
                    this.isEditing = false;
                }

                this.activeTab = kategori;
                this.docTitle = title;
                await this.loadDocument(kategori);
            },

            async loadDocument(kategori) {
                this.loading = true;
                this.babs = [];
                this.activeIndex = 0;
                try {
                    const res = await api.get(`dokumen/list?kategori=${kategori}`);
                    if (res.status === 'success') {
                        this.babs = res.data;
                        setTimeout(() => lucide.createIcons(), 50);
                    }
                } catch(e) {
                    console.error(e);
                } finally {
                    this.loading = false;
                }
            },

            selectBab(index) {
                if (this.isEditing) {
                    Swal.fire({
                        title: 'Batal Mengedit?',
                        text: "Perubahan pada bab ini belum disimpan.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Pindah Bab',
                        cancelButtonText: 'Tetap di sini'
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
                    if (!sopQuill) {
                        sopQuill = WYSIWYG.createEditor('#quill-sop-editor');
                    }
                    sopQuill.root.innerHTML = this.activeBab.konten || '';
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
                const htmlContent = sopQuill.root.innerHTML;
                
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
