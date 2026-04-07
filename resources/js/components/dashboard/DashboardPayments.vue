<template>
    <div class="max-w-4xl mx-auto space-y-6">
        <div>
            <h1 class="text-2xl font-serif font-bold text-slate-900">Pagos</h1>
            <p class="text-sm text-slate-500 mt-1">Historial de pagos de tus solicitudes</p>
        </div>

        <div v-if="loading" class="flex items-center justify-center py-24">
            <div class="w-8 h-8 border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
        </div>

        <div v-else-if="submissions.length === 0" class="bg-white rounded-2xl border border-slate-200 p-8 lg:p-12 shadow-sm text-center">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-slate-100 flex items-center justify-center">
                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
            </div>
            <p class="text-slate-600 font-medium mb-1">No hay pagos registrados</p>
            <p class="text-sm text-slate-400">Cuando envíes una solicitud aparecerá aquí la información de pago</p>
        </div>

        <template v-else>
            <div class="space-y-4">
                <div
                    v-for="sub in submissions"
                    :key="sub.id"
                    class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm"
                >
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="min-w-0">
                            <h3 class="font-semibold text-slate-900 truncate">{{ sub.project_name || 'Proyecto sin nombre' }}</h3>
                            <div class="flex items-center gap-2 mt-1">
                                <span v-if="sub.society_type" class="text-xs text-slate-500 uppercase font-medium">{{ sub.society_type }}</span>
                                <span class="text-xs text-slate-400">{{ sub.submitted_at }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <span
                                class="inline-flex items-center gap-1.5 text-sm font-medium px-3 py-1.5 rounded-full"
                                :class="sub.payment_status === 'paid'
                                    ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                                    : 'bg-amber-50 text-amber-700 border border-amber-200'"
                            >
                                <svg v-if="sub.payment_status === 'paid'" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ sub.payment_status === 'paid' ? 'Pagado' : 'Pendiente' }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <p class="text-xs text-slate-400 uppercase font-semibold tracking-wider">Monto</p>
                            <p class="text-xl font-bold text-slate-900 mt-0.5">
                                ${{ Number(paymentAmount).toLocaleString('es-MX', { minimumFractionDigits: 2 }) }}
                                <span class="text-sm font-medium text-slate-500">{{ paymentCurrency }}</span>
                            </p>
                        </div>
                        <button
                            v-if="sub.payment_status === 'pending'"
                            type="button"
                            @click="goToPay(sub.id)"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-[#009ee3] hover:bg-[#0087c9] shadow-sm transition-all duration-200 self-start"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                            Pagar ahora
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-slate-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        <p class="text-sm font-medium text-slate-700">¿Necesitas factura?</p>
                        <p class="text-sm text-slate-500 mt-1">
                            Puedes agregar tus datos de facturación en la sección
                            <router-link to="/mi-cuenta/configuracion" class="text-blue-700 font-medium hover:underline">Mi perfil</router-link>.
                            Si tienes dudas sobre un pago, contáctanos por WhatsApp.
                        </p>
                    </div>
                </div>
            </div>
        </template>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import { apiHeaders } from '../../composables/useAuth';

const router = useRouter();
const loading = ref(true);
const submissions = ref([]);
const paymentAmount = ref(0);
const paymentCurrency = ref('MXN');

async function fetchPayments() {
    loading.value = true;
    try {
        const [dashRes, subRes] = await Promise.all([
            fetch('/api/user/dashboard', { headers: apiHeaders() }),
            fetch('/api/my-submissions', { headers: apiHeaders() }),
        ]);

        if (dashRes.ok) {
            const dashData = await dashRes.json();
            paymentAmount.value = dashData.payment_amount || 0;
            paymentCurrency.value = dashData.payment_currency || 'MXN';
        }

        if (subRes.ok) {
            const subData = await subRes.json();
            submissions.value = subData.submissions || [];
        }
    } catch {
        submissions.value = [];
    } finally {
        loading.value = false;
    }
}

function goToPay(submissionId) {
    try {
        sessionStorage.setItem('pending_payment_submission_id', String(submissionId));
    } catch { /* proceed */ }
    router.push('/pago');
}

onMounted(fetchPayments);
</script>
