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
                <div class="absolute inset-0 bg-midnight-900/80 backdrop-blur-md" @click="close"></div>

                <div
                    ref="panelRef"
                    class="relative max-w-md w-full bg-white/[0.04] border border-white/10 rounded-3xl shadow-2xl shadow-black/40 overflow-hidden backdrop-blur-2xl modal-panel"
                >
                    <div class="absolute -top-24 -right-24 w-64 h-64 bg-gold-400/20 rounded-full blur-[100px] pointer-events-none"></div>
                    <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-rose-500/15 rounded-full blur-[100px] pointer-events-none"></div>

                    <div class="relative p-8">
                        <button
                            type="button"
                            class="absolute top-4 right-4 w-9 h-9 rounded-full flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10 transition-all"
                            @click="close"
                            aria-label="Cerrar"
                        >
                            <X class="w-4 h-4" :stroke-width="2.4" />
                        </button>

                        <div class="mb-7">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-gold-500 to-gold-400 flex items-center justify-center mb-4 shadow-lg shadow-gold-500/30">
                                <Shield class="w-6 h-6 text-midnight-900" :stroke-width="2.2" />
                            </div>
                            <h3 :id="titleId" class="text-2xl font-serif font-bold text-white tracking-tight">
                                Acceso administrativo
                            </h3>
                            <p class="text-slate-400 text-sm mt-1.5">Área restringida del panel interno.</p>
                        </div>

                        <Transition name="alert">
                            <div v-if="error" class="mb-4 p-3.5 bg-rose-500/10 border border-rose-500/30 rounded-xl flex gap-2.5">
                                <AlertCircle class="w-4 h-4 text-rose-300 flex-shrink-0 mt-0.5" />
                                <p class="text-rose-200 text-sm">{{ error }}</p>
                            </div>
                        </Transition>

                        <form @submit.prevent="handleLogin" class="space-y-4">
                            <div>
                                <label for="admin-email" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                                    Correo electrónico
                                </label>
                                <input
                                    id="admin-email"
                                    v-model="form.email"
                                    type="email"
                                    required
                                    autocomplete="email"
                                    data-autofocus
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-gold-400/60 focus:bg-white/10 transition-all"
                                    placeholder="admin@legalflow.com"
                                />
                            </div>

                            <div>
                                <label for="admin-password" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                                    Contraseña
                                </label>
                                <input
                                    id="admin-password"
                                    v-model="form.password"
                                    type="password"
                                    required
                                    autocomplete="current-password"
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-gold-400/60 focus:bg-white/10 transition-all"
                                    placeholder="••••••••"
                                />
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
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup>
import { AlertCircle, ArrowRight, Shield, X } from 'lucide-vue-next';
import { ref, toRef, watch } from 'vue';
import { apiHeaders, refreshCsrfToken } from '../../composables/useAuth';
import { useModalTrap } from '../../composables/useModalTrap';

const props = defineProps({ visible: { type: Boolean, default: false } });
const emit = defineEmits(['close']);

const form = ref({ email: '', password: '' });
const loading = ref(false);
const error = ref('');
const panelRef = ref(null);
const titleId = `admin-modal-title-${Math.random().toString(36).slice(2, 8)}`;

useModalTrap(toRef(props, 'visible'), panelRef, { onClose: close });

watch(() => props.visible, (open) => {
    if (!open) {
        form.value = { email: '', password: '' };
        error.value = '';
    }
});

function close() { emit('close'); }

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
            error.value = 'La sesión expiró. Recarga la página e intenta de nuevo.';
        } else if (data?.errors?.email) {
            error.value = data.errors.email[0];
        } else {
            error.value = data?.message || 'Error al iniciar sesión.';
        }
    } catch {
        error.value = 'Error de conexión. Intenta nuevamente.';
    } finally {
        loading.value = false;
    }
}
</script>

<style scoped>
.btn-gold {
    width: 100%;
    padding: 0.85rem 1.5rem;
    background: linear-gradient(135deg, #eac478 0%, #d4a84b 50%, #b8871a 100%);
    color: #0b1220;
    font-weight: 800;
    border-radius: 0.9rem;
    transition: transform 0.25s ease, box-shadow 0.25s ease, opacity 0.25s ease;
    box-shadow: 0 10px 30px -12px rgba(212, 168, 75, 0.5);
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

.alert-enter-active, .alert-leave-active { transition: all 0.25s ease; }
.alert-enter-from, .alert-leave-to { opacity: 0; transform: translateY(-4px); }
</style>
