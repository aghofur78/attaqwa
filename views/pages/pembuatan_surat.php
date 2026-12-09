<div x-data="pembuatanSuratData()" x-init="initData()" class="max-w-7xl mx-auto mb-10">
    <!-- Header (Hidden on print) -->
    <div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 print:hidden" data-aos="fade-down">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Pembuatan Surat Terotomasi</h2>
            <p class="text-gray-500 text-sm mt-1">Buat draf surat resmi dengan kop surat yayasan secara instan.</p>
        </div>
        <div class="flex gap-2">
            <button @click="printSurat()" class="bg-brand-600 hover:bg-brand-500 text-white px-5 py-2.5 rounded-lg flex items-center gap-2 text-sm font-medium transition-colors shadow-sm" :disabled="!form.jenis_surat">
                <i data-lucide="printer" class="w-4 h-4"></i> Cetak Dokumen
            </button>
            <button @click="saveKeArsip()" class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-2.5 rounded-lg flex items-center gap-2 text-sm font-medium transition-colors shadow-sm" :disabled="!form.jenis_surat || saving">
                <i data-lucide="save" class="w-4 h-4"></i> <span x-text="saving ? 'Menyimpan...' : 'Simpan ke Arsip Keluar'"></span>
            </button>
        </div>
    </div>

    <!-- Form Area (Hidden on print) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 print:hidden">
        <!-- Sidebar Controls -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Pilihan Surat -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5" data-aos="fade-up">
                <h3 class="font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Pengaturan Dasar</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Surat</label>
                        <select x-model="form.jenis_surat" @change="generateNomor()" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm py-2 px-3 border bg-white">
                            <option value="">-- Pilih Jenis Surat --</option>
                            <option value="Surat Keputusan">Surat Keputusan (SK)</option>
                            <option value="Surat Pengangkatan">Surat Pengangkatan</option>
                            <option value="Surat Pemberhentian">Surat Pemberhentian</option>
                            <option value="Surat Undangan">Surat Undangan</option>
                            <option value="Surat Kesepakatan">Surat Kesepakatan</option>
                            <option value="Surat Perjanjian">Surat Perjanjian</option>
                            <option value="Berita Acara">Berita Acara Kegiatan</option>
                            <option value="Umum">Surat Umum</option>
                        </select>
                    </div>

                    <div x-show="form.jenis_surat">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Surat (Auto/Manual)</label>
                        <input type="text" x-model="form.nomor_surat" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm py-2 px-3 border bg-gray-50 font-mono text-sm">
                    </div>

                    <div x-show="form.jenis_surat">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Surat</label>
                        <input type="date" x-model="form.tanggal_surat" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm py-2 px-3 border">
                    </div>
                </div>
            </div>

            <!-- Formulir Spesifik Berdasarkan Jenis Surat -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5" data-aos="fade-up" data-aos-delay="100" x-show="form.jenis_surat">
                <h3 class="font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Konten Spesifik</h3>
                
                <div class="space-y-4 max-h-[60vh] overflow-y-auto pr-2 custom-scrollbar">
                    
                    <!-- Umum / Semua -->
                    <div x-show="!['Surat Keputusan', 'Berita Acara'].includes(form.jenis_surat)">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tujuan / Kepada Yth.</label>
                        <input type="text" x-model="form.tujuan" placeholder="Misal: Bapak/Ibu Donatur" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border">
                    </div>
                    
                    <div x-show="!['Surat Keputusan', 'Berita Acara'].includes(form.jenis_surat)">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Perihal</label>
                        <input type="text" x-model="form.perihal" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border">
                    </div>

                    <!-- SK / Pengangkatan / Pemberhentian -->
                    <div x-show="['Surat Keputusan', 'Surat Pengangkatan', 'Surat Pemberhentian'].includes(form.jenis_surat)" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Judul Keputusan</label>
                            <textarea x-model="form.judul_sk" rows="2" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Menimbang (Pisahkan dengan Enter)</label>
                            <textarea x-model="form.menimbang" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mengingat (Pisahkan dengan Enter)</label>
                            <textarea x-model="form.mengingat" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border"></textarea>
                        </div>
                        <div x-show="['Surat Pengangkatan', 'Surat Pemberhentian'].includes(form.jenis_surat)">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pegawai/Pengurus</label>
                            <input type="text" x-model="form.nama_pegawai" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Memutuskan / Menetapkan</label>
                            <textarea x-model="form.memutuskan" rows="4" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border"></textarea>
                        </div>
                    </div>

                    <!-- Undangan -->
                    <div x-show="form.jenis_surat === 'Surat Undangan'" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Hari/Tanggal Acara</label>
                            <input type="text" x-model="form.waktu_acara" placeholder="Senin, 10 Agustus 2026" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Waktu (Jam)</label>
                            <input type="text" x-model="form.jam_acara" placeholder="09:00 WIB - Selesai" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tempat</label>
                            <textarea x-model="form.tempat_acara" rows="2" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Acara / Agenda</label>
                            <textarea x-model="form.agenda_acara" rows="2" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border"></textarea>
                        </div>
                    </div>

                    <!-- Kesepakatan / Perjanjian -->
                    <div x-show="['Surat Kesepakatan', 'Surat Perjanjian'].includes(form.jenis_surat)" class="space-y-4">
                        <div class="p-3 bg-gray-50 rounded-lg border border-gray-200 space-y-2">
                            <span class="text-xs font-bold text-gray-500 uppercase tracking-wide">Pihak Pertama (I)</span>
                            <input type="text" x-model="form.pihak1_nama" placeholder="Nama Lengkap" class="w-full border-gray-300 rounded-lg shadow-sm py-1.5 px-3 border text-sm">
                            <input type="text" x-model="form.pihak1_jabatan" placeholder="Jabatan" class="w-full border-gray-300 rounded-lg shadow-sm py-1.5 px-3 border text-sm">
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg border border-gray-200 space-y-2">
                            <span class="text-xs font-bold text-gray-500 uppercase tracking-wide">Pihak Kedua (II)</span>
                            <input type="text" x-model="form.pihak2_nama" placeholder="Nama Lengkap" class="w-full border-gray-300 rounded-lg shadow-sm py-1.5 px-3 border text-sm">
                            <input type="text" x-model="form.pihak2_jabatan" placeholder="Jabatan" class="w-full border-gray-300 rounded-lg shadow-sm py-1.5 px-3 border text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Isi Perjanjian (Bisa HTML/Teks Biasa)</label>
                            <textarea x-model="form.isi_surat" rows="6" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border"></textarea>
                        </div>
                    </div>

                    <!-- Berita Acara -->
                    <div x-show="form.jenis_surat === 'Berita Acara'" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Judul Berita Acara</label>
                            <input type="text" x-model="form.perihal" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mukadimah / Pembuka</label>
                            <textarea x-model="form.pembuka" rows="3" placeholder="Pada hari ini..." class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Hasil Keputusan / Isi</label>
                            <textarea x-model="form.isi_surat" rows="5" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border"></textarea>
                        </div>
                    </div>

                    <!-- Surat Umum -->
                    <div x-show="form.jenis_surat === 'Umum'" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Isi Surat Bebas</label>
                            <textarea x-model="form.isi_surat" rows="8" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border"></textarea>
                        </div>
                    </div>
                    
                    <!-- Penandatangan -->
                    <div class="pt-4 border-t border-gray-200 space-y-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Penandatangan 1 (Kanan)</label>
                        <input type="text" x-model="form.ttd1_jabatan" placeholder="Jabatan, ex: Ketua Yayasan" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border mb-2 text-sm">
                        <input type="text" x-model="form.ttd1_nama" placeholder="Nama Penandatangan" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border text-sm font-bold">
                        
                        <div x-show="['Surat Kesepakatan', 'Surat Perjanjian', 'Berita Acara'].includes(form.jenis_surat)">
                            <label class="block text-sm font-bold text-gray-700 mb-1 mt-4">Penandatangan 2 (Kiri)</label>
                            <input type="text" x-model="form.ttd2_jabatan" placeholder="Jabatan, ex: Sekretaris" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border mb-2 text-sm">
                            <input type="text" x-model="form.ttd2_nama" placeholder="Nama Penandatangan" class="w-full border-gray-300 rounded-lg shadow-sm py-2 px-3 border text-sm font-bold">
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Live Preview Area -->
        <div class="lg:col-span-8 bg-gray-300 p-4 md:p-8 rounded-xl flex justify-center items-start overflow-x-auto">
            
            <div x-show="!form.jenis_surat" class="bg-white/50 w-full h-[50vh] rounded-lg border-2 border-dashed border-gray-400 flex items-center justify-center">
                <div class="text-center text-gray-500">
                    <i data-lucide="file-signature" class="w-12 h-12 mx-auto mb-2 opacity-50"></i>
                    <p>Pilih Jenis Surat untuk melihat Pratinjau Kertas A4</p>
                </div>
            </div>

            <!-- Kertas A4 Preview (Also used for actual printing) -->
            <div id="printArea" x-show="form.jenis_surat" class="bg-white shadow-xl" style="width: 210mm; min-height: 297mm; padding: 20mm; font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.5; color: black; display: none;">
                
                <!-- Kop Surat -->
                <div class="text-center border-b-4 border-black pb-4 mb-6 relative">
                    <!-- Placeholder logo -->
                    <?php if(!empty($GLOBALS['app_settings']['logo_url'])): ?>
                    <img src="<?= htmlspecialchars($GLOBALS['app_settings']['logo_url']) ?>" class="absolute left-0 top-0 w-24 h-24 object-contain">
                    <?php endif; ?>
                    
                    <h1 class="text-2xl font-bold uppercase tracking-wide leading-tight" style="font-family: Arial, Helvetica, sans-serif;"><?= htmlspecialchars($GLOBALS['app_settings']['kop_yayasan'] ?? 'YAYASAN AT-TAQWA') ?></h1>
                    <p class="text-sm mt-1" style="font-family: Arial, Helvetica, sans-serif;"><?= htmlspecialchars($GLOBALS['app_settings']['kop_alamat'] ?? 'Jl. Alamat Yayasan') ?></p>
                    <p class="text-sm" style="font-family: Arial, Helvetica, sans-serif;"><?= htmlspecialchars($GLOBALS['app_settings']['kop_kontak'] ?? 'Telp / Email') ?></p>
                </div>

                <!-- Konten: Umum / Undangan / dll -->
                <div x-show="!['Surat Keputusan', 'Berita Acara'].includes(form.jenis_surat)">
                    <div class="flex justify-between mb-6">
                        <div>
                            <table class="text-[12pt]">
                                <tr><td class="pr-4 align-top">Nomor</td><td class="pr-2 align-top">:</td><td class="align-top" x-text="form.nomor_surat"></td></tr>
                                <tr><td class="pr-4 align-top">Lampiran</td><td class="pr-2 align-top">:</td><td class="align-top">-</td></tr>
                                <tr><td class="pr-4 align-top">Perihal</td><td class="pr-2 align-top">:</td><td class="align-top font-bold" x-text="form.perihal"></td></tr>
                            </table>
                        </div>
                        <div class="text-right" x-text="formatDateId(form.tanggal_surat)"></div>
                    </div>

                    <div class="mb-6">
                        <p>Kepada Yth.<br>
                        <strong x-text="form.tujuan"></strong><br>
                        di Tempat</p>
                    </div>
                </div>
                
                <!-- Konten: SK -->
                <div x-show="form.jenis_surat === 'Surat Keputusan'" class="text-center mb-8">
                    <h2 class="text-lg font-bold uppercase underline" x-text="'KEPUTUSAN KETUA ' + '<?= htmlspecialchars($GLOBALS['app_settings']['kop_yayasan'] ?? 'YAYASAN') ?>'"></h2>
                    <p class="mt-1">Nomor: <span x-text="form.nomor_surat"></span></p>
                    <p class="mt-4 font-bold uppercase">TENTANG</p>
                    <p class="font-bold uppercase" x-text="form.judul_sk"></p>
                </div>

                <!-- Konten: Berita Acara -->
                <div x-show="form.jenis_surat === 'Berita Acara'" class="text-center mb-8">
                    <h2 class="text-lg font-bold uppercase underline">BERITA ACARA Kegiatan</h2>
                    <p class="mt-1">Nomor: <span x-text="form.nomor_surat"></span></p>
                    <p class="mt-4 font-bold uppercase" x-text="form.perihal"></p>
                </div>

                <!-- Isi Dinamis -->
                <div class="text-justify whitespace-pre-wrap">
                    
                    <!-- SK Body -->
                    <div x-show="['Surat Keputusan', 'Surat Pengangkatan', 'Surat Pemberhentian'].includes(form.jenis_surat)">
                        <table class="w-full text-[12pt] mb-4">
                            <tr>
                                <td class="align-top w-24">Menimbang</td>
                                <td class="align-top w-4">:</td>
                                <td class="align-top">
                                    <ul class="list-decimal pl-4 mb-0">
                                        <template x-for="item in form.menimbang.split('\n')" :key="item">
                                            <li x-text="item" x-show="item.trim() !== ''"></li>
                                        </template>
                                    </ul>
                                </td>
                            </tr>
                        </table>
                        <table class="w-full text-[12pt] mb-6">
                            <tr>
                                <td class="align-top w-24">Mengingat</td>
                                <td class="align-top w-4">:</td>
                                <td class="align-top">
                                    <ul class="list-decimal pl-4 mb-0">
                                        <template x-for="item in form.mengingat.split('\n')" :key="item">
                                            <li x-text="item" x-show="item.trim() !== ''"></li>
                                        </template>
                                    </ul>
                                </td>
                            </tr>
                        </table>
                        <div class="text-center font-bold mb-4 uppercase">MEMUTUSKAN:</div>
                        <table class="w-full text-[12pt] mb-6">
                            <tr>
                                <td class="align-top w-24">Menetapkan</td>
                                <td class="align-top w-4">:</td>
                                <td class="align-top whitespace-pre-wrap" x-text="form.memutuskan"></td>
                            </tr>
                        </table>
                        
                        <template x-if="['Surat Pengangkatan', 'Surat Pemberhentian'].includes(form.jenis_surat)">
                            <div class="mt-4">
                                Nama: <strong x-text="form.nama_pegawai"></strong>
                            </div>
                        </template>
                    </div>

                    <!-- Undangan Body -->
                    <div x-show="form.jenis_surat === 'Surat Undangan'">
                        <p class="mb-4"><i>Assalamu'alaikum Warahmatullahi Wabarakatuh,</i></p>
                        <p class="mb-4">Dengan hormat, bersama surat ini kami mengundang Bapak/Ibu untuk hadir pada acara yang akan diselenggarakan pada:</p>
                        <table class="mb-4 ml-8">
                            <tr><td class="w-32 py-1">Hari/Tanggal</td><td>:</td><td x-text="form.waktu_acara"></td></tr>
                            <tr><td class="w-32 py-1">Waktu</td><td>:</td><td x-text="form.jam_acara"></td></tr>
                            <tr><td class="w-32 py-1 align-top">Tempat</td><td class="align-top">:</td><td class="align-top whitespace-pre-wrap" x-text="form.tempat_acara"></td></tr>
                            <tr><td class="w-32 py-1 align-top">Agenda</td><td class="align-top">:</td><td class="align-top whitespace-pre-wrap" x-text="form.agenda_acara"></td></tr>
                        </table>
                        <p class="mb-4">Demikian undangan ini kami sampaikan. Atas perhatian dan kehadirannya, kami ucapkan terima kasih.</p>
                        <p class="mb-8"><i>Wassalamu'alaikum Warahmatullahi Wabarakatuh.</i></p>
                    </div>

                    <!-- Kesepakatan / Perjanjian Body -->
                    <div x-show="['Surat Kesepakatan', 'Surat Perjanjian'].includes(form.jenis_surat)">
                        <p class="mb-4">Pada hari ini, bertempat di <?= htmlspecialchars($GLOBALS['app_settings']['nama_yayasan'] ?? '') ?>, kami yang bertanda tangan di bawah ini:</p>
                        <table class="mb-4 ml-4">
                            <tr><td class="w-6 align-top">I.</td><td class="w-24">Nama</td><td>: <strong x-text="form.pihak1_nama"></strong></td></tr>
                            <tr><td></td><td>Jabatan</td><td>: <span x-text="form.pihak1_jabatan"></span></td></tr>
                            <tr><td></td><td colspan="2" class="pt-2 text-sm text-gray-600">Selanjutnya disebut sebagai <strong>PIHAK PERTAMA</strong>.</td></tr>
                        </table>
                        <table class="mb-4 ml-4">
                            <tr><td class="w-6 align-top">II.</td><td class="w-24">Nama</td><td>: <strong x-text="form.pihak2_nama"></strong></td></tr>
                            <tr><td></td><td>Jabatan</td><td>: <span x-text="form.pihak2_jabatan"></span></td></tr>
                            <tr><td></td><td colspan="2" class="pt-2 text-sm text-gray-600">Selanjutnya disebut sebagai <strong>PIHAK KEDUA</strong>.</td></tr>
                        </table>
                        <p class="mb-4">Kedua belah pihak telah sepakat untuk mengikatkan diri dalam sebuah perjanjian dengan ketentuan sebagai berikut:</p>
                        <div class="pl-4 whitespace-pre-wrap" x-text="form.isi_surat"></div>
                    </div>

                    <!-- Berita Acara Body -->
                    <div x-show="form.jenis_surat === 'Berita Acara'">
                        <div class="mb-4 whitespace-pre-wrap" x-text="form.pembuka"></div>
                        <div class="mb-4 whitespace-pre-wrap" x-text="form.isi_surat"></div>
                        <p class="mb-8">Demikian Berita Acara ini dibuat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.</p>
                    </div>

                    <!-- Umum Body -->
                    <div x-show="form.jenis_surat === 'Umum'">
                        <div class="whitespace-pre-wrap" x-text="form.isi_surat"></div>
                    </div>

                </div>

                <!-- Tanda Tangan Area -->
                <div class="mt-16 flex justify-between">
                    <div class="w-1/2 text-center">
                        <!-- Pihak 2 (Kiri) -->
                        <div x-show="['Surat Kesepakatan', 'Surat Perjanjian', 'Berita Acara'].includes(form.jenis_surat)">
                            <p x-text="form.ttd2_jabatan"></p>
                            <br><br><br><br>
                            <p class="font-bold underline" x-text="form.ttd2_nama"></p>
                        </div>
                    </div>
                    <div class="w-1/2 text-center">
                        <div x-show="['Surat Keputusan'].includes(form.jenis_surat)">
                            <p>Ditetapkan di: Pusat</p>
                            <p>Pada Tanggal: <span x-text="formatDateId(form.tanggal_surat)"></span></p>
                        </div>
                        <p x-text="form.ttd1_jabatan" class="mt-2"></p>
                        <br><br><br><br>
                        <p class="font-bold underline" x-text="form.ttd1_nama"></p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Print Specific Styles -->
