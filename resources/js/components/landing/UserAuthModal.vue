<template>
    <Teleport to="body">
        <Transition name="modal">
            <div
                v-if="visible"
                class="fixed inset-0 z-[9999] flex items-center justify-center p-4"
                role="dialog"
                aria-modal="true"
                :aria-labelledby="titleId"
            >
                <!-- Backdrop -->
                <div
                    class="absolute inset-0 bg-midnight-900/80 backdrop-blur-md"
                    @click="close"
                ></div>

                <!-- Panel -->
                <div
                    ref="panelRef"
                    class="relative max-w-md w-full bg-white/[0.04] border border-white/10 rounded-3xl shadow-2xl shadow-black/40 overflow-hidden backdrop-blur-2xl modal-panel"
                >
                    <!-- Ambient glow -->
                    <div class="absolute -top-24 -right-24 w-64 h-64 bg-gold-400/20 rounded-full blur-[100px] pointer-events-none"></div>
                    <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-indigo-500/20 rounded-full blur-[100px] pointer-events-none"></div>

                    <div class="relative p-8">
                        <button
                            type="button"
                            class="absolute top-4 right-4 w-9 h-9 rounded-full flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10 transition-all"
                            @click="close"
                            aria-label="Cerrar"
                        >
                            <X class="w-4 h-4" :stroke-width="2.4" />
                        </button>

                        <!-- Tabs -->
                        <div
                            v-if="view !== 'forgot'"
                            class="mb-7 relative grid grid-cols-2 p-1.5 bg-white/5 rounded-2xl border border-white/10"
                        >
                            <div
                                class="absolute top-1.5 bottom-1.5 w-[calc(50%-0.375rem)] bg-gradient-to-br from-gold-500 to-gold-400 rounded-xl shadow-lg shadow-gold-500/30 transition-transform duration-500 ease-[cubic-bezier(0.65,0,0.35,1)]"
                                :style="{ transform: view === 'register' ? 'translateX(calc(100% + 0.75rem))' : 'translateX(0)' }"
                            ></div>
                            <button
                                type="button"
                                class="relative py-2.5 text-sm font-bold rounded-xl transition-colors z-10"
                                :class="view === 'login' ? 'text-midnight-900' : 'text-slate-300 hover:text-white'"
                                @click="switchView('login')"
                            >
                                Iniciar sesión
                            </button>
                            <button
                                type="button"
                                class="relative py-2.5 text-sm font-bold rounded-xl transition-colors z-10"
                                :class="view === 'register' ? 'text-midnight-900' : 'text-slate-300 hover:text-white'"
                                @click="switchView('register')"
                            >
                                Crear cuenta
                            </button>
                        </div>

                        <!-- Heading -->
                        <div class="mb-6">
                            <h3 :id="titleId" class="text-[1.6rem] font-serif font-bold text-white leading-tight tracking-tight">
                                {{ heading }}
                            </h3>
                            <p class="text-slate-400 text-sm mt-1">{{ subheading }}</p>
                        </div>

                        <Transition name="alert">
                            <div v-if="error" class="mb-4 p-3.5 bg-rose-500/10 border border-rose-500/30 rounded-xl flex gap-2.5">
                                <AlertCircle class="w-4 h-4 text-rose-300 flex-shrink-0 mt-0.5" />
                                <p class="text-rose-200 text-sm">{{ error }}</p>
                            </div>
                        </Transition>

                        <Transition name="alert">
                            <div v-if="success" class="mb-4 p-3.5 bg-emerald-500/10 border border-emerald-500/30 rounded-xl flex gap-2.5">
                                <CheckCircle2 class="w-4 h-4 text-emerald-300 flex-shrink-0 mt-0.5" />
                                <p class="text-emerald-200 text-sm">{{ success }}</p>
                            </div>
                        </Transition>

                        <!-- Forms -->
                        <Transition name="form-fade" mode="out-in">
                            <form v-if="view === 'login'" key="login" @submit.prevent="handleLogin" class="space-y-4" novalidate>
                                <InputField
                                    id="login-email"
                                    v-model="loginForm.email"
                                    label="Correo electrónico"
                                    type="email"
                                    autocomplete="email"
                                    placeholder="tucorreo@ejemplo.com"
                                    :error="fieldErrors.email"
                                    data-autofocus
                                />
                                <InputField
                                    id="login-password"
                                    v-model="loginForm.password"
                                    label="Contraseña"
                                    type="password"
                                    autocomplete="current-password"
                                    placeholder="••••••••"
                                    :error="fieldErrors.password"
                                />

                                <div class="flex items-center justify-between text-sm">
                                    <label class="inline-flex items-center gap-2 text-slate-300 select-none cursor-pointer">
                                        <input
                                            v-model="loginForm.remember"
                                            type="checkbox"
                                            class="rounded border-white/20 bg-white/10 text-gold-500 focus:ring-gold-500 focus:ring-offset-0 focus:ring-offset-transparent"
                                        />
                                        <span>Recordarme</span>
                                    </label>
                                    <button type="button" class="text-gold-300 hover:text-gold-200 font-semibold transition-colors" @click="switchView('forgot')">
                                        ¿Olvidaste tu contraseña?
                                    </button>
                                </div>

                                <button type="submit" :disabled="loading" class="btn-gold">
                                    <span v-if="!loading" class="flex items-center justify-center gap-2">
                                        Iniciar sesión <ArrowRight class="w-4 h-4" />
                                    </span>
                                    <span v-else class="flex items-center justify-center gap-2">
                                        <span class="w-4 h-4 border-2 border-midnight-900/30 border-t-midnight-900 rounded-full animate-spin"></span>
                                        Validando…
                                    </span>
                                </button>
                            </form>

                            <form v-else-if="view === 'register'" key="register" @submit.prevent="handleRegister" class="space-y-4" novalidate>
                                <InputField
                                    id="reg-name"
                                    v-model="registerForm.name"
                                    label="Nombre completo"
                                    autocomplete="name"
                                    placeholder="Tu nombre"
                                    :error="fieldErrors.name"
                                    data-autofocus
                                />
                                <InputField
                                    id="reg-email"
                                    v-model="registerForm.email"
                                    label="Correo electrónico"
                                    type="email"
                                    autocomplete="email"
                                    placeholder="tucorreo@ejemplo.com"
                                    :error="fieldErrors.email"
                                />
                                <InputField
                                    id="reg-password"
                                    v-model="registerForm.password"
                                    label="Contraseña"
                                    type="password"
                                    autocomplete="new-password"
                                    placeholder="Mín. 8 caracteres, una mayúscula y un número"
                                    :error="fieldErrors.password"
                                />
                                <InputField
                                    id="reg-password-confirm"
                                    v-model="registerForm.password_confirmation"
                                    label="Confirmar contraseña"
                                    type="password"
                                    autocomplete="new-password"
                                    placeholder="••••••••"
                                />

                                <label class="flex items-start gap-2.5 text-sm text-slate-300 select-none cursor-pointer">
                                    <input
                                        v-model="registerForm.accept_terms"
                                        type="checkbox"
                                        class="mt-0.5 rounded border-white/20 bg-white/10 text-gold-500 focus:ring-gold-500 focus:ring-offset-0"
                                    />
                                    <span>
                                        Acepto el
                                        <a href="/aviso-de-privacidad" target="_blank" class="text-gold-300 hover:text-gold-200 underline font-semibold">aviso de privacidad</a>.
                                    </span>
                                </label>
                                <p v-if="fieldErrors.accept_terms" class="text-xs text-rose-300 -mt-2">{{ fieldErrors.accept_terms }}</p>

                                <button type="submit" :disabled="loading" class="btn-gold">
                                    <span v-if="!loading" class="flex items-center justify-center gap-2">
                                        Crear cuenta <ArrowRight class="w-4 h-4" />
                                    </span>
                                    <span v-else class="flex items-center justify-center gap-2">
                                        <span class="w-4 h-4 border-2 border-midnight-900/30 border-t-midnight-900 rounded-full animate-spin"></span>
                                        Creando…
                                    </span>
                                </button>
                            </form>

                            <form v-else-if="view === 'forgot'" key="forgot" @submit.prevent="handleForgot" class="space-y-4" novalidate>
                                <p class="text-slate-300 text-sm">
                                    Te enviaremos un enlace a tu correo para crear una nueva contraseña.
                                </p>
                                <InputField
                                    id="forgot-email"
                                    v-model="forgotForm.email"
                                    label="Correo electrónico"
                                    type="email"
                                    autocomplete="email"
                                    placeholder="tucorreo@ejemplo.com"
                                    :error="fieldErrors.email"
                                    data-autofocus
                                />

                                <button type="submit" :disabled="loading" class="btn-gold">
                                    <span v-if="!loading">Enviar enlace</span>
                                    <span v-else class="flex items-center justify-center gap-2">
                                        <span class="w-4 h-4 border-2 border-midnight-900/30 border-t-midnight-900 rounded-full animate-spin"></span>
                                        Enviando…
                                    </span>
                                </button>

                                <button type="button" class="w-full text-sm text-slate-300 hover:text-white transition-colors flex items-center justify-center gap-1.5 pt-1" @click="switchView('login')">
                                    <ArrowLeft class="w-3.5 h-3.5" /> Volver a iniciar sesión
                                </button>
                            </form>
                        </Transition>

                        <!-- Google -->
                        <div v-if="view !== 'forgot'">
                            <div class="my-6 flex items-center gap-3">
                                <div class="flex-1 h-px bg-white/10"></div>
                                <span class="text-[10px] text-slate-500 uppercase tracking-[0.25em] font-bold">o continúa con</span>
                                <div class="flex-1 h-px bg-white/10"></div>
                            </div>

                            <button
                                type="button"
                                class="w-full inline-flex items-center justify-center gap-3 px-4 py-3 rounded-xl bg-white text-slate-800 font-semibold hover:bg-slate-50 transition-all shadow-lg shadow-black/20 hover:shadow-xl hover:-translate-y-0.5"
                                @click="continueWithGoogle"
                            >
                                <svg class="w-5 h-5" viewBox="0 0 48 48" aria-hidden="true">
                                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z" />
                                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z" />
                                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z" />
                                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z" />
                                </svg>
                                Continuar con Google
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup>
import { AlertCircle, ArrowLeft, ArrowRight, CheckCircle2, X } from 'lucide-vue-next';
import { computed, h, ref, toRef, watch } from 'vue';
import { apiHeaders, refreshCsrfToken } from '../../composables/useAuth';
import { useModalTrap } from '../../composables/useModalTrap';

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
const panelRef = ref(null);
const titleId = `auth-modal-title-${Math.random().toString(36).slice(2, 8)}`;

