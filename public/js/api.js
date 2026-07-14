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
            const response = await fetch('/attaqwa/api/' + url, options);
            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Terjadi kesalahan pada server');
            }

            return result;
        } catch (error) {
            console.error('API Error:', error);
            
            // Global error handler with SweetAlert2
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: error.message || 'Gagal terhubung ke server!'
                });
            }
            
            throw error;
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
