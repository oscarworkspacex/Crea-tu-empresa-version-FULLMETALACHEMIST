<template>
    <section id="beneficios" class="relative py-24 lg:py-32 bg-white overflow-hidden">
        <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
            <RevealOnScroll class="max-w-2xl mb-14 text-center mx-auto">
                <div class="inline-flex items-center gap-2 rounded-full bg-slate-50 border border-slate-200 px-3.5 py-1.5 text-xs font-semibold text-slate-700 mb-5">
                    <Star class="w-3.5 h-3.5 text-gold-500 fill-gold-500" :stroke-width="0" />
                    Por qué elegirnos
                </div>
                <h2 class="font-serif font-bold text-slate-900 text-balance leading-[1.05]"
                    style="font-size: clamp(2rem, 4vw, 3.5rem)">
                    Todo lo que necesitas, <span class="gradient-text italic">nada de lo que no.</span>
                </h2>
            </RevealOnScroll>

            <!-- Bento grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 auto-rows-[minmax(220px,_auto)] gap-4 lg:gap-5">
                <RevealOnScroll
                    v-for="(card, i) in cards"
                    :key="card.key"
                    :delay="i * 80"
                    :class="card.span"
                >
                    <div
                        class="relative h-full rounded-3xl p-7 lg:p-8 overflow-hidden group transition-all duration-500"
                        :class="card.theme"
                        @mousemove="onTilt($event)"
                        @mouseleave="onReset($event)"
                    >
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"
                             :class="card.glowClass"></div>

                        <div class="relative flex flex-col h-full">
                            <div class="flex items-center gap-3 mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0" :class="card.iconBg">
                                    <component :is="card.icon" class="w-6 h-6" :class="card.iconColor" :stroke-width="1.9" />
                                </div>
                                <span v-if="card.tag" class="text-[10px] uppercase tracking-[0.18em] font-bold" :class="card.tagColor">{{ card.tag }}</span>
                            </div>

                            <h3 class="text-xl lg:text-2xl font-serif font-bold leading-tight mb-3" :class="card.titleColor">
                                {{ card.title }}
                            </h3>
                            <p class="text-sm lg:text-[15px] leading-relaxed" :class="card.textColor">
                                {{ card.description }}
                            </p>

                            <div v-if="card.bullets" class="mt-5 space-y-2">
                                <div v-for="b in card.bullets" :key="b" class="flex items-center gap-2 text-sm" :class="card.textColor">
                                    <CheckCircle2 class="w-4 h-4 shrink-0" :class="card.checkColor" :stroke-width="2.3" />
                                    {{ b }}
                                </div>
                            </div>
                        </div>
                    </div>
                </RevealOnScroll>
            </div>
        </div>
    </section>
</template>

<script setup>
import { Banknote, CheckCircle2, Clock, HeadphonesIcon, Shield, Sparkles, Star, Zap } from 'lucide-vue-next';
import RevealOnScroll from '../../ui/RevealOnScroll.vue';

const cards = [
    {
        key: 'fast',
        span: 'md:col-span-2',
        theme: 'bg-gradient-to-br from-midnight-800 via-midnight-700 to-midnight-800 text-white border border-white/10',
        glowClass: 'bg-[radial-gradient(circle_at_var(--mx,50%)_var(--my,50%),rgba(200,169,106,0.18),transparent_60%)]',
        icon: Zap, iconBg: 'bg-gold-500/20', iconColor: 'text-gold-400',
        titleColor: 'text-white', textColor: 'text-slate-300', checkColor: 'text-gold-400',
        tag: 'Velocidad', tagColor: 'text-gold-400',
        title: 'De la idea a la empresa en días',
        description: 'Mientras otros tardan meses, nosotros tenemos todo listo para que empieces a operar en una a dos semanas.',
        bullets: ['Formulario en 10 minutos', 'Firma sin moverte', 'Documentos al instante'],
    },
    {
        key: 'secure',
        span: 'md:col-span-1',
        theme: 'bg-canvas-100 border border-slate-200',
        glowClass: '',
        icon: Shield, iconBg: 'bg-emerald-50', iconColor: 'text-emerald-600',
        titleColor: 'text-slate-900', textColor: 'text-slate-600', checkColor: 'text-emerald-600',
        tag: 'Confianza', tagColor: 'text-emerald-600',
        title: 'Procesos seguros y oficiales',
        description: 'Cada documento firmado y registrado con validez total. Sin atajos que te den problemas mañana.',
    },
    {
        key: 'transparent',
        span: 'md:col-span-1',
        theme: 'bg-canvas-100 border border-slate-200',
        glowClass: '',
        icon: Banknote, iconBg: 'bg-blue-50', iconColor: 'text-blue-600',
        titleColor: 'text-slate-900', textColor: 'text-slate-600', checkColor: 'text-blue-600',
        tag: 'Precio claro', tagColor: 'text-blue-600',
        title: 'Un precio, sin sorpresas',
        description: 'Todo incluido: honorarios, gestión y seguimiento. Sabes cuánto pagas desde el primer minuto.',
    },
    {
        key: 'support',
        span: 'md:col-span-2',
        theme: 'bg-gradient-to-br from-white via-slate-50 to-white border border-slate-200',
        glowClass: 'bg-[radial-gradient(circle_at_var(--mx,50%)_var(--my,50%),rgba(37,99,235,0.08),transparent_60%)]',
        icon: HeadphonesIcon, iconBg: 'bg-gradient-to-br from-indigo-500 to-cyan-500 text-white', iconColor: 'text-white',
        titleColor: 'text-slate-900', textColor: 'text-slate-600', checkColor: 'text-indigo-600',
        tag: 'Humanos', tagColor: 'text-indigo-600',
        title: 'Una persona real, siempre disponible',
        description: 'Nada de bots ni formularios que se pierden. Tienes a alguien que entiende tu caso y responde por WhatsApp.',
        bullets: ['Respuesta el mismo día', 'Acompañamiento hasta el final'],
    },
];

function onTilt(e) {
    const el = e.currentTarget;
    const rect = el.getBoundingClientRect();
    const mx = ((e.clientX - rect.left) / rect.width) * 100;
    const my = ((e.clientY - rect.top) / rect.height) * 100;
    el.style.setProperty('--mx', `${mx}%`);
    el.style.setProperty('--my', `${my}%`);
}

function onReset(e) {
    const el = e.currentTarget;
    el.style.setProperty('--mx', '50%');
    el.style.setProperty('--my', '50%');
}
</script>