<style>
    @media print {
        body { background: white; }
        aside, header, .print\:hidden { display: none !important; }
        main { padding: 0 !important; overflow: visible !important; background: white !important; }
        .flex-1 { overflow: visible !important; }
        
        #printArea {
            display: block !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            min-height: 100% !important;
            box-shadow: none !important;
        }
        
        @page {
            size: A4;
            margin: 20mm;
        }
    }
</style>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('pembuatanSuratData', () => ({
        saving: false,
        settings: {
            format: '<?= addslashes($GLOBALS['app_settings']['format_nomor_surat'] ?? '[NOMOR]/YYS/[BULAN]/[TAHUN]') ?>'
        },
        form: {
            jenis_surat: '',
            nomor_surat: '',
            tanggal_surat: new Date().toISOString().split('T')[0],
            tujuan: '',
            perihal: '',
            
            // SK specifics
            judul_sk: 'PENGANGKATAN PENGURUS',
            menimbang: '1. Bahwa demi kelancaran...\n2. Bahwa saudara yang namanya...',
            mengingat: '1. Anggaran Dasar Yayasan\n2. Hasil Rapat Pembina',
            memutuskan: 'Mengangkat Saudara tersebut sebagai pengurus.',
            nama_pegawai: '',
            
            // Undangan
            waktu_acara: '',
            jam_acara: '',
            tempat_acara: '',
            agenda_acara: '',
            
            // Kesepakatan
            pihak1_nama: '',
            pihak1_jabatan: '',
            pihak2_nama: '',
            pihak2_jabatan: '',
            
            // Umum/BA
            pembuka: 'Pada hari ini telah diselenggarakan rapat...',
            isi_surat: '',
            
            // TTD
            ttd1_jabatan: 'Ketua Yayasan',
            ttd1_nama: 'H. Fulan, M.Ag',
            ttd2_jabatan: 'Sekretaris',
            ttd2_nama: 'Fulanah, S.Pd'
        },

        initData() {
            lucide.createIcons();
        },

        generateNomor() {
            if (!this.form.jenis_surat) return;
            
            const date = new Date(this.form.tanggal_surat);
            const monthRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][date.getMonth()];
            const year = date.getFullYear();
            
            let kode = 'UMUM';
            if(this.form.jenis_surat.includes('Keputusan')) kode = 'SK';
            if(this.form.jenis_surat.includes('Pengangkatan')) kode = 'SP';
            if(this.form.jenis_surat.includes('Pemberhentian')) kode = 'SPB';
            if(this.form.jenis_surat.includes('Undangan')) kode = 'UND';
            if(this.form.jenis_surat.includes('Kesepakatan') || this.form.jenis_surat.includes('Perjanjian')) kode = 'SPJ';
            if(this.form.jenis_surat.includes('Berita')) kode = 'BA';
            
            // A simple random/incremental fake number for UX purpose since we don't fetch last ID immediately
            const randomNo = String(Math.floor(Math.random() * 99) + 1).padStart(3, '0');
            
            let str = this.settings.format;
            str = str.replace('[NOMOR]', randomNo);
            str = str.replace('[KODE]', kode);
            str = str.replace('[BULAN]', monthRomawi);
            str = str.replace('[TAHUN]', year);
            
            this.form.nomor_surat = str;
            
            if(!this.form.perihal) this.form.perihal = this.form.jenis_surat;
        },

        formatDateId(dateStr) {
            if(!dateStr) return '';
            const d = new Date(dateStr);
            const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            return d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear();
        },

        printSurat() {
            window.print();
        },
        
        async saveKeArsip() {
            if(!this.form.nomor_surat) {
                Swal.fire('Error', 'Nomor surat harus diisi', 'error'); return;
            }
            
            this.saving = true;
            try {
                // Get innerText/HTML of the print area to save as digital archive
                const clone = document.getElementById('printArea').cloneNode(true);
                // Remove hidden vue/alpine attributes
                const rawText = clone.innerText || clone.textContent;
                
                const formData = new FormData();
                formData.append('csrf_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
                formData.append('nomor_surat', this.form.nomor_surat);
                formData.append('tanggal_surat', this.form.tanggal_surat);
                formData.append('tujuan', this.form.tujuan || 'Internal');
                formData.append('perihal', this.form.perihal || this.form.jenis_surat);
                formData.append('jenis_surat', this.form.jenis_surat);
                formData.append('isi_arsip', rawText);

                const response = await fetch((typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/api/persuratan/save_keluar', {
                    method: 'POST',
                    body: formData
                });
                
                const res = await response.json();
                
                if (res.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Draf surat telah tersimpan di Arsip Surat Keluar.',
                        confirmButtonColor: '#0d9488'
                    }).then(() => {
                        window.location.href = (typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/surat_keluar';
                    });
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            } catch (e) {
                Swal.fire('Error', 'Gagal menyimpan ke arsip', 'error');
            } finally {
                this.saving = false;
            }
        }
    }));
});
</script>
