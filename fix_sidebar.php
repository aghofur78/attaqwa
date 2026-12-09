<?php
$c = file_get_contents('views/layout/header.php');

$keuanganLink = '<a href="<?= BASE_URL ?>/keuangan" class="flex items-center gap-3 px-4 py-2 rounded-lg text-gray-300 hover:bg-brand-600 hover:text-white transition-colors <?= strpos($currentPath, \'/keuangan\') !== false ? \'bg-brand-700/50 text-white\' : \'\' ?>">
                            <i data-lucide="wallet" class="w-4 h-4"></i>
                            <span class="text-sm">Kas & Utang Piutang</span>
                        </a>';

$laporanLink = '<a href="<?= BASE_URL ?>/laporan" class="flex items-center gap-3 px-4 py-2 rounded-lg text-gray-300 hover:bg-brand-600 hover:text-white transition-colors <?= strpos($currentPath, \'/laporan\') !== false ? \'bg-brand-700/50 text-white\' : \'\' ?>">
                            <i data-lucide="pie-chart" class="w-4 h-4"></i>
                            <span class="text-sm">Laporan ISAK 35</span>
                        </a>';

// Replace the old link with the two new links
$search = '<a href="<?= BASE_URL ?>/keuangan" class="flex items-center gap-3 px-4 py-2 rounded-lg text-gray-300 hover:bg-brand-600 hover:text-white transition-colors <?= strpos($currentPath, \'/keuangan\') !== false ? \'bg-brand-700/50 text-white\' : \'\' ?>">
                            <i data-lucide="wallet" class="w-4 h-4"></i>
                            <span class="text-sm">Laporan Keuangan</span>
                        </a>';

if (strpos($c, '<span class="text-sm">Laporan Keuangan</span>') !== false) {
    $c = str_replace($search, $keuanganLink . "\n                        " . $laporanLink, $c);
    file_put_contents('views/layout/header.php', $c);
    echo "SUCCESS";
} else {
    echo "NOT FOUND";
}
