<template>
    <div class="min-h-screen bg-canvas-100 font-sans antialiased">
        <nav class="bg-white/85 backdrop-blur-xl border-b border-slate-200/70 sticky top-0 z-40">
            <div class="max-w-4xl mx-auto px-5 sm:px-6 h-[72px] flex items-center justify-between">
                <router-link to="/" class="flex items-center gap-2.5">
                    <img :src="logo" alt="Legal Flow" class="h-8 w-auto" />
                </router-link>
            </div>
        </nav>

        <!-- Step indicator -->
        <div class="max-w-2xl mx-auto px-6 pt-8">
            <div class="flex items-center justify-center">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center shadow-md shadow-emerald-500/30">
                        <Check class="w-4 h-4 text-white" :stroke-width="2.8" />
                    </div>
                    <span class="text-sm font-medium text-slate-700">Formulario</span>
                </div>
                <div class="w-10 h-px bg-emerald-300 mx-3 hidden sm:block"></div>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center shadow-md shadow-emerald-500/30">
                        <Check class="w-4 h-4 text-white" :stroke-width="2.8" />
                    </div>
                    <span class="text-sm font-medium text-slate-700">Pago</span>
                </div>
                <div class="w-10 h-px mx-3 hidden sm:block" :class="resolvedStatus === 'approved' ? 'bg-emerald-300' : 'bg-slate-300'"></div>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center" :class="stepThreeClasses">
                        <Check v-if="resolvedStatus === 'approved'" class="w-4 h-4 text-white" :stroke-width="2.8" />
                        <span v-else class="font-bold text-xs" :class="resolvedStatus === 'pending' ? 'text-white' : 'text-slate-500'">3</span>
                    </div>
                    <span class="text-sm font-medium" :class="resolvedStatus === 'approved' ? 'text-slate-900' : resolvedStatus === 'pending' ? 'text-amber-700' : 'text-slate-500'">Confirmación</span>
                </div>
            </div>
        </div>

        <main class="max-w-2xl mx-auto px-5 sm:px-6 py-12">
            <!-- Loading -->
            <div v-if="loading" class="flex flex-col items-center justify-center py-20">
                <div class="w-12 h-12 border-4 border-slate-200 border-t-gold-500 rounded-full animate-spin"></div>
                <p class="mt-5 text-sm text-slate-500">Verificando tu pago…</p>
            </div>

            <!-- Missing reference -->
            <div v-else-if="missingReference" class="text-center py-16">
                <div class="w-20 h-20 mx-auto mb-6 bg-slate-100 rounded-2xl flex items-center justify-center">
                    <HelpCircle class="w-10 h-10 text-slate-400" :stroke-width="1.6" />
                </div>
                <h1 class="text-2xl font-serif font-bold text-slate-900">No se encontró información del pago</h1>
                <p class="mt-3 text-slate-500 max-w-md mx-auto">No pudimos identificar la referencia de pago. Esto ocurre si accediste a esta página directamente.</p>
                <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                    <BaseButton tag="router-link" to="/mi-cuenta/solicitudes" variant="dark" size="md">Ver mis solicitudes</BaseButton>
                </div>
            </div>

            <template v-else>
                <!-- Approved -->
                <div v-if="resolvedStatus === 'approved'" class="text-center">
                    <div class="relative w-24 h-24 mx-auto mb-7">
                        <div class="absolute inset-0 rounded-full bg-emerald-400/30 animate-ring-pulse"></div>
                        <div class="relative w-24 h-24 rounded-full bg-gradient-to-br from-emerald-500 to-emerald-400 flex items-center justify-center shadow-xl shadow-emerald-500/40">
                            <Check class="w-12 h-12 text-white" :stroke-width="3" />
                        </div>
                    </div>
                    <h1 class="text-3xl lg:text-4xl font-serif font-bold text-slate-900 tracking-tight">
                        ¡Pago confirmado!
                    </h1>
                    <p class="mt-3 text-slate-600 max-w-md mx-auto">
                        Tu solicitud está en camino. Revisaremos todo y te contactaremos en breve con los próximos pasos.
                    </p>

                    <div v-if="paymentInfo" class="mt-8 bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden text-left">
                        <div class="bg-gradient-to-r from-emerald-50 to-emerald-50/50 border-b border-emerald-100 px-6 py-3.5">
                            <p class="text-sm font-semibold text-emerald-800 flex items-center gap-2">
                                <Receipt class="w-4 h-4" />
                                Detalles del pago
                            </p>
                        </div>
                        <div class="px-6 py-5 space-y-3.5">
                            <DetailRow label="Monto">
                                <span class="font-bold text-slate-900">${{ Number(paymentInfo.amount).toLocaleString('es-MX', { minimumFractionDigits: 2 }) }} {{ paymentInfo.currency }}</span>
                            </DetailRow>
                            <DetailRow label="Servicio">
                                <span class="text-slate-700">{{ paymentInfo.description }}</span>
                            </DetailRow>
                            <DetailRow label="Referencia">
                                <span class="text-slate-600 font-mono text-xs bg-slate-50 px-2 py-0.5 rounded">{{ paymentInfo.external_reference }}</span>
                            </DetailRow>
                            <DetailRow v-if="paymentInfo.paid_at" label="Fecha">
                                <span class="text-slate-700">{{ paymentInfo.paid_at }}</span>
                            </DetailRow>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                        <BaseButton tag="router-link" to="/mi-cuenta/solicitudes" variant="dark" size="md">
                            Ver mi solicitud
                        </BaseButton>
                        <BaseButton tag="router-link" to="/mi-cuenta" variant="outline" size="md">
                            Ir al panel
                        </BaseButton>
                    </div>
                </div>

                <!-- Pending -->
                <div v-else-if="resolvedStatus === 'pending'" class="text-center">
                    <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-amber-100 to-amber-50 rounded-2xl flex items-center justify-center border border-amber-200">
                        <Clock class="w-10 h-10 text-amber-600" :stroke-width="1.8" />
                    </div>
                    <h1 class="text-2xl lg:text-3xl font-serif font-bold text-slate-900">Pago en proceso</h1>
                    <p class="mt-3 text-slate-600 max-w-md mx-auto">
                        Estamos esperando la confirmación. Te avisaremos por email en cuanto se complete.
                    </p>

                    <div class="mt-8 bg-amber-50 border border-amber-200 rounded-2xl px-6 py-4 text-left flex gap-3">
                        <Info class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" />
                        <p class="text-sm text-amber-900">
                            <strong>Importante:</strong> Si elegiste un pago en efectivo, recuerda completarlo en el punto indicado antes de la fecha de vencimiento.
                        </p>
                    </div>

                    <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                        <BaseButton tag="router-link" to="/mi-cuenta/solicitudes" variant="dark" size="md">
                            Ver mi solicitud
                        </BaseButton>
                    </div>
                </div>

                <!-- Rejected -->
                <div v-else class="text-center">
                    <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-rose-100 to-rose-50 rounded-2xl flex items-center justify-center border border-rose-200">
                        <X class="w-10 h-10 text-rose-500" :stroke-width="2.2" />
                    </div>
                    <h1 class="text-2xl lg:text-3xl font-serif font-bold text-slate-900">Pago no completado</h1>
                    <p class="mt-3 text-slate-600 max-w-md mx-auto">{{ rejectionMessage }}</p>

                    <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                        <BaseButton variant="primary" size="md" @click="retryPayment">
                            Reintentar pago
                        </BaseButton>
                        <BaseButton tag="router-link" to="/mi-cuenta/solicitudes" variant="outline" size="md">
                            Ver mi solicitud
                        </BaseButton>
                    </div>
                </div>
            </template>
        </main>
    </div>
