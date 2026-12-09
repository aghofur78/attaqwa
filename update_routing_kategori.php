<?php
// 1. Update Router.php
$c = file_get_contents('core/Router.php');

// Add kategori_dana to validPages
if (strpos($c, "'kategori_dana'") === false) {
    $c = str_replace("'laporan']", "'laporan', 'kategori_dana']", $c);
}

// Add kategori_dana permission alias (same as keuangan)
if (strpos($c, "'kategori_dana' => 'keuangan'") === false) {
    $c = str_replace("'laporan' => 'keuangan',", "'laporan' => 'keuangan',\n            'kategori_dana' => 'keuangan',", $c);
}

file_put_contents('core/Router.php', $c);

// 2. Update header.php
$h = file_get_contents('views/layout/header.php');

$kategoriLink = '<a href="<?= BASE_URL ?>/kategori_dana" class="flex items-center gap-3 px-4 py-2 rounded-lg text-gray-300 hover:bg-brand-600 hover:text-white transition-colors <?= strpos($currentPath, \'/kategori_dana\') !== false ? \'bg-brand-700/50 text-white\' : \'\' ?>">
                            <i data-lucide="tags" class="w-4 h-4"></i>
                            <span class="text-sm">Kategori Dana (ISAK 35)</span>
                        </a>';

// Insert it BEFORE the Kas & Utang Piutang link inside Keuangan
$search = '<a href="<?= BASE_URL ?>/keuangan" class="flex items-center gap-3 px-4 py-2 rounded-lg text-gray-300 hover:bg-brand-600 hover:text-white transition-colors <?= strpos($currentPath, \'/keuangan\') !== false ? \'bg-brand-700/50 text-white\' : \'\' ?>">';

if (strpos($h, $kategoriLink) === false && strpos($h, $search) !== false) {
    $h = str_replace($search, $kategoriLink . "\n                        " . $search, $h);
    file_put_contents('views/layout/header.php', $h);
    echo "Header UPDATED\n";
} else {
    echo "Header SKIP\n";
}

echo "Router UPDATED\n";
