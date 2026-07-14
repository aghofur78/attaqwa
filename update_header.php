<?php
$c = file_get_contents('views/layout/header.php');

$laporanMenu = '<a href="?url=laporan" class="flex items-center px-4 py-2 mt-2 text-gray-700 hover:bg-gray-100 rounded-md <?= (isset($activeOrgan) && $activeOrgan == \'laporan\') ? \'bg-gray-100 font-bold\' : \'\' ?>"><i data-lucide="file-text" class="w-5 h-5 mr-3"></i>Laporan ISAK 35</a>';

$c = str_replace('<!-- More modules can be added here -->', $laporanMenu . "\n                <!-- More modules can be added here -->", $c);

file_put_contents('views/layout/header.php', $c);
echo 'OK';
