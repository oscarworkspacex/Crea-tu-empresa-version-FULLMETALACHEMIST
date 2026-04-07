<template>
    <div
        v-if="visible"
        class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-[9999] p-4"
        @click.self="close"
    >
        <div class="max-w-md w-full bg-slate-900 rounded-2xl border border-white/20 shadow-2xl p-8 relative animate-fade-in-up">
            <button
                type="button"
                class="absolute top-4 right-4 text-slate-400 hover:text-white transition-colors"
                @click="close"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <div class="mb-8">
                <h3 class="text-2xl font-bold text-white mb-2">Acceso administrativo</h3>
                <p class="text-slate-400 text-sm">Ingresa tus credenciales de administrador</p>
            </div>

            <form @submit.prevent="handleLogin" class="space-y-6">
                <div v-if="error" class="p-4 bg-red-500/10 border border-red-500/30 rounded-xl">
                    <p class="text-red-400 text-sm">{{ error }}</p>
                </div>

                <div>
                    <label for="admin-email" class="block text-sm font-medium text-slate-300 mb-2">Correo electrónico</label>
                    <input
                        id="admin-email"
                        v-model="form.email"
                        type="email"
                        required
                        class="w-full px-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 transition-colors"
                        placeholder="admin@legalflow.com"
                    />
                </div>

                <div>
                    <label for="admin-password" class="block text-sm font-medium text-slate-300 mb-2">Contraseña</label>
                    <input
                        id="admin-password"
                        v-model="form.password"
                        type="password"
                        required
                        class="w-full px-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 transition-colors"
                        placeholder="••••••••"
                    />
                </div>

                <button
                    type="submit"
                    :disabled="loading"
                    class="w-full px-6 py-3 bg-amber-500 text-slate-900 font-bold rounded-xl hover:bg-amber-400 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span v-if="!loading">Iniciar sesión</span>
                    <span v-else>Validando...</span>
                </button>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref, watch } from 'vue';
import { apiHeaders, refreshCsrfToken } from '../../composables/useAuth';

const props = defineProps({
    visible: { type: Boolean, default: false },
});

const emit = defineEmits(['close']);

const form = ref({ email: '', password: '' });
const loading = ref(false);
const error = ref('');

watch(() => props.visible, (open) => {
    if (!open) {
        form.value = { email: '', password: '' };
        error.value = '';
    }
});

function close() {
    emit('close');
}

async function attemptLogin() {
    const response = await fetch('/auth/admin/login', {
        method: 'POST',
        headers: apiHeaders(),
        credentials: 'include',
        body: JSON.stringify(form.value),
    });

    const isJson = response.headers.get('content-type')?.includes('application/json');
    const data = isJson ? await response.json() : null;

    return { response, data };
}

function isRateLimitError(data) {
    return data?.errors?.email?.[0]?.toLowerCase().includes('demasiados intentos');
}

async function handleLogin() {
    loading.value = true;
    error.value = '';

    try {
        await refreshCsrfToken();

        let { response, data } = await attemptLogin();

        if (!response.ok && !isRateLimitError(data)) {
            await new Promise(r => setTimeout(r, 150));
            await refreshCsrfToken();
            ({ response, data } = await attemptLogin());
        }

        if (response.ok) {
            close();
            window.location.href = '/admin';
        } else if (response.status === 419) {
            error.value = 'La sesión expiró. Recarga la página e intenta nuevamente.';
        } else if (data?.errors?.email) {
            error.value = data.errors.email[0];
        } else {
            error.value = data?.message || 'Error al iniciar sesión';
        }
    } catch {
        error.value = 'Error de conexión. Intenta nuevamente.';
    } finally {
        loading.value = false;
    }
}
</script>