const loginForm = ref({ email: '', password: '', remember: true });
const registerForm = ref({
    name: '', email: '', password: '', password_confirmation: '', accept_terms: false,
});
const forgotForm = ref({ email: '' });

const heading = computed(() => {
    if (view.value === 'login') return 'Bienvenido de vuelta';
    if (view.value === 'register') return 'Crea tu cuenta';
    return 'Recupera tu contraseña';
});

const subheading = computed(() => {
    if (view.value === 'login') return 'Ingresa para seguir con tu empresa.';
    if (view.value === 'register') return 'Empieza a construir tu empresa en minutos.';
    return 'Ingresa el correo de tu cuenta.';
});

useModalTrap(toRef(props, 'visible'), panelRef, { onClose: close });

watch(() => props.visible, (open) => {
    if (open) {
        view.value = props.initialMode === 'register' ? 'register' : 'login';
        resetForms();
    }
});

watch(() => props.initialMode, (mode) => {
    if (props.visible) view.value = mode === 'register' ? 'register' : 'login';
});

function resetForms() {
    loginForm.value = { email: '', password: '', remember: true };
    registerForm.value = { name: '', email: '', password: '', password_confirmation: '', accept_terms: false };
    forgotForm.value = { email: '' };
    error.value = ''; success.value = ''; fieldErrors.value = {};
}

