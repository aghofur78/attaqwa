<div x-data="statistikAksesApp()" x-init="initData()" class="space-y-6 pb-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- HEADER BAR -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl shadow-xs border border-gray-100">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-50 rounded-full text-xs font-bold text-emerald-700 border border-emerald-200 mb-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
                <span>PEMANTAUAN SESI AKTIF & LOG AKSES REAL-TIME</span>
            </div>
            <h1 class="text-2xl font-black text-gray-900 tracking-tight">Statistik Akses & Pengunjung Online</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">Daftar pengguna terautentikasi dan pengunjung publik yang sedang aktif membuka situs ini.</p>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
            <button @click="toggleAutoRefresh()" class="px-3.5 py-2 rounded-2xl text-xs font-bold flex items-center gap-2 transition-all shadow-xs"
                    :class="autoRefresh ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'">
                <i data-lucide="refresh-cw" class="w-3.5 h-3.5" :class="autoRefresh ? 'animate-spin' : ''"></i>
                <span x-text="autoRefresh ? 'Auto Refresh (Aktif 5s)' : 'Aktifkan Auto Refresh'"></span>
            </button>
            <button @click="loadData()" class="px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-2xl text-xs font-bold transition-all shadow-xs flex items-center gap-1.5">
                <i data-lucide="rotate-cw" class="w-3.5 h-3.5"></i> Refresh Manual
            </button>
            <button @click="clearOldLogs()" class="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-2xl text-xs font-extrabold transition-all border border-rose-200 flex items-center gap-1.5">
                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Bersihkan Log 30+ Hari
            </button>
        </div>
    </div>

    <!-- STAT HIGHLIGHT CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-gradient-to-br from-slate-900 to-emerald-950 text-white rounded-3xl p-5 shadow-lg border border-slate-800 relative overflow-hidden">
            <div class="text-xs font-bold text-emerald-300 uppercase tracking-wider">Total Sesi Online</div>
            <div class="text-3xl font-black mt-1 text-white flex items-center gap-2" x-text="summary.online_total || 0"></div>
            <p class="text-[11px] text-slate-300 mt-2">Aktif dalam 15 menit terakhir</p>
        </div>

        <div class="bg-white rounded-3xl p-5 shadow-xs border border-gray-100">
            <div class="flex items-center justify-between">
                <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">User Logged-In Aktif</div>
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
            </div>
            <div class="text-3xl font-black mt-1 text-emerald-600" x-text="summary.online_users || 0"></div>
            <p class="text-[11px] text-gray-400 mt-2">Pengurus & Anggota terautentikasi</p>
        </div>

        <div class="bg-white rounded-3xl p-5 shadow-xs border border-gray-100">
            <div class="flex items-center justify-between">
                <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">Pengunjung Publik (Tamu)</div>
                <span class="w-2.5 h-2.5 rounded-full bg-cyan-500 animate-pulse"></span>
            </div>
            <div class="text-3xl font-black mt-1 text-cyan-600" x-text="summary.online_guests || 0"></div>
            <p class="text-[11px] text-gray-400 mt-2">Membuka halaman umum/microsite</p>
        </div>

        <div class="bg-white rounded-3xl p-5 shadow-xs border border-gray-100">
            <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">Kunjungan Hari Ini</div>
            <div class="text-3xl font-black mt-1 text-amber-600" x-text="summary.today_sessions || 0"></div>
            <p class="text-[11px] text-gray-400 mt-2" x-text="(summary.today_requests || 0) + ' total permintaan request'"></p>
        </div>
    </div>

    <!-- MAIN DATA SECTION & TABS -->
    <div class="bg-white rounded-3xl shadow-xs border border-gray-100 overflow-hidden">
        
        <!-- NAVIGATION TABS -->
        <div class="border-b border-gray-100 bg-slate-50/60 p-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 overflow-x-auto">
                <button @click="activeTab = 'online'" :class="activeTab === 'online' ? 'bg-emerald-700 text-white shadow-md font-extrabold' : 'bg-white text-gray-700 hover:bg-gray-100 font-bold'" class="px-4 py-2 rounded-2xl text-xs transition-all flex items-center gap-2 whitespace-nowrap">
                    <i data-lucide="radio" class="w-4 h-4 text-emerald-400"></i> Pengguna & Visitor Online (Live)
                </button>
                <button @click="activeTab = 'logs'" :class="activeTab === 'logs' ? 'bg-emerald-700 text-white shadow-md font-extrabold' : 'bg-white text-gray-700 hover:bg-gray-100 font-bold'" class="px-4 py-2 rounded-2xl text-xs transition-all flex items-center gap-2 whitespace-nowrap">
                    <i data-lucide="history" class="w-4 h-4 text-amber-400"></i> Riwayat Stream Access Log
                </button>
                <button @click="activeTab = 'analytics'" :class="activeTab === 'analytics' ? 'bg-emerald-700 text-white shadow-md font-extrabold' : 'bg-white text-gray-700 hover:bg-gray-100 font-bold'" class="px-4 py-2 rounded-2xl text-xs transition-all flex items-center gap-2 whitespace-nowrap">
                    <i data-lucide="pie-chart" class="w-4 h-4 text-cyan-400"></i> Analisis Perangkat & Halaman
                </button>
            </div>
            
            <div x-show="activeTab === 'logs'" class="flex items-center gap-2 w-full sm:w-auto">
                <input type="text" x-model="search" @input.debounce.300ms="loadData()" placeholder="Cari IP / Username / URL..." class="px-3 py-1.5 bg-white border border-gray-200 rounded-xl text-xs w-full sm:w-60">
                <select x-model="filterType" @change="loadData()" class="px-3 py-1.5 bg-white border border-gray-200 rounded-xl text-xs">
                    <option value="all">Semua Tipe</option>
                    <option value="users">Hanya User Login</option>
                    <option value="guests">Hanya Tamu (Guest)</option>
                </select>
            </div>
        </div>

        <!-- TAB 1: LIVE ONLINE USERS & GUESTS -->
        <div x-show="activeTab === 'online'" class="p-6 space-y-6" x-transition>
            
            <!-- SECTION 1: LOGGED-IN USERS ONLINE -->
            <div>
                <h3 class="text-sm font-extrabold text-gray-900 mb-3 flex items-center gap-2">
                    <i data-lucide="user-check" class="w-4 h-4 text-emerald-600"></i> Akun Pengguna Yang Sedang Login (Online):
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <template x-for="u in onlineUsers" :key="u.id">
                        <div class="p-4 rounded-2xl bg-emerald-50/50 border border-emerald-100 space-y-3 relative hover:shadow-md transition-all">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white font-black flex items-center justify-center text-sm shadow-xs uppercase">
                                        <span x-text="(u.full_name || u.username || 'U').substr(0,1)"></span>
                                    </div>
                                    <div>
                                        <div class="font-black text-gray-900 text-sm" x-text="u.full_name || u.username"></div>
                                        <span class="px-2 py-0.5 rounded-md bg-emerald-200 text-emerald-900 font-extrabold text-[10px] uppercase" x-text="u.role"></span>
                                    </div>
                                </div>
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping" title="Online Aktif"></span>
                            </div>

                            <div class="text-xs space-y-1 bg-white p-2.5 rounded-xl border border-gray-100">
                                <div class="flex justify-between text-gray-600">
                                    <span>Halaman Aktif:</span>
                                    <strong class="text-emerald-700 font-mono" x-text="u.current_page"></strong>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>Alamat IP:</span>
                                    <span class="font-mono text-gray-800" x-text="u.ip_address"></span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>Perangkat:</span>
                                    <span class="text-gray-800" x-text="u.device_type + ' (' + u.browser_name + ')'"></span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-[11px] text-gray-500 pt-1">
                                <span x-text="'Aktif: ' + timeAgo(u.last_activity)"></span>
                                <button @click="terminateSession(u.id)" class="text-rose-600 font-bold hover:underline">Akhiri Sesi</button>
                            </div>
                        </div>
                    </template>
                </div>

                <template x-if="onlineUsers.length === 0">
                    <div class="p-8 text-center text-gray-400 text-xs bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        Tidak ada akun pengguna terdaftar yang sedang online saat ini.
                    </div>
                </template>
            </div>

            <!-- SECTION 2: GUEST VISITORS ONLINE -->
            <div class="pt-4 border-t border-gray-100">
                <h3 class="text-sm font-extrabold text-gray-900 mb-3 flex items-center gap-2">
                    <i data-lucide="globe" class="w-4 h-4 text-cyan-600"></i> Pengunjung Publik / Tamu (Guest Online):
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-100 text-slate-700 font-bold uppercase tracking-wider border-y border-slate-200">
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Alamat IP</th>
                                <th class="px-4 py-3">Halaman Dibuka</th>
                                <th class="px-4 py-3">Perangkat / Browser</th>
                                <th class="px-4 py-3">Aktivitas Terakhir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="g in onlineGuests" :key="g.id">
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-cyan-100 text-cyan-800 font-extrabold text-[11px]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-500 animate-pulse"></span> Visitor Online
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 font-mono font-bold text-gray-900" x-text="g.ip_address"></td>
                                    <td class="px-4 py-3 text-emerald-700 font-mono font-bold" x-text="g.current_page"></td>
                                    <td class="px-4 py-3 text-gray-600" x-text="g.device_type + ' • ' + g.browser_name"></td>
                                    <td class="px-4 py-3 text-gray-500 font-mono" x-text="timeAgo(g.last_activity)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <template x-if="onlineGuests.length === 0">
                    <div class="p-8 text-center text-gray-400 text-xs bg-slate-50 rounded-2xl border border-dashed border-slate-200 mt-2">
                        Tidak ada tamu / visitor publik yang sedang online saat ini.
                    </div>
                </template>
            </div>
        </div>

        <!-- TAB 2: STREAM RECENT LOGS -->
        <div x-show="activeTab === 'logs'" class="p-6 space-y-4" x-transition>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-100 text-slate-700 font-bold uppercase tracking-wider border-y border-slate-200">
                            <th class="px-4 py-3">Waktu</th>
                            <th class="px-4 py-3">User / Visitor</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Alamat IP</th>
                            <th class="px-4 py-3">Method & Halaman</th>
                            <th class="px-4 py-3">Perangkat</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="log in recentLogs" :key="log.id">
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-3 font-mono text-gray-500" x-text="log.last_activity"></td>
                                <td class="px-4 py-3 font-bold text-gray-900">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="user" class="w-3.5 h-3.5 text-gray-400"></i>
                                        <span x-text="log.full_name || log.username || 'Tamu / Visitor Publik'"></span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase"
                                          :class="log.is_logged_in ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600'"
                                          x-text="log.role || 'guest'"></span>
                                </td>
                                <td class="px-4 py-3 font-mono text-gray-800" x-text="log.ip_address"></td>
                                <td class="px-4 py-3">
                                    <span class="font-bold text-[10px] px-1.5 py-0.5 bg-slate-200 text-slate-800 rounded mr-1" x-text="log.request_method"></span>
                                    <span class="font-mono text-emerald-700 font-bold" x-text="log.current_page"></span>
                                </td>
                                <td class="px-4 py-3 text-gray-600" x-text="log.device_type + ' (' + log.browser_name + ')'"></td>
                                <td class="px-4 py-3 text-center">
                                    <button @click="terminateSession(log.id)" class="text-rose-600 font-bold text-xs hover:underline">Hapus</button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 3: ANALYTICS & BREAKDOWN -->
        <div x-show="activeTab === 'analytics'" class="p-6 space-y-6" x-transition>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Top Pages -->
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                    <h4 class="font-extrabold text-sm text-gray-900 flex items-center gap-2">
                        <i data-lucide="layers" class="w-4 h-4 text-emerald-600"></i> 5 Halaman Paling Sering Dikunjungi:
                    </h4>
                    <div class="space-y-2">
                        <template x-for="p in topPages" :key="p.current_page">
                            <div class="flex items-center justify-between p-3 bg-white rounded-xl border border-gray-100">
                                <span class="font-mono font-bold text-xs text-gray-800" x-text="'/' + p.current_page"></span>
                                <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 font-black text-xs rounded-lg" x-text="p.visit_count + ' Kunjungan'"></span>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Device Breakdown -->
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                    <h4 class="font-extrabold text-sm text-gray-900 flex items-center gap-2">
                        <i data-lucide="smartphone" class="w-4 h-4 text-cyan-600"></i> Distribusi Perangkat Pengunjung:
                    </h4>
                    <div class="space-y-2">
                        <template x-for="d in deviceBreakdown" :key="d.device_type">
                            <div class="flex items-center justify-between p-3 bg-white rounded-xl border border-gray-100">
                                <span class="font-bold text-xs text-gray-800" x-text="d.device_type"></span>
                                <span class="px-2.5 py-1 bg-cyan-100 text-cyan-800 font-black text-xs rounded-lg" x-text="d.device_count + ' Perangkat'"></span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<script>
