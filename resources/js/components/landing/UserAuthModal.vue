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
                aria-label="Cerrar"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div v-if="view !== 'forgot'" class="mb-6 grid grid-cols-2 gap-2 p-1 bg-slate-800/70 rounded-xl border border-slate-700">
                <button
                    type="button"
                    class="py-2 text-sm font-semibold rounded-lg transition-colors"
                    :class="view === 'login' ? 'bg-blue-600 text-white shadow' : 'text-slate-300 hover:text-white'"
                    @click="switchView('login')"
                >
                    Iniciar sesión
                </button>
                <button
                    type="button"
                    class="py-2 text-sm font-semibold rounded-lg transition-colors"
                    :class="view === 'register' ? 'bg-blue-600 text-white shadow' : 'text-slate-300 hover:text-white'"
                    @click="switchView('register')"
                >
                    Crear cuenta
                </button>
            </div>

            <div class="mb-6">
                <h3 class="text-2xl font-bold text-white mb-1">
                    {{ heading }}
                </h3>
                <p class="text-slate-400 text-sm">{{ subheading }}</p>
            </div>

            <div v-if="error" class="mb-4 p-3 bg-red-500/10 border border-red-500/30 rounded-xl">
                <p class="text-red-300 text-sm">{{ error }}</p>
            </div>

            <div v-if="success" class="mb-4 p-3 bg-emerald-500/10 border border-emerald-500/30 rounded-xl">
                <p class="text-emerald-300 text-sm">{{ success }}</p>
            </div>

            <form v-if="view === 'login'" @submit.prevent="handleLogin" class="space-y-4" novalidate>
                <FormField id="login-email" label="Correo electrónico" :error="fieldErrors.email">
                    <input
                        id="login-email"
                        v-model="loginForm.email"
                        type="email"
                        autocomplete="email"
                        required
                        class="input"
                        placeholder="tucorreo@ejemplo.com"
                    />
                </FormField>

                <FormField id="login-password" label="Contraseña" :error="fieldErrors.password">
                    <input
                        id="login-password"
                        v-model="loginForm.password"
                        type="password"
                        autocomplete="current-password"
                        required
                        class="input"
                        placeholder="••••••••"
                    />
                </FormField>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center gap-2 text-slate-300 select-none cursor-pointer">
                        <input v-model="loginForm.remember" type="checkbox" class="rounded border-slate-600 bg-slate-800 text-blue-600 focus:ring-blue-500" />
                        <span>Recordarme</span>
                    </label>
                    <button type="button" class="text-blue-300 hover:text-blue-200 transition-colors" @click="switchView('forgot')">
                        ¿Olvidaste tu contraseña?
                    </button>
                </div>

                <button type="submit" :disabled="loading" class="btn-primary">
                    <span v-if="!loading">Iniciar sesión</span>
                    <span v-else>Validando…</span>
                </button>
            </form>

            <form v-else-if="view === 'register'" @submit.prevent="handleRegister" class="space-y-4" novalidate>
                <FormField id="reg-name" label="Nombre completo" :error="fieldErrors.name">
                    <input
                        id="reg-name"
                        v-model="registerForm.name"
                        type="text"
                        autocomplete="name"
                        required
                        class="input"
                        placeholder="Tu nombre"
                    />
                </FormField>

                <FormField id="reg-email" label="Correo electrónico" :error="fieldErrors.email">
                    <input
                        id="reg-email"
                        v-model="registerForm.email"
                        type="email"
                        autocomplete="email"
                        required
                        class="input"
                        placeholder="tucorreo@ejemplo.com"
                    />
                </FormField>

                <FormField id="reg-password" label="Contraseña" :error="fieldErrors.password">
                    <input
                        id="reg-password"
                        v-model="registerForm.password"
                        type="password"
                        autocomplete="new-password"
                        required
                        class="input"
                        placeholder="Mínimo 8 caracteres, con mayúscula y número"
                    />
                </FormField>

                <FormField id="reg-password-confirm" label="Confirmar contraseña">
                    <input
                        id="reg-password-confirm"
                        v-model="registerForm.password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        required
                        class="input"
                        placeholder="••••••••"
                    />
                </FormField>

                <label class="flex items-start gap-2 text-sm text-slate-300 select-none">
                    <input v-model="registerForm.accept_terms" type="checkbox" class="mt-1 rounded border-slate-600 bg-slate-800 text-blue-600 focus:ring-blue-500" />
                    <span>
                        Acepto el
                        <a href="/aviso-de-privacidad" target="_blank" class="text-blue-300 hover:text-blue-200 underline">aviso de privacidad</a>.
                    </span>
                </label>
                <p v-if="fieldErrors.accept_terms" class="text-xs text-red-300 -mt-2">{{ fieldErrors.accept_terms }}</p>

                <button type="submit" :disabled="loading" class="btn-primary">
                    <span v-if="!loading">Crear cuenta</span>
                    <span v-else>Creando…</span>
                </button>
            </form>

            <form v-else-if="view === 'forgot'" @submit.prevent="handleForgot" class="space-y-4" novalidate>
                <p class="text-slate-300 text-sm">
                    Te enviaremos un enlace a tu correo para restablecer la contraseña.
                </p>

                <FormField id="forgot-email" label="Correo electrónico" :error="fieldErrors.email">
                    <input
                        id="forgot-email"
                        v-model="forgotForm.email"
                        type="email"
                        autocomplete="email"
                        required
                        class="input"
                        placeholder="tucorreo@ejemplo.com"
                    />
                </FormField>

                <button type="submit" :disabled="loading" class="btn-primary">
                    <span v-if="!loading">Enviar enlace</span>
                    <span v-else>Enviando…</span>
                </button>

                <button type="button" class="w-full text-sm text-slate-300 hover:text-white transition-colors" @click="switchView('login')">
                    ← Volver a iniciar sesión
                </button>
            </form>

            <div v-if="view !== 'forgot'" class="my-6 flex items-center gap-3">
                <div class="flex-1 h-px bg-slate-700"></div>
                <span class="text-xs text-slate-500 uppercase tracking-wider">o</span>
                <div class="flex-1 h-px bg-slate-700"></div>
            </div>

            <button
                v-if="view !== 'forgot'"
                type="button"
                class="w-full inline-flex items-center justify-center gap-3 px-4 py-3 rounded-xl bg-white text-slate-800 font-semibold hover:bg-slate-100 transition-colors shadow"
                @click="continueWithGoogle"
            >
                <svg class="w-5 h-5" viewBox="0 0 48 48">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z" />
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z" />
                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z" />
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z" />
                </svg>
                Continuar con Google
            </button>
        </div>
    </div>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import { apiHeaders, refreshCsrfToken } from '../../composables/useAuth';
