<template>
    <section id="precios" v-if="shouldShow" class="relative py-24 lg:py-32 bg-canvas-100 overflow-hidden">
        <div class="absolute inset-0 bg-dot-grid opacity-30 pointer-events-none"></div>
        <div class="relative max-w-5xl mx-auto px-5 sm:px-6 lg:px-8">
            <RevealOnScroll class="max-w-2xl mb-12 text-center mx-auto">
                <div class="inline-flex items-center gap-2 rounded-full bg-white border border-slate-200 px-3.5 py-1.5 text-xs font-semibold text-gold-600 mb-5">
                    <Wallet class="w-3.5 h-3.5" />
                    Un solo precio
                </div>
                <h2 class="font-serif font-bold text-slate-900 text-balance leading-[1.05]"
                    style="font-size: clamp(2rem, 4vw, 3.5rem)">
                    Todo incluido.<br />
                    <span class="gradient-text-gold italic">Sin letra chica.</span>
                </h2>
                <p class="mt-5 text-lg text-slate-600 text-balance max-w-xl mx-auto">
                    Paga una vez y recibe tu empresa completamente constituida. Sin cobros ocultos, sin cuotas mensuales.
                </p>
            </RevealOnScroll>

            <RevealOnScroll class="relative">
                <div class="absolute -inset-4 bg-gradient-to-br from-indigo-500/20 via-blue-500/10 to-cyan-500/20 rounded-[40px] blur-3xl opacity-70"></div>
                <div class="relative bg-white rounded-3xl lg:rounded-[32px] border border-slate-200 shadow-2xl shadow-slate-900/10 overflow-hidden">
                    <div class="grid md:grid-cols-[1.3fr_1fr]">
                        <div class="p-8 lg:p-12">
                            <div class="inline-flex items-center gap-1.5 bg-gold-50 text-gold-700 rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wider mb-5">
                                <Sparkles class="w-3.5 h-3.5" />
                                Plan único
                            </div>
                            <h3 class="text-2xl lg:text-3xl font-serif font-bold text-slate-900 mb-2">Crea tu empresa, completa</h3>
                            <p class="text-slate-600 mb-8">Desde el primer papel hasta la boleta de inscripción. Te entregamos todo.</p>

                            <ul class="space-y-3.5">
                                <li v-for="feat in features" :key="feat" class="flex items-start gap-3">
                                    <div class="w-5 h-5 rounded-full bg-emerald-100 flex items-center justify-center shrink-0 mt-0.5">
                                        <Check class="w-3 h-3 text-emerald-600" :stroke-width="3" />
                                    </div>
                                    <span class="text-slate-700 text-sm lg:text-[15px]">{{ feat }}</span>
                                </li>
                            </ul>
                        </div>

                        <div class="bg-gradient-to-br from-midnight-800 via-midnight-700 to-midnight-900 p-8 lg:p-12 text-white flex flex-col justify-between relative overflow-hidden">
                            <div class="absolute top-0 right-0 w-40 h-40 bg-gold-500/20 rounded-full blur-[80px]"></div>
                            <div class="relative">
                                <div class="text-xs uppercase tracking-[0.2em] text-gold-300 font-bold mb-2">Pago único</div>
                                <div class="flex items-baseline gap-2">
                                    <span class="text-4xl lg:text-5xl font-bold tracking-tight">{{ displayAmount }}</span>
                                    <span class="text-slate-400 text-sm">{{ displayCurrency }}</span>
                                </div>
                                <p class="text-slate-400 text-sm mt-3">
                                    Incluye todos los trámites. No hay cobros posteriores.
                                </p>
                            </div>

                            <div class="relative mt-8 space-y-3">
                                <BaseButton
                                    variant="gold"
                                    size="lg"
                                    block
                                    class="!rounded-xl"
                                    @click="$emit('open-user-auth', 'register')"
                                >
                                    Empezar ahora
                                    <template #icon-right>
                                        <ArrowRight class="w-5 h-5" />
                                    </template>
                                </BaseButton>
                                <div class="flex items-center gap-2 justify-center text-xs text-slate-400">
                                    <Lock class="w-3.5 h-3.5" />
                                    Pago seguro con Mercado Pago
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </RevealOnScroll>
        </div>
    </section>
</template>

<script setup>
import { ArrowRight, Check, Lock, Sparkles, Wallet } from 'lucide-vue-next';
import { computed, onMounted, ref } from 'vue';
import { apiHeaders } from '../../../composables/useAuth';
import BaseButton from '../../ui/BaseButton.vue';
import RevealOnScroll from '../../ui/RevealOnScroll.vue';

defineEmits(['open-user-auth']);

const paymentStatus = ref({ payments_enabled: false, amount: 0, currency: 'MXN' });
const loaded = ref(false);

const shouldShow = computed(() => loaded.value && paymentStatus.value.payments_enabled);

const displayAmount = computed(() => {
    const amt = Number(paymentStatus.value.amount || 0);
    if (!amt) return 'Consúltanos';
    return new Intl.NumberFormat('es-MX', { style: 'currency', currency: paymentStatus.value.currency || 'MXN', maximumFractionDigits: 0 }).format(amt);
});

const displayCurrency = computed(() => paymentStatus.value.currency || 'MXN');

const features = [
    'Todo en digital, sin papeleo físico',
    'Nombre y giro con sugerencias IA',
    'Documentos constitutivos listos',
    'Registro oficial de tu empresa',
    'Seguimiento en vivo desde tu panel',
    'Soporte humano por WhatsApp',
];

async function loadStatus() {
    try {
        const res = await fetch('/api/payment-status', { headers: apiHeaders() });
        if (res.ok) {
            const data = await res.json();
            paymentStatus.value = {
                payments_enabled: !!data.payments_enabled,
                amount: data.amount ?? data.payment_amount ?? 0,
                currency: data.currency ?? 'MXN',
            };
        }
    } catch { /* section stays hidden */ }
    loaded.value = true;
}

onMounted(loadStatus);
</script>
