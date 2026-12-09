/**
 * API Wrapper for Fetch 
 * Handles CSRF token and standard JSON response
 */
const api = {
    csrfToken: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),

    async request(url, method = 'GET', data = null) {
        const options = {
            method: method,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        };

        if (method !== 'GET') {
            options.headers['Content-Type'] = 'application/json';
            
            // Inject CSRF token to payload
            const payload = data ? { ...data, csrf_token: this.csrfToken } : { csrf_token: this.csrfToken };
            options.body = JSON.stringify(payload);
        }

        try {
            const baseUrl = (typeof window.BASE_URL !== 'undefined') ? window.BASE_URL : '';
            const response = await fetch(baseUrl + '/api/' + url, options);
            const text = await response.text();

            // Check if response is 401 (Session Expired) or redirects to Login
            if (response.status === 401 || (text.includes('login') && text.includes('password'))) {
                window.location.href = baseUrl + '/login?expired=1';
                return { status: 'error', data: [], message: 'Sesi Anda telah berakhir, silakan login kembali.' };
            }

            let result;
            try {
                result = JSON.parse(text);
            } catch (jsonErr) {
                console.error(`[API Parse Error] ${method} /api/${url}:`, text);
                if (method === 'GET') {
                    // Suppress modal popup for background GET data fetches
                    return { status: 'error', data: [], message: 'Format data tidak valid' };
                }
                throw new Error('Terjadi kesalahan format data dari server.');
            }

            if (!response.ok) {
                if (response.status === 403) {
                    return { status: 'error', data: [], message: result.message || 'Anda tidak memiliki hak akses' };
                }
                throw new Error(result.message || 'Terjadi kesalahan pada server');
            }

            return result;
        } catch (error) {
            console.error('API Request Error:', error);
            
            // Only show Swal popup for POST / PUT / DELETE mutation operations, NOT for background GET requests
            if (method !== 'GET' && typeof Swal !== 'undefined') {
                const isPermissionError = error.message && (
                    error.message.toLowerCase().includes('hak akses') || 
                    error.message.toLowerCase().includes('wewenang') ||
                    error.message.toLowerCase().includes('tidak memiliki')
                );

                if (!isPermissionError) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Pemberitahuan',
                        text: error.message || 'Gagal terhubung ke server!'
                    });
                }
            }
            
            return { status: 'error', data: [], message: error.message };
        }
    },

    get(url) {
        return this.request(url, 'GET');
    },

    post(url, data) {
        return this.request(url, 'POST', data);
    },

    put(url, data) {
        return this.request(url, 'PUT', data);
    },

    delete(url, data) {
        return this.request(url, 'DELETE', data);
    }
};
