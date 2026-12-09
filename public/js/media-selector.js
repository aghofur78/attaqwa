/**
 * Universal Media Selector & Full WYSIWYG Editor Module
 * Supports uploading from local drive (laptop/smartphone) OR picking from server media library
 */

window.MediaSelector = {
    modalEl: null,
    onSelectCallback: null,
    activeTab: 'upload',
    selectedFiles: [],

    initModal() {
        if (document.getElementById('universalMediaModal')) return;

        const modalHtml = `
        <div id="universalMediaModal" class="fixed inset-0 z-[9999] hidden flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-sm" role="dialog" aria-modal="true">
            <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 w-full max-w-3xl overflow-hidden transform transition-all flex flex-col max-h-[85vh]">
                <!-- Modal Header -->
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800 text-base flex items-center gap-2">
                        <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Pilih atau Unggah Media Gambar
                    </h3>
                    <button type="button" onclick="MediaSelector.closeModal()" class="text-gray-400 hover:text-gray-600 focus:outline-none p-1 rounded-lg hover:bg-gray-200/50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Tabs Navigation -->
                <div class="flex border-b border-gray-100 bg-white px-6 pt-3 space-x-4">
                    <button type="button" id="tabUploadBtn" onclick="MediaSelector.switchTab('upload')" class="pb-3 border-b-2 font-medium text-sm transition-colors border-brand-600 text-brand-600 flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        Unggah dari HP / Laptop
                    </button>
                    <button type="button" id="tabLibraryBtn" onclick="MediaSelector.switchTab('library')" class="pb-3 border-b-2 font-medium text-sm transition-colors border-transparent text-gray-500 hover:text-gray-700 flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        Pustaka Media Server
                    </button>
                </div>

                <!-- Modal Body Content -->
                <div class="p-6 flex-1 overflow-y-auto min-h-[300px]">
                    <!-- Tab Upload -->
                    <div id="tabUploadContent" class="space-y-4">
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center bg-gray-50 hover:bg-gray-100/50 transition-colors cursor-pointer" onclick="document.getElementById('mediaFileInput').click()">
                            <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                            <p class="text-sm font-semibold text-gray-700 mb-1">Klik untuk memilih satu atau beberapa foto/gambar dari penyimpanan lokal</p>
                            <p class="text-xs text-gray-400">Mendukung format JPG, PNG, WEBP, GIF, SVG (Maksimal 1 MB per gambar)</p>
                            <input type="file" id="mediaFileInput" class="hidden" accept="image/*" multiple onchange="MediaSelector.handleFileSelect(event)">
                        </div>

                        <div id="mediaUploadPreviewContainer" class="hidden space-y-3 pt-2">
                            <div class="flex justify-between items-center px-1">
                                <p id="mediaUploadCount" class="text-xs font-semibold text-gray-700"></p>
                                <button type="button" onclick="MediaSelector.uploadSelectedFiles()" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition-colors flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                    <span>Unggah & Sisipkan Semua Gambar</span>
                                </button>
                            </div>
                            <div id="mediaUploadPreviewGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 max-h-60 overflow-y-auto p-2 border rounded-xl bg-gray-50"></div>
                        </div>
                    </div>

                    <!-- Tab Media Library -->
                    <div id="tabLibraryContent" class="hidden space-y-4">
                        <div id="mediaLibraryLoading" class="text-center py-12 text-gray-400 text-sm">
                            Memuat daftar media server...
                        </div>
                        <div id="mediaLibraryGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3"></div>
                    </div>
                </div>
            </div>
        </div>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
    },

    openModal(callback) {
        this.initModal();
        this.onSelectCallback = callback;
        this.switchTab('upload');
        document.getElementById('universalMediaModal').classList.remove('hidden');
    },

    closeModal() {
        const el = document.getElementById('universalMediaModal');
        if (el) el.classList.add('hidden');
        this.resetUploadState();
    },

    switchTab(tab) {
        this.activeTab = tab;
        const uploadBtn = document.getElementById('tabUploadBtn');
        const libraryBtn = document.getElementById('tabLibraryBtn');
        const uploadContent = document.getElementById('tabUploadContent');
        const libraryContent = document.getElementById('tabLibraryContent');

        if (tab === 'upload') {
            uploadBtn.className = "pb-3 border-b-2 font-medium text-sm transition-colors border-brand-600 text-brand-600 flex items-center gap-1.5";
            libraryBtn.className = "pb-3 border-b-2 font-medium text-sm transition-colors border-transparent text-gray-500 hover:text-gray-700 flex items-center gap-1.5";
            uploadContent.classList.remove('hidden');
            libraryContent.classList.add('hidden');
        } else {
            libraryBtn.className = "pb-3 border-b-2 font-medium text-sm transition-colors border-brand-600 text-brand-600 flex items-center gap-1.5";
            uploadBtn.className = "pb-3 border-b-2 font-medium text-sm transition-colors border-transparent text-gray-500 hover:text-gray-700 flex items-center gap-1.5";
            libraryContent.classList.remove('hidden');
            uploadContent.classList.add('hidden');
            this.loadMediaLibrary();
        }
    },

    handleFileSelect(event) {
        const files = Array.from(event.target.files || []);
        if (!files.length) return;

        const maxSizeBytes = 1 * 1024 * 1024; // 1 MB
        const validFiles = [];
        const oversizedNames = [];

        files.forEach(file => {
            if (file.size > maxSizeBytes) {
                oversizedNames.push(file.name + ' (' + (file.size / (1024 * 1024)).toFixed(2) + ' MB)');
            } else {
                validFiles.push(file);
            }
        });

        if (oversizedNames.length > 0) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Ukuran File Melebihi Batas (Maks 1 MB)',
                    html: `Gambar berikut melebihi batas maksimal 1 MB dan dilewati:<br><br><div class="text-left text-xs bg-red-50 text-red-700 p-3 rounded-lg border border-red-200 max-h-32 overflow-y-auto">${oversizedNames.join('<br>')}</div>`
                });
            } else {
                alert('Ukuran file melebihi 1 MB: ' + oversizedNames.join(', '));
            }
        }

        if (!validFiles.length) {
            this.resetUploadState();
            return;
        }

        this.selectedFiles = validFiles;

        const previewContainer = document.getElementById('mediaUploadPreviewContainer');
        const previewGrid = document.getElementById('mediaUploadPreviewGrid');
        const countEl = document.getElementById('mediaUploadCount');

        countEl.textContent = `${validFiles.length} foto/gambar terpilih siap diunggah`;
        previewGrid.innerHTML = '';

        validFiles.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const card = `
                    <div class="relative bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm flex flex-col group">
                        <div class="aspect-square bg-gray-100 overflow-hidden relative">
                            <img src="${e.target.result}" alt="Preview ${index}" class="w-full h-full object-cover">
                        </div>
                        <div class="p-2 text-[11px] bg-white border-t border-gray-100 truncate text-gray-600">
                            <div class="truncate font-semibold text-gray-800">${file.name}</div>
                            <div class="text-gray-400">${(file.size / 1024).toFixed(1)} KB</div>
                        </div>
                    </div>
                `;
                previewGrid.insertAdjacentHTML('beforeend', card);
            };
            reader.readAsDataURL(file);
        });

        previewContainer.classList.remove('hidden');
    },

    resetUploadState() {
        this.selectedFiles = [];
        const fileInput = document.getElementById('mediaFileInput');
        if (fileInput) fileInput.value = '';
        const previewContainer = document.getElementById('mediaUploadPreviewContainer');
        if (previewContainer) previewContainer.classList.add('hidden');
        const previewGrid = document.getElementById('mediaUploadPreviewGrid');
        if (previewGrid) previewGrid.innerHTML = '';
    },

    async uploadSelectedFiles() {
        if (!this.selectedFiles || !this.selectedFiles.length) {
            if (typeof Swal !== 'undefined') Swal.fire('Error', 'Pilih file terlebih dahulu', 'error');
            return;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        try {
            if (typeof Swal !== 'undefined') Swal.showLoading();
            let successCount = 0;
            let lastErrorMessage = '';

            for (const file of this.selectedFiles) {
                const formData = new FormData();
                formData.append('file', file);
                formData.append('csrf_token', csrfToken);

                try {
                    const baseUrl = (typeof window.BASE_URL !== 'undefined') ? window.BASE_URL : '';
                    const response = await fetch(baseUrl + '/api/media/upload', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        }
                    });
                    const res = await response.json();

                    if (res.status === 'success' && res.url) {
                        successCount++;
                        if (this.onSelectCallback) {
                            this.onSelectCallback(res.url);
                        }
                    } else {
                        lastErrorMessage = res.message || 'Gagal mengunggah file';
                    }
                } catch (e) {
                    console.error(e);
                    lastErrorMessage = 'Gagal memproses pengunggahan di server';
                }
            }

            if (typeof Swal !== 'undefined') Swal.close();

            if (successCount > 0) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: `${successCount} gambar berhasil diunggah dan disisipkan!`,
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
                this.closeModal();
            } else {
                if (typeof Swal !== 'undefined') Swal.fire('Gagal', lastErrorMessage || 'Gagal mengunggah gambar', 'error');
            }
        } catch(e) {
            console.error(e);
            if (typeof Swal !== 'undefined') Swal.fire('Error', 'Terjadi kesalahan saat mengunggah gambar', 'error');
        }
    },

    async loadMediaLibrary() {
        const grid = document.getElementById('mediaLibraryGrid');
        const loading = document.getElementById('mediaLibraryLoading');
        loading.classList.remove('hidden');
        grid.innerHTML = '';

        try {
            const baseUrl = (typeof window.BASE_URL !== 'undefined') ? window.BASE_URL : '';
            const response = await fetch(baseUrl + '/api/media/list');
            const res = await response.json();
            loading.classList.add('hidden');

            if (res.status === 'success' && Array.isArray(res.data) && res.data.length > 0) {
                res.data.forEach(item => {
                    const card = `
                    <div class="group relative bg-gray-50 border border-gray-200 rounded-xl overflow-hidden hover:shadow-md transition-all cursor-pointer flex flex-col" onclick="MediaSelector.selectLibraryItem('${item.url}')">
                        <div class="aspect-square bg-gray-200 overflow-hidden relative">
                            <img src="${item.url}" alt="${item.name}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            <div class="absolute inset-0 bg-brand-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-semibold">
                                Sisipkan
                            </div>
                        </div>
                        <div class="p-2 text-[11px] truncate text-gray-600 bg-white border-t border-gray-100">
                            ${item.name}
                        </div>
                    </div>
                    `;
                    grid.insertAdjacentHTML('beforeend', card);
                });
            } else {
                grid.innerHTML = '<div class="col-span-full text-center py-8 text-xs text-gray-400">Belum ada media tersimpan di server. Silakan unggah foto baru dari HP/Laptop.</div>';
            }
        } catch(e) {
            loading.innerHTML = 'Gagal memuat pustaka media.';
        }
    },

    selectLibraryItem(url) {
        if (this.onSelectCallback) this.onSelectCallback(url);
        this.closeModal();
    }
};

window.WYSIWYG = {
    // Toolbar standard configuration containing Table & Image insertion options
    getToolbarOptions() {
        return [
            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ 'color': [] }, { 'background': [] }],
            [{ 'align': [] }],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            [{ 'indent': '-1'}, { 'indent': '+1' }],
            ['blockquote', 'code-block'],
            ['link', 'image', 'video'],
            ['clean']
        ];
    },

    // Attach Table Insertion Handler
    insertTable(quill) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Sisipkan Tabel',
                html: `
                    <div class="space-y-3 text-left">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Jumlah Baris</label>
                            <input type="number" id="swalTableRows" class="swal2-input !m-0 !w-full" value="3" min="1" max="20">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Jumlah Kolom</label>
                            <input type="number" id="swalTableCols" class="swal2-input !m-0 !w-full" value="3" min="1" max="10">
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Sisipkan Tabel',
                cancelButtonText: 'Batal',
                preConfirm: () => {
                    const rows = parseInt(document.getElementById('swalTableRows').value) || 3;
                    const cols = parseInt(document.getElementById('swalTableCols').value) || 3;
                    return { rows, cols };
                }
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    const { rows, cols } = result.value;
                    let tableHtml = '<table class="table-custom border-collapse w-full border border-gray-300 my-4"><thead><tr>';
                    for (let c = 1; c <= cols; c++) {
                        tableHtml += `<th class="border border-gray-300 px-3 py-2 bg-gray-100 font-bold text-xs uppercase text-left">Kolom ${c}</th>`;
                    }
                    tableHtml += '</tr></thead><tbody>';
                    for (let r = 1; r <= rows; r++) {
                        tableHtml += '<tr>';
                        for (let c = 1; c <= cols; c++) {
                            tableHtml += `<td class="border border-gray-300 px-3 py-2 text-sm text-gray-700">Data ${r}-${c}</td>`;
                        }
                        tableHtml += '</tr>';
                    }
                    tableHtml += '</tbody></table><p><br></p>';
                    
                    const range = quill.getSelection(true);
                    quill.clipboard.dangerouslyPasteHTML(range.index, tableHtml);
                }
            });
        }
    },

    // Create & Configure Full Quill Editor with custom Media Selector handler & Image Resizer
    createEditor(containerId, initialContent = '') {
        const quill = new Quill(containerId, {
            theme: 'snow',
            modules: {
                toolbar: this.getToolbarOptions()
            }
        });

        // Add Table Button dynamically to toolbar
        const toolbar = quill.getModule('toolbar');
        if (toolbar) {
            // Attach custom Image Handler opening Universal MediaSelector Modal
            toolbar.addHandler('image', function() {
                MediaSelector.openModal(function(imageUrl) {
                    const range = quill.getSelection(true) || { index: quill.getLength() };
                    quill.insertEmbed(range.index, 'image', imageUrl);
                    quill.setSelection(range.index + 1);
                });
            });

            // Append custom Table Button to toolbar container if not exists
            const toolbarContainer = toolbar.container;
            if (toolbarContainer && !toolbarContainer.querySelector('.ql-table-btn')) {
                const btnGroup = document.createElement('span');
                btnGroup.className = 'ql-formats';
                btnGroup.innerHTML = `
                    <button type="button" class="ql-table-btn hover:text-brand-600 flex items-center justify-center" title="Sisipkan Tabel">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18M9 3v18M15 3v18M3 5h18a2 2 0 012 2v10a2 2 0 01-2 2H3a2 2 0 01-2-2V7a2 2 0 012-2z"></path></svg>
                    </button>
                `;
                toolbarContainer.appendChild(btnGroup);
                btnGroup.querySelector('.ql-table-btn').addEventListener('click', () => {
                    WYSIWYG.insertTable(quill);
                });
            }
        }

        // Setup Interactive Image Resizer & Selection Overlay inside Quill Editor
        this.setupImageResizer(quill);

        if (initialContent) {
            quill.clipboard.dangerouslyPasteHTML(initialContent);
        }

        return quill;
    },

    setupImageResizer(quill) {
        let activeImage = null;
        let floatingBar = null;

        const removeFloatingBar = () => {
            if (floatingBar) {
                floatingBar.remove();
                floatingBar = null;
            }
            if (activeImage) {
                activeImage.classList.remove('ql-image-selected');
                activeImage = null;
            }
        };

        const createFloatingBar = (img) => {
            removeFloatingBar();
            activeImage = img;
            activeImage.classList.add('ql-image-selected');

            floatingBar = document.createElement('div');
            floatingBar.className = 'ql-image-resize-floating-bar';
            floatingBar.innerHTML = `
                <span class="text-[10px] text-gray-400 mr-1">Ukuran:</span>
                <button type="button" data-size="25%">25%</button>
                <button type="button" data-size="50%">50%</button>
                <button type="button" data-size="75%">75%</button>
                <button type="button" data-size="100%">100%</button>
                <button type="button" data-size="auto">Asli</button>
                <span class="border-r border-gray-700 h-3 mx-1"></span>
                <button type="button" data-action="remove" class="danger">Hapus</button>
            `;

            document.body.appendChild(floatingBar);

            const positionBar = () => {
                if (!activeImage || !floatingBar) return;
                const rect = activeImage.getBoundingClientRect();
                const barHeight = floatingBar.offsetHeight || 32;
                
                let top = rect.top + window.scrollY - barHeight - 8;
                if (top < window.scrollY + 10) {
                    top = rect.bottom + window.scrollY + 8;
                }
                let left = rect.left + window.scrollX + (rect.width / 2) - (floatingBar.offsetWidth / 2);
                if (left < 10) left = 10;

                floatingBar.style.top = top + 'px';
                floatingBar.style.left = left + 'px';
            };

            positionBar();
            window.addEventListener('scroll', positionBar, { passive: true });
            window.addEventListener('resize', positionBar, { passive: true });

            floatingBar.addEventListener('click', (e) => {
                const btn = e.target.closest('button');
                if (!btn || !activeImage) return;

                const size = btn.dataset.size;
                const action = btn.dataset.action;

                if (action === 'remove') {
                    const blot = Quill.find(activeImage);
                    if (blot) blot.deleteAt(0, 1);
                    removeFloatingBar();
                } else if (size) {
                    if (size === 'auto') {
                        activeImage.style.width = 'auto';
                        activeImage.style.height = 'auto';
                    } else {
                        activeImage.style.width = size;
                        activeImage.style.height = 'auto';
                    }
                    positionBar();
                }
            });
        };

        quill.root.addEventListener('click', (e) => {
            if (e.target && e.target.tagName === 'IMG') {
                createFloatingBar(e.target);
            } else {
                removeFloatingBar();
            }
        });

        document.addEventListener('click', (e) => {
            if (activeImage && !quill.root.contains(e.target) && (!floatingBar || !floatingBar.contains(e.target))) {
                removeFloatingBar();
            }
        });
    }
};
