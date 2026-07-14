<?php
$c = file_get_contents('views/pages/keuangan.php');

// Extract the printArea (Laporan ISAK 35) block
$startMarker = '<div id="printArea" class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">';
$endMarker = '<!-- Editor CaLK (Hanya Tampil di Screen) -->';
$startPos = strpos($c, $startMarker);
$endPos = strpos($c, $endMarker);

if ($startPos !== false && $endPos !== false) {
    $laporanHTML = substr($c, $startPos, $endPos - $startPos);
    
    // Create views/pages/laporan.php
    $newPage = '<?php
// Laporan Keuangan (ISAK 35) - Halaman Terpisah
require_once \'api/keuangan.php\'; // We still use the same API for data fetching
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

<div x-data="laporanApp()" class="space-y-6">
    <!-- Konten Laporan -->
    ' . $laporanHTML . '
</div>

<script>
    function laporanApp() {
        return {
            report: {},
            
            init() {
                this.loadReport();
            },
            
            formatCurrency(num) {
                // Ensure num is processed safely to avoid NaN or undefined rendering errors
                let val = Number(num);
                if (isNaN(val)) val = 0;
                return val.toLocaleString(\'id-ID\');
            },
            
            async loadReport() {
                try {
                    let res = await api.post(\'keuangan/get_report_data\');
                    if (res && res.status === \'success\') {
                        this.report = res.data;
                    } else {
                        console.error("Gagal mengambil data laporan", res);
                        // Optional fallback or retry logic
                    }
                } catch (e) {
                    console.error("Error loadReport:", e);
                }
            }
        }
    }
</script>
';
    file_put_contents('views/pages/laporan.php', $newPage);
    echo "laporan.php CREATED\n";
    
    // Now remove the laporan tab from keuangan.php
    // Find the button and remove it
    $c = preg_replace('/<button[^>]+@click="activeTab = \'laporan\'"[^>]*>.*?<\/button>/s', '', $c);
    
    // Find the tab content block and remove it
    $tabStart = '<div x-show="activeTab === \'laporan\'" style="display: none;" class="space-y-6">';
    $tabEnd = '<!-- END TABS -->'; // No, that removes too much. We can just use $startPos to $endPos + CaLK Editor.
    
    $calkEditorEnd = '</form>
        </div>
    </div>';
    $calkEndPos = strpos($c, $calkEditorEnd, $endPos);
    if ($calkEndPos !== false) {
        $fullTabStart = strpos($c, $tabStart);
        if ($fullTabStart !== false) {
            $c = substr($c, 0, $fullTabStart) . substr($c, $calkEndPos + strlen($calkEditorEnd));
            file_put_contents('views/pages/keuangan.php', $c);
            echo "keuangan.php UPDATED\n";
        }
    }

} else {
    echo "Markers not found\n";
}