import FormField from './FormField.vue';

const props = defineProps({
    visible: { type: Boolean, default: false },
    initialMode: { type: String, default: 'login' },
});

const emit = defineEmits(['close']);

const view = ref(props.initialMode === 'register' ? 'register' : 'login');
const loading = ref(false);
const error = ref('');
const success = ref('');
const fieldErrors = ref({});

const loginForm = ref({ email: '', password: '', remember: true });
const registerForm = ref({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    accept_terms: false,
});
const forgotForm = ref({ email: '' });

const heading = computed(() => {
    if (view.value === 'login') return 'Bienvenido de vuelta';
    if (view.value === 'register') return 'Crea tu cuenta';
    return 'Recupera tu contraseña';
});

const subheading = computed(() => {
    if (view.value === 'login') return 'Ingresa con tu correo y contraseña.';
    if (view.value === 'register') return 'Empieza a constituir tu empresa en minutos.';
    return 'Ingresa el correo de tu cuenta.';
});

watch(
    () => props.visible,
    (open) => {
        if (open) {
            view.value = props.initialMode === 'register' ? 'register' : 'login';
            resetForms();
        }
    },
);

watch(
    () => props.initialMode,
    (mode) => {
        if (props.visible) {
            view.value = mode === 'register' ? 'register' : 'login';
        }
    },
);

