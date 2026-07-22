<?php
// Laporan Keuangan (ISAK 35) - Halaman Terpisah
?>
<div class="mb-6 flex justify-between items-center print:hidden">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Laporan Keuangan (ISAK 35)</h2>
        <p class="text-sm text-gray-500 mt-1">Laporan posisi keuangan, aktivitas, aset neto, arus kas, dan CaLK.</p>
    </div>
    <div class="flex space-x-2">
        <button onclick="window.print()" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 transition-colors">
            <i data-lucide="printer" class="w-4 h-4"></i> Cetak PDF
        </button>
    </div>
</div>

<div x-data="laporanApp()" x-init="init()" class="space-y-6">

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

    <!-- TAB 1: Setup Saldo & CaLK -->
    <div x-show="activeTab === 'setup'" style="display: none;" class="space-y-6 print:hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Kolom 1: Saldo Awal per Tahun -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i data-lucide="wallet" class="w-5 h-5 text-brand-500"></i> Saldo Awal Tahunan
                </h3>
                
                <div class="mb-6 flex justify-end">
                    <button @click="openSaldoModal()" class="bg-brand-50 hover:bg-brand-100 text-brand-700 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 border border-brand-200 transition-colors">
                        <i data-lucide="plus" class="w-4 h-4"></i> Tambah / Tetapkan Saldo
                    </button>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-100 text-gray-600 border-b border-gray-200">
                                <th class="px-4 py-2 font-medium">No</th>
                                <th class="px-4 py-2 font-medium">Tahun</th>
                                <th class="px-4 py-2 font-medium text-right">Saldo Awal</th>
                                <th class="px-4 py-2 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in listSaldoAwal" :key="item.tahun">
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="px-4 py-2" x-text="index + 1"></td>
                                    <td class="px-4 py-2" x-text="item.tahun"></td>
                                    <td class="px-4 py-2 text-right" x-text="formatCurrency(item.saldo_awal_kas)"></td>
                                    <td class="px-4 py-2">
                                        <div class="flex justify-end gap-3">
                                            <button @click="deleteSaldo(item.tahun)" class="text-red-500 hover:text-red-700" title="Hapus">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="listSaldoAwal.length === 0">
                                <td colspan="4" class="text-center py-4 text-gray-500 text-xs">Belum ada data saldo awal tahunan.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Kolom 2: CaLK per Tahun -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i data-lucide="file-text" class="w-5 h-5 text-brand-500"></i> Catatan Laporan (CaLK)
                </h3>
                <div class="mb-6 flex justify-end">
                    <button @click="openCalkModal()" class="bg-brand-50 hover:bg-brand-100 text-brand-700 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 border border-brand-200 transition-colors">
                        <i data-lucide="plus" class="w-4 h-4"></i> Tetapkan Catatan
                    </button>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-100 text-gray-600 border-b border-gray-200">
                                <th class="px-4 py-2 font-medium">Tahun</th>
                                <th class="px-4 py-2 font-medium">Catatan (Potongan)</th>
                                <th class="px-4 py-2 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in listCalk" :key="item.tahun">
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="px-4 py-2" x-text="item.tahun"></td>
                                    <td class="px-4 py-2 text-xs" x-text="item.isi_catatan ? (item.isi_catatan.length > 50 ? item.isi_catatan.substring(0, 50) + '...' : item.isi_catatan) : '-'"></td>
                                    <td class="px-4 py-2">
                                        <div class="flex justify-end gap-3">
                                            <button @click="openCalkModal(item.tahun)" class="text-brand-600 hover:text-brand-800" title="Edit">
                                                <i data-lucide="edit" class="w-4 h-4"></i>
                                            </button>
                                            <button @click="deleteCalk(item.tahun)" class="text-red-500 hover:text-red-700" title="Hapus">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="listCalk.length === 0">
                                <td colspan="3" class="text-center py-4 text-gray-500 text-xs">Belum ada catatan tahunan.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 2: Cetak Laporan Keuangan -->
    <div x-show="activeTab === 'laporan'" style="display: none;">
        <!-- Filter Laporan -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-wrap items-end gap-4 print:hidden mb-6">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Periode Laporan</label>
                <select x-model="filterType" @change="loadReport()" class="rounded-lg border-gray-300 border px-3 py-2 text-sm focus:border-brand-500 focus:ring-brand-500 min-w-[120px]">
                    <option value="bulanan">Bulanan</option>
                    <option value="triwulan">Triwulan</option>
                    <option value="semester">Semester</option>
                    <option value="tahunan">Tahunan</option>
                </select>
            </div>
            
            <div x-show="filterType === 'bulanan'">
                <label class="block text-xs font-medium text-gray-500 mb-1">Bulan</label>
                <select x-model="filterMonth" @change="loadReport()" class="rounded-lg border-gray-300 border px-3 py-2 text-sm focus:border-brand-500 focus:ring-brand-500">
                    <option value="01">Januari</option>
                    <option value="02">Februari</option>
                    <option value="03">Maret</option>
                    <option value="04">April</option>
                    <option value="05">Mei</option>
                    <option value="06">Juni</option>
                    <option value="07">Juli</option>
                    <option value="08">Agustus</option>
                    <option value="09">September</option>
                    <option value="10">Oktober</option>
                    <option value="11">November</option>
                    <option value="12">Desember</option>
                </select>
            </div>

            <div x-show="filterType === 'triwulan'">
                <label class="block text-xs font-medium text-gray-500 mb-1">Triwulan (Kuartal)</label>
                <select x-model="filterQuarter" @change="loadReport()" class="rounded-lg border-gray-300 border px-3 py-2 text-sm focus:border-brand-500 focus:ring-brand-500">
                    <option value="Q1">Q1 (Jan - Mar)</option>
                    <option value="Q2">Q2 (Apr - Jun)</option>
                    <option value="Q3">Q3 (Jul - Sep)</option>
                    <option value="Q4">Q4 (Okt - Des)</option>
                </select>
            </div>

            <div x-show="filterType === 'semester'">
                <label class="block text-xs font-medium text-gray-500 mb-1">Semester</label>
                <select x-model="filterHalf" @change="loadReport()" class="rounded-lg border-gray-300 border px-3 py-2 text-sm focus:border-brand-500 focus:ring-brand-500">
                    <option value="H1">Semester 1 (Jan - Jun)</option>
                    <option value="H2">Semester 2 (Jul - Des)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Tahun</label>
                <input type="number" x-model="filterYear" @change="loadReport()" class="rounded-lg border-gray-300 border px-3 py-2 text-sm focus:border-brand-500 focus:ring-brand-500 w-24" min="2000" max="2100">
            </div>
            
            <div>
                <button @click="loadReport()" class="bg-brand-50 text-brand-700 hover:bg-brand-100 px-4 py-2 rounded-lg text-sm font-medium transition-colors border border-brand-200">
                    Terapkan
                </button>
            </div>
        </div>

        <!-- Konten Laporan -->
        <div id="printArea" class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">
                
                <!-- HALAMAN 1: NERACA -->
                <div class="mb-10">
                    
                <div class="text-center mb-8 border-b-2 border-gray-800 pb-4">
                    <h1 class="text-2xl font-bold uppercase"><?= Security::escape($GLOBALS['app_settings']['nama_yayasan'] ?? 'YAYASAN') ?></h1>
                    <h2 class="text-xl font-bold">LAPORAN KEUANGAN</h2>
                    <p class="text-sm" x-html="getPeriodText()"></p>
                </div>
                    <h3 class="font-bold text-lg mb-4 bg-gray-100 px-3 py-1 uppercase text-center">1. Laporan Posisi Keuangan (Neraca)</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- ASET -->
                        <div class="overflow-x-auto w-full">
                            <h4 class="font-bold underline mb-2 uppercase">ASET</h4>
                            <table class="w-full text-sm border-collapse">
                                <tbody>
                                    <tr>
                                        <td class="py-2 pr-4 border-b border-gray-200">Kas dan Setara Kas</td>
                                        <td class="py-2 text-right border-b border-gray-200" x-text="formatCurrency(report.neraca?.kas)"></td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 pr-4 border-b border-gray-200">Piutang</td>
                                        <td class="py-2 text-right border-b border-gray-200" x-text="formatCurrency(report.neraca?.piutang)"></td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 pr-4 border-b border-gray-200">Aset Tetap (Nilai Perolehan)</td>
                                        <td class="py-2 text-right border-b border-gray-200" x-text="formatCurrency(report.neraca?.aset_tetap)"></td>
                                    </tr>
                                    <tr class="font-bold bg-gray-50 text-brand-700">
                                        <td class="py-3 px-2">JUMLAH ASET</td>
                                        <td class="py-3 px-2 text-right" x-text="formatCurrency(report.neraca?.total_aset)"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- LIABILITAS & ASET NETO -->
                        <div class="overflow-x-auto w-full">
                            <h4 class="font-bold underline mb-2 uppercase">LIABILITAS DAN ASET NETO</h4>
                            <table class="w-full text-sm border-collapse mb-6">
                                <tbody>
                                    <tr>
                                        <td class="py-2 pr-4 font-semibold text-gray-700" colspan="2">Liabilitas</td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 pr-4 pl-4 border-b border-gray-200">Utang / Kewajiban</td>
                                        <td class="py-2 text-right border-b border-gray-200" x-text="formatCurrency(report.neraca?.liabilitas)"></td>
                                    </tr>
                                    <tr class="font-bold text-gray-800">
                                        <td class="py-2 px-2">Jumlah Liabilitas</td>
                                        <td class="py-2 px-2 text-right" x-text="formatCurrency(report.neraca?.liabilitas)"></td>
                                    </tr>
                                </tbody>
                            </table>
                            
                            <table class="w-full text-sm border-collapse">
                                <tbody>
                                    <tr>
                                        <td class="py-2 pr-4 font-semibold text-gray-700" colspan="2">Aset Neto</td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 pr-4 pl-4 border-b border-gray-200">Tanpa Pembatasan</td>
                                        <td class="py-2 text-right border-b border-gray-200" x-text="formatCurrency(report.neraca?.aset_neto_tanpa)"></td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 pr-4 pl-4 border-b border-gray-200">Dengan Pembatasan</td>
                                        <td class="py-2 text-right border-b border-gray-200" x-text="formatCurrency(report.neraca?.aset_neto_dengan)"></td>
                                    </tr>
                                    <tr class="font-bold text-gray-800">
                                        <td class="py-2 px-2 border-b border-gray-200">Jumlah Aset Neto</td>
                                        <td class="py-2 px-2 text-right border-b border-gray-200" x-text="formatCurrency((report.neraca?.aset_neto_tanpa || 0) + (report.neraca?.aset_neto_dengan || 0))"></td>
                                    </tr>
                                    <tr class="font-bold bg-gray-50 text-brand-700">
                                        <td class="py-3 px-2">JUMLAH LIABILITAS & ASET NETO</td>
                                        <td class="py-3 px-2 text-right" x-text="formatCurrency(report.neraca?.total_liabilitas_neto)"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Signature Lembar Laporan (Mengetahui Ketua Yayasan & Bendahara) -->
                <div class="mt-12 pt-6 border-t border-gray-200 flex justify-between items-end text-sm">
                    <div class="text-center w-64">
                        <p class="font-medium text-gray-700 mb-1">Mengetahui,</p>
                        <p class="font-bold text-gray-900 mb-20">Ketua Yayasan</p>
                        <p class="font-bold text-gray-900 underline">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</p>
                        <p class="text-xs text-gray-600 mt-1 font-semibold">Ketua Yayasan Attaqwa</p>
                    </div>

                    <div class="text-center w-64">
                        <p class="text-xs text-gray-600 mb-1" x-text="'Gresik, ' + new Date().toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'})"></p>
                        <p class="font-medium text-gray-700 mb-1">Yang Membuat Laporan,</p>
                        <p class="font-bold text-gray-900 mb-20">Bendahara Yayasan</p>
                        <p class="font-bold text-gray-900 underline">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</p>
                        <p class="text-xs text-gray-600 mt-1 font-semibold">Bendahara Yayasan Attaqwa</p>
                    </div>
                </div>

                <!-- HALAMAN 2: AKTIVITAS -->
                <div style="page-break-before: always;" class="mt-16 pt-8 print:mt-0 print:pt-0">
                    
                <div class="text-center mb-8 border-b-2 border-gray-800 pb-4">
                    <h1 class="text-2xl font-bold uppercase"><?= Security::escape($GLOBALS['app_settings']['nama_yayasan'] ?? 'YAYASAN') ?></h1>
                    <h2 class="text-xl font-bold">LAPORAN KEUANGAN</h2>
                    <p class="text-sm" x-html="getPeriodText()"></p>
                </div>
                    <h3 class="font-bold text-lg mb-4 bg-gray-100 px-3 py-1 uppercase text-center">2. Laporan Aktivitas</h3>
                    <div class="overflow-x-auto w-full">
                        <table class="w-full text-sm border-collapse border border-gray-300">
                            <thead class="bg-gray-50 font-bold">
                                <tr>
                                    <td class="border border-gray-300 px-4 py-3 w-1/2">Uraian</td>
                                    <td class="border border-gray-300 px-4 py-3 text-right">Tanpa Pembatasan</td>
                                    <td class="border border-gray-300 px-4 py-3 text-right">Dengan Pembatasan</td>
                                    <td class="border border-gray-300 px-4 py-3 text-right text-brand-700">Total</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="font-semibold bg-blue-50"><td colspan="4" class="border border-gray-300 px-4 py-2">PENDAPATAN</td></tr>
                                <template x-for="p in report.aktivitas?.pendapatan_detail" :key="p.nama_kategori">
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="border border-gray-300 px-4 py-2 pl-8" x-text="p.nama_kategori"></td>
                                        <td class="border border-gray-300 px-4 py-2 text-right" x-text="p.jenis == 'tanpa_pembatasan' ? formatCurrency(p.total) : '-'"></td>
                                        <td class="border border-gray-300 px-4 py-2 text-right" x-text="p.jenis == 'dengan_pembatasan' ? formatCurrency(p.total) : '-'"></td>
                                        <td class="border border-gray-300 px-4 py-2 text-right font-medium" x-text="formatCurrency(p.total)"></td>
                                    </tr>
                                </template>
                                <tr class="font-bold bg-gray-100">
                                    <td class="border border-gray-300 px-4 py-3 text-right">JUMLAH PENDAPATAN</td>
                                    <td class="border border-gray-300 px-4 py-3 text-right" x-text="formatCurrency(report.aktivitas?.pendapatan_tanpa)"></td>
                                    <td class="border border-gray-300 px-4 py-3 text-right" x-text="formatCurrency(report.aktivitas?.pendapatan_dengan)"></td>
                                    <td class="border border-gray-300 px-4 py-3 text-right text-brand-700" x-text="formatCurrency((report.aktivitas?.pendapatan_tanpa || 0) + (report.aktivitas?.pendapatan_dengan || 0))"></td>
                                </tr>
                                
                                <tr class="font-semibold bg-red-50"><td colspan="4" class="border border-gray-300 px-4 py-2">BEBAN / PENGELUARAN</td></tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="border border-gray-300 px-4 py-2 pl-8">Beban Program & Operasional</td>
                                    <td class="border border-gray-300 px-4 py-2 text-right" x-text="formatCurrency(report.aktivitas?.beban_total)"></td>
                                    <td class="border border-gray-300 px-4 py-2 text-right">-</td>
                                    <td class="border border-gray-300 px-4 py-2 text-right font-medium" x-text="formatCurrency(report.aktivitas?.beban_total)"></td>
                                </tr>
                                <tr class="font-bold bg-gray-100">
                                    <td class="border border-gray-300 px-4 py-3 text-right">JUMLAH BEBAN</td>
                                    <td class="border border-gray-300 px-4 py-3 text-right" x-text="formatCurrency(report.aktivitas?.beban_total)"></td>
                                    <td class="border border-gray-300 px-4 py-3 text-right">-</td>
                                    <td class="border border-gray-300 px-4 py-3 text-right text-brand-700" x-text="formatCurrency(report.aktivitas?.beban_total)"></td>
                                </tr>

                                <tr class="font-bold bg-brand-50 text-brand-800">
                                    <td class="border border-brand-200 px-4 py-4 text-right">KENAIKAN (PENURUNAN) ASET NETO</td>
                                    <td class="border border-brand-200 px-4 py-4 text-right" x-text="formatCurrency((report.aktivitas?.pendapatan_tanpa || 0) - (report.aktivitas?.beban_total || 0))"></td>
                                    <td class="border border-brand-200 px-4 py-4 text-right" x-text="formatCurrency(report.aktivitas?.pendapatan_dengan)"></td>
                                    <td class="border border-brand-200 px-4 py-4 text-right" x-text="formatCurrency(((report.aktivitas?.pendapatan_tanpa || 0) + (report.aktivitas?.pendapatan_dengan || 0)) - (report.aktivitas?.beban_total || 0))"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                <!-- Signature Lembar Laporan (Mengetahui Ketua Yayasan & Bendahara) -->
                <div class="mt-12 pt-6 border-t border-gray-200 flex justify-between items-end text-sm">
                    <div class="text-center w-64">
                        <p class="font-medium text-gray-700 mb-1">Mengetahui,</p>
                        <p class="font-bold text-gray-900 mb-20">Ketua Yayasan</p>
                        <p class="font-bold text-gray-900 underline">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</p>
                        <p class="text-xs text-gray-600 mt-1 font-semibold">Ketua Yayasan Attaqwa</p>
                    </div>

                    <div class="text-center w-64">
                        <p class="text-xs text-gray-600 mb-1" x-text="'Gresik, ' + new Date().toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'})"></p>
                        <p class="font-medium text-gray-700 mb-1">Yang Membuat Laporan,</p>
                        <p class="font-bold text-gray-900 mb-20">Bendahara Yayasan</p>
                        <p class="font-bold text-gray-900 underline">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</p>
                        <p class="text-xs text-gray-600 mt-1 font-semibold">Bendahara Yayasan Attaqwa</p>
                    </div>
                </div>

                <!-- HALAMAN 3: PERUBAHAN ASET NETO -->
                <div style="page-break-before: always;" class="mt-16 pt-8 print:mt-0 print:pt-0">
                    
                <div class="text-center mb-8 border-b-2 border-gray-800 pb-4">
                    <h1 class="text-2xl font-bold uppercase"><?= Security::escape($GLOBALS['app_settings']['nama_yayasan'] ?? 'YAYASAN') ?></h1>
                    <h2 class="text-xl font-bold">LAPORAN KEUANGAN</h2>
                    <p class="text-sm" x-html="getPeriodText()"></p>
                </div>
                    <h3 class="font-bold text-lg mb-4 bg-gray-100 px-3 py-1 uppercase text-center">3. Laporan Perubahan Aset Neto</h3>
                    <div class="overflow-x-auto w-full">
                        <table class="w-full text-sm border-collapse border border-gray-300">
                            <thead class="bg-gray-50 font-bold">
                                <tr>
                                    <td class="border border-gray-300 px-4 py-3 w-1/2">Uraian</td>
                                    <td class="border border-gray-300 px-4 py-3 text-right">Tanpa Pembatasan</td>
                                    <td class="border border-gray-300 px-4 py-3 text-right">Dengan Pembatasan</td>
                                    <td class="border border-gray-300 px-4 py-3 text-right text-brand-700">Total</td>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Asumsi saldo awal aset neto saat ini disederhanakan sama dengan saldo awal kas untuk demo -->
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="border border-gray-300 px-4 py-3">Saldo Awal Aset Neto</td>
                                    <td class="border border-gray-300 px-4 py-3 text-right" x-text="formatCurrency(report.khas?.saldo_awal)"></td>
                                    <td class="border border-gray-300 px-4 py-3 text-right">-</td>
                                    <td class="border border-gray-300 px-4 py-3 text-right font-medium" x-text="formatCurrency(report.khas?.saldo_awal)"></td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="border border-gray-300 px-4 py-3">Kenaikan (Penurunan) Aset Neto</td>
                                    <td class="border border-gray-300 px-4 py-3 text-right" x-text="formatCurrency((report.aktivitas?.pendapatan_tanpa || 0) - (report.aktivitas?.beban_total || 0))"></td>
                                    <td class="border border-gray-300 px-4 py-3 text-right" x-text="formatCurrency(report.aktivitas?.pendapatan_dengan)"></td>
                                    <td class="border border-gray-300 px-4 py-3 text-right font-medium" x-text="formatCurrency(((report.aktivitas?.pendapatan_tanpa || 0) + (report.aktivitas?.pendapatan_dengan || 0)) - (report.aktivitas?.beban_total || 0))"></td>
                                </tr>
                                <tr class="font-bold bg-brand-50 text-brand-800">
                                    <td class="border border-brand-200 px-4 py-4 text-right">SALDO AKHIR ASET NETO</td>
                                    <td class="border border-brand-200 px-4 py-4 text-right" x-text="formatCurrency(Number(report.khas?.saldo_awal || 0) + ((report.aktivitas?.pendapatan_tanpa || 0) - (report.aktivitas?.beban_total || 0)))"></td>
                                    <td class="border border-brand-200 px-4 py-4 text-right" x-text="formatCurrency(report.aktivitas?.pendapatan_dengan)"></td>
                                    <td class="border border-brand-200 px-4 py-4 text-right" x-text="formatCurrency(Number(report.khas?.saldo_awal || 0) + (((report.aktivitas?.pendapatan_tanpa || 0) + (report.aktivitas?.pendapatan_dengan || 0)) - (report.aktivitas?.beban_total || 0)))"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                <!-- Signature Lembar Laporan (Mengetahui Ketua Yayasan & Bendahara) -->
                <div class="mt-12 pt-6 border-t border-gray-200 flex justify-between items-end text-sm">
                    <div class="text-center w-64">
                        <p class="font-medium text-gray-700 mb-1">Mengetahui,</p>
                        <p class="font-bold text-gray-900 mb-20">Ketua Yayasan</p>
                        <p class="font-bold text-gray-900 underline">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</p>
                        <p class="text-xs text-gray-600 mt-1 font-semibold">Ketua Yayasan Attaqwa</p>
                    </div>

                    <div class="text-center w-64">
                        <p class="text-xs text-gray-600 mb-1" x-text="'Gresik, ' + new Date().toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'})"></p>
                        <p class="font-medium text-gray-700 mb-1">Yang Membuat Laporan,</p>
                        <p class="font-bold text-gray-900 mb-20">Bendahara Yayasan</p>
                        <p class="font-bold text-gray-900 underline">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</p>
                        <p class="text-xs text-gray-600 mt-1 font-semibold">Bendahara Yayasan Attaqwa</p>
                    </div>
                </div>

                <!-- HALAMAN 4: ARUS KAS -->
                <div style="page-break-before: always;" class="mt-16 pt-8 print:mt-0 print:pt-0">
                    
                <div class="text-center mb-8 border-b-2 border-gray-800 pb-4">
                    <h1 class="text-2xl font-bold uppercase"><?= Security::escape($GLOBALS['app_settings']['nama_yayasan'] ?? 'YAYASAN') ?></h1>
                    <h2 class="text-xl font-bold">LAPORAN KEUANGAN</h2>
                    <p class="text-sm" x-html="getPeriodText()"></p>
                </div>
                    <h3 class="font-bold text-lg mb-4 bg-gray-100 px-3 py-1 uppercase text-center">4. Laporan Arus Kas</h3>
                    <div class="overflow-x-auto w-full">
                        <table class="w-full text-sm border-collapse border border-gray-300">
                            <tbody>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="border border-gray-300 px-4 py-3 font-semibold w-2/3">Saldo Kas Awal Periode</td>
                                    <td class="border border-gray-300 px-4 py-3 text-right font-medium" x-text="formatCurrency(report.khas?.saldo_awal)"></td>
                                </tr>
                                <tr>
                                    <td class="border border-gray-300 px-4 py-3 font-semibold bg-gray-50" colspan="2">Arus Kas dari Aktivitas Operasi</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="border border-gray-300 px-4 py-2 pl-8">Penerimaan Kas (Total Pemasukan)</td>
                                    <td class="border border-gray-300 px-4 py-2 text-right" x-text="formatCurrency(report.khas?.pemasukan)"></td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="border border-gray-300 px-4 py-2 pl-8">Pengeluaran Kas (Total Beban)</td>
                                    <td class="border border-gray-300 px-4 py-2 text-right text-red-600" x-text="'(' + formatCurrency(report.khas?.pengeluaran) + ')'"></td>
                                </tr>
                                <tr class="font-bold bg-gray-100">
                                    <td class="border border-gray-300 px-4 py-3 text-right">Kenaikan (Penurunan) Bersih Kas</td>
                                    <td class="border border-gray-300 px-4 py-3 text-right" x-text="formatCurrency((report.khas?.pemasukan || 0) - (report.khas?.pengeluaran || 0))"></td>
                                </tr>
                                <tr class="font-bold bg-brand-50 text-brand-800">
                                    <td class="border border-brand-200 px-4 py-4 text-right uppercase">Saldo Kas Akhir Periode</td>
                                    <td class="border border-brand-200 px-4 py-4 text-right" x-text="formatCurrency(report.khas?.saldo_akhir)"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                <!-- Signature Lembar Laporan (Mengetahui Ketua Yayasan & Bendahara) -->
                <div class="mt-12 pt-6 border-t border-gray-200 flex justify-between items-end text-sm">
                    <div class="text-center w-64">
                        <p class="font-medium text-gray-700 mb-1">Mengetahui,</p>
                        <p class="font-bold text-gray-900 mb-20">Ketua Yayasan</p>
                        <p class="font-bold text-gray-900 underline">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</p>
                        <p class="text-xs text-gray-600 mt-1 font-semibold">Ketua Yayasan Attaqwa</p>
                    </div>

                    <div class="text-center w-64">
                        <p class="text-xs text-gray-600 mb-1" x-text="'Gresik, ' + new Date().toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'})"></p>
                        <p class="font-medium text-gray-700 mb-1">Yang Membuat Laporan,</p>
                        <p class="font-bold text-gray-900 mb-20">Bendahara Yayasan</p>
                        <p class="font-bold text-gray-900 underline">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</p>
                        <p class="text-xs text-gray-600 mt-1 font-semibold">Bendahara Yayasan Attaqwa</p>
                    </div>
                </div>

                <!-- HALAMAN 5: CaLK -->
                <div style="page-break-before: always;" class="mt-16 pt-8 print:mt-0 print:pt-0">
                    
                <div class="text-center mb-8 border-b-2 border-gray-800 pb-4">
                    <h1 class="text-2xl font-bold uppercase"><?= Security::escape($GLOBALS['app_settings']['nama_yayasan'] ?? 'YAYASAN') ?></h1>
                    <h2 class="text-xl font-bold">LAPORAN KEUANGAN</h2>
                    <p class="text-sm" x-html="getPeriodText()"></p>
                </div>
                    <h3 class="font-bold text-lg mb-6 bg-gray-100 px-3 py-1 uppercase text-center">5. Catatan Atas Laporan Keuangan</h3>
                    <div class="prose max-w-none text-sm text-justify leading-relaxed" x-html="report.calk || '<i>Belum ada catatan tambahan untuk periode ini.</i>'"></div>
                    
                    <!-- Signature Lembar Laporan (Mengetahui Ketua Yayasan & Bendahara) -->
                    <div class="mt-12 pt-6 border-t border-gray-200 flex justify-between items-end text-sm">
                        <div class="text-center w-64">
                            <p class="font-medium text-gray-700 mb-1">Mengetahui,</p>
                            <p class="font-bold text-gray-900 mb-20">Ketua Yayasan</p>
                            <p class="font-bold text-gray-900 underline">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</p>
                            <p class="text-xs text-gray-600 mt-1 font-semibold">Ketua Yayasan Attaqwa</p>
                        </div>

                        <div class="text-center w-64">
                            <p class="text-xs text-gray-600 mb-1" x-text="'Gresik, ' + new Date().toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'})"></p>
                            <p class="font-medium text-gray-700 mb-1">Yang Membuat Laporan,</p>
                            <p class="font-bold text-gray-900 mb-20">Bendahara Yayasan</p>
                            <p class="font-bold text-gray-900 underline">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</p>
                            <p class="text-xs text-gray-600 mt-1 font-semibold">Bendahara Yayasan Attaqwa</p>
                        </div>
                    </div>
                </div>

        </div>
    </div>
    
    <!-- Modal Saldo Awal -->
    <div x-show="showSaldoModal" style="display: none;" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center print:hidden">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-sm p-6" @click.away="showSaldoModal = false">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Tetapkan Saldo Awal</h3>
            <form @submit.prevent="saveSaldoAwal()">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Berjalan</label>
                        <select x-model="formSaldo.tahun" class="w-full rounded-lg border-gray-300 border px-3 py-2 focus:border-brand-500 focus:ring-brand-500" required>
                            <template x-for="y in yearOptions" :key="y">
                                <option :value="y" x-text="y"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nominal Saldo Awal (Rp)</label>
                        <input type="text" x-model="formSaldo.saldo" @input="formatRupiah($event, 'formSaldo', 'saldo')" class="w-full rounded-lg border-gray-300 border px-3 py-2 focus:border-brand-500 focus:ring-brand-500" placeholder="0" required>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" @click="showSaldoModal = false" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm bg-brand-600 hover:bg-brand-700 text-white rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal CaLK -->
    <div x-show="showCalkModal" style="display: none;" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center print:hidden">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-lg p-6" @click.away="showCalkModal = false">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Tetapkan Catatan Laporan (CaLK)</h3>
            <form @submit.prevent="saveCalk()">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Berjalan</label>
                        <select x-model="formCalk.tahun" @change="loadCalk()" class="w-full rounded-lg border-gray-300 border px-3 py-2 focus:border-brand-500 focus:ring-brand-500" required>
                            <template x-for="y in yearOptions" :key="y">
                                <option :value="y" x-text="y"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Isi Catatan</label>
                        <textarea x-model="formCalk.calk" rows="6" class="w-full rounded-lg border-gray-300 border px-3 py-2 focus:border-brand-500 focus:ring-brand-500" placeholder="Tambahkan penjelasan tambahan untuk laporan keuangan..."></textarea>
                        <p class="text-xs text-gray-500 mt-1">Gunakan kode HTML sederhana jika diperlukan.</p>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" @click="showCalkModal = false" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm bg-brand-600 hover:bg-brand-700 text-white rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    function laporanApp() {
        return {
            tabs: [
                { id: 'setup', label: 'Setup Saldo & CaLK', icon: 'settings' },
                { id: 'laporan', label: 'Cetak Laporan', icon: 'printer' }
            ],
            activeTab: 'setup',
            
            // Setup Saldo & CaLK Variables
            formSaldo: { tahun: new Date().getFullYear(), saldo: '' },
            formCalk: { tahun: new Date().getFullYear(), calk: '' },
            listSaldoAwal: [],
            listCalk: [],
            availableYears: [],
            yearOptions: Array.from({length: 10}, (_, i) => new Date().getFullYear() - i),
            showSaldoModal: false,
            showCalkModal: false,

            // Laporan Variables
            report: {}, 
            filterType: 'tahunan',
            filterYear: new Date().getFullYear(),
            filterMonth: String(new Date().getMonth() + 1).padStart(2, '0'),
            filterQuarter: 'Q1',
            filterHalf: 'H1',
            
            switchTab(tabId) {
                this.activeTab = tabId;
                this.$nextTick(() => {
                    if (typeof AOS !== 'undefined') AOS.refresh();
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                });
            },

            getDateRange() {
                const y = parseInt(this.filterYear) || new Date().getFullYear();
                let start = '', end = '';
                
                if (this.filterType === 'bulanan') {
                    const m = parseInt(this.filterMonth);
                    start = `${y}-${String(m).padStart(2, '0')}-01`;
                    const lastDay = new Date(y, m, 0).getDate(); // Get last day of month
                    end = `${y}-${String(m).padStart(2, '0')}-${String(lastDay).padStart(2, '0')}`;
                } 
                else if (this.filterType === 'triwulan') {
                    if (this.filterQuarter === 'Q1') { start = `${y}-01-01`; end = `${y}-03-31`; }
                    else if (this.filterQuarter === 'Q2') { start = `${y}-04-01`; end = `${y}-06-30`; }
                    else if (this.filterQuarter === 'Q3') { start = `${y}-07-01`; end = `${y}-09-30`; }
                    else if (this.filterQuarter === 'Q4') { start = `${y}-10-01`; end = `${y}-12-31`; }
                }
                else if (this.filterType === 'semester') {
                    if (this.filterHalf === 'H1') { start = `${y}-01-01`; end = `${y}-06-30`; }
                    else if (this.filterHalf === 'H2') { start = `${y}-07-01`; end = `${y}-12-31`; }
                }
                else { // tahunan
                    start = `${y}-01-01`; end = `${y}-12-31`;
                }
                
                return { start, end };
            },
            
            formatDateId(dateStr) {
                if (!dateStr) return '';
                const parts = dateStr.split('-');
                if (parts.length !== 3) return dateStr;
                const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                return `${parseInt(parts[2])} ${months[parseInt(parts[1])-1]} ${parts[0]}`;
            },

            getPeriodText() {
                const range = this.getDateRange();
                return `Untuk Periode: <b>${this.formatDateId(range.start)} s.d. ${this.formatDateId(range.end)}</b>`;
            },
            
            init() {
                this.loadSetupData();
                this.loadReport();
            },
            
            formatCurrency(num) {
                let val = Number(num);
                if (isNaN(val)) val = 0;
                return val.toLocaleString('id-ID');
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
            
            async loadReport() {
                try {
                    const range = this.getDateRange();
                    let res = await api.post('keuangan/get_report_data', {
                        filter_type: this.filterType,
                        filter_year: this.filterYear,
                        filter_month: this.filterMonth,
                        filter_quarter: this.filterQuarter,
                        filter_half: this.filterHalf,
                        start_date: range.start,
                        end_date: range.end
                    });
                    if (res && res.status === 'success') {
                        this.report = res.data;
                        this.$nextTick(() => {
                            if (typeof AOS !== 'undefined') AOS.refresh();
                            if (typeof lucide !== 'undefined') lucide.createIcons();
                        });
                    }
                } catch (e) {
                    console.error("Error loadReport:", e);
                }
            },
            
            async loadSetupData() {
                try {
                    let res = await api.post('keuangan/get_setup_data');
                    if (res.status === 'success') {
                        this.listSaldoAwal = res.data.saldo ? Object.values(res.data.saldo).map(i => ({...i})) : [];
                        this.listCalk = res.data.list_calk ? Object.values(res.data.list_calk).map(i => ({...i})) : [];
                        
                        let yearsFromDb = res.data.years ? Object.values(res.data.years) : [];
                        this.availableYears = yearsFromDb.map(Number);
                        if (!this.availableYears.includes(Number(this.formCalk.tahun))) {
                            this.availableYears.push(Number(this.formCalk.tahun));
                            this.availableYears.sort((a,b) => b - a);
                        }
                        this.$nextTick(() => {
                            if (typeof AOS !== 'undefined') AOS.refresh();
                            if (typeof lucide !== 'undefined') lucide.createIcons();
                        });
                    }
                } catch (err) {
                    console.error("loadSetupData error:", err);
                }
            },

            async loadCalk() {
                let res = await api.post('keuangan/get_calk', { tahun: this.formCalk.tahun });
                if (res.status === 'success') {
                    this.formCalk.calk = res.data.calk;
                }
            },

            openSaldoModal() {
                this.formSaldo = { tahun: new Date().getFullYear(), saldo: '' };
                this.showSaldoModal = true;
            },

            openCalkModal(tahun = null) {
                if (tahun) {
                    this.formCalk.tahun = tahun;
                    this.loadCalk();
                } else {
                    this.formCalk = { tahun: new Date().getFullYear(), calk: '' };
                }
                this.showCalkModal = true;
            },

            async saveSaldoAwal() {
                let res = await api.post('keuangan/save_saldo_awal', this.formSaldo);
                if (res.status === 'success') {
                    this.showSaldoModal = false;
                    Swal.fire({icon:'success', title:'Tersimpan', toast:true, position:'top-end', showConfirmButton:false, timer:1500});
                    this.loadSetupData();
                    this.formSaldo.saldo = '';
                }
            },

            async saveCalk() {
                let res = await api.post('keuangan/save_calk', this.formCalk);
                if (res.status === 'success') {
                    this.showCalkModal = false;
                    Swal.fire({icon:'success', title:'Tersimpan', toast:true, position:'top-end', showConfirmButton:false, timer:1500});
                    this.loadSetupData();
                }
            },

            async deleteSaldo(tahun) {
                if(confirm('Yakin hapus saldo awal tahun ' + tahun + '?')) {
                    let res = await api.post('keuangan/delete_saldo_awal', {tahun});
                    if(res.status === 'success') {
                        Swal.fire({icon:'success', title:'Terhapus', toast:true, position:'top-end', showConfirmButton:false, timer:1500});
                        this.loadSetupData();
                    }
                }
            },
            
            async deleteCalk(tahun) {
                if(confirm('Yakin hapus CaLK tahun ' + tahun + '?')) {
                    let res = await api.post('keuangan/delete_calk', {tahun});
                    if(res.status === 'success') {
                        Swal.fire({icon:'success', title:'Terhapus', toast:true, position:'top-end', showConfirmButton:false, timer:1500});
                        this.loadSetupData();
                    }
                }
            }
        }
    }
</script>
