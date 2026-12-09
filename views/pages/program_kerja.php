<?php
$db = Database::getInstance();

// Fetch public program data directly from DB
$publicPrograms = [];
try {
    $pStmt = $db->query("SELECT p.*, kp.nama_kategori as nama_kategori_program 
                         FROM program__master p 
                         LEFT JOIN program__kategori kp ON p.kategori_id = kp.id 
                         ORDER BY p.id DESC");
    $publicPrograms = $pStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {}
?>

<!-- ========================================================================= -->
<!-- TAMPILAN PUBLIK PROGRAM KERJA YAYASAN AT-TAQWA                           -->
<!-- ========================================================================= -->
<div class="py-12 bg-gray-50 flex-1">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <!-- Hero Header & Banner Narasi Program -->
        <div class="bg-gradient-to-r from-brand-900 via-brand-800 to-brand-700 text-white rounded-3xl p-8 md:p-12 shadow-lg relative overflow-hidden" data-aos="fade-down">
            <div class="absolute right-0 top-0 bottom-0 opacity-10 pointer-events-none flex items-center justify-end pr-8">
                <i data-lucide="calendar-range" class="w-80 h-80"></i>
            </div>
            <div class="relative z-10 max-w-4xl space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-xs text-brand-100 text-xs font-semibold border border-white/20">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-brand-300"></i>
                    <span>Program & Kegiatan Yayasan</span>
                </div>

                <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight leading-tight">
                    Program Kerja & Kegiatan Yayasan At-Taqwa
                </h1>
                
                <!-- NARASI DI AWAL -->
                <div class="text-brand-100 text-sm md:text-base leading-relaxed space-y-3 pt-2 border-t border-white/10">
                    <p>
                        Selaras dengan visi keummatan dan nilai-nilai keislaman, <strong>Yayasan At-Taqwa Palem Pertiwi</strong> secara konsisten merencanakan dan mengelola serangkaian program kerja strategis yang berpusat pada pengembangan sarana ibadah, pendidikan moral generasi penerus, santunan sosial kemasyarakatan, serta akuntabilitas tata kelola keorganisasian.
                    </p>
                    <p>
                        Setiap program disusun secara partisipatif dan transparan guna memastikan dana infak, sedekah, serta amanah jamaah terdistribusikan secara optimal dan berdaya guna tinggi bagi kesejahteraan ummat.
                    </p>
                </div>
            </div>
        </div>

        <!-- Cards Ringkasan Statistik Program -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-aos="fade-up">
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center font-bold shrink-0">
                    <i data-lucide="layers" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900"><?= count($publicPrograms) ?></div>
                    <div class="text-xs text-gray-500 font-medium">Total Program Kerja</div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold shrink-0">
                    <i data-lucide="play-circle" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">
                        <?= count(array_filter($publicPrograms, fn($p) => $p['status'] === 'berjalan')) ?>
                    </div>
                    <div class="text-xs text-gray-500 font-medium">Sedang Berjalan</div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold shrink-0">
                    <i data-lucide="clock" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">
                        <?= count(array_filter($publicPrograms, fn($p) => $p['status'] === 'rencana')) ?>
                    </div>
                    <div class="text-xs text-gray-500 font-medium">Rencana Program</div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold shrink-0">
                    <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">
                        <?= count(array_filter($publicPrograms, fn($p) => $p['status'] === 'selesai')) ?>
                    </div>
                    <div class="text-xs text-gray-500 font-medium">Telah Selesai</div>
                </div>
            </div>
        </div>

        <!-- Daftar Program Cards Grid -->
        <div class="space-y-6" data-aos="fade-up" data-aos-delay="100">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                    <i data-lucide="list-checks" class="w-5 h-5 text-brand-600"></i>
                    <span>Daftar Kegiatan & Program Kerja Official</span>
                </h2>
            </div>

            <?php if (!empty($publicPrograms)): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($publicPrograms as $prog): 
                        $status = $prog['status'] ?? 'rencana';
                        if ($status === 'berjalan') {
                            $cardBgClass = 'bg-blue-50/50 hover:bg-blue-50/80 border-blue-200/80';
                            $footerBgClass = 'bg-blue-100/50 border-blue-200/60';
                        } elseif ($status === 'selesai') {
                            $cardBgClass = 'bg-emerald-50/50 hover:bg-emerald-50/80 border-emerald-200/80';
                            $footerBgClass = 'bg-emerald-100/50 border-emerald-200/60';
                        } else {
                            $cardBgClass = 'bg-amber-50/50 hover:bg-amber-50/80 border-amber-200/80';
                            $footerBgClass = 'bg-amber-100/50 border-amber-200/60';
                        }
                    ?>
                        <div class="rounded-2xl border shadow-xs hover:shadow-md transition-all flex flex-col justify-between overflow-hidden group <?= $cardBgClass ?>">
                            <div class="p-6 space-y-4">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/80 text-gray-800 border border-gray-200 shadow-xs">
                                        <?= Security::escape($prog['nama_kategori_program'] ?? 'Umum') ?>
                                    </span>
                                    <?php if ($status === 'berjalan'): ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-600 text-white shadow-xs flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                            Berjalan
                                        </span>
                                    <?php elseif ($status === 'selesai'): ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-600 text-white shadow-xs">
                                            ✓ Selesai
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-600 text-white shadow-xs">
                                            Rencana
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <h3 class="text-lg font-bold text-gray-900 group-hover:text-brand-700 transition-colors leading-snug">
                                    <?= Security::escape($prog['nama_program']) ?>
                                </h3>

                                <p class="text-xs text-gray-700 line-clamp-3 leading-relaxed">
                                    <?= !empty($prog['keterangan']) ? Security::escape($prog['keterangan']) : '<span class="italic text-gray-400">Tanpa deskripsi tambahan</span>' ?>
                                </p>
                            </div>

                            <div class="px-6 py-4 border-t flex items-center justify-between text-xs text-gray-700 font-medium <?= $footerBgClass ?>">
                                <div class="flex items-center gap-1.5">
                                    <i data-lucide="user" class="w-3.5 h-3.5 text-gray-500"></i>
                                    <span>PIC: <?= Security::escape(!empty($prog['pic']) ? $prog['pic'] : 'Pengurus') ?></span>
                                </div>
                                <?php if (!empty($prog['anggaran']) && $prog['anggaran'] > 0): ?>
                                    <div class="font-bold text-gray-900 font-mono">
                                        Rp <?= number_format($prog['anggaran'], 0, ',', '.') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-16 bg-white rounded-2xl border border-gray-100 shadow-xs">
                    <i data-lucide="calendar-x" class="w-12 h-12 mx-auto text-gray-300 mb-3"></i>
                    <h3 class="text-base font-bold text-gray-800">Belum Ada Program Kerja Terdaftar</h3>
                    <p class="text-xs text-gray-500 mt-1">Program kerja yayasan akan diperbarui secara berkala oleh pengurus.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>
