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
    if (window.jQuery && $.fn && $.fn.dataTable) {
        $.extend(true, $.fn.dataTable.defaults, {
            autoWidth: false,
            initComplete: function() {
                const api = this.api();
                setTimeout(() => {
                    api.columns.adjust().draw(false);
                }, 150);
            }
        });

        // Auto recalculate DataTable column widths on window resize
        $(window).on('resize', function() {
            $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
        });
    }
});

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

        return this.fallbackHijri(date);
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
