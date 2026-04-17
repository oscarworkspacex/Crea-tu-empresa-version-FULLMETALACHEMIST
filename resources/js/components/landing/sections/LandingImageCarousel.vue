<template>
    <section class="relative py-20 lg:py-28 bg-midnight-800 text-white overflow-hidden">
        <div class="absolute inset-0 bg-dot-grid-dark opacity-30"></div>
        <div class="absolute top-0 -left-20 w-[480px] h-[480px] bg-blue-600/20 rounded-full blur-[160px] animate-pulse-slow"></div>
        <div class="absolute bottom-0 -right-20 w-[520px] h-[520px] bg-gold-500/15 rounded-full blur-[160px] animate-pulse-slow animation-delay-2000"></div>

        <div class="relative z-10">
            <RevealOnScroll class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 mb-12 text-center">
                <div class="inline-flex items-center gap-2 rounded-full bg-white/5 border border-white/15 px-3.5 py-1.5 text-xs font-semibold text-gold-300 mb-5">
                    <Users class="w-3.5 h-3.5" />
                    Fundadores reales
                </div>
                <h2 class="font-serif font-bold leading-[1.05]"
                    style="font-size: clamp(1.75rem, 3.5vw, 3rem); text-wrap: balance;">
                    Hecho para quienes <em class="gradient-text-gold not-italic">emprenden en serio</em>.
                </h2>
                <p class="mt-4 text-slate-300 max-w-xl mx-auto">
                    Equipos, fundadores y sociedades que hoy operan gracias a un proceso sin fricción.
                </p>
            </RevealOnScroll>

            <div class="max-w-[1400px] mx-auto px-2 sm:px-4">
                <Swiper
                    :modules="[Autoplay, Pagination]"
                    :slides-per-view="1"
                    :space-between="16"
                    :breakpoints="{
                        640:  { slidesPerView: 1.6, spaceBetween: 20 },
                        1024: { slidesPerView: 2.4, spaceBetween: 24 },
                        1280: { slidesPerView: 3,   spaceBetween: 28 },
                    }"
                    :autoplay="{ delay: 3500, disableOnInteraction: false, pauseOnMouseEnter: true }"
                    :loop="true"
                    :centered-slides="false"
                    :speed="900"
                    class="!pb-12"
                >
                    <SwiperSlide
                        v-for="card in cards"
                        :key="card.key"
                        class="!h-auto"
                    >
                        <div class="relative rounded-2xl lg:rounded-3xl overflow-hidden aspect-[4/5] sm:aspect-[3/4] group cursor-pointer border border-white/10"
                            :style="{ background: card.gradient }">
                            <!-- Pattern overlay -->
                            <div class="absolute inset-0 bg-dot-grid-dark opacity-30"></div>

                            <!-- Decorative shape -->
                            <div class="absolute top-6 right-6 w-32 h-32 rounded-full opacity-30 blur-3xl" :style="{ background: card.accent }"></div>

                            <!-- Center icon -->
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-28 h-28 lg:w-32 lg:h-32 rounded-3xl bg-white/10 backdrop-blur-md border border-white/15 flex items-center justify-center shadow-2xl shadow-black/40 transition-transform duration-700 group-hover:scale-105 group-hover:-rotate-3">
                                    <component :is="card.icon" class="w-14 h-14 text-white" :stroke-width="1.3" />
                                </div>
                            </div>

                            <!-- Bottom overlay -->
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-midnight-900 via-midnight-900/60 to-transparent pt-20 pb-6 px-6">
                                <div class="inline-flex items-center gap-1.5 rounded-full bg-gold-500/90 text-midnight-800 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider mb-3">
                                    <ShieldCheck class="w-3 h-3" :stroke-width="2.5" />
                                    Verificada
                                </div>
                                <div class="text-white text-lg lg:text-xl font-serif font-semibold leading-tight">{{ card.label }}</div>
                                <div class="text-slate-300 text-xs mt-1">{{ card.sub }}</div>
                            </div>
                        </div>
                    </SwiperSlide>
                </Swiper>
            </div>
        </div>
    </section>
</template>

<script setup>
import { Briefcase, Building2, FileCheck2, HandshakeIcon, LineChart, ShieldCheck, Users } from 'lucide-vue-next';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Autoplay, Pagination } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/pagination';
import RevealOnScroll from '../../ui/RevealOnScroll.vue';

const cards = [
    {
        key: 'team',
        icon: Users,
        label: 'Fundadores reales',
        sub: 'Equipos que hoy ya facturan',
        gradient: 'linear-gradient(135deg, #4F46E5 0%, #2563EB 60%, #06B6D4 100%)',
        accent: '#8B5CF6',
    },
    {
        key: 'planning',
        icon: LineChart,
        label: 'Planeación con claridad',
        sub: 'Cada paso visible desde tu panel',
        gradient: 'linear-gradient(135deg, #0F766E 0%, #0EA5E9 50%, #6366F1 100%)',
        accent: '#22D3EE',
    },
    {
        key: 'office',
        icon: Building2,
        label: 'Sedes profesionales',
        sub: 'Tu empresa con domicilio oficial',
        gradient: 'linear-gradient(135deg, #7C3AED 0%, #DB2777 60%, #E11D48 100%)',
        accent: '#F472B6',
    },
    {
        key: 'signing',
        icon: FileCheck2,
        label: 'Trámites sin fricción',
        sub: 'Firmas digitales en minutos',
        gradient: 'linear-gradient(135deg, #0EA5E9 0%, #0284C7 50%, #1E40AF 100%)',
        accent: '#60A5FA',
    },
    {
        key: 'handshake',
        icon: HandshakeIcon,
        label: 'Socios alineados',
        sub: 'Acuerdos claros desde el inicio',
        gradient: 'linear-gradient(135deg, #C8A96A 0%, #A88849 50%, #5A4722 100%)',
        accent: '#E8D5A3',
    },
    {
        key: 'growth',
        icon: Briefcase,
        label: 'Visibilidad completa',
        sub: 'Métricas y estado en tiempo real',
        gradient: 'linear-gradient(135deg, #059669 0%, #10B981 50%, #34D399 100%)',
        accent: '#6EE7B7',
    },
];
</script>
