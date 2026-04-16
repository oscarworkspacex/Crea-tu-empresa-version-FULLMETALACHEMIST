<template>
    <div class="min-h-screen bg-slate-950 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-blue-900/40 via-slate-950 to-slate-950 pointer-events-none"></div>

        <div class="relative max-w-md w-full bg-slate-900 rounded-2xl border border-white/20 shadow-2xl p-8">
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold text-white mb-1">Nueva contraseña</h1>
                <p class="text-slate-400 text-sm">
                    Ingresa una nueva contraseña segura para
                    <span class="text-white font-medium">{{ maskedEmail }}</span>.
                </p>
            </div>

            <div v-if="tokenMissing" class="p-4 bg-red-500/10 border border-red-500/30 rounded-xl text-center">
                <p class="text-red-300 text-sm">
                    El enlace es inválido o está incompleto. Solicita un nuevo enlace desde "¿Olvidaste tu contraseña?".
                </p>
                <a href="/" class="mt-4 inline-block text-blue-300 hover:text-blue-200 text-sm">← Volver al inicio</a>
            </div>

            <template v-else>
                <div v-if="error" class="mb-4 p-3 bg-red-500/10 border border-red-500/30 rounded-xl">
                    <p class="text-red-300 text-sm">{{ error }}</p>
                </div>

                <form @submit.prevent="submit" class="space-y-4" novalidate>
                    <div>
                        <label for="rp-password" class="block text-sm font-medium text-slate-300 mb-1.5">Nueva contraseña</label>
                        <input
                            id="rp-password"
                            v-model="form.password"
                            type="password"
                            autocomplete="new-password"
                            required
                            class="input"
                            placeholder="Mínimo 8 caracteres, con mayúscula y número"
                        />
                        <p v-if="fieldErrors.password" class="mt-1 text-xs text-red-300">{{ fieldErrors.password }}</p>
                    </div>

                    <div>
                        <label for="rp-password-confirm" class="block text-sm font-medium text-slate-300 mb-1.5">Confirmar contraseña</label>
                        <input
                            id="rp-password-confirm"
                            v-model="form.password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            required
                            class="input"
                            placeholder="••••••••"
                        />
                    </div>

                    <button type="submit" :disabled="loading" class="btn-primary">
                        <span v-if="!loading">Actualizar contraseña</span>
                        <span v-else>Guardando…</span>
                    </button>
                </form>

                <a href="/" class="mt-6 block text-center text-sm text-slate-400 hover:text-white transition-colors">← Volver al inicio</a>
            </template>
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import { useRoute } from 'vue-router';
import { apiHeaders, refreshCsrfToken } from '../../composables/useAuth';

const route = useRoute();

const token = computed(() => String(route.query.token || ''));
const email = computed(() => String(route.query.email || ''));
const tokenMissing = computed(() => !token.value || !email.value);

const maskedEmail = computed(() => {
    const value = email.value;
    if (!value || !value.includes('@')) return value || '';
    const [local, domain] = value.split('@');
    if (local.length <= 2) return `${local[0] || ''}***@${domain}`;
    return `${local[0]}${'*'.repeat(Math.max(1, local.length - 2))}${local.slice(-1)}@${domain}`;
});

const form = ref({ password: '', password_confirmation: '' });
const loading = ref(false);
const error = ref('');
const fieldErrors = ref({});

async function submit() {
    loading.value = true;
    error.value = '';
    fieldErrors.value = {};

    try {
        await refreshCsrfToken();

        const response = await fetch('/auth/password/reset', {
            method: 'POST',
            headers: apiHeaders(),
            credentials: 'include',
            body: JSON.stringify({
                token: token.value,
                email: email.value,
                password: form.value.password,
                password_confirmation: form.value.password_confirmation,
            }),
        });

        const isJson = response.headers.get('content-type')?.includes('application/json');
        const data = isJson ? await response.json() : null;

        if (response.ok && data?.success) {
            window.location.href = data.redirect || '/mi-cuenta';
            return;
        }

        if (response.status === 422 && data?.errors) {
            const normalized = {};
            for (const key of Object.keys(data.errors)) {
                normalized[key] = Array.isArray(data.errors[key]) ? data.errors[key][0] : data.errors[key];
            }
            fieldErrors.value = normalized;
            error.value = data?.message && Object.keys(normalized).length === 0 ? data.message : '';
        } else if (response.status === 429) {
            error.value = 'Demasiados intentos. Espera un momento antes de intentar nuevamente.';
        } else {
            error.value = data?.message || 'No fue posible actualizar la contraseña.';
        }
    } catch {
        error.value = 'Error de conexión. Intenta nuevamente.';
    } finally {
        loading.value = false;
    }
}
</script>

<style scoped>
.input {
    width: 100%;
    padding: 0.75rem 1rem;
    background-color: rgb(30 41 59 / 0.5);
    border: 1px solid rgb(51 65 85);
    border-radius: 0.75rem;
    color: white;
    transition: border-color 0.2s;
}

.input::placeholder {
    color: rgb(100 116 139);
}

.input:focus {
    outline: none;
    border-color: rgb(59 130 246);
}

.btn-primary {
    width: 100%;
    padding: 0.75rem 1.5rem;
    background: linear-gradient(to right, rgb(79 70 229), rgb(37 99 235), rgb(6 182 212));
    color: white;
    font-weight: 700;
    border-radius: 0.75rem;
    transition: opacity 0.2s, transform 0.2s;
}

.btn-primary:hover:not(:disabled) {
    opacity: 0.9;
    transform: translateY(-1px);
}

.btn-primary:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
</style>
