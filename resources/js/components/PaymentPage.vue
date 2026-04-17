<template>
    <div class="min-h-screen bg-canvas-100 font-sans antialiased">
        <!-- Nav -->
        <nav class="bg-white/85 backdrop-blur-xl border-b border-slate-200/70 sticky top-0 z-40">
            <div class="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8 h-[72px] flex items-center justify-between">
                <router-link to="/" class="flex items-center gap-2.5">
                    <img :src="logo" alt="Legal Flow" class="h-8 w-auto" />
                </router-link>
                <router-link
                    to="/mi-cuenta/solicitudes"
                    class="inline-flex items-center gap-1.5 text-sm text-slate-600 hover:text-slate-900 transition-colors"
                >
                    <ArrowLeft class="w-4 h-4" />
                    Volver
                </router-link>
            </div>
        </nav>

        <!-- Step indicator -->
        <div class="max-w-3xl mx-auto px-6 pt-8">
            <div class="flex items-center justify-center">
                <template v-for="(step, i) in steps" :key="step.id">
                    <div class="flex items-center gap-2">
                        <div
                            class="w-8 h-8 rounded-full flex items-center justify-center transition-all duration-500"
                            :class="stepCircle(step.id)"
                        >
                            <Check v-if="step.id < currentStep" class="w-4 h-4" :stroke-width="2.8" />
                            <span v-else class="text-xs font-bold">{{ step.id }}</span>
                        </div>
                        <span
                            class="text-sm font-medium transition-colors"
                            :class="step.id === currentStep ? 'text-slate-900' : step.id < currentStep ? 'text-slate-600' : 'text-slate-400'"
                        >{{ step.label }}</span>
                    </div>
                    <div v-if="i < steps.length - 1" class="w-10 h-px bg-slate-300 mx-3 hidden sm:block"></div>
                </template>
            </div>
        </div>

        <main class="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8 py-10">
            <!-- Loading -->
            <div v-if="loading" class="grid lg:grid-cols-[1.4fr_1fr] gap-6">
                <div class="bg-white rounded-3xl border border-slate-200 p-8 space-y-4">
                    <BaseSkeleton height="1rem" width="30%" />
                    <BaseSkeleton height="2rem" width="70%" />
                    <div class="grid grid-cols-2 gap-4 pt-4">
                        <BaseSkeleton height="3rem" v-for="i in 4" :key="i" />
                    </div>
                </div>
                <div class="bg-white rounded-3xl border border-slate-200 p-8 space-y-4">
                    <BaseSkeleton height="1rem" width="40%" />
                    <BaseSkeleton height="3rem" width="60%" />
                    <BaseSkeleton height="3rem" width="100%" class="mt-6" />
                </div>
            </div>

            <!-- Error -->
            <div v-else-if="error" class="max-w-lg mx-auto text-center py-20">
                <div class="w-16 h-16 mx-auto mb-5 rounded-2xl bg-rose-100 flex items-center justify-center">
                    <AlertTriangle class="w-8 h-8 text-rose-500" :stroke-width="2" />
                </div>
                <h2 class="text-2xl font-serif font-bold text-slate-900">No pudimos cargar el pago</h2>
                <p class="mt-3 text-slate-600">{{ error }}</p>
                <BaseButton tag="router-link" to="/crear-empresa" variant="dark" size="md" class="mt-6">
                    Volver al formulario
                </BaseButton>
            </div>

            <!-- Already paid -->
            <div v-else-if="alreadyPaid" class="max-w-lg mx-auto text-center py-20">
                <div class="w-16 h-16 mx-auto mb-5 rounded-2xl bg-emerald-100 flex items-center justify-center">
                    <CheckCircle2 class="w-8 h-8 text-emerald-600" :stroke-width="2" />
                </div>
                <h2 class="text-2xl font-serif font-bold text-slate-900">Pago ya registrado</h2>
                <p class="mt-3 text-slate-600">Esta solicitud ya tiene un pago confirmado.</p>
                <BaseButton tag="router-link" to="/mi-cuenta/solicitudes" variant="dark" size="md" class="mt-6">
                    Ver mi solicitud
                </BaseButton>
            </div>

            <!-- Checkout layout -->
            <div v-else class="grid lg:grid-cols-[1.3fr_1fr] gap-6 lg:gap-8 items-start">
                <!-- Left: summary -->
                <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm">
                    <div class="inline-flex items-center gap-1.5 rounded-full bg-gold-50 text-gold-700 px-3 py-1 text-xs font-bold uppercase tracking-wider mb-4">
                        <Sparkles class="w-3 h-3" />
                        Resumen
                    </div>
                    <h1 class="text-2xl lg:text-3xl font-serif font-bold text-slate-900 leading-tight">
                        {{ paymentData.payment.description }}
                    </h1>
                    <p class="text-sm text-slate-500 mt-2">Servicios de constitución y gestión de tu empresa.</p>

                    <div class="mt-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <SummaryField label="Denominación"     :value="companyName" />
                        <SummaryField label="Tipo de sociedad" :value="societyTypeLabel" />
                        <SummaryField label="Capital social"   :value="formattedCapital" />
                        <SummaryField label="Integrantes"      :value="`${paymentData.submission.socios_count} socio(s)`" />
                    </div>
                </div>

                <!-- Right: total + pay -->
                <div class="bg-gradient-to-br from-midnight-800 via-midnight-700 to-midnight-900 text-white rounded-3xl p-7 lg:p-8 shadow-xl shadow-midnight-900/30 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-gold-500/20 rounded-full blur-[80px]"></div>
                    <div class="relative">
                        <div class="text-xs uppercase tracking-[0.2em] text-gold-300 font-bold mb-3">Total a pagar</div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-4xl lg:text-5xl font-bold tracking-tight">
                                {{ formattedAmount }}
                            </span>
                            <span class="text-slate-400 text-sm">{{ paymentData.payment.currency }}</span>
                        </div>
                        <p class="text-slate-400 text-sm mt-3">Pago único. Sin cuotas posteriores.</p>

                        <button
                            type="button"
                            :disabled="creatingPreference"
                            @click="handlePayment"
                            class="mt-8 w-full flex items-center justify-center gap-3 py-4 px-6 rounded-2xl bg-[#009ee3] text-white font-bold text-base hover:bg-[#0088c2] transition-all duration-300 shadow-lg shadow-[#009ee3]/30 hover:shadow-xl hover:shadow-[#009ee3]/40 disabled:opacity-70 disabled:cursor-not-allowed group"
                        >
                            <template v-if="creatingPreference">
                                <span class="inline-block w-5 h-5 border-2 border-white/40 border-t-white rounded-full animate-spin"></span>
                                Preparando tu pago seguro…
                            </template>
                            <template v-else>
                                <CreditCard class="w-5 h-5" :stroke-width="2.2" />
                                Pagar con Mercado Pago
                                <ArrowRight class="w-5 h-5 group-hover:translate-x-1 transition-transform" />
                            </template>
                        </button>

                        <p v-if="preferenceError" class="mt-3 text-center text-xs text-rose-300">{{ preferenceError }}</p>

                        <div class="mt-6 space-y-2 text-xs text-slate-400">
                            <div class="flex items-center gap-2"><Lock       class="w-3.5 h-3.5 text-emerald-400" />Conexión cifrada SSL</div>
                            <div class="flex items-center gap-2"><ShieldCheck class="w-3.5 h-3.5 text-emerald-400" />Procesado por Mercado Pago</div>
                            <div class="flex items-center gap-2"><CheckCircle2 class="w-3.5 h-3.5 text-emerald-400" />No almacenamos datos de tu tarjeta</div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

