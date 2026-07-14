<?php
require 'core/Database.php';
$db = Database::getInstance();
$periode_id = 1;

// 1. Saldo Awal
$stmt = $db->prepare("SELECT saldo_awal_kas FROM keuangan_periode WHERE periode_id = ?");
$stmt->execute([$periode_id]);
$saldo_awal = $stmt->fetchColumn() ?: 0;

// 2. Pemasukan (Total & Per Kategori)
$stmtIn = $db->prepare("SELECT kd.jenis, SUM(k.nominal) as total FROM kas k LEFT JOIN kategori_dana kd ON k.kategori_dana_id = kd.id WHERE k.periode_id = ? AND k.jenis = 'pemasukan' GROUP BY kd.jenis");
$stmtIn->execute([$periode_id]);
$in_data = $stmtIn->fetchAll(PDO::FETCH_ASSOC);
$pemasukan_tanpa = 0;
$pemasukan_dengan = 0;
foreach($in_data as $row) {
    if ($row['jenis'] == 'dengan_pembatasan') $pemasukan_dengan += $row['total'];
    else $pemasukan_tanpa += $row['total'];
}
$pemasukan_total = $pemasukan_tanpa + $pemasukan_dengan;

echo "Saldo Awal: $saldo_awal\n";
echo "Pemasukan Total: $pemasukan_total\n";
