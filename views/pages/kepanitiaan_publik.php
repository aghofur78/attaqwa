<?php
// Page: Microsite Publik Kepanitiaan - Read-Only untuk Jamaah & Transparansi Publik
$db = Database::getInstance();
$csrfToken = Security::generateCSRFToken();
$slugParam = Security::escape($_GET['slug'] ?? '');
$idParam = intval($_GET['id'] ?? 0);
?>

<div x-data="kepanitiaanPublicApp()" x-init="initData()" class="space-y-4 pb-20 max-w-7xl mx-auto px-2.5 sm:px-6 lg:px-8">

    <!-- PAGE HEADER (di luar card) -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
            <i data-lucide="sparkles" class="w-4 h-4 text-emerald-600"></i>
            <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Laporan Terbuka Kepanitiaan</span>
        </div>
        <button @click="openDonateModal()" class="inline-flex items-center gap-1.5 bg-gradient-to-r from-amber-500 to-rose-500 hover:from-amber-600 hover:to-rose-600 text-white text-xs font-black px-4 py-2 rounded-xl shadow-md transition-all cursor-pointer hover:scale-105 active:scale-95">
            <i data-lucide="heart" class="w-4 h-4 fill-white"></i> Salurkan Donasi
        </button>
    </div>

    <!-- HERO CARD (Hijau Gradient) -->
    <div class="bg-gradient-to-br from-emerald-900 via-teal-800 to-emerald-950 rounded-2xl sm:rounded-3xl p-4 sm:p-6 text-white shadow-2xl relative overflow-hidden">
        <div class="relative z-10 space-y-4">

            <!-- Dropdown Pilih Kepanitiaan (teratas, full width) -->
            <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-xl px-3 py-2 flex items-center gap-2 shadow-inner">
                <i data-lucide="calendar-range" class="w-4 h-4 text-emerald-300 shrink-0"></i>
                <select x-model="selectedId" @change="loadDetail()" class="bg-transparent text-white font-semibold text-sm focus:outline-none cursor-pointer w-full">
                    <option value="" disabled class="text-gray-400">-- Pilih Program / Kepanitiaan --</option>
                    <template x-for="item in kepanitiaanList" :key="item.id">
                        <option :value="item.id" class="text-gray-900 font-medium" x-text="item.nama_kepanitiaan + ' (' + (item.status ? item.status.toUpperCase() : 'RENCANA') + ')'"></option>
                    </template>
                </select>
            </div>

            <!-- Detail kepanitiaan terpilih -->
            <template x-if="activeKepanitiaan">
                <div class="space-y-3">
                    <!-- Nama Acara / Program -->
                    <h1 class="text-xl sm:text-2xl md:text-3xl font-black tracking-tight leading-tight text-white" x-text="activeKepanitiaan.nama_kepanitiaan"></h1>

                    <!-- Deskripsi Program (dari tabel program / kepanitiaan) -->
                    <p class="text-emerald-100 text-xs sm:text-sm leading-relaxed bg-white/5 p-3 rounded-xl border border-white/10" x-text="activeKepanitiaan.deskripsi || activeKepanitiaan.deskripsi_program || 'Tidak ada deskripsi program.'"></p>

                    <!-- Keterangan Waktu & Badge Status Program -->
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <!-- Keterangan Waktu (Tanggal Awal s/d Tanggal Akhir) -->
                        <div class="inline-flex items-center gap-1.5 bg-white/10 border border-white/15 px-3.5 py-1.5 rounded-full text-[11px] sm:text-xs font-medium text-emerald-200 shadow-xs">
                            <i data-lucide="calendar" class="w-3.5 h-3.5 text-emerald-400 shrink-0"></i>
                            <span>Waktu Pelaksanaan: <strong class="text-white font-bold" x-text="formatTanggalRange(activeKepanitiaan)"></strong></span>
                        </div>

                        <!-- Badge Status Program -->
                        <div class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-[11px] sm:text-xs font-bold border shadow-xs"
                             :class="getStatusBadgeClass(activeKepanitiaan ? (activeKepanitiaan.status || activeKepanitiaan.status_program) : '')">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5 shrink-0"></i>
                            <span>Status: <strong class="uppercase" x-text="activeKepanitiaan ? (activeKepanitiaan.status || activeKepanitiaan.status_program || 'rencana') : '-'"></strong></span>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Stats Cards -->
            <template x-if="activeKepanitiaan && summary">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 pt-4 border-t border-white/15">
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3 border border-white/10">
                        <div class="text-[11px] text-emerald-200 font-medium">Target &amp; Perolehan</div>
                        <div class="text-base font-black mt-0.5 text-white" x-text="'Rp ' + formatRupiah(summary.total_pemasukan)"></div>
                        <div class="w-full bg-white/20 rounded-full h-1.5 mt-1.5 overflow-hidden">
                            <div class="bg-gradient-to-r from-emerald-300 to-teal-300 h-full rounded-full" :style="'width: ' + Math.min(summary.persen_anggaran, 100) + '%'"></div>
                        </div>
                        <div class="text-[10px] text-emerald-200 mt-1 flex justify-between">
                            <span x-text="summary.persen_anggaran + '% terkumpul'"></span>
                            <span x-text="'Target: Rp ' + formatRupiah(activeKepanitiaan.target_anggaran)"></span>
                        </div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3 border border-white/10">
                        <div class="text-[11px] text-emerald-200 font-medium">Donasi Jamaah</div>
                        <div class="text-base font-black mt-0.5 text-amber-300" x-text="'Rp ' + formatRupiah(summary.total_donasi)"></div>
                        <div class="text-[10px] text-emerald-100 mt-1">Infaq terverifikasi</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3 border border-white/10">
                        <div class="text-[11px] text-emerald-200 font-medium">Saldo Kas Acara</div>
                        <div class="text-base font-black mt-0.5" x-text="'Rp ' + formatRupiah(summary.saldo_akhir)" :class="summary.saldo_akhir >= 0 ? 'text-emerald-300' : 'text-rose-300'"></div>
                        <div class="text-[10px] text-emerald-100 mt-1">Pemasukan - Pengeluaran</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3 border border-white/10">
                        <div class="text-[11px] text-emerald-200 font-medium">Petty Cash</div>
                        <div class="text-base font-black mt-0.5 text-cyan-300" x-text="'Rp ' + formatRupiah(summary.total_petty_cash_used)"></div>
                        <div class="text-[10px] text-emerald-100 mt-1">Sisa: <strong x-text="'Rp ' + formatRupiah(summary.sisa_petty_cash)"></strong></div>
                    </div>
                </div>
            </template>

        </div>
    </div>

    <!-- SYSTEM MENU TOGGLE BAR (6 MAIN TABS) -->
    <div class="sticky top-2 z-30 bg-white/95 backdrop-blur-md rounded-2xl p-3 shadow-md border border-gray-200 space-y-2">
        <div class="flex items-center justify-between">
            <div class="text-xs font-bold text-gray-500 uppercase tracking-wider flex items-center gap-1.5">
                <i data-lucide="menu-square" class="w-4 h-4 text-emerald-600"></i> Menu Laporan Kepanitiaan:
            </div>
            <button @click="menuToggleOpen = !menuToggleOpen" class="sm:hidden text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg flex items-center gap-1">
                <span x-text="menuToggleOpen ? 'Tutup Menu' : 'Pilih Tab Menu'"></span>
                <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" :class="menuToggleOpen ? 'rotate-180' : ''"></i>
            </button>
        </div>

        <div x-show="menuToggleOpen || window.innerWidth >= 640" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2 pt-1" x-transition>
            
            <!-- TAB 1: OVERVIEW & DONATION -->
            <button @click="activeTab = 'overview'; menuToggleOpen = false" 
                    :class="activeTab === 'overview' ? 'bg-emerald-700 text-white shadow-md font-black' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold'"
                    class="p-2.5 rounded-xl text-xs transition-all flex items-center gap-2 justify-start sm:justify-center cursor-pointer">
                <i data-lucide="heart" class="w-4 h-4 text-rose-400 shrink-0"></i>
                <span>1. Donasi & Overview</span>
            </button>

            <!-- TAB 2: COMMITTEE & POINTS -->
            <button @click="activeTab = 'susunan'; menuToggleOpen = false" 
                    :class="activeTab === 'susunan' ? 'bg-emerald-700 text-white shadow-md font-black' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold'"
                    class="p-2.5 rounded-xl text-xs transition-all flex items-center gap-2 justify-start sm:justify-center cursor-pointer">
                <i data-lucide="users" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                <span>2. Panitia & Keaktifan</span>
            </button>

            <!-- TAB 3: LOGISTICS & WORKFLOW -->
            <button @click="activeTab = 'alur'; menuToggleOpen = false" 
                    :class="activeTab === 'alur' ? 'bg-emerald-700 text-white shadow-md font-black' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold'"
                    class="p-2.5 rounded-xl text-xs transition-all flex items-center gap-2 justify-start sm:justify-center cursor-pointer">
                <i data-lucide="clipboard-list" class="w-4 h-4 text-teal-400 shrink-0"></i>
                <span>3. Logistik & Alur</span>
            </button>

            <!-- TAB 4: MEETING MINUTES -->
            <button @click="activeTab = 'rapat'; menuToggleOpen = false" 
                    :class="activeTab === 'rapat' ? 'bg-emerald-700 text-white shadow-md font-black' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold'"
                    class="p-2.5 rounded-xl text-xs transition-all flex items-center gap-2 justify-start sm:justify-center cursor-pointer">
                <i data-lucide="file-text" class="w-4 h-4 text-indigo-400 shrink-0"></i>
                <span>4. Notulensi Rapat</span>
            </button>

            <!-- TAB 5: FINANCE & LPJ -->
            <button @click="activeTab = 'keuangan'; menuToggleOpen = false" 
                    :class="activeTab === 'keuangan' ? 'bg-emerald-700 text-white shadow-md font-black' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold'"
                    class="p-2.5 rounded-xl text-xs transition-all flex items-center gap-2 justify-start sm:justify-center cursor-pointer">
                <i data-lucide="wallet" class="w-4 h-4 text-amber-400 shrink-0"></i>
                <span>5. Keuangan & LPJ</span>
            </button>

            <!-- TAB 6: DOCUMENTATION GALLERY -->
            <button @click="activeTab = 'dokumentasi'; menuToggleOpen = false" 
                    :class="activeTab === 'dokumentasi' ? 'bg-emerald-700 text-white shadow-md font-black' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold'"
                    class="p-2.5 rounded-xl text-xs transition-all flex items-center gap-2 justify-start sm:justify-center col-span-2 sm:col-span-1 cursor-pointer">
                <i data-lucide="camera" class="w-4 h-4 text-cyan-400 shrink-0"></i>
                <span>6. Dokumentasi</span>
            </button>
        </div>
    </div>

    <!-- TAB 1: BERANDA & DONASI JAMAAH -->
    <div x-show="activeTab === 'overview'" class="space-y-6" x-transition>
        <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5 pb-4 border-b border-gray-100">
                <div>
                    <h2 class="text-lg sm:text-xl font-black text-gray-900 flex items-center gap-2">
                        <i data-lucide="heart" class="w-5 h-5 text-rose-500 fill-rose-500 shrink-0"></i> 1. Donasi Jamaah & Rekapitulasi Perolehan
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">Daftar transparansi donatur & infaq jamaah untuk mendukung kelancaran kegiatan.</p>
                </div>
                <div class="flex gap-2">
                    <button @click="openDonateModal()" class="bg-rose-50 hover:bg-rose-100 text-rose-700 font-extrabold px-4 py-2 rounded-xl text-xs flex items-center justify-center gap-1.5 transition-all shadow-xs cursor-pointer">
                        <i data-lucide="heart-handshake" class="w-4 h-4"></i> Salurkan Donasi
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <!-- Donatur Feed -->
                <div class="lg:col-span-2 space-y-3">
                    <h3 class="font-bold text-gray-800 text-xs sm:text-sm">Deretan Donatur Jamaah:</h3>
                    
                    <!-- Empty State Donasi -->
                    <template x-if="!keuanganList || keuanganList.filter(x => x.sumber_jenis === 'donasi_jamaah').length === 0">
                        <div class="p-6 rounded-2xl border-2 border-dashed border-rose-100 bg-rose-50/40 text-center space-y-2">
                            <i data-lucide="heart-handshake" class="w-8 h-8 text-rose-400 mx-auto opacity-70"></i>
                            <p class="text-xs font-bold text-rose-800">Belum ada donasi jamaah tercatat untuk kepanitiaan ini.</p>
                            <p class="text-[11px] text-rose-600">Klik Salurkan Donasi di atas untuk mencatat partisipasi donatur.</p>
                        </div>
                    </template>

                    <template x-for="k in keuanganList.filter(x => x.sumber_jenis === 'donasi_jamaah')" :key="k.id">
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between p-3.5 rounded-xl bg-gradient-to-r from-rose-50/60 to-amber-50/60 border border-rose-100/80 gap-2">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-rose-500 text-white flex items-center justify-center font-black text-xs shrink-0 shadow-sm">
                                    <i data-lucide="heart" class="w-4 h-4 fill-white"></i>
                                </div>
                                <div>
                                    <div class="font-black text-gray-900 text-xs sm:text-sm" x-text="k.nama_donatur || 'Hamba Allah'"></div>
                                    <div class="text-[11px] text-gray-500" x-text="k.tanggal + ' • ' + (k.keterangan || 'Donasi sukarela jamaah')"></div>
                                </div>
                            </div>
                            <div class="text-left sm:text-right w-full sm:w-auto flex sm:flex-col justify-between items-center sm:items-end">
                                <div class="font-black text-emerald-600 text-xs sm:text-sm" x-text="'+ Rp ' + formatRupiah(k.nominal)"></div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Side Info QRIS -->
                <div class="bg-slate-900 text-white p-4 sm:p-6 rounded-2xl space-y-3 border border-slate-800">
                    <div class="flex items-center gap-2 text-amber-400 text-xs font-extrabold uppercase">
                        <i data-lucide="qr-code" class="w-4 h-4"></i> Transfer Infaq Acara
                    </div>
                    <h4 class="font-extrabold text-sm text-white">Bank Syariah Indonesia (BSI)</h4>
                    <div class="p-2.5 bg-slate-800 rounded-xl font-mono text-emerald-400 text-sm font-black flex items-center justify-between">
                        <span>7123-4567-89</span>
                        <button @click="navigator.clipboard.writeText('7123456789'); alert('Nomor Rekening disalin!')" class="text-[11px] text-slate-300 hover:text-white bg-slate-700 px-2 py-1 rounded-lg cursor-pointer">Copy</button>
                    </div>
                    <p class="text-slate-300 text-xs leading-relaxed">a.n. <strong>Panitia Yayasan At-Taqwa</strong>.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 2: SUSUNAN PANITIA & KEAKTIFAN -->
    <div x-show="activeTab === 'susunan'" class="space-y-6" x-transition>
        <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100">
            <div class="mb-5 pb-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg sm:text-xl font-black text-gray-900 flex items-center gap-2">
                        <i data-lucide="users" class="w-5 h-5 text-emerald-600 shrink-0"></i> 2. Susunan Panitia & Poin Keaktifan
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">Pengurus ad-hoc yang bertugas serta akumulasi apresiasi poin keaktifan jamaah.</p>
                </div>
            </div>

            <!-- Empty State Susunan Panitia -->
            <template x-if="!susunanList || susunanList.length === 0">
                <div class="p-8 rounded-2xl border-2 border-dashed border-emerald-100 bg-emerald-50/30 text-center space-y-2">
                    <i data-lucide="users" class="w-10 h-10 text-emerald-500 mx-auto opacity-70"></i>
                    <h3 class="text-sm font-black text-gray-900">Belum ada daftar anggota panitia</h3>
                    <p class="text-xs text-gray-500 max-w-md mx-auto">Informasi susunan panitia untuk kepanitiaan ini akan ditampilkan setelah ditugaskan oleh pengurus.</p>
                </div>
            </template>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4" x-show="susunanList && susunanList.length > 0">
                <template x-for="p in susunanList" :key="p.id">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 hover:border-emerald-200 transition-all space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-0.5 rounded-lg bg-emerald-100 text-emerald-900 font-extrabold text-[11px]" x-text="p.jabatan"></span>
                            <span class="text-xs font-black text-amber-600" x-text="'+' + p.poin_keaktifan + ' Poin'"></span>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-gray-900 text-sm sm:text-base" x-text="p.full_name || p.username"></h3>
                            <p class="text-xs text-gray-500 mt-0.5" x-text="'Tugas: ' + (p.tugas_peran || 'Mengkoordinasikan kepanitiaan')"></p>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- TAB 3: LOGISTIK & ALUR KERJA -->
    <div x-show="activeTab === 'alur'" class="space-y-6" x-transition>
        <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100">
            <div class="mb-5 pb-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg sm:text-xl font-black text-gray-900 flex items-center gap-2">
                        <i data-lucide="clipboard-list" class="w-5 h-5 text-teal-600 shrink-0"></i> 3. Logistik & Alur Kerja
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">Checklist kebutuhan inventaris barang dan timeline alur kerja tugas.</p>
                </div>
            </div>

            <!-- Checklist Logistik -->
            <h3 class="font-extrabold text-gray-800 text-xs sm:text-sm mb-3">Checklist Kebutuhan Peralatan:</h3>
            
            <template x-if="!kebutuhanList || kebutuhanList.length === 0">
                <div class="p-4 rounded-xl border border-dashed border-slate-200 bg-slate-50 text-center text-xs text-gray-500 mb-6">
                    Belum ada kebutuhan peralatan/logistik barang yang dicatat.
                </div>
            </template>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-6" x-show="kebutuhanList && kebutuhanList.length > 0">
                <template x-for="b in kebutuhanList" :key="b.id">
                    <div class="p-3.5 rounded-xl border bg-slate-50 border-slate-200 space-y-1.5">
                        <div class="flex items-start justify-between">
                            <div class="font-bold text-gray-900 text-xs sm:text-sm" x-text="b.nama_barang"></div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-800" x-text="b.status_pemenuhan"></span>
                        </div>
                        <div class="text-[11px] text-gray-500" x-text="b.jumlah + ' ' + b.satuan + ' (' + (b.sumber_aset || '').replace('_',' ') + ')'"></div>
                    </div>
                </template>
            </div>

            <!-- Workflow Tasks -->
            <h3 class="font-extrabold text-gray-800 text-xs sm:text-sm mb-3">Timeline Milestone Task:</h3>
            
            <template x-if="!alurKerjaList || alurKerjaList.length === 0">
                <div class="p-4 rounded-xl border border-dashed border-slate-200 bg-slate-50 text-center text-xs text-gray-500">
                    Belum ada alur kerja / milestone task.
                </div>
            </template>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4" x-show="alurKerjaList && alurKerjaList.length > 0">
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
                    <h4 class="font-bold text-xs uppercase text-blue-700">1. Persiapan Awal</h4>
                    <template x-for="t in alurKerjaList.filter(x => x.tahapan === 'persiapan')" :key="t.id">
                        <div class="bg-white p-3 rounded-xl border border-gray-100 shadow-xs flex justify-between items-center">
                            <div>
                                <div class="font-bold text-gray-900 text-xs" x-text="t.nama_tugas"></div>
                                <div class="text-[11px] text-gray-500 mt-0.5" x-text="'PJ: ' + (t.pj_name || 'Penanggung Jawab')"></div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
                    <h4 class="font-bold text-xs uppercase text-amber-700">2. Hari-H Pelaksanaan</h4>
                    <template x-for="t in alurKerjaList.filter(x => x.tahapan === 'pelaksanaan')" :key="t.id">
                        <div class="bg-white p-3 rounded-xl border border-gray-100 shadow-xs flex justify-between items-center">
                            <div>
                                <div class="font-bold text-gray-900 text-xs" x-text="t.nama_tugas"></div>
                                <div class="text-[11px] text-gray-500 mt-0.5" x-text="'PJ: ' + (t.pj_name || 'Penanggung Jawab')"></div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
                    <h4 class="font-bold text-xs uppercase text-emerald-700">3. Pasca & LPJ</h4>
                    <template x-for="t in alurKerjaList.filter(x => x.tahapan === 'pasca_kegiatan')" :key="t.id">
                        <div class="bg-white p-3 rounded-xl border border-gray-100 shadow-xs flex justify-between items-center">
                            <div>
                                <div class="font-bold text-gray-900 text-xs" x-text="t.nama_tugas"></div>
                                <div class="text-[11px] text-gray-500 mt-0.5" x-text="'PJ: ' + (t.pj_name || 'Penanggung Jawab')"></div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 4: NOTULENSI RAPAT -->
    <div x-show="activeTab === 'rapat'" class="space-y-6" x-transition>
        <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100">
            <div class="mb-5 pb-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg sm:text-xl font-black text-gray-900 flex items-center gap-2">
                        <i data-lucide="file-text" class="w-5 h-5 text-indigo-600 shrink-0"></i> 4. Notulensi Rapat & Keputusan
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">Agenda dan risalah rapat koordinasi panitia.</p>
                </div>
            </div>

            <!-- Empty State Notulensi Rapat -->
            <template x-if="!rapatList || rapatList.length === 0">
                <div class="p-8 rounded-2xl border-2 border-dashed border-indigo-100 bg-indigo-50/30 text-center space-y-2">
                    <i data-lucide="file-text" class="w-10 h-10 text-indigo-500 mx-auto opacity-70"></i>
                    <h3 class="text-sm font-black text-gray-900">Belum ada notulensi rapat dicatat</h3>
                    <p class="text-xs text-gray-500 max-w-md mx-auto">Risalah hasil rapat koordinasi panitia akan ditampilkan secara transparan untuk jamaah.</p>
                </div>
            </template>

            <div class="space-y-4" x-show="rapatList && rapatList.length > 0">
                <template x-for="r in rapatList" :key="r.id">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 hover:border-indigo-200 transition-all space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 pb-2.5">
                            <div>
                                <h3 class="font-extrabold text-sm sm:text-base text-gray-900" x-text="r.judul_rapat"></h3>
                                <div class="text-[11px] text-gray-500 mt-0.5" x-text="'Waktu: ' + r.tanggal_rapat + ' • Tempat: ' + r.lokasi"></div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                            <div class="bg-white p-3 rounded-xl border border-gray-100">
                                <h4 class="font-bold text-gray-800 mb-1 flex items-center gap-1"><i data-lucide="list-checks" class="w-3.5 h-3.5 text-indigo-500"></i> Agenda:</h4>
                                <p class="text-gray-600 leading-relaxed whitespace-pre-line text-[11px]" x-text="r.agenda || '-'"></p>
                            </div>
                            <div class="bg-white p-3 rounded-xl border border-gray-100">
                                <h4 class="font-bold text-gray-800 mb-1 flex items-center gap-1"><i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-500"></i> Hasil Keputusan:</h4>
                                <p class="text-gray-600 leading-relaxed whitespace-pre-line text-[11px]" x-text="r.notulensi || '-'"></p>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- TAB 5: KEUANGAN & LPJ -->
    <div x-show="activeTab === 'keuangan'" class="space-y-6" x-transition>
        <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100">
            <div class="mb-5 pb-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg sm:text-xl font-black text-gray-900 flex items-center gap-2">
                        <i data-lucide="wallet" class="w-5 h-5 text-emerald-600 shrink-0"></i> 5. Transparansi Keuangan & LPJ
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">Laporan arus kas masuk dan keluar kegiatan secara rinci dan teruji petty cash limit.</p>
                </div>
                <div class="flex flex-wrap gap-2 w-full sm:w-auto">
                    <button @click="showLpjModal = true" class="flex-1 sm:flex-initial bg-slate-900 hover:bg-slate-800 text-white font-extrabold px-4 py-2 rounded-xl text-xs shadow-md transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                        <i data-lucide="printer" class="w-4 h-4"></i> Cetak LPJ
                    </button>
                </div>
            </div>

            <!-- Empty State Keuangan Kas -->
            <template x-if="!keuanganList || keuanganList.length === 0">
                <div class="p-8 rounded-2xl border-2 border-dashed border-emerald-100 bg-emerald-50/30 text-center space-y-2">
                    <i data-lucide="wallet" class="w-10 h-10 text-emerald-500 mx-auto opacity-70"></i>
                    <h3 class="text-sm font-black text-gray-900">Belum ada transaksi keuangan kas</h3>
                    <p class="text-xs text-gray-500 max-w-md mx-auto">Laporan keuangan transaksi kas panitia akan ditampilkan di sini demi menjaga akuntabilitas publik.</p>
                </div>
            </template>

            <div x-show="keuanganList && keuanganList.length > 0">
                <!-- MOBILE SMARTPHONE CARDS -->
                <div class="block md:hidden space-y-3">
                    <template x-for="k in keuanganList" :key="k.id">
                        <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-extrabold"
                                      :class="{ 'bg-emerald-100 text-emerald-800': k.tipe === 'pemasukan', 'bg-rose-100 text-rose-800': k.tipe === 'pengeluaran' }"
                                      x-text="k.tipe.toUpperCase() + ' (' + (k.sumber_jenis || '').replace('_', ' ') + ')'"></span>
                                <span class="text-[11px] text-gray-500 font-mono" x-text="k.tanggal"></span>
                            </div>
                            <div class="flex items-end justify-between">
                                <div>
                                    <div class="font-extrabold text-gray-900 text-xs" x-text="k.nama_donatur || '-'"></div>
                                    <div class="text-[11px] text-gray-500" x-text="k.keterangan || '-'"></div>
                                </div>
                                <div class="text-right">
                                    <div class="font-black text-xs" :class="k.tipe === 'pemasukan' ? 'text-emerald-600' : 'text-rose-600'" x-text="(k.tipe === 'pemasukan' ? '+ Rp ' : '- Rp ') + formatRupiah(k.nominal)"></div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- DESKTOP TABLE -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-100 text-slate-700 uppercase tracking-wider font-bold border-y border-slate-200">
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Jenis Transaksi</th>
                                <th class="px-4 py-3">Donatur / Keterangan</th>
                                <th class="px-4 py-3 text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="k in keuanganList" :key="k.id">
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-4 py-3 text-gray-500 font-mono" x-text="k.tanggal"></td>
                                    <td class="px-4 py-3">
                                        <span class="px-2.5 py-1 rounded-xl font-extrabold text-[11px]" :class="{ 'bg-emerald-100 text-emerald-800': k.tipe === 'pemasukan', 'bg-rose-100 text-rose-800': k.tipe === 'pengeluaran' }" x-text="k.tipe.toUpperCase() + ' (' + (k.sumber_jenis || '').replace('_', ' ') + ')'"></span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-800">
                                        <div class="font-extrabold" x-text="k.nama_donatur || '-'"></div>
                                        <div class="text-[11px] text-gray-500" x-text="k.keterangan || '-'"></div>
                                    </td>
                                    <td class="px-4 py-3 text-right font-black text-sm" :class="k.tipe === 'pemasukan' ? 'text-emerald-600' : 'text-rose-600'" x-text="(k.tipe === 'pemasukan' ? '+ Rp ' : '- Rp ') + formatRupiah(k.nominal)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 6: DOKUMENTASI GALLERY -->
    <div x-show="activeTab === 'dokumentasi'" class="space-y-6" x-transition>
        <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100">
            <div class="mb-5 pb-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg sm:text-xl font-black text-gray-900 flex items-center gap-2">
                        <i data-lucide="camera" class="w-5 h-5 text-teal-600 shrink-0"></i> 6. Dokumentasi & Galeri Activities
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">Dokumentasi foto kegiatan acara.</p>
                </div>
            </div>

            <!-- Empty State Dokumentasi -->
            <template x-if="!dokumentasiList || dokumentasiList.length === 0">
                <div class="p-8 rounded-2xl border-2 border-dashed border-teal-100 bg-teal-50/30 text-center space-y-2">
                    <i data-lucide="camera" class="w-10 h-10 text-teal-500 mx-auto opacity-70"></i>
                    <h3 class="text-sm font-black text-gray-900">Belum ada foto dokumentasi ditambahkan</h3>
                    <p class="text-xs text-gray-500 max-w-md mx-auto">Galeri dokumentasi kegiatan acara akan dipublikasikan oleh panitia pelaksana.</p>
                </div>
            </template>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4" x-show="dokumentasiList && dokumentasiList.length > 0">
                <template x-for="d in dokumentasiList" :key="d.id">
                    <div class="bg-slate-50 rounded-2xl overflow-hidden border border-slate-200 space-y-2.5 p-3.5">
                        <template x-if="d.file_media_path">
                            <img :src="d.file_media_path" alt="Foto Kegiatan" class="w-full h-40 object-cover rounded-xl">
                        </template>
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase bg-teal-100 text-teal-800" x-text="d.tahapan"></span>
                            <span class="text-[10px] text-gray-400 font-mono" x-text="d.created_at ? d.created_at.substr(0,10) : ''"></span>
                        </div>
                        <h3 class="font-extrabold text-gray-900 text-xs sm:text-sm" x-text="d.judul_kegiatan"></h3>
                        <p class="text-[11px] text-gray-600 leading-relaxed" x-text="d.deskripsi || '-'"></p>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- MODAL DONASI JAMAAH PUBLIK -->
    <div x-show="showDonateModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-3" x-transition x-cloak>
        <div class="bg-white rounded-2xl max-w-md w-full p-5 shadow-2xl relative max-h-[92vh] overflow-y-auto">
            <button @click="showDonateModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 p-1 cursor-pointer"><i data-lucide="x" class="w-5 h-5"></i></button>
            <h3 class="text-lg font-black text-gray-900 mb-1">Salurkan Donasi Kegiatan</h3>
            <p class="text-xs text-gray-500 mb-4">Infaq & sedekah Anda tercatat secara transparan bagi publik.</p>

            <div class="space-y-3 text-xs">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Nama Donatur / Jamaah</label>
                    <input type="text" x-model="formDonasiPublic.nama_donatur" placeholder="Nama Anda / Hamba Allah" class="w-full p-2.5 bg-slate-50 border rounded-xl text-xs">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Nominal Donasi (Rp)</label>
                    <input type="number" x-model="formDonasiPublic.nominal" placeholder="Contoh: 100000" class="w-full p-2.5 bg-slate-50 border rounded-xl font-black text-emerald-600 text-sm">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Pesan / Doa Keberkahan</label>
                    <textarea x-model="formDonasiPublic.keterangan" placeholder="Pesan / doa singkat (opsional)" class="w-full p-2.5 bg-slate-50 border rounded-xl h-20 text-xs"></textarea>
                </div>
            </div>

            <div class="mt-4 flex justify-end gap-2">
                <button @click="showDonateModal = false" class="px-3 py-2 bg-gray-100 text-gray-700 rounded-xl font-bold text-xs cursor-pointer">Batal</button>
                <button @click="submitPublicDonation()" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-black text-xs shadow-lg cursor-pointer">Kirim Donasi</button>
            </div>
        </div>
    </div>

    <!-- MODAL LPJ PRINT REPORT -->
    <div x-show="showLpjModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-3" x-transition x-cloak>
        <div class="bg-white rounded-2xl max-w-3xl w-full max-h-[92vh] overflow-y-auto p-4 sm:p-6 shadow-2xl relative">
            <button @click="showLpjModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 p-1 cursor-pointer"><i data-lucide="x" class="w-5 h-5"></i></button>

            <div id="lpjReportPrintArea" class="space-y-4">
                <div class="text-center border-b border-gray-200 pb-3">
                    <h2 class="text-base sm:text-lg font-extrabold text-gray-900 uppercase">LAPORAN PERTANGGUNGJAWABAN (LPJ) KEUANGAN</h2>
                    <h3 class="text-sm font-bold text-emerald-700" x-text="activeKepanitiaan ? activeKepanitiaan.nama_kepanitiaan : ''"></h3>
                    <p class="text-[11px] text-gray-500 mt-1" x-text="'Periode Kegiatan: ' + (activeKepanitiaan ? activeKepanitiaan.tanggal_mulai + ' s/d ' + (activeKepanitiaan.tanggal_selesai || '-') : '')"></p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-2 bg-slate-50 p-3 rounded-xl border border-slate-200 text-center text-xs">
                    <div><div class="text-gray-500 text-[10px]">Total Pemasukan</div><div class="font-extrabold text-emerald-600 text-xs" x-text="'Rp ' + formatRupiah(summary ? summary.total_pemasukan : 0)"></div></div>
                    <div><div class="text-gray-500 text-[10px]">Total Pengeluaran</div><div class="font-extrabold text-rose-600 text-xs" x-text="'Rp ' + formatRupiah(summary ? summary.total_pengeluaran : 0)"></div></div>
                    <div><div class="text-gray-500 text-[10px]">Saldo Akhir Kas</div><div class="font-extrabold text-xs" :class="(summary &amp;&amp; summary.saldo_akhir >= 0) ? 'text-emerald-700' : 'text-rose-700'" x-text="'Rp ' + formatRupiah(summary ? summary.saldo_akhir : 0)"></div></div>
                    <div><div class="text-gray-500 text-[10px]">Capaian Anggaran</div><div class="font-extrabold text-amber-600 text-xs" x-text="(summary ? summary.persen_anggaran : 0) + '%'"></div></div>
                </div>

                <div class="space-y-2">
                    <h4 class="font-bold text-xs text-gray-800">Rincian Transaksi Kas Panitia:</h4>
                    <table class="w-full text-[11px] border border-gray-200">
                        <thead class="bg-gray-100 font-bold">
                            <tr>
                                <th class="p-2 border border-gray-200">Tanggal</th>
                                <th class="p-2 border border-gray-200">Tipe</th>
                                <th class="p-2 border border-gray-200">Donatur / Keterangan</th>
                                <th class="p-2 border border-gray-200 text-right">Nominal (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="k in keuanganList" :key="k.id">
                                <tr>
                                    <td class="p-2 border border-gray-200 font-mono" x-text="k.tanggal"></td>
                                    <td class="p-2 border border-gray-200 uppercase font-bold" :class="k.tipe === 'pemasukan' ? 'text-emerald-600' : 'text-rose-600'" x-text="k.tipe"></td>
                                    <td class="p-2 border border-gray-200" x-text="(k.nama_donatur ? k.nama_donatur + ' - ' : '') + (k.keterangan || '-')"></td>
                                    <td class="p-2 border border-gray-200 text-right font-bold" x-text="formatRupiah(k.nominal)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4 flex justify-end gap-2 border-t pt-3">
                <button @click="showLpjModal = false" class="px-3.5 py-2 bg-gray-100 text-gray-700 rounded-xl font-bold text-xs cursor-pointer">Tutup</button>
                <button @click="printLpjReport()" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold flex items-center gap-1 cursor-pointer"><i data-lucide="printer" class="w-4 h-4"></i> Cetak LPJ</button>
            </div>
        </div>
    </div>

</div>

<script>
function kepanitiaanPublicApp() {
    return {
        csrfToken: '<?= $csrfToken ?>',
        activeTab: 'overview',
        menuToggleOpen: false,

        kepanitiaanList: [],
        selectedId: <?= $idParam > 0 ? $idParam : 'null' ?>,
        slugParam: '<?= $slugParam ?>',
        activeKepanitiaan: null,
        summary: null,
        susunanList: [],
        alurKerjaList: [],
        rapatList: [],
        keuanganList: [],
        kebutuhanList: [],
        dokumentasiList: [],

        showDonateModal: false,
        showLpjModal: false,

        formDonasiPublic: { nama_donatur: '', nominal: '', keterangan: '' },

        async initData() {
            try {
                const baseUrl = (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "");
                const res = await fetch(baseUrl + '/api/kepanitiaan/list');
                const json = await res.json();
                if (json.status === 'success' && json.data.length > 0) {
                    this.kepanitiaanList = json.data;
                    if (this.slugParam) {
                        const matched = this.kepanitiaanList.find(x => x.slug === this.slugParam);
                        if (matched) this.selectedId = matched.id;
                    }
                    if (!this.selectedId) {
                        const berjalan = this.kepanitiaanList.find(x => x.status === 'berjalan');
                        this.selectedId = (berjalan || this.kepanitiaanList[0]).id;
                    }
                    await this.loadDetail();
                }
            } catch(e) {
                console.error(e);
            }
        },

        async loadDetail() {
            if (!this.selectedId) return;
            try {
                const baseUrl = (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "");
                const res = await fetch(baseUrl + '/api/kepanitiaan/detail?id=' + this.selectedId);
                const json = await res.json();
                if (json.status === 'success') {
                    this.activeKepanitiaan = json.data.kepanitiaan;
                    this.susunanList = json.data.susunan || [];
                    this.alurKerjaList = json.data.alur_kerja || [];
                    this.rapatList = json.data.rapat || [];
                    this.keuanganList = json.data.keuangan || [];
                    this.kebutuhanList = json.data.kebutuhan || [];
                    this.dokumentasiList = json.data.dokumentasi || [];
                    this.summary = json.data.summary || null;

                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                    });
                }
            } catch(e) {
                console.error(e);
            }
        },

        openDonateModal() {
            this.formDonasiPublic = { nama_donatur: '', nominal: '', keterangan: '' };
            this.showDonateModal = true;
        },

        async submitPublicDonation() {
            if (!this.formDonasiPublic.nominal || parseFloat(this.formDonasiPublic.nominal) <= 0) {
                alert('Silakan isi nominal donasi yang valid.');
                return;
            }
            const payload = {
                kepanitiaan_id: this.selectedId,
                tipe: 'pemasukan',
                sumber_jenis: 'donasi_jamaah',
                nama_donatur: this.formDonasiPublic.nama_donatur || 'Hamba Allah',
                nominal: this.formDonasiPublic.nominal,
                keterangan: this.formDonasiPublic.keterangan || 'Donasi publik via microsite',
                csrf_token: this.csrfToken
            };

            try {
                const baseUrl = (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "");
                const res = await fetch(baseUrl + '/api/kepanitiaan/save_keuangan', { 
                    method: 'POST', 
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload) 
                });
                const json = await res.json();
                if (json.status === 'success') {
                    alert('Jazakallah Khairan! Donasi Anda berhasil dicatat.');
                    this.showDonateModal = false;
                    await this.loadDetail();
                } else { alert(json.message); }
            } catch(e) {
                console.error(e);
                alert('Terjadi kesalahan koneksi server.');
            }
        },

        formatTanggalRange(item) {
            if (!item) return '-';
            const tglMulai = item.tanggal_mulai || item.tanggal_program || '';
            const tglSelesai = item.tanggal_selesai || '';
            if (tglMulai && tglSelesai) {
                return tglMulai + ' s/d ' + tglSelesai;
            }
            return tglMulai || 'Jadwal belum ditentukan';
        },

        getStatusBadgeClass(status) {
            const st = (status || '').toLowerCase();
            if (st === 'berjalan') {
                return 'bg-emerald-500/20 border-emerald-300/40 text-emerald-200';
            } else if (st === 'rencana' || st === 'perencanaan') {
                return 'bg-amber-500/20 border-amber-300/40 text-amber-200';
            } else if (st === 'selesai') {
                return 'bg-blue-500/20 border-blue-300/40 text-blue-200';
            }
            return 'bg-slate-500/20 border-slate-300/40 text-slate-200';
        },

        formatRupiah(val) {
            return new Intl.NumberFormat('id-ID').format(val || 0);
        },

        printLpjReport() {
            window.print();
        }
    }
}
</script>