</template>

<script setup>
import { Check, Clock, HelpCircle, Info, Receipt, X } from 'lucide-vue-next';
import { computed, h, onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import logo from '../../images/legal-flow-logo.svg';
import { apiHeaders } from '../composables/useAuth';
import BaseButton from './ui/BaseButton.vue';

const route = useRoute();
const router = useRouter();

const loading = ref(true);
const paymentInfo = ref(null);
const queryStatus = ref('');
const missingReference = ref(false);
const confettiFired = ref(false);

const resolvedStatus = computed(() => {
    if (paymentInfo.value) {
        const s = paymentInfo.value.status;
        if (s === 'approved') return 'approved';
        if (s === 'pending') return 'pending';
        return 'rejected';
    }
    const qs = queryStatus.value;
    if (qs === 'approved') return 'approved';
    if (qs === 'pending' || qs === 'in_process') return 'pending';
    return 'rejected';
});

const stepThreeClasses = computed(() => {
    if (resolvedStatus.value === 'approved') return 'bg-emerald-500 shadow-md shadow-emerald-500/30';
    if (resolvedStatus.value === 'pending') return 'bg-amber-400 shadow-md shadow-amber-400/30';
    return 'bg-slate-200';
});

const rejectionMessage = computed(() => {
    const detail = paymentInfo.value?.mp_status_detail;
    const messages = {
        cc_rejected_call_for_authorize: 'Tu banco requiere que autorices el pago. Contáctalo e inténtalo de nuevo.',
        cc_rejected_insufficient_amount: 'Tu tarjeta no tiene fondos suficientes.',
        cc_rejected_bad_filled_security_code: 'El código de seguridad es incorrecto.',
        cc_rejected_bad_filled_date: 'La fecha de vencimiento es incorrecta.',
        cc_rejected_bad_filled_other: 'Algún dato de la tarjeta es incorrecto.',
        cc_rejected_high_risk: 'El pago fue rechazado por el sistema de seguridad.',
        cc_rejected_max_attempts: 'Alcanzaste el límite de intentos. Prueba con otro medio de pago.',
    };
    return messages[detail] || 'El pago fue rechazado o cancelado. Prueba de nuevo con otro medio de pago.';
});

async function fireConfetti() {
    if (confettiFired.value) return;
    confettiFired.value = true;
    try {
        const { default: confetti } = await import('canvas-confetti');
        const end = Date.now() + 1200;
        const colors = ['#d4a84b', '#eac478', '#f0d79a', '#ffffff'];
        (function frame() {
            confetti({ particleCount: 4, angle: 60, spread: 55, origin: { x: 0, y: 0.7 }, colors });
            confetti({ particleCount: 4, angle: 120, spread: 55, origin: { x: 1, y: 0.7 }, colors });
            if (Date.now() < end) requestAnimationFrame(frame);
        }());
    } catch { /* canvas-confetti missing; silent */ }
}

async function loadPaymentResult() {
    const reference = route.query.ref;
    const mpPaymentId = route.query.payment_id || route.query.collection_id || '';
    queryStatus.value = route.query.status || route.query.collection_status || '';

    if (!reference) {
        missingReference.value = true;
        loading.value = false;
        return;
    }

    try {
        if (mpPaymentId) {
            const syncRes = await fetch(
                `/api/payment/reference/${encodeURIComponent(reference)}/sync?payment_id=${encodeURIComponent(mpPaymentId)}`,
                { method: 'POST', headers: apiHeaders() },
            );
            if (syncRes.ok) {
                const data = await syncRes.json();
                paymentInfo.value = data.payment;
                return;
            }
        }

        const res = await fetch(`/api/payment/reference/${encodeURIComponent(reference)}`, {
            headers: apiHeaders(),
        });
        if (res.ok) {
            const data = await res.json();
            paymentInfo.value = data.payment;
        }
    } catch {
        /* fall back to query param */
    } finally {
        loading.value = false;
        if (resolvedStatus.value === 'approved') {
            setTimeout(fireConfetti, 250);
        }
    }
}

function retryPayment() {
    const submissionId = sessionStorage.getItem('pending_payment_submission_id');
    if (submissionId) router.push('/pago');
    else router.push('/mi-cuenta/pagos');
}

const DetailRow = {
    props: { label: String },
    setup(props, { slots }) {
        return () => h('div', { class: 'flex justify-between items-center gap-4 text-sm' }, [
            h('span', { class: 'text-slate-500' }, props.label),
            h('span', { class: 'text-right' }, slots.default ? slots.default() : null),
        ]);
    },
};

onMounted(loadPaymentResult);
</script>
