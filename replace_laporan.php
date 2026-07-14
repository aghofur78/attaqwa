<?php
$file = 'views/pages/keuangan.php';
$content = file_get_contents($file);

$startMarker = '<div id="printArea" class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">';
$endMarker = '<!-- Editor CaLK (Hanya Tampil di Screen) -->';

$startPos = strpos($content, $startMarker);
$endPos = strpos($content, $endMarker);

if ($startPos !== false && $endPos !== false) {
    $headerTpl = '
            <div class="text-center mb-8 border-b-2 border-gray-800 pb-4">
                <h1 class="text-2xl font-bold uppercase"><?= Security::escape($GLOBALS[\'app_settings\'][\'nama_yayasan\'] ?? \'YAYASAN\') ?></h1>
                <h2 class="text-xl font-bold">LAPORAN KEUANGAN</h2>
                <p class="text-sm">Untuk Periode Berakhir: <span class="reportDate">31 Desember</span></p>
            </div>';

    $newBlock = '
        <div id="printArea" class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">
            
            <!-- HALAMAN 1: NERACA -->
            <div class="mb-10">
                ' . $headerTpl . '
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

            <!-- HALAMAN 2: AKTIVITAS -->
            <div style="page-break-before: always;" class="mt-16 pt-8 print:mt-0 print:pt-0">
                ' . $headerTpl . '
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
                                    <td class="border border-gray-300 px-4 py-2 text-right" x-text="p.jenis == \'tanpa_pembatasan\' ? formatCurrency(p.total) : \'-\'"></td>
                                    <td class="border border-gray-300 px-4 py-2 text-right" x-text="p.jenis == \'dengan_pembatasan\' ? formatCurrency(p.total) : \'-\'"></td>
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
            </div>

            <!-- HALAMAN 3: PERUBAHAN ASET NETO -->
            <div style="page-break-before: always;" class="mt-16 pt-8 print:mt-0 print:pt-0">
                ' . $headerTpl . '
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
            </div>

            <!-- HALAMAN 4: ARUS KAS -->
            <div style="page-break-before: always;" class="mt-16 pt-8 print:mt-0 print:pt-0">
                ' . $headerTpl . '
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
                                <td class="border border-gray-300 px-4 py-2 text-right text-red-600" x-text="\'(\' + formatCurrency(report.khas?.pengeluaran) + \')\'"></td>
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
            </div>

            <!-- HALAMAN 5: CaLK -->
            <div style="page-break-before: always;" class="mt-16 pt-8 print:mt-0 print:pt-0">
                ' . $headerTpl . '
                <h3 class="font-bold text-lg mb-6 bg-gray-100 px-3 py-1 uppercase text-center">5. Catatan Atas Laporan Keuangan</h3>
                <div class="prose max-w-none text-sm text-justify leading-relaxed" x-html="formPeriode.calk || \'<i>Belum ada catatan tambahan untuk periode ini.</i>\'"></div>
                
                <!-- Signature -->
                <div class="mt-24 flex justify-end">
                    <div class="text-center w-64">
                        <p class="mb-24">Pengurus Yayasan / Masjid,</p>
                        <p class="font-bold border-b border-gray-800 mb-1">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</p>
                        <p class="text-sm">Bendahara / Ketua</p>
                    </div>
                </div>
            </div>

        </div>
        
        ';

    $newContent = substr($content, 0, $startPos) . $newBlock . substr($content, $endPos);
    file_put_contents($file, $newContent);
    echo "SUCCESS";
} else {
    echo "ERROR: Markers not found!";
}
