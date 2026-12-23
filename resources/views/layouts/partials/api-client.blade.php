<script>
    window.SIA = (function () {
        const KEYS = {
            token: 'sia_token',
            tenant: 'sia_tenant_code',
            branch: 'sia_branch_id',
            device: 'sia_device_name',
        };

        function get(name) {
            return localStorage.getItem(KEYS[name] || name);
        }

        function set(name, value) {
            if (value === null || value === undefined || value === '') {
                localStorage.removeItem(KEYS[name] || name);
            } else {
                localStorage.setItem(KEYS[name] || name, String(value));
            }
        }

        function clearSession() {
            Object.values(KEYS).forEach(function (key) { localStorage.removeItem(key); });
        }

        function requireAuth() {
            if (get('token')) {
                return true;
            }
            location.replace('/login');
            return false;
        }

        async function api(path, options) {
            options = options || {};
            const headers = Object.assign({
                Accept: 'application/json',
                'Content-Type': 'application/json',
            }, options.headers || {});

            const token = get('token');
            if (token) {
                headers.Authorization = 'Bearer ' + token;
            }

            const branchId = get('branch');
            if (branchId) {
                headers['X-Branch-Id'] = branchId;
            }

            let response;
            try {
                response = await fetch('/api' + path, Object.assign({}, options, {
                    headers: headers,
                }));
            } catch (error) {
                const networkError = new Error('Tidak dapat terhubung ke server.');
                networkError.code = 'network_error';
                throw networkError;
            }

            if (response.status === 204) {
                return null;
            }

            let payload = null;
            try {
                payload = await response.json();
            } catch (error) {
                payload = null;
            }

            if (!response.ok) {
                if (response.status === 401 && !options.skipAuthRedirect) {
                    clearSession();
                    location.replace('/login');
                }

                const apiError = new Error(
                    (payload && payload.message) || 'Permintaan gagal.'
                );
                apiError.status = response.status;
                apiError.code = payload && payload.code;
                apiError.errors = (payload && payload.errors) || {};
                apiError.retryAfter = payload && payload.retry_after;
                throw apiError;
            }

            return payload;
        }

        function errorMessage(error) {
            const errors = error.errors || {};
            const first = Object.keys(errors)[0];
            if (first && Array.isArray(errors[first]) && errors[first].length) {
                return errors[first][0];
            }
            return error.message || 'Terjadi kesalahan.';
        }

        function notify(message, isError) {
            let box = document.getElementById('sia-toast');
            if (!box) {
                box = document.createElement('div');
                box.id = 'sia-toast';
                box.className = 'fixed bottom-5 right-5 z-50 max-w-sm rounded-lg border px-4 py-3 font-body text-body-sm shadow-lg';
                document.body.appendChild(box);
            }
            box.className = 'fixed bottom-5 right-5 z-50 max-w-sm rounded-lg border px-4 py-3 font-body text-body-sm shadow-lg ' +
                (isError
                    ? 'bg-danger-soft border-danger text-on-danger-soft'
                    : 'bg-success-soft border-success text-on-success-soft');
            box.textContent = message;
            box.classList.remove('hidden');
            clearTimeout(box._siaTimer);
            box._siaTimer = setTimeout(function () { box.classList.add('hidden'); }, 4000);
        }

        function escapeHtml(value) {
            return String(value === null || value === undefined ? '' : value)
                .replace(/[&<>"']/g, function (char) {
                    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[char];
                });
        }

        return {
            get: get,
            set: set,
            clearSession: clearSession,
            requireAuth: requireAuth,
            api: api,
            errorMessage: errorMessage,
            notify: notify,
            escapeHtml: escapeHtml,
        };
    })();
</script>