function resetForms() {
    loginForm.value = { email: '', password: '', remember: true };
    registerForm.value = {
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        accept_terms: false,
    };
    forgotForm.value = { email: '' };
    error.value = '';
    success.value = '';
    fieldErrors.value = {};
}

function switchView(next) {
    view.value = next;
    error.value = '';
    success.value = '';
    fieldErrors.value = {};
}

function close() {
    emit('close');
}

function continueWithGoogle() {
    const mode = view.value === 'register' ? 'register' : 'login';
    window.location.href = `/auth/google/redirect?mode=${mode}`;
}

async function postJson(url, body) {
    await refreshCsrfToken();

    let response = await fetch(url, {
        method: 'POST',
        headers: apiHeaders(),
        credentials: 'include',
        body: JSON.stringify(body),
    });

    if (response.status === 419) {
        await refreshCsrfToken();
        response = await fetch(url, {
            method: 'POST',
            headers: apiHeaders(),
            credentials: 'include',
            body: JSON.stringify(body),
        });
    }

    const isJson = response.headers.get('content-type')?.includes('application/json');
    const data = isJson ? await response.json() : null;

    return { response, data };
}

function applyValidationErrors(data) {
    const errs = data?.errors || {};
    const normalized = {};
    for (const key of Object.keys(errs)) {
        normalized[key] = Array.isArray(errs[key]) ? errs[key][0] : errs[key];
    }
    fieldErrors.value = normalized;
    error.value = data?.message && Object.keys(normalized).length === 0 ? data.message : '';
}

async function handleLogin() {
    loading.value = true;
    error.value = '';
    success.value = '';
    fieldErrors.value = {};

    try {
        const { response, data } = await postJson('/auth/login', loginForm.value);

        if (response.ok && data?.success) {
            window.location.href = data.redirect || '/mi-cuenta';
            return;
        }

        if (response.status === 422) {
            applyValidationErrors(data);
        } else if (response.status === 429) {
            error.value = 'Demasiados intentos. Espera un momento antes de intentar nuevamente.';
        } else {
            error.value = data?.message || 'No fue posible iniciar sesión. Intenta de nuevo.';
        }
    } catch {
        error.value = 'Error de conexión. Intenta nuevamente.';
    } finally {
        loading.value = false;
    }
}

async function handleRegister() {
    loading.value = true;
    error.value = '';
    success.value = '';
    fieldErrors.value = {};

    try {
        const { response, data } = await postJson('/auth/register', registerForm.value);

        if (response.ok && data?.success) {
            window.location.href = data.redirect || '/mi-cuenta';
            return;
        }

        if (response.status === 422) {
            applyValidationErrors(data);
        } else if (response.status === 429) {
            error.value = 'Demasiados intentos. Espera un momento antes de intentar nuevamente.';
        } else {
            error.value = data?.message || 'No fue posible crear la cuenta. Intenta de nuevo.';
        }
    } catch {
        error.value = 'Error de conexión. Intenta nuevamente.';
    } finally {
        loading.value = false;
    }
}

async function handleForgot() {
    loading.value = true;
    error.value = '';
    success.value = '';
    fieldErrors.value = {};

    try {
        const { response, data } = await postJson('/auth/password/forgot', forgotForm.value);

        if (response.ok && data?.success) {
            success.value = data.message || 'Si el correo existe, te enviamos un enlace para restablecerla.';
            return;
        }

        if (response.status === 422) {
            applyValidationErrors(data);
        } else if (response.status === 429) {
            error.value = 'Demasiados intentos. Espera un momento antes de intentar nuevamente.';
        } else {
            error.value = data?.message || 'No fue posible enviar el correo. Intenta más tarde.';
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
