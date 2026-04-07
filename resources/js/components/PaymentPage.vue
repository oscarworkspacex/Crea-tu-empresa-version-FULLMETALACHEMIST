<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 font-sans">
        <nav class="bg-white border-b border-slate-200 shadow-sm">
            <div class="max-w-4xl mx-auto px-6 h-16 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="relative w-8 h-8 flex items-center justify-center">
                        <div class="absolute inset-0 bg-gradient-to-tr from-amber-500 to-amber-400 rounded-lg"></div>
                        <span class="relative text-slate-900 font-serif font-bold text-sm">L</span>
                    </div>
                    <span class="text-lg font-serif font-bold text-slate-900 tracking-tight">Legal Flow</span>
                </div>
                <a
                    href="/iniciar-sesion"
                    class="text-sm text-slate-500 hover:text-slate-700 transition-colors flex items-center gap-1"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Volver al formulario
                </a>
            </div>
        </nav>

        <!-- Step indicator -->
        <div class="max-w-2xl mx-auto px-6 pt-8">
            <div class="flex items-center justify-center gap-0">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <span class="text-sm font-medium text-emerald-700">Formulario</span>
                </div>
                <div class="w-12 h-px bg-slate-300 mx-2"></div>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-amber-500 flex items-center justify-center">
                        <span class="text-white font-bold text-sm">2</span>
                    </div>
                    <span class="text-sm font-semibold text-amber-700">Pago</span>
                </div>
                <div class="w-12 h-px bg-slate-300 mx-2"></div>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center">
                        <span class="text-slate-500 font-bold text-sm">3</span>
                    </div>
                    <span class="text-sm font-medium text-slate-400">Confirmación</span>
                </div>
            </div>
        </div>

        <main class="max-w-2xl mx-auto px-6 py-8">
            <!-- Loading state -->
            <div v-if="loading" class="space-y-4">
                <div class="text-center mb-8">
                    <div class="w-10 h-10 mx-auto border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
                    <p class="mt-4 text-sm text-slate-500">Cargando información de pago...</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="bg-slate-900 px-6 py-4"><div class="h-5 bg-slate-700 rounded w-2/3 animate-pulse"></div></div>
                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div><div class="h-3 bg-slate-100 rounded w-1/2 animate-pulse mb-2"></div><div class="h-4 bg-slate-100 rounded w-3/4 animate-pulse"></div></div>
                            <div><div class="h-3 bg-slate-100 rounded w-1/2 animate-pulse mb-2"></div><div class="h-4 bg-slate-100 rounded w-3/4 animate-pulse"></div></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Error state -->
            <div v-else-if="error" class="text-center py-20">
                <div class="w-16 h-16 mx-auto mb-4 bg-rose-100 rounded-full flex items-center justify-center">
                    <svg class="w-8 h-8 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>
                </div>
                <h2 class="text-xl font-bold text-slate-900">No se pudo cargar la información</h2>
                <p class="mt-2 text-sm text-slate-500">{{ error }}</p>
                <a href="/iniciar-sesion" class="inline-block mt-6 px-6 py-2.5 bg-slate-900 text-white rounded-xl text-sm font-medium hover:bg-slate-800 transition-colors">
                    Volver al formulario
                </a>
            </div>

            <!-- Already paid -->
            <div v-else-if="alreadyPaid" class="text-center py-20">
                <div class="w-16 h-16 mx-auto mb-4 bg-emerald-100 rounded-full flex items-center justify-center">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h2 class="text-xl font-bold text-slate-900">Pago ya registrado</h2>
                <p class="mt-2 text-sm text-slate-500">Este formulario ya cuenta con un pago registrado.</p>
                <a href="/mi-cuenta/solicitudes" class="inline-block mt-6 px-6 py-2.5 bg-slate-900 text-white rounded-xl text-sm font-medium hover:bg-slate-800 transition-colors">
                    Ver mi solicitud
                </a>
            </div>

            <!-- Payment summary -->
            <template v-else>
                <div class="text-center mb-8">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold mb-4">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Pago seguro
                    </div>
                    <h1 class="text-2xl lg:text-3xl font-serif font-bold text-slate-900">Resumen de pago</h1>
                    <p class="mt-2 text-sm text-slate-500">Revisa los detalles antes de proceder al pago</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="bg-slate-900 text-white px-6 py-4">
                        <h2 class="font-bold text-lg">{{ paymentData.payment.description }}</h2>
                        <p class="text-slate-300 text-sm mt-0.5">Legal Flow — Servicios legales empresariales</p>
                    </div>

                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Denominación</p>
                                <p class="mt-1 text-sm font-medium text-slate-900">
                                    {{ paymentData.submission.company_names.join(', ') || 'No especificado' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tipo de sociedad</p>
                                <p class="mt-1 text-sm font-medium text-slate-900">
                                    {{ societyTypeLabel }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Capital social</p>
                                <p class="mt-1 text-sm font-medium text-slate-900">
                                    ${{ Number(paymentData.submission.capital_total || 0).toLocaleString('es-MX') }} MXN
                                </p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Integrantes</p>
                                <p class="mt-1 text-sm font-medium text-slate-900">
                                    {{ paymentData.submission.socios_count }} socio(s)
                                </p>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 pt-4 mt-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-slate-500">Servicio</span>
                                <span class="text-sm text-slate-700">{{ paymentData.payment.description }}</span>
                            </div>
                            <div class="flex items-center justify-between mt-3 pt-3 border-t border-slate-100">
                                <span class="text-base font-bold text-slate-900">Total a pagar</span>
                                <span class="text-2xl font-bold text-slate-900">
                                    ${{ Number(paymentData.payment.amount).toLocaleString('es-MX', { minimumFractionDigits: 2 }) }}
                                    <span class="text-sm font-medium text-slate-500 ml-1">{{ paymentData.payment.currency }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 border-t border-slate-200 px-6 py-5">
                        <button
                            type="button"
                            :disabled="creatingPreference"
                            @click="handlePayment"
                            class="w-full flex items-center justify-center gap-3 py-3.5 px-6 rounded-xl bg-[#009ee3] text-white font-bold text-base hover:bg-[#0087c9] transition-all duration-200 shadow-lg shadow-[#009ee3]/20 hover:shadow-xl hover:shadow-[#009ee3]/30 disabled:opacity-60 disabled:cursor-not-allowed disabled:hover:bg-[#009ee3] disabled:hover:shadow-lg"
                        >
                            <template v-if="creatingPreference">
                                <div class="w-5 h-5 border-2 border-white/40 border-t-white rounded-full animate-spin"></div>
                                Preparando pago seguro...
                            </template>
                            <template v-else>
                                <svg class="w-6 h-6" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="48" height="48" rx="8" fill="white" fill-opacity="0.15"/>
                                    <path d="M34.5 20.5C34.5 15.5 30.5 11.5 25.5 11.5H14.5V36.5H20V29.5H25.5C30.5 29.5 34.5 25.5 34.5 20.5ZM25.5 24.5H20V16.5H25.5C27.7 16.5 29.5 18.3 29.5 20.5C29.5 22.7 27.7 24.5 25.5 24.5Z" fill="white"/>
                                </svg>
                                Pagar con Mercado Pago
                            </template>
                        </button>

                        <p v-if="preferenceError" class="text-center text-xs text-rose-500 mt-3">
                            {{ preferenceError }}
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-4 text-xs text-slate-400">
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <span>Conexión cifrada SSL</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        <span>Pago procesado por Mercado Pago</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>No almacenamos datos de pago</span>
                    </div>
                </div>
            </template>
        </main>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { apiHeaders } from '../composables/useAuth';

const SOCIETY_LABELS = {
    sa: 'Sociedad Anónima (S.A.)',
    sacv: 'S.A. de C.V.',
    sapi: 'S.A.P.I.',
    sapicv: 'S.A.P.I. de C.V.',
    srl: 'S. de R.L.',
    srlcv: 'S. de R.L. de C.V.',
    sc: 'Sociedad Civil (S.C.)',
    ac: 'Asociación Civil (A.C.)',
};

const loading = ref(true);
const error = ref('');
const alreadyPaid = ref(false);
const paymentData = ref(null);
const creatingPreference = ref(false);
const preferenceError = ref('');

const societyTypeLabel = computed(() => {
    if (!paymentData.value) return '';
    return SOCIETY_LABELS[paymentData.value.submission.society_type] || paymentData.value.submission.society_type || 'No especificado';
});

function getSubmissionId() {
    try {
        const id = sessionStorage.getItem('pending_payment_submission_id');
        return id ? parseInt(id, 10) : null;
    } catch {
        return null;
    }
}

async function loadPaymentData() {
    const submissionId = getSubmissionId();

    if (!submissionId) {
        error.value = 'No se encontró información de la solicitud. Vuelve al formulario e inténtalo de nuevo.';
        loading.value = false;
        return;
    }

    try {
        const res = await fetch(`/api/payment/${submissionId}`, {
            headers: apiHeaders(),
        });

        if (res.status === 403) {
            error.value = 'No tienes permisos para ver esta información de pago.';
            return;
        }

        if (!res.ok) {
            error.value = 'No se pudo cargar la información de pago. Inténtalo de nuevo.';
            return;
        }

        const data = await res.json();

        if (data.already_paid) {
            alreadyPaid.value = true;
            return;
        }

        paymentData.value = data;
    } catch {
        error.value = 'Error de conexión. Verifica tu internet e inténtalo de nuevo.';
    } finally {
        loading.value = false;
    }
}

async function handlePayment() {
    const submissionId = getSubmissionId();
    if (!submissionId || creatingPreference.value) return;

    creatingPreference.value = true;
    preferenceError.value = '';

    try {
        const res = await fetch(`/api/payment/${submissionId}/preference`, {
            method: 'POST',
            headers: apiHeaders(),
        });

        const data = await res.json();

        if (!res.ok) {
            preferenceError.value = data.error || 'Error al crear la sesión de pago. Inténtalo de nuevo.';
            return;
        }

        if (data.init_point) {
            window.location.href = data.init_point;
        } else {
            preferenceError.value = 'No se recibió el enlace de pago. Contacta al administrador.';
        }
    } catch {
        preferenceError.value = 'Error de conexión al procesar el pago. Inténtalo de nuevo.';
    } finally {
        creatingPreference.value = false;
    }
}

onMounted(loadPaymentData);
</script>
