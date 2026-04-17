<template>
    <section id="faq" class="relative py-24 lg:py-32 bg-canvas-100 overflow-hidden">
        <div class="relative max-w-4xl mx-auto px-5 sm:px-6 lg:px-8">
            <RevealOnScroll class="mb-12 text-center">
                <div class="inline-flex items-center gap-2 rounded-full bg-white border border-slate-200 px-3.5 py-1.5 text-xs font-semibold text-slate-700 mb-5">
                    <HelpCircle class="w-3.5 h-3.5 text-gold-500" />
                    Preguntas frecuentes
                </div>
                <h2 class="font-serif font-bold text-slate-900 text-balance leading-[1.05]"
                    style="font-size: clamp(2rem, 4vw, 3.5rem)">
                    Todo lo que quieres saber.
                </h2>
            </RevealOnScroll>

            <div class="space-y-3">
                <RevealOnScroll
                    v-for="(item, i) in faqs"
                    :key="item.id"
                    :delay="i * 60"
                >
                    <div
                        class="bg-white border rounded-2xl overflow-hidden transition-all duration-500"
                        :class="openId === item.id ? 'border-slate-900/25 shadow-lg shadow-slate-900/5' : 'border-slate-200'"
                    >
                        <button
                            type="button"
                            class="w-full flex items-center justify-between gap-4 px-5 lg:px-6 py-5 text-left"
                            @click="toggle(item.id)"
                        >
                            <span class="font-semibold text-slate-900 text-[15px] lg:text-base">{{ item.q }}</span>
                            <span
                                class="shrink-0 w-8 h-8 rounded-full flex items-center justify-center transition-all duration-500"
                                :class="openId === item.id ? 'bg-slate-900 text-white rotate-45' : 'bg-slate-100 text-slate-500'"
                            >
                                <Plus class="w-4 h-4" :stroke-width="2.5" />
                            </span>
                        </button>
                        <div
                            class="grid transition-all duration-500 ease-out"
                            :class="openId === item.id ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]'"
                        >
                            <div class="overflow-hidden">
                                <p class="px-5 lg:px-6 pb-6 text-sm lg:text-[15px] text-slate-600 leading-relaxed">
                                    {{ item.a }}
                                </p>
                            </div>
                        </div>
                    </div>
                </RevealOnScroll>
            </div>

            <RevealOnScroll class="mt-14 text-center">
                <div class="inline-flex items-center gap-3 bg-white border border-slate-200 rounded-2xl px-5 py-4 shadow-sm">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center">
                        <MessageCircle class="w-5 h-5 text-emerald-600" :stroke-width="2" />
                    </div>
                    <div class="text-left">
                        <div class="text-sm font-bold text-slate-900">¿Otra duda?</div>
                        <div class="text-xs text-slate-500">Escríbenos por WhatsApp y te respondemos hoy.</div>
                    </div>
                    <button
                        type="button"
                        @click="requestFreeConsultationViaWhatsApp"
                        class="ml-2 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold transition-colors"
                    >
                        Contactar
                        <ArrowRight class="w-3.5 h-3.5" />
                    </button>
                </div>
            </RevealOnScroll>
        </div>
    </section>
</template>

<script setup>
import { ArrowRight, HelpCircle, MessageCircle, Plus } from 'lucide-vue-next';
import { ref } from 'vue';
import { requestFreeConsultationViaWhatsApp } from '../../../composables/useWhatsApp';
import RevealOnScroll from '../../ui/RevealOnScroll.vue';

const openId = ref(1);

function toggle(id) {
    openId.value = openId.value === id ? null : id;
}

const faqs = [
    { id: 1, q: '¿Cuánto tarda todo el proceso?', a: 'Entre 5 y 15 días hábiles desde que nos envías tu información. La mayoría de las empresas están listas en menos de 2 semanas.' },
    { id: 2, q: '¿Necesito ir presencialmente a alguna oficina?', a: 'No. Todo el proceso es 100% en línea. Las firmas se coordinan de manera digital o te llevamos el documento a donde estés.' },
    { id: 3, q: '¿Qué documentos necesito tener a la mano?', a: 'Identificación oficial vigente, comprobante de domicilio reciente y RFC (si ya lo tienes). Nosotros te indicamos qué subir en cada paso.' },
    { id: 4, q: '¿Puedo hacerlo aunque vivamos en diferentes estados?', a: 'Sí. Trabajamos en toda la República Mexicana. Cada socio firma desde donde esté y coordinamos los traslados de documentos.' },
    { id: 5, q: '¿Qué pasa si mi proceso se atora?', a: 'Tienes un panel donde ves exactamente en qué paso estamos y por qué. Además un asesor humano te responde por WhatsApp el mismo día.' },
    { id: 6, q: '¿Puedo constituir una S.A., S.A.P.I. o S. de R.L.?', a: 'Sí. Trabajamos los principales tipos de sociedad mercantil y civil de México. Te ayudamos a elegir el que más le conviene a tu negocio.' },
    { id: 7, q: '¿El precio incluye todo?', a: 'Sí. El monto que ves es el total: honorarios, gestión y registro. No hay cuotas mensuales ni cobros sorpresa después.' },
    { id: 8, q: '¿Puedo pagar con tarjeta o en efectivo?', a: 'Sí. Aceptamos tarjetas de crédito/débito, transferencia y efectivo a través de Mercado Pago. Todo con comprobante fiscal.' },
];
</script>
