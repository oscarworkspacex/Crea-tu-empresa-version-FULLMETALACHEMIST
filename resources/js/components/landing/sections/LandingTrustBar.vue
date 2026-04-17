<template>
    <section class="relative bg-white border-y border-slate-200/70">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-10 lg:py-14">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-10">
                <RevealOnScroll
                    v-for="(metric, i) in metrics"
                    :key="metric.key"
                    :delay="i * 80"
                    class="flex items-center gap-4"
                >
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0" :class="metric.iconBg">
                        <component :is="metric.icon" class="w-6 h-6" :class="metric.iconColor" :stroke-width="2" />
                    </div>
                    <div>
                        <div class="text-2xl lg:text-3xl font-bold text-slate-900 tracking-tight">
                            <template v-if="metric.counter">
                                <span v-if="metric.prefix">{{ metric.prefix }}</span>
                                <AnimatedCounter :value="metric.counter" :suffix="metric.suffix || ''" :decimals="metric.decimals || 0" />
                            </template>
                            <template v-else>{{ metric.label }}</template>
                        </div>
                        <div class="text-xs lg:text-sm text-slate-500 mt-0.5">{{ metric.caption }}</div>
                    </div>
                </RevealOnScroll>
            </div>
        </div>
    </section>
</template>

<script setup>
import { Building2, Clock, HeartHandshake, ShieldCheck } from 'lucide-vue-next';
import AnimatedCounter from '../../ui/AnimatedCounter.vue';
import RevealOnScroll from '../../ui/RevealOnScroll.vue';

const metrics = [
    { key: 'companies',  icon: Building2,      iconBg: 'bg-blue-50',    iconColor: 'text-blue-600',  counter: 500, prefix: '+', caption: 'empresas constituidas' },
    { key: 'days',       icon: Clock,          iconBg: 'bg-amber-50',   iconColor: 'text-amber-600', label: '5–15 días',                                         caption: 'tiempo promedio de entrega' },
    { key: 'rating',     icon: HeartHandshake, iconBg: 'bg-rose-50',    iconColor: 'text-rose-500',  counter: 4.9, decimals: 1, suffix: '/5',                    caption: 'valoración de fundadores' },
    { key: 'support',    icon: ShieldCheck,    iconBg: 'bg-emerald-50', iconColor: 'text-emerald-600', label: '100%',                                           caption: 'soporte humano real' },
];
</script>
