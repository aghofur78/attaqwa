<?php
// Page: Microsite Publik Kepanitiaan - Tampilan Read-Only untuk Jamaah
$db = Database::getInstance();
$csrfToken = Security::generateCSRFToken();
$slugParam = Security::escape($_GET['slug'] ?? '');
$idParam = intval($_GET['id'] ?? 0);

// Pre-fetch initial master program/kepanitiaan for instant server-side rendering (no splash delay)
$stmtInitial = $db->query("SELECT id, nama_program as nama_kepanitiaan, status, keterangan as deskripsi, tanggal_pelaksanaan as tanggal_mulai FROM program ORDER BY id DESC");
$initialList = $stmtInitial->fetchAll(PDO::FETCH_ASSOC);
$initialActive = null;
if (!empty($initialList)) {
    if ($idParam > 0) {
        foreach ($initialList as $item) {
            if ($item['id'] == $idParam) { $initialActive = $item; break; }
        }
    }
    if (!$initialActive) $initialActive = $initialList[0];
}
?>

<!-- ========================================================================= -->
<!-- TAMPILAN PUBLIK KEPANITIAAN — READ-ONLY UNTUK JAMAAH                     -->
<!-- ========================================================================= -->
<div x-data="kepanitiaanPublicApp()" x-init="initData()" class="space-y-6 pb-20 max-w-7xl mx-auto px-2.5 sm:px-6 lg:px-8">
    
    <!-- HERO MICROSITE HEADER -->
    <div class="bg-gradient-to-br from-emerald-900 via-teal-800 to-emerald-950 rounded-2xl sm:rounded-3xl p-4 sm:p-6 md:p-8 text-white shadow-2xl relative overflow-hidden">
        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 sm:gap-6">
            <div class="space-y-2 w-full lg:max-w-3xl">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-white/10 backdrop-blur-md rounded-full text-[11px] sm:text-xs font-bold tracking-wider text-emerald-200 border border-white/20">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-amber-300"></i>
                    LAPORAN TERBUKA KEPANITIAAN YAYASAN AT-TAQWA
                </div>
                <h1 class="text-xl sm:text-3xl md:text-4xl font-black tracking-tight leading-tight text-white break-words" x-text="activeKepanitiaan ? activeKepanitiaan.nama_kepanitiaan : '<?= Security::escape($initialActive['nama_kepanitiaan'] ?? 'Laporan Terbuka Kepanitiaan') ?>'"><?= Security::escape($initialActive['nama_kepanitiaan'] ?? 'Laporan Terbuka Kepanitiaan') ?></h1>
                <p class="text-emerald-100 text-xs sm:text-sm leading-relaxed" x-text="activeKepanitiaan ? activeKepanitiaan.deskripsi : '<?= Security::escape($initialActive['deskripsi'] ?? 'Informasi transparan perihal kepanitiaan, progres donasi, notulensi rapat, dan pertanggungjawaban keuangan acara.') ?>'"><?= Security::escape($initialActive['deskripsi'] ?? 'Informasi transparan perihal kepanitiaan, progres donasi, notulensi rapat, dan pertanggungjawaban keuangan acara.') ?></p>
                
                <div class="flex flex-wrap items-center gap-2 text-[11px] sm:text-xs text-emerald-200 font-medium pt-1">
                    <div class="flex items-center gap-1 bg-white/10 px-2.5 py-1 rounded-xl border border-white/10">
                        <i data-lucide="calendar" class="w-3.5 h-3.5 text-emerald-400 shrink-0"></i>
                        <span x-text="activeKepanitiaan ? (activeKepanitiaan.tanggal_mulai + ' s/d ' + (activeKepanitiaan.tanggal_selesai || '-')) : '<?= Security::escape($initialActive['tanggal_mulai'] ?? '-') ?>'"><?= Security::escape($initialActive['tanggal_mulai'] ?? '-') ?></span>
                    </div>
                    <div class="flex items-center gap-1 bg-white/10 px-2.5 py-1 rounded-xl border border-white/10">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-400 shrink-0"></i>
                        <span>Status: <strong class="uppercase text-white" x-text="activeKepanitiaan ? activeKepanitiaan.status : '<?= Security::escape($initialActive['status'] ?? 'perencanaan') ?>'"><?= Security::escape(strtoupper($initialActive['status'] ?? 'perencanaan')) ?></strong></span>
                    </div>
                </div>
            </div>

            <!-- EVENT SELECTOR & DONATE CTA -->
            <div class="w-full lg:w-auto flex flex-col sm:flex-row lg:flex-col gap-2.5 shrink-0">
                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-xl p-2 flex items-center gap-2">
                    <i data-lucide="calendar-range" class="w-4 h-4 ml-1.5 text-emerald-200 shrink-0"></i>
                    <select x-model="selectedId" @change="loadDetail()" class="bg-transparent text-white font-bold text-xs focus:outline-none pr-3 cursor-pointer w-full">
                        <template x-for="item in kepanitiaanList" :key="item.id">
                            <option :value="item.id" class="text-gray-900" x-text="item.nama_kepanitiaan + ' (' + item.status.toUpperCase() + ')'"></option>
                        </template>
                    </select>
                </div>
                <button @click="openDonateModal()" class="w-full bg-gradient-to-r from-amber-400 to-rose-400 hover:from-amber-300 hover:to-rose-300 text-amber-950 font-black px-4 py-2.5 rounded-xl text-xs shadow-lg transition-all flex items-center justify-center gap-2">
                    <i data-lucide="heart" class="w-4 h-4 fill-amber-950 shrink-0"></i> Salurkan Donasi
                </button>
            </div>
        </div>

        <!-- PUBLIC STATS HIGHLIGHT CARDS -->
        <template x-if="activeKepanitiaan && summary">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mt-6 pt-5 border-t border-white/15">
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3.5 border border-white/10">
                    <div class="text-[11px] text-emerald-200 font-medium">Target & Perolehan</div>
                    <div class="text-base font-black mt-0.5 text-white" x-text="'Rp ' + formatRupiah(summary.total_pemasukan)"></div>
                    <div class="w-full bg-white/20 rounded-full h-1.5 mt-2 overflow-hidden">
                        <div class="bg-gradient-to-r from-emerald-300 to-teal-300 h-full rounded-full transition-all" :style="'width: ' + Math.min(summary.persen_anggaran, 100) + '%'"></div>
                    </div>
                    <div class="text-[10px] text-emerald-200 mt-1 flex justify-between">
                        <span x-text="summary.persen_anggaran + '% terkumpul'"></span>
                        <span x-text="'Target: Rp ' + formatRupiah(activeKepanitiaan.target_anggaran)"></span>
                    </div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3.5 border border-white/10">
                    <div class="text-[11px] text-emerald-200 font-medium">Donasi Jamaah Masuk</div>
                    <div class="text-base font-black mt-0.5 text-amber-300" x-text="'Rp ' + formatRupiah(summary.total_donasi)"></div>
                    <div class="text-[10px] text-emerald-100 mt-1">Perolehan infaq terverifikasi</div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3.5 border border-white/10">
                    <div class="text-[11px] text-emerald-200 font-medium">Sisa Saldo Kas Acara</div>
                    <div class="text-base font-black mt-0.5" x-text="'Rp ' + formatRupiah(summary.saldo_akhir)" :class="summary.saldo_akhir >= 0 ? 'text-emerald-300' : 'text-rose-300'"></div>
                    <div class="text-[10px] text-emerald-100 mt-1">Pemasukan - Pengeluaran</div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3.5 border border-white/10">
                    <div class="text-[11px] text-emerald-200 font-medium">Petty Cash Operasional</div>
                    <div class="text-base font-black mt-0.5 text-cyan-300" x-text="'Rp ' + formatRupiah(summary.total_petty_cash_used)"></div>
                    <div class="text-[10px] text-emerald-100 mt-1">Limit Sisa: <strong x-text="'Rp ' + formatRupiah(summary.sisa_petty_cash)"></strong></div>
                </div>
            </div>
        </template>
    </div>

    <!-- MENU TOGGLE BAR -->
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
            <button @click="activeTab = 'overview'; menuToggleOpen = false" :class="activeTab === 'overview' ? 'bg-emerald-700 text-white shadow-md font-black' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold'" class="p-2.5 rounded-xl text-xs transition-all flex items-center gap-2 justify-start sm:justify-center">
                <i data-lucide="heart" class="w-4 h-4 text-rose-400 shrink-0"></i>
                <span>1. Donasi & Overview</span>
            </button>
            <button @click="activeTab = 'susunan'; menuToggleOpen = false" :class="activeTab === 'susunan' ? 'bg-emerald-700 text-white shadow-md font-black' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold'" class="p-2.5 rounded-xl text-xs transition-all flex items-center gap-2 justify-start sm:justify-center">
                <i data-lucide="users" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                <span>2. Panitia & Keaktifan</span>
            </button>
            <button @click="activeTab = 'alur'; menuToggleOpen = false" :class="activeTab === 'alur' ? 'bg-emerald-700 text-white shadow-md font-black' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold'" class="p-2.5 rounded-xl text-xs transition-all flex items-center gap-2 justify-start sm:justify-center">
                <i data-lucide="clipboard-list" class="w-4 h-4 text-teal-400 shrink-0"></i>
                <span>3. Logistik & Alur</span>
            </button>
            <button @click="activeTab = 'rapat'; menuToggleOpen = false" :class="activeTab === 'rapat' ? 'bg-emerald-700 text-white shadow-md font-black' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold'" class="p-2.5 rounded-xl text-xs transition-all flex items-center gap-2 justify-start sm:justify-center">
                <i data-lucide="file-text" class="w-4 h-4 text-indigo-400 shrink-0"></i>
                <span>4. Notulensi Rapat</span>
            </button>
            <button @click="activeTab = 'keuangan'; menuToggleOpen = false" :class="activeTab === 'keuangan' ? 'bg-emerald-700 text-white shadow-md font-black' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold'" class="p-2.5 rounded-xl text-xs transition-all flex items-center gap-2 justify-start sm:justify-center">
                <i data-lucide="wallet" class="w-4 h-4 text-amber-400 shrink-0"></i>
                <span>5. Keuangan & LPJ</span>
            </button>
            <button @click="activeTab = 'dokumentasi'; menuToggleOpen = false" :class="activeTab === 'dokumentasi' ? 'bg-emerald-700 text-white shadow-md font-black' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold'" class="p-2.5 rounded-xl text-xs transition-all flex items-center gap-2 justify-start sm:justify-center col-span-2 sm:col-span-1">
                <i data-lucide="camera" class="w-4 h-4 text-cyan-400 shrink-0"></i>
                <span>6. Dokumentasi</span>
            </button>
        </div>
    </div>

    <!-- TAB 1: DONASI & OVERVIEW (READ-ONLY) -->
    <div x-show="activeTab === 'overview'" class="space-y-6" x-transition>
        <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5 pb-4 border-b border-gray-100">
                <div>
                    <h2 class="text-lg sm:text-xl font-black text-gray-900 flex items-center gap-2">
                        <i data-lucide="heart" class="w-5 h-5 text-rose-500 fill-rose-500 shrink-0"></i> 1. Donasi Jamaah & Rekapitulasi
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">Daftar transparansi donatur & infaq jamaah untuk mendukung kelancaran kegiatan.</p>
                </div>
                <button @click="openDonateModal()" class="bg-rose-50 hover:bg-rose-100 text-rose-700 font-extrabold px-4 py-2 rounded-xl text-xs flex items-center justify-center gap-1.5 transition-all shadow-xs">
                    <i data-lucide="heart-handshake" class="w-4 h-4"></i> Salurkan Donasi
                </button>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <div class="lg:col-span-2 space-y-3">
                    <h3 class="font-bold text-gray-800 text-xs sm:text-sm">Deretan Donatur Jamaah:</h3>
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
                            <div class="font-black text-emerald-600 text-xs sm:text-sm" x-text="'+ Rp ' + formatRupiah(k.nominal)"></div>
                        </div>
                    </template>
                    <template x-if="keuanganList.filter(x => x.sumber_jenis === 'donasi_jamaah').length === 0">
                        <div class="text-center py-8 text-gray-400 text-xs italic">Belum ada donasi jamaah tercatat</div>
                    </template>
                </div>
                <div class="bg-slate-900 text-white p-4 sm:p-6 rounded-2xl space-y-3 border border-slate-800">
                    <div class="flex items-center gap-2 text-amber-400 text-xs font-extrabold uppercase">
                        <i data-lucide="qr-code" class="w-4 h-4"></i> Transfer Infaq Acara
                    </div>
                    <h4 class="font-extrabold text-sm text-white">Bank Syariah Indonesia (BSI)</h4>
                    <div class="p-2.5 bg-slate-800 rounded-xl font-mono text-emerald-400 text-sm font-black flex items-center justify-between">
                        <span>7123-4567-89</span>
                        <button @click="navigator.clipboard.writeText('7123456789'); alert('Nomor Rekening disalin!')" class="text-[11px] text-slate-300 hover:text-white bg-slate-700 px-2 py-1 rounded-lg">Copy</button>
                    </div>
                    <p class="text-slate-300 text-xs leading-relaxed">a.n. <strong>Panitia Yayasan At-Taqwa</strong>.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 2: SUSUNAN PANITIA (READ-ONLY) -->
    <div x-show="activeTab === 'susunan'" class="space-y-6" x-transition>
        <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100">
            <div class="mb-5 pb-4 border-b border-gray-100">
                <h2 class="text-lg sm:text-xl font-black text-gray-900 flex items-center gap-2">
                    <i data-lucide="users" class="w-5 h-5 text-emerald-600 shrink-0"></i> 2. Susunan Panitia & Poin Keaktifan
                </h2>
                <p class="text-xs text-gray-500 mt-1">Pengurus ad-hoc yang bertugas serta akumulasi apresiasi poin keaktifan jamaah.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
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
                <template x-if="susunanList.length === 0">
                    <div class="col-span-3 text-center py-8 text-gray-400 text-xs italic">Belum ada panitia terdaftar</div>
                </template>
            </div>
        </div>
    </div>

    <!-- TAB 3: LOGISTIK & ALUR KERJA (READ-ONLY) -->
    <div x-show="activeTab === 'alur'" class="space-y-6" x-transition>
        <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100">
            <div class="mb-5 pb-4 border-b border-gray-100">
                <h2 class="text-lg sm:text-xl font-black text-gray-900 flex items-center gap-2">
                    <i data-lucide="clipboard-list" class="w-5 h-5 text-teal-600 shrink-0"></i> 3. Logistik & Alur Kerja
                </h2>
                <p class="text-xs text-gray-500 mt-1">Checklist kebutuhan inventaris barang dan timeline alur kerja tugas.</p>
            </div>
            <h3 class="font-extrabold text-gray-800 text-xs sm:text-sm mb-3">Checklist Kebutuhan Peralatan:</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
                <template x-for="b in kebutuhanList" :key="b.id">
                    <div class="p-3.5 rounded-xl border bg-slate-50 border-slate-200 space-y-1.5">
                        <div class="flex items-start justify-between">
                            <div class="font-bold text-gray-900 text-xs sm:text-sm" x-text="b.nama_barang"></div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-800" x-text="b.status_pemenuhan"></span>
                        </div>
                        <div class="text-[11px] text-gray-500" x-text="b.jumlah + ' ' + b.satuan + ' (' + b.sumber_aset.replace('_',' ') + ')'"></div>
                    </div>
                </template>
            </div>
            <h3 class="font-extrabold text-gray-800 text-xs sm:text-sm mb-3">Timeline Milestone Task:</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
                    <h4 class="font-bold text-xs uppercase text-blue-700">1. Persiapan Awal</h4>
                    <template x-for="t in alurKerjaList.filter(x => x.tahapan === 'persiapan')" :key="t.id">
                        <div class="bg-white p-3 rounded-xl border border-gray-100 shadow-xs">
                            <div class="font-bold text-gray-900 text-xs" x-text="t.nama_tugas"></div>
                            <div class="text-[11px] text-gray-500 mt-0.5" x-text="'PJ: ' + (t.pj_name || 'Penanggung Jawab')"></div>
                        </div>
                    </template>
                </div>
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
                    <h4 class="font-bold text-xs uppercase text-amber-700">2. Hari-H Pelaksanaan</h4>
                    <template x-for="t in alurKerjaList.filter(x => x.tahapan === 'pelaksanaan')" :key="t.id">
                        <div class="bg-white p-3 rounded-xl border border-gray-100 shadow-xs">
                            <div class="font-bold text-gray-900 text-xs" x-text="t.nama_tugas"></div>
                            <div class="text-[11px] text-gray-500 mt-0.5" x-text="'PJ: ' + (t.pj_name || 'Penanggung Jawab')"></div>
                        </div>
                    </template>
                </div>
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
                    <h4 class="font-bold text-xs uppercase text-emerald-700">3. Pasca & LPJ</h4>
                    <template x-for="t in alurKerjaList.filter(x => x.tahapan === 'pasca_kegiatan')" :key="t.id">
                        <div class="bg-white p-3 rounded-xl border border-gray-100 shadow-xs">
                            <div class="font-bold text-gray-900 text-xs" x-text="t.nama_tugas"></div>
                            <div class="text-[11px] text-gray-500 mt-0.5" x-text="'PJ: ' + (t.pj_name || 'Penanggung Jawab')"></div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 4: NOTULENSI RAPAT (READ-ONLY) -->
    <div x-show="activeTab === 'rapat'" class="space-y-6" x-transition>
        <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100">
            <div class="mb-5 pb-4 border-b border-gray-100">
                <h2 class="text-lg sm:text-xl font-black text-gray-900 flex items-center gap-2">
                    <i data-lucide="file-text" class="w-5 h-5 text-indigo-600 shrink-0"></i> 4. Notulensi Rapat & Keputusan
                </h2>
                <p class="text-xs text-gray-500 mt-1">Agenda dan risalah rapat koordinasi panitia.</p>
            </div>
            <div class="space-y-4">
                <template x-for="r in rapatList" :key="r.id">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 hover:border-indigo-200 transition-all space-y-3">
                        <div class="border-b border-slate-200 pb-2.5">
                            <h3 class="font-extrabold text-sm sm:text-base text-gray-900" x-text="r.judul_rapat"></h3>
                            <div class="text-[11px] text-gray-500 mt-0.5" x-text="'Waktu: ' + r.tanggal_rapat + ' • Tempat: ' + r.lokasi"></div>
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
                <template x-if="rapatList.length === 0">
                    <div class="text-center py-8 text-gray-400 text-xs italic">Belum ada notulensi rapat</div>
                </template>
            </div>
        </div>
    </div>

    <!-- TAB 5: KEUANGAN & LPJ (READ-ONLY) -->
    <div x-show="activeTab === 'keuangan'" class="space-y-6" x-transition>
        <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100">
            <div class="mb-5 pb-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg sm:text-xl font-black text-gray-900 flex items-center gap-2">
                        <i data-lucide="wallet" class="w-5 h-5 text-emerald-600 shrink-0"></i> 5. Transparansi Keuangan & LPJ
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">Laporan arus kas masuk dan keluar kegiatan secara rinci.</p>
                </div>
                <button @click="showLpjModal = true" class="bg-slate-900 hover:bg-slate-800 text-white font-extrabold px-4 py-2 rounded-xl text-xs shadow-md transition-all flex items-center justify-center gap-1.5">
                    <i data-lucide="printer" class="w-4 h-4"></i> Cetak LPJ
                </button>
            </div>
            <div class="overflow-x-auto">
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
                                    <span class="px-2.5 py-1 rounded-xl font-extrabold text-[11px]" :class="{ 'bg-emerald-100 text-emerald-800': k.tipe === 'pemasukan', 'bg-rose-100 text-rose-800': k.tipe === 'pengeluaran' }" x-text="k.tipe.toUpperCase() + ' (' + k.sumber_jenis.replace('_', ' ') + ')'"></span>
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

    <!-- TAB 6: DOKUMENTASI GALLERY (READ-ONLY) -->
    <div x-show="activeTab === 'dokumentasi'" class="space-y-6" x-transition>
        <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100">
            <div class="mb-5 pb-4 border-b border-gray-100">
                <h2 class="text-lg sm:text-xl font-black text-gray-900 flex items-center gap-2">
                    <i data-lucide="camera" class="w-5 h-5 text-teal-600 shrink-0"></i> 6. Dokumentasi & Galeri Activities
                </h2>
                <p class="text-xs text-gray-500 mt-1">Dokumentasi foto kegiatan acara yayasan.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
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
                <template x-if="dokumentasiList.length === 0">
                    <div class="col-span-3 text-center py-8 text-gray-400 text-xs italic">Belum ada dokumentasi kegiatan</div>
                </template>
            </div>
        </div>
    </div>

    <!-- MODAL DONASI JAMAAH -->
    <div x-show="showDonateModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-3" x-transition x-cloak>
        <div class="bg-white rounded-2xl max-w-md w-full p-5 shadow-2xl relative max-h-[92vh] overflow-y-auto">
            <button @click="showDonateModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 p-1"><i data-lucide="x" class="w-5 h-5"></i></button>
            <h3 class="text-lg font-black text-gray-900 mb-1">Salurkan Donasi Kegiatan</h3>
            <p class="text-xs text-gray-500 mb-4">Infaq & sedekah Anda tercatat secara transparan bagi publik.</p>
            <div class="space-y-3 text-xs">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Nama Donatur / Jamaah</label>
                    <input type="text" x-model="formDonasi.nama_donatur" placeholder="Nama Anda / Hamba Allah" class="w-full p-2.5 bg-slate-50 border rounded-xl text-xs">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Nominal Donasi (Rp)</label>
                    <input type="number" x-model="formDonasi.nominal" placeholder="Contoh: 100000" class="w-full p-2.5 bg-slate-50 border rounded-xl font-black text-emerald-600 text-sm">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Pesan / Doa Keberkahan</label>
                    <textarea x-model="formDonasi.keterangan" placeholder="Pesan / doa singkat (opsional)" class="w-full p-2.5 bg-slate-50 border rounded-xl h-20 text-xs"></textarea>
                </div>
            </div>
            <div class="mt-4 flex justify-end gap-2">
                <button @click="showDonateModal = false" class="px-3 py-2 bg-gray-100 text-gray-700 rounded-xl font-bold text-xs">Batal</button>
                <button @click="submitDonation()" class="px-4 py-2 bg-emerald-600 text-white rounded-xl font-black text-xs shadow-lg">Kirim Donasi</button>
            </div>
        </div>
    </div>

    <!-- MODAL LPJ PRINT -->
    <div x-show="showLpjModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-3" x-transition x-cloak>
        <div class="bg-white rounded-2xl max-w-3xl w-full max-h-[92vh] overflow-y-auto p-4 sm:p-6 shadow-2xl relative">
            <button @click="showLpjModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 p-1"><i data-lucide="x" class="w-5 h-5"></i></button>
            <div class="space-y-4">
                <div class="text-center border-b border-gray-200 pb-3">
                    <h2 class="text-base sm:text-lg font-extrabold text-gray-900 uppercase">LAPORAN PERTANGGUNGJAWABAN (LPJ) KEUANGAN</h2>
                    <h3 class="text-sm font-bold text-emerald-700" x-text="activeKepanitiaan ? activeKepanitiaan.nama_kepanitiaan : ''"></h3>
                    <p class="text-[11px] text-gray-500 mt-1" x-text="'Periode Kegiatan: ' + (activeKepanitiaan ? activeKepanitiaan.tanggal_mulai + ' s/d ' + activeKepanitiaan.tanggal_selesai : '')"></p>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2 bg-slate-50 p-3 rounded-xl border border-slate-200 text-center text-xs">
                    <div><div class="text-gray-500 text-[10px]">Total Pemasukan</div><div class="font-extrabold text-emerald-600 text-xs" x-text="'Rp ' + formatRupiah(summary ? summary.total_pemasukan : 0)"></div></div>
                    <div><div class="text-gray-500 text-[10px]">Total Pengeluaran</div><div class="font-extrabold text-rose-600 text-xs" x-text="'Rp ' + formatRupiah(summary ? summary.total_pengeluaran : 0)"></div></div>
                    <div><div class="text-gray-500 text-[10px]">Saldo Sisa</div><div class="font-extrabold text-xs" x-text="'Rp ' + formatRupiah(summary ? summary.saldo_akhir : 0)"></div></div>
                    <div><div class="text-gray-500 text-[10px]">Petty Cash Terpakai</div><div class="font-extrabold text-amber-600 text-xs" x-text="'Rp ' + formatRupiah(summary ? summary.total_petty_cash_used : 0)"></div></div>
                </div>
            </div>
            <div class="mt-4 flex justify-end gap-2">
                <button @click="showLpjModal = false" class="px-3 py-2 bg-gray-100 text-gray-700 rounded-xl text-xs font-bold">Tutup</button>
                <button @click="window.print()" class="px-4 py-2 bg-emerald-600 text-white rounded-xl text-xs font-bold flex items-center gap-1"><i data-lucide="printer" class="w-4 h-4"></i> Cetak LPJ</button>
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
        formDonasi: { nama_donatur: '', nominal: '', keterangan: '' },

        async initData() {
            try {
                const res = await fetch('/attaqwa/api/kepanitiaan/list');
                const json = await res.json();
                if (json.status === 'success' && json.data.length > 0) {
                    this.kepanitiaanList = json.data;
                    if (this.slugParam) {
                        const matched = this.kepanitiaanList.find(x => x.slug === this.slugParam);
                        if (matched) this.selectedId = matched.id;
                    }
                    if (!this.selectedId) this.selectedId = this.kepanitiaanList[0].id;
                    await this.loadDetail();
                }
            } catch(e) { console.error(e); }
        },

        async loadDetail() {
            if (!this.selectedId) return;
            try {
                const res = await fetch('/attaqwa/api/kepanitiaan/detail?id=' + this.selectedId);
                const json = await res.json();
                if (json.status === 'success') {
                    this.activeKepanitiaan = json.data.kepanitiaan;
                    this.susunanList = json.data.susunan;
                    this.alurKerjaList = json.data.alur_kerja;
                    this.rapatList = json.data.rapat;
                    this.keuanganList = json.data.keuangan;
                    this.kebutuhanList = json.data.kebutuhan;
                    this.dokumentasiList = json.data.dokumentasi;
                    this.summary = json.data.summary;
                }
            } catch(e) { console.error(e); }
        },

        openDonateModal() {
            this.formDonasi = { nama_donatur: '', nominal: '', keterangan: '' };
            this.showDonateModal = true;
        },

        async submitDonation() {
            if (!this.formDonasi.nominal || parseFloat(this.formDonasi.nominal) <= 0) {
                alert('Silakan isi nominal donasi yang valid.');
                return;
            }
            const payload = {
                kepanitiaan_id: this.selectedId,
                tipe: 'pemasukan',
                sumber_jenis: 'donasi_jamaah',
                nama_donatur: this.formDonasi.nama_donatur || 'Hamba Allah',
                nominal: this.formDonasi.nominal,
                keterangan: this.formDonasi.keterangan || 'Donasi publik via halaman kepanitiaan',
                csrf_token: this.csrfToken
            };
            const res = await fetch('/attaqwa/api/kepanitiaan/save_keuangan', { method: 'POST', body: JSON.stringify(payload) });
            const json = await res.json();
            if (json.status === 'success') {
                alert('Jazakallah Khairan! Donasi Anda berhasil dicatat.');
                this.showDonateModal = false;
                await this.loadDetail();
            } else { alert(json.message); }
        },

        formatRupiah(val) {
            return new Intl.NumberFormat('id-ID').format(val || 0);
        }
    }
}
</script>