<script setup>
import { AlertTriangle, ArrowLeft, ArrowRight, Check, CheckCircle2, CreditCard, Lock, ShieldCheck, Sparkles } from 'lucide-vue-next';
import { computed, h, onMounted, ref } from 'vue';
import logo from '../../images/legal-flow-logo.svg';
import { apiHeaders } from '../composables/useAuth';
import { useToast } from '../composables/useToast';
import BaseButton from './ui/BaseButton.vue';
import BaseSkeleton from './ui/BaseSkeleton.vue';

const toast = useToast();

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

const steps = [
    { id: 1, label: 'Formulario' },
    { id: 2, label: 'Pago' },
    { id: 3, label: 'Confirmación' },
];
const currentStep = 2;

const loading = ref(true);
const error = ref('');
const alreadyPaid = ref(false);
const paymentData = ref(null);
const creatingPreference = ref(false);
const preferenceError = ref('');

const societyTypeLabel = computed(() => {
    if (!paymentData.value) return '';
    const raw = paymentData.value.submission.society_type;
    return SOCIETY_LABELS[raw] || raw || 'No especificado';
});

const companyName = computed(() => paymentData.value?.submission.company_names.join(', ') || 'No especificado');

const formattedCapital = computed(() => {
    const val = Number(paymentData.value?.submission.capital_total || 0);
    return new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN', maximumFractionDigits: 0 }).format(val);
});

