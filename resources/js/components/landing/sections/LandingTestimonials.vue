<template>
    <section class="relative py-24 lg:py-32 bg-white overflow-hidden">
        <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
            <RevealOnScroll class="max-w-2xl mb-14 text-center mx-auto">
                <div class="inline-flex items-center gap-2 rounded-full bg-slate-50 border border-slate-200 px-3.5 py-1.5 text-xs font-semibold text-slate-700 mb-5">
                    <Quote class="w-3.5 h-3.5 text-gold-500" />
                    Lo que dicen los fundadores
                </div>
                <h2 class="font-serif font-bold text-slate-900 text-balance leading-[1.05]"
                    style="font-size: clamp(2rem, 4vw, 3.5rem)">
                    Detrás de cada empresa, <span class="italic gradient-text-gold">una historia real.</span>
                </h2>
            </RevealOnScroll>

            <Swiper
                :modules="[Autoplay, Pagination]"
                :slides-per-view="1"
                :space-between="20"
                :breakpoints="{
                    640:  { slidesPerView: 1.4 },
                    1024: { slidesPerView: 2.2 },
                    1280: { slidesPerView: 3 },
                }"
                :autoplay="{ delay: 4500, disableOnInteraction: false, pauseOnMouseEnter: true }"
                :loop="true"
                class="!pb-16"
            >
                <SwiperSlide
                    v-for="t in testimonials"
                    :key="t.id"
                    class="!h-auto"
                >
                    <div class="h-full bg-gradient-to-br from-canvas-100 to-white border border-slate-200 rounded-3xl p-7 lg:p-8 card-hover flex flex-col">
                        <div class="flex items-center gap-1 mb-5 text-gold-500">
                            <Star v-for="n in 5" :key="n" class="w-4 h-4 fill-current" :stroke-width="0" />
                        </div>
                        <p class="text-slate-800 text-[15px] lg:text-base leading-relaxed flex-1 mb-6">
                            "<span>{{ t.quote }}</span>"
                        </p>
                        <div class="flex items-center gap-3 pt-5 border-t border-slate-100">
                            <div
                                class="w-11 h-11 rounded-full flex items-center justify-center text-sm font-bold text-white shadow-sm"
                                :class="t.avatarBg"
                            >
                                {{ t.initials }}
                            </div>
                            <div>
                                <div class="text-sm font-bold text-slate-900">{{ t.name }}</div>
                                <div class="text-xs text-slate-500">{{ t.role }}</div>
                            </div>
                        </div>
                    </div>
                </SwiperSlide>
            </Swiper>
        </div>
    </section>
</template>

<script setup>
import { Quote, Star } from 'lucide-vue-next';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Autoplay, Pagination } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/pagination';
import RevealOnScroll from '../../ui/RevealOnScroll.vue';

const testimonials = [
    { id: 1, name: 'Ana Jiménez',    role: 'CEO · Studio creativo',  initials: 'AJ', avatarBg: 'bg-gradient-to-br from-rose-500 to-pink-600',         quote: 'En 9 días ya estaba facturando. Pensé que iba a ser un proceso eterno y fue al revés: todo desde mi computadora.' },
    { id: 2, name: 'Luis Hernández', role: 'Fundador · Agencia SEO', initials: 'LH', avatarBg: 'bg-gradient-to-br from-indigo-500 to-blue-600',      quote: 'El panel me mostraba cada paso en vivo. No tuve que llamar ni perseguir a nadie. Cero ansiedad.' },
    { id: 3, name: 'Carla Romero',   role: 'Co-founder · E-commerce', initials: 'CR', avatarBg: 'bg-gradient-to-br from-amber-500 to-orange-600',     quote: 'Me ahorraron semanas. Ya había intentado con otros y me perdí en papeleo. Con ellos fue directo al grano.' },
    { id: 4, name: 'Miguel Torres',  role: 'Socio · Consultoría',    initials: 'MT', avatarBg: 'bg-gradient-to-br from-emerald-500 to-teal-600',     quote: 'El precio claro fue lo que me convenció. Todo incluido, sin sorpresas al final. Volvería sin pensarlo.' },
];
</script>
