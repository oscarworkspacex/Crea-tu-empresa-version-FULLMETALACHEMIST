import { ref } from 'vue';
import { apiHeaders } from './useAuth';

export function useApi(url, { immediate = false } = {}) {
    const data = ref(null);
    const loading = ref(false);
    const error = ref('');

    async function execute() {
        loading.value = true;
        error.value = '';
        try {
            const res = await fetch(url, { headers: apiHeaders() });
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            data.value = await res.json();
        } catch (e) {
            error.value = e.message || 'Error de conexión';
            data.value = null;
        } finally {
            loading.value = false;
        }
    }

    if (immediate) execute();

    return { data, loading, error, execute };
}

export async function postApi(url, body = {}) {
    const res = await fetch(url, {
        method: 'POST',
        headers: apiHeaders(),
        body: JSON.stringify(body),
    });
    if (!res.ok) {
        const errorData = await res.json().catch(() => ({}));
        const err = new Error(errorData.message || `HTTP ${res.status}`);
        err.status = res.status;
        err.data = errorData;
        throw err;
    }
    return res.json();
}

export async function putApi(url, body = {}) {
    const res = await fetch(url, {
        method: 'PUT',
        headers: apiHeaders(),
        body: JSON.stringify(body),
    });
    if (!res.ok) {
        const errorData = await res.json().catch(() => ({}));
        const err = new Error(errorData.message || `HTTP ${res.status}`);
        err.status = res.status;
        err.data = errorData;
        throw err;
    }
    return res.json();
}