const formattedAmount = computed(() => {
    const val = Number(paymentData.value?.payment.amount || 0);
    return new Intl.NumberFormat('es-MX', { style: 'currency', currency: paymentData.value?.payment.currency || 'MXN', maximumFractionDigits: 0 }).format(val);
});

function stepCircle(id) {
    if (id < currentStep) return 'bg-emerald-500 text-white shadow-md shadow-emerald-500/30';
    if (id === currentStep) return 'bg-gradient-to-br from-indigo-600 to-cyan-500 text-white shadow-md shadow-blue-600/30 ring-4 ring-blue-500/15';
    return 'bg-slate-200 text-slate-500';
}

function getSubmissionId() {
    try {
        const id = sessionStorage.getItem('pending_payment_submission_id');
        return id ? parseInt(id, 10) : null;
    } catch { return null; }
}

async function loadPaymentData() {
    const submissionId = getSubmissionId();
    if (!submissionId) {
        error.value = 'No encontramos tu solicitud. Vuelve al formulario e intenta otra vez.';
        loading.value = false;
        return;
    }

    try {
        const res = await fetch(`/api/payment/${submissionId}`, { headers: apiHeaders() });
        if (res.status === 403) { error.value = 'No tienes permisos para ver este pago.'; return; }
        if (!res.ok) { error.value = 'No pudimos cargar la información. Intenta de nuevo.'; return; }

        const data = await res.json();
        if (data.already_paid) { alreadyPaid.value = true; return; }
        paymentData.value = data;
    } catch {
        error.value = 'Falló la conexión. Revisa tu internet e intenta otra vez.';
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
            method: 'POST', headers: apiHeaders(),
        });
        const data = await res.json();

        if (!res.ok) {
            preferenceError.value = data.error || 'No pudimos crear la sesión de pago. Intenta otra vez.';
            toast.error(preferenceError.value);
            return;
        }

        if (data.init_point) {
            window.location.href = data.init_point;
        } else {
            preferenceError.value = 'No se recibió el enlace de pago.';
            toast.error(preferenceError.value);
        }
    } catch {
        preferenceError.value = 'Error de conexión al procesar el pago.';
        toast.error(preferenceError.value);
    } finally {
        creatingPreference.value = false;
    }
}

const SummaryField = {
    props: { label: String, value: String },
    render() {
        return h('div', null, [
            h('div', { class: 'text-[10px] uppercase tracking-[0.18em] font-bold text-slate-400' }, this.label),
            h('div', { class: 'mt-1 text-sm font-semibold text-slate-900' }, this.value || '—'),
        ]);
    },
};

onMounted(loadPaymentData);
</script>