function statistikAksesApp() {
    return {
        csrfToken: '<?= Security::generateCSRFToken() ?>',
        activeTab: 'online',
        summary: {},
        onlineUsers: [],
        onlineGuests: [],
        topPages: [],
        deviceBreakdown: [],
        recentLogs: [],
        search: '',
        filterType: 'all',
        autoRefresh: false,
        refreshTimer: null,

        async initData() {
            await this.loadData();
        },

        async loadData() {
            try {
                const url = `/attaqwa/api/user_sessions/stats?search=${encodeURIComponent(this.search)}&type=${this.filterType}`;
                const res = await fetch(url);
                const json = await res.json();
                if (json.status === 'success') {
                    this.summary = json.data.summary;
                    this.onlineUsers = json.data.online_users_list;
                    this.onlineGuests = json.data.online_guests_list;
                    this.topPages = json.data.top_pages;
                    this.deviceBreakdown = json.data.device_breakdown;
                    this.recentLogs = json.data.recent_logs;
                }
            } catch(e) {
                console.error(e);
            }
        },

        toggleAutoRefresh() {
            this.autoRefresh = !this.autoRefresh;
            if (this.autoRefresh) {
                this.refreshTimer = setInterval(() => {
                    this.loadData();
                }, 5000);
            } else {
                if (this.refreshTimer) clearInterval(this.refreshTimer);
            }
        },

        async terminateSession(id) {
            if (!confirm('Akhiri atau hapus log sesi pengguna ini?')) return;
            const res = await fetch((typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/api/user_sessions/terminate_session', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id, csrf_token: this.csrfToken })
            });
            const json = await res.json();
            if (json.status === 'success') {
                await this.loadData();
            } else { alert(json.message); }
        },

        async clearOldLogs() {
            if (!confirm('Bersihkan log riwayat akses yang lebih tua dari 30 hari?')) return;
            const res = await fetch((typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/api/user_sessions/clear_logs', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ csrf_token: this.csrfToken })
            });
            const json = await res.json();
            if (json.status === 'success') {
                alert(json.message);
                await this.loadData();
            } else { alert(json.message); }
        },

        timeAgo(datetimeStr) {
            if (!datetimeStr) return '-';
            const date = new Date(datetimeStr.replace(/-/g, '/'));
            const now = new Date();
            const diffSec = Math.floor((now - date) / 1000);

            if (diffSec < 10) return 'Baru saja';
            if (diffSec < 60) return diffSec + ' detik lalu';
            if (diffSec < 3600) return Math.floor(diffSec / 60) + ' menit lalu';
            if (diffSec < 86400) return Math.floor(diffSec / 3600) + ' jam lalu';
            return datetimeStr;
        }
    }
}
</script>
