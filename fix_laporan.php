<?php
$c = file_get_contents('views/pages/laporan.php');
$c = str_replace("report: {},", "report: {}, formPeriode: { calk: '' },", $c);
$c = str_replace("this.loadReport();", "this.loadReport(); this.loadPeriodeInfo();", $c);

$loadPeriodeCode = "
            async loadPeriodeInfo() {
                try {
                    let res = await api.post('keuangan/get_periode_info');
                    if (res && res.status === 'success') {
                        this.formPeriode.calk = res.data.calk;
                    }
                } catch (e) {
                    console.error(e);
                }
            },
";
$c = str_replace("async loadReport() {", $loadPeriodeCode . "\n            async loadReport() {", $c);

file_put_contents('views/pages/laporan.php', $c);
echo 'OK';
