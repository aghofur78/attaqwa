/**
 * Main Application JS
 */
document.addEventListener('DOMContentLoaded', () => {
    
    // Initialize AOS
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            once: true,
            offset: 50
        });
    }

    // Initialize Lucide Icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
    
    // Update header date only if empty or loading placeholder
    const headerDate = document.getElementById('headerTodayDate');
    if (headerDate && window.DateFormatter && (!headerDate.textContent || headerDate.textContent.includes('Memuat'))) {
        headerDate.textContent = window.DateFormatter.dual(new Date().toISOString());
    }

    // Configure jQuery DataTables defaults globally for 100% full-width layout
    initDataTablesGlobals();
});

// Configure DataTables defaults immediately if loaded
function initDataTablesGlobals() {
    if (window.jQuery && $.fn && $.fn.dataTable) {
        // Prevent modal alerts or browser popups on DataTables errors
        $.fn.dataTable.ext.errMode = 'none';

        $(document).off('error.dt').on('error.dt', function(e, settings, techNote, message) {
            console.warn('DataTables error (suppressed):', message);
        });

        const idLanguage = {
            emptyTable: "Tidak ada data yang tersedia pada tabel ini",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 entri",
            infoFiltered: "(disaring dari _MAX_ entri keseluruhan)",
            lengthMenu: "Tampilkan _MENU_ entri",
            loadingRecords: "Sedang memuat...",
            processing: "Sedang memproses...",
            search: "Cari:",
            zeroRecords: "Tidak ditemukan data yang sesuai",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        };

        $.extend(true, $.fn.dataTable.defaults, {
            autoWidth: false,
            language: idLanguage,
            initComplete: function() {
                const api = this.api();
                setTimeout(() => {
                    api.columns.adjust().draw(false);
                }, 150);
            }
        });

        // Auto recalculate DataTable column widths on window resize
        $(window).off('resize.dtGlobal').on('resize.dtGlobal', function() {
            $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
        });
    }
}
initDataTablesGlobals();


window.DateFormatter = {
    hijri: function(dateStr) {
        let date;
        if (!dateStr) {
            date = new Date();
        } else if (dateStr instanceof Date) {
            date = dateStr;
        } else {
            const cleanStr = String(dateStr).trim().replace(' ', 'T');
            date = new Date(cleanStr);
        }
        if (isNaN(date.getTime())) return '-';

        try {
            const formatter = new Intl.DateTimeFormat('id-ID-u-ca-islamic-civil', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
            const parts = formatter.formatToParts(date);
            let day = '', month = '', year = '';
            for (const p of parts) {
                if (p.type === 'day') day = p.value;
                if (p.type === 'month') month = p.value;
                if (p.type === 'year') year = p.value;
            }
            
            const monthMap = {
                'Muharram': 'Muharram', 'Safar': 'Safar',
                'Rabiʻ I': 'Rabiul Awal', 'Rabi\'ul-awal': 'Rabiul Awal', 'Rabiul Awal': 'Rabiul Awal',
                'Rabiʻ II': 'Rabiul Akhir', 'Rabi\'ul-akhir': 'Rabiul Akhir', 'Rabiul Akhir': 'Rabiul Akhir',
                'Jumada I': 'Jumadil Awal', 'Jumadil-awal': 'Jumadil Awal', 'Jumadil Awal': 'Jumadil Awal',
                'Jumada II': 'Jumadil Akhir', 'Jumadil-akhir': 'Jumadil Akhir', 'Jumadil Akhir': 'Jumadil Akhir',
                'Rajab': 'Rajab', 'Shaʻban': 'Sya\'ban', 'Sya\'ban': 'Sya\'ban',
                'Ramadan': 'Ramadhan', 'Ramadhan': 'Ramadhan', 'Shawwal': 'Syawal', 'Syawal': 'Syawal',
                'Dhuʻl-Qiʻdah': 'Zulqa\'dah', 'Dzulqa\'dah': 'Zulqa\'dah', 'Zulqa\'dah': 'Zulqa\'dah',
                'Dhuʻl-Hijjah': 'Zulhijjah', 'Dzulhijjah': 'Zulhijjah', 'Zulhijjah': 'Zulhijjah'
            };
            const stdMonth = monthMap[month] || month;
            return `${day} ${stdMonth} ${year} H`;
        } catch(e) {
            return this.fallbackHijri(date);
        }
    },

    fallbackHijri: function(date) {
        const d = date.getDate();
        const m = date.getMonth() + 1;
        const y = date.getFullYear();

        let julian = Math.floor((1461 * (y + 4800 + Math.floor((m - 14) / 12))) / 4) +
                     Math.floor((367 * (m - 2 - 12 * (Math.floor((m - 14) / 12)))) / 12) -
                     Math.floor((3 * (Math.floor((y + 4900 + Math.floor((m - 14) / 12)) / 100))) / 4) +
                     d - 32075;

        let daysPassed = julian - 1948440;
        let hYear = Math.floor((30 * daysPassed + 10646) / 10631);
        let daysInYear = daysPassed - Math.floor((10631 * hYear - 10646) / 30);
        
        let hMonth = Math.floor((daysInYear + 0.5) / 29.530588) + 1;
        if (hMonth > 12) hMonth = 12;
        if (hMonth < 1) hMonth = 1;
        
        let daysInMonths = Math.floor((hMonth - 1) * 29.530588);
        let hDay = (daysInYear - daysInMonths) + 1;

        if (hDay <= 0) {
            hMonth -= 1;
            if (hMonth < 1) {
                hMonth = 12;
                hYear -= 1;
            }
            hDay = 29;
        }

        const hijriMonths = [
            'Muharram', 'Safar', 'Rabiul Awal', 'Rabiul Akhir', 
            'Jumadil Awal', 'Jumadil Akhir', 'Rajab', 'Sya\'ban', 
            'Ramadhan', 'Syawal', 'Zulqa\'dah', 'Zulhijjah'
        ];
        
        const monthName = hijriMonths[hMonth - 1] || 'Muharram';
        return `${Math.floor(hDay)} ${monthName} ${hYear} H`;
    },

    masehi: function(dateStr) {
        let date;
        if (!dateStr) {
            date = new Date();
        } else if (dateStr instanceof Date) {
            date = dateStr;
        } else {
            const cleanStr = String(dateStr).trim().replace(' ', 'T');
            date = new Date(cleanStr);
        }
        if (isNaN(date.getTime())) return '-';
        return new Intl.DateTimeFormat('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(date);
    },

    dual: function(dateStr) {
        return `${this.hijri(dateStr)} / ${this.masehi(dateStr)}`;
    }
};