function switchView(next) {
    view.value = next;
    error.value = ''; success.value = ''; fieldErrors.value = {};
}

function close() { emit('close'); }

function continueWithGoogle() {
    const mode = view.value === 'register' ? 'register' : 'login';
    window.location.href = `/auth/google/redirect?mode=${mode}`;
}

async function postJson(url, body) {
    await refreshCsrfToken();
    let response = await fetch(url, {
        method: 'POST', headers: apiHeaders(), credentials: 'include', body: JSON.stringify(body),
    });
    if (response.status === 419) {
        await refreshCsrfToken();
        response = await fetch(url, {
            method: 'POST', headers: apiHeaders(), credentials: 'include', body: JSON.stringify(body),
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
    loading.value = true; error.value = ''; success.value = ''; fieldErrors.value = {};
    try {
        const { response, data } = await postJson('/auth/login', loginForm.value);
        if (response.ok && data?.success) { window.location.href = data.redirect || '/mi-cuenta'; return; }
        if (response.status === 422) applyValidationErrors(data);
        else if (response.status === 429) error.value = 'Demasiados intentos. Espera un momento.';
        else error.value = data?.message || 'No pudimos iniciar sesión. Intenta otra vez.';
    } catch { error.value = 'Error de conexión. Intenta de nuevo.'; }
    finally { loading.value = false; }
}

async function handleRegister() {
    loading.value = true; error.value = ''; success.value = ''; fieldErrors.value = {};
    try {
        const { response, data } = await postJson('/auth/register', registerForm.value);
        if (response.ok && data?.success) { window.location.href = data.redirect || '/mi-cuenta'; return; }
        if (response.status === 422) applyValidationErrors(data);
        else if (response.status === 429) error.value = 'Demasiados intentos. Espera un momento.';
        else error.value = data?.message || 'No pudimos crear la cuenta. Intenta otra vez.';
    } catch { error.value = 'Error de conexión. Intenta de nuevo.'; }
    finally { loading.value = false; }
}

async function handleForgot() {
    loading.value = true; error.value = ''; success.value = ''; fieldErrors.value = {};
    try {
        const { response, data } = await postJson('/auth/password/forgot', forgotForm.value);
        if (response.ok && data?.success) {
            success.value = data.message || 'Si el correo existe, te enviamos un enlace para crear una nueva contraseña.';
            return;
        }
        if (response.status === 422) applyValidationErrors(data);
        else if (response.status === 429) error.value = 'Demasiados intentos. Espera un momento.';
        else error.value = data?.message || 'No pudimos enviar el correo. Intenta más tarde.';
    } catch { error.value = 'Error de conexión. Intenta de nuevo.'; }
    finally { loading.value = false; }
}

const InputField = {
    props: {
        id: String, modelValue: String, label: String, type: { type: String, default: 'text' },
        autocomplete: String, placeholder: String, error: String,
    },
    emits: ['update:modelValue'],
    inheritAttrs: false,
    setup(p, { emit: e, attrs }) {
        return () => h('div', null, [
            h('label', { for: p.id, class: 'block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2' }, p.label),
            h('input', {
                id: p.id, type: p.type, autocomplete: p.autocomplete, placeholder: p.placeholder,
                value: p.modelValue,
                onInput: (ev) => e('update:modelValue', ev.target.value),
                class: [
                    'w-full px-4 py-3 bg-white/5 border rounded-xl text-white placeholder-slate-500',
                    'focus:outline-none focus:bg-white/10 transition-all',
                    p.error ? 'border-rose-500/50 focus:border-rose-400' : 'border-white/10 focus:border-gold-400/60',
                ],
                ...attrs,
            }),
            p.error ? h('p', { class: 'mt-1.5 text-xs text-rose-300' }, p.error) : null,
        ]);
    },
};
</script>

<style scoped>
.btn-gold {
    width: 100%;
    padding: 0.85rem 1.5rem;
    background: linear-gradient(135deg, #eac478 0%, #d4a84b 50%, #b8871a 100%);
    color: #0b1220;
    font-weight: 800;
    letter-spacing: 0.01em;
    border-radius: 0.9rem;
    transition: transform 0.25s ease, box-shadow 0.25s ease, opacity 0.25s ease;
    box-shadow: 0 10px 30px -12px rgba(212, 168, 75, 0.5);
    position: relative;
    overflow: hidden;
}
.btn-gold:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 14px 34px -10px rgba(212, 168, 75, 0.65);
}
.btn-gold:disabled { opacity: 0.65; cursor: not-allowed; }

.modal-enter-active, .modal-leave-active { transition: opacity 0.3s ease; }
.modal-enter-from, .modal-leave-to { opacity: 0; }
.modal-enter-active .modal-panel, .modal-leave-active .modal-panel { transition: all 0.4s cubic-bezier(0.65, 0, 0.35, 1); }
.modal-enter-from .modal-panel { transform: translateY(16px) scale(0.98); opacity: 0; }
.modal-leave-to .modal-panel { transform: translateY(8px) scale(0.98); opacity: 0; }

.form-fade-enter-active, .form-fade-leave-active { transition: all 0.25s ease; }
.form-fade-enter-from { opacity: 0; transform: translateX(12px); }
.form-fade-leave-to { opacity: 0; transform: translateX(-12px); }

.alert-enter-active, .alert-leave-active { transition: all 0.25s ease; }
.alert-enter-from, .alert-leave-to { opacity: 0; transform: translateY(-4px); }
</style>
