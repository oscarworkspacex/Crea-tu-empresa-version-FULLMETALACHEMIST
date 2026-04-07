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
                <div class="w-12 h-px bg-emerald-300 mx-2"></div>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <span class="text-sm font-medium text-emerald-700">Pago</span>
                </div>
                <div class="w-12 h-px mx-2" :class="resolvedStatus === 'approved' ? 'bg-emerald-300' : 'bg-slate-300'"></div>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center" :class="stepThreeClasses">
                        <svg v-if="resolvedStatus === 'approved'" class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        <span v-else class="font-bold text-sm" :class="resolvedStatus === 'pending' ? 'text-amber-700' : 'text-slate-500'">3</span>
                    </div>
                    <span class="text-sm font-medium" :class="resolvedStatus === 'approved' ? 'text-emerald-700' : resolvedStatus === 'pending' ? 'text-amber-600' : 'text-slate-400'">Confirmación</span>
                </div>
            </div>
        </div>

        <main class="max-w-2xl mx-auto px-6 py-8">
            <!-- Loading -->
            <div v-if="loading" class="flex flex-col items-center justify-center py-20">
                <div class="w-10 h-10 border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
                <p class="mt-4 text-sm text-slate-500">Verificando estado del pago...</p>
            </div>

            <!-- Missing reference -->
            <div v-else-if="missingReference" class="text-center py-20">
                <div class="w-20 h-20 mx-auto mb-6 bg-slate-100 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h1 class="text-2xl font-serif font-bold text-slate-900">No se encontró información del pago</h1>
                <p class="mt-3 text-slate-500 max-w-md mx-auto">No pudimos identificar la referencia de pago. Esto puede ocurrir si accediste a esta página directamente.</p>
                <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="/mi-cuenta/solicitudes" class="px-6 py-3 bg-slate-900 text-white rounded-xl font-semibold text-sm hover:bg-slate-800 transition-colors">
                        Ver mis solicitudes
                    </a>
                </div>
            </div>

            <template v-else>
                <!-- Approved -->
                <div v-if="resolvedStatus === 'approved'" class="text-center">
                    <div class="w-20 h-20 mx-auto mb-6 bg-emerald-100 rounded-full flex items-center justify-center">
                        <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <h1 class="text-2xl lg:text-3xl font-serif font-bold text-slate-900">Pago confirmado</h1>
                    <p class="mt-3 text-slate-500 max-w-md mx-auto">Tu pago ha sido procesado exitosamente. Nuestro equipo revisará tu solicitud y te contactaremos pronto.</p>

                    <div v-if="paymentInfo" class="mt-8 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden text-left">
                        <div class="bg-emerald-50 border-b border-emerald-100 px-6 py-3">
                            <p class="text-sm font-semibold text-emerald-800">Detalles del pago</p>
                        </div>
                        <div class="px-6 py-4 space-y-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Monto</span>
                                <span class="font-semibold text-slate-900">${{ Number(paymentInfo.amount).toLocaleString('es-MX', { minimumFractionDigits: 2 }) }} {{ paymentInfo.currency }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Servicio</span>
                                <span class="text-slate-700">{{ paymentInfo.description }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Referencia</span>
                                <span class="text-slate-700 font-mono text-xs">{{ paymentInfo.external_reference }}</span>
                            </div>
                            <div v-if="paymentInfo.paid_at" class="flex justify-between text-sm">
                                <span class="text-slate-500">Fecha</span>
                                <span class="text-slate-700">{{ paymentInfo.paid_at }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                        <a href="/mi-cuenta/solicitudes" class="px-6 py-3 bg-slate-900 text-white rounded-xl font-semibold text-sm hover:bg-slate-800 transition-colors">
                            Ver mi solicitud
                        </a>
                        <a href="/mi-cuenta" class="px-6 py-3 bg-white border border-slate-200 text-slate-700 rounded-xl font-semibold text-sm hover:bg-slate-50 transition-colors">
                            Ir al panel
                        </a>
                    </div>
                </div>

                <!-- Pending -->
                <div v-else-if="resolvedStatus === 'pending'" class="text-center">
                    <div class="w-20 h-20 mx-auto mb-6 bg-amber-100 rounded-full flex items-center justify-center">
                        <svg class="w-10 h-10 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h1 class="text-2xl lg:text-3xl font-serif font-bold text-slate-900">Pago pendiente</h1>
                    <p class="mt-3 text-slate-500 max-w-md mx-auto">Tu pago está siendo procesado. Recibirás una confirmación cuando se complete. No es necesario que realices otra acción.</p>

                    <div class="mt-8 bg-amber-50 border border-amber-200 rounded-xl px-6 py-4">
                        <p class="text-sm text-amber-800">
                            <strong>Importante:</strong> Si elegiste un método de pago en efectivo, recuerda completar el pago en el punto de pago indicado antes de la fecha de vencimiento.
                        </p>
                    </div>

                    <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                        <a href="/mi-cuenta/solicitudes" class="px-6 py-3 bg-slate-900 text-white rounded-xl font-semibold text-sm hover:bg-slate-800 transition-colors">
                            Ver mi solicitud
                        </a>
                    </div>
                </div>

                <!-- Rejected / Failed -->
                <div v-else class="text-center">
                    <div class="w-20 h-20 mx-auto mb-6 bg-rose-100 rounded-full flex items-center justify-center">
                        <svg class="w-10 h-10 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </div>
                    <h1 class="text-2xl lg:text-3xl font-serif font-bold text-slate-900">Pago no completado</h1>
                    <p class="mt-3 text-slate-500 max-w-md mx-auto">{{ rejectionMessage }}</p>

                    <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                        <button
                            @click="retryPayment"
                            class="px-6 py-3 bg-[#009ee3] text-white rounded-xl font-semibold text-sm hover:bg-[#0087c9] transition-colors"
                        >
                            Reintentar pago
                        </button>
                        <a href="/mi-cuenta/solicitudes" class="px-6 py-3 bg-white border border-slate-200 text-slate-700 rounded-xl font-semibold text-sm hover:bg-slate-50 transition-colors">
                            Ver mi solicitud
                        </a>
                    </div>
                </div>
            </template>
        </main>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { apiHeaders } from '../composables/useAuth';

const route = useRoute();
const router = useRouter();

const loading = ref(true);
const paymentInfo = ref(null);
const queryStatus = ref('');
const missingReference = ref(false);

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
    if (resolvedStatus.value === 'approved') return 'bg-emerald-500';
    if (resolvedStatus.value === 'pending') return 'bg-amber-400';
    return 'bg-slate-200';
});

const rejectionMessage = computed(() => {
    const detail = paymentInfo.value?.mp_status_detail;
    const messages = {
        cc_rejected_call_for_authorize: 'Tu banco requiere que autorices el pago. Contacta a tu banco e inténtalo de nuevo.',
        cc_rejected_insufficient_amount: 'Tu tarjeta no tiene fondos suficientes.',
        cc_rejected_bad_filled_security_code: 'El código de seguridad es incorrecto.',
        cc_rejected_bad_filled_date: 'La fecha de vencimiento es incorrecta.',
        cc_rejected_bad_filled_other: 'Algún dato de la tarjeta es incorrecto.',
        cc_rejected_high_risk: 'El pago fue rechazado por el sistema de seguridad.',
        cc_rejected_max_attempts: 'Alcanzaste el límite de intentos. Intenta con otro medio de pago.',
    };
    return messages[detail] || 'El pago fue rechazado o cancelado. Puedes intentarlo de nuevo con otro medio de pago.';
});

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
        // Fall back to query param status
    } finally {
        loading.value = false;
    }
}

function retryPayment() {
    const submissionId = sessionStorage.getItem('pending_payment_submission_id');
    if (submissionId) {
        router.push('/pago');
    } else {
        router.push('/mi-cuenta/pagos');
    }
}

onMounted(loadPaymentResult);
</script>
