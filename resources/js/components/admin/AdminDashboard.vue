<template>
    <div class="mb-8 flex items-start justify-between gap-4 flex-wrap">
        <div>
            <div class="inline-flex items-center gap-1.5 rounded-full bg-gold-50 border border-gold-200 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-gold-700 mb-3">
                <Sparkles class="w-3 h-3" />
                Resumen
            </div>
            <h1 class="text-2xl lg:text-[1.9rem] font-serif font-bold text-slate-900 tracking-tight">
                Panel de control
            </h1>
            <p class="text-slate-500 mt-1 text-sm">Vista general de la operación.</p>
        </div>
    </div>

    <!-- Loading skeleton -->
    <template v-if="loading">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div v-for="i in 4" :key="i" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
                <BaseSkeleton height="2.5rem" width="2.5rem" rounded="0.75rem" />
                <BaseSkeleton height="1.8rem" width="50%" />
                <BaseSkeleton height="0.8rem" width="70%" />
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <BaseSkeleton height="1.2rem" width="30%" />
            <BaseSkeleton v-for="i in 4" :key="i" height="3rem" />
        </div>
    </template>

    <template v-else>
        <!-- Stats grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div
                v-for="card in statsCards"
                :key="card.label"
                class="group relative bg-white rounded-2xl border border-slate-200 p-6 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-slate-200/60 transition-all duration-300 overflow-hidden"
            >
                <div class="absolute top-0 right-0 w-24 h-24 rounded-full blur-2xl opacity-0 group-hover:opacity-40 transition-opacity" :class="card.glowClass"></div>
                <div class="relative flex items-center justify-between mb-4">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center" :class="card.bgClass">
                        <component :is="card.icon" class="w-5 h-5" :class="card.iconClass" :stroke-width="1.9" />
                    </div>
                </div>
                <AnimatedCounter
                    :value="card.value"
                    :duration="1100"
                    class="text-[2rem] leading-none font-bold text-slate-900 tabular-nums"
                />
                <p class="text-sm text-slate-500 mt-1.5">{{ card.label }}</p>
            </div>
        </div>

        <!-- Recent -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-serif font-bold text-slate-900">Solicitudes recientes</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Las 5 últimas enviadas al panel.</p>
                </div>
            </div>

            <div v-if="!recentSubmissions.length" class="px-6 py-16 text-center">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                    <FileStack class="w-7 h-7 text-slate-400" :stroke-width="1.5" />
                </div>
                <p class="text-slate-500 text-sm">Sin solicitudes por ahora.</p>
            </div>

            <div v-else class="divide-y divide-slate-100">
                <div
                    v-for="sub in recentSubmissions"
                    :key="sub.id"
                    role="button"
                    tabindex="0"
                    class="group px-6 py-4 w-full flex items-center justify-between hover:bg-gold-50/40 transition-colors cursor-pointer text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-inset"
                    @click="$emit('open-submission', sub.id)"
                    @keydown.enter="$emit('open-submission', sub.id)"
                    @keydown.space.prevent="$emit('open-submission', sub.id)"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold text-midnight-900 bg-gradient-to-br from-gold-200 to-gold-100 flex-shrink-0">
                            {{ getInitials(sub.client_name) }}
                        </div>
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-900 truncate">{{ sub.client_name }}</p>
                            <p class="text-sm text-slate-500 truncate">{{ sub.client_email }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0 pl-4">
                        <span
                            class="inline-flex items-center gap-1 text-[11px] font-bold px-2.5 py-1 rounded-full border"
                            :class="sub.payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200'"
                        >
                            <span class="w-1.5 h-1.5 rounded-full" :class="sub.payment_status === 'paid' ? 'bg-emerald-500' : 'bg-amber-500'"></span>
                            {{ sub.payment_status === 'paid' ? 'Pagado' : 'Pendiente' }}
                        </span>
                        <span class="text-xs text-slate-400 hidden md:inline">{{ sub.submitted_at }}</span>
                        <ChevronRight class="w-4 h-4 text-slate-400 group-hover:text-gold-600 group-hover:translate-x-0.5 transition-all" />
                    </div>
                </div>
            </div>
        </div>
    </template>
</template>

<script setup>
import { ChevronRight, Clock, DollarSign, FileStack, Sparkles, Users } from 'lucide-vue-next';
import { computed } from 'vue';
import AnimatedCounter from '../ui/AnimatedCounter.vue';
import BaseSkeleton from '../ui/BaseSkeleton.vue';

defineEmits(['open-submission']);

const props = defineProps({
    loading: { type: Boolean, default: true },
    data: { type: Object, default: () => ({ stats: {}, recent_submissions: [] }) },
});

const recentSubmissions = computed(() => {
    const d = props.data || {};
    const raw = d.recent_submissions ?? d.recentSubmissions ?? d.data?.recent_submissions;
    if (Array.isArray(raw)) return raw;
    if (raw && typeof raw === 'object') return Object.values(raw);
    return [];
});

const statsCards = computed(() => {
    const s = props.data.stats || {};
    return [
        { label: 'Clientes registrados', value: Number(s.total_clients || 0), icon: Users, bgClass: 'bg-indigo-50', iconClass: 'text-indigo-600', glowClass: 'bg-indigo-300' },
        { label: 'Solicitudes enviadas', value: Number(s.total_submissions || 0), icon: FileStack, bgClass: 'bg-slate-100', iconClass: 'text-slate-700', glowClass: 'bg-slate-300' },
        { label: 'Pagadas', value: Number(s.paid_submissions || 0), icon: DollarSign, bgClass: 'bg-emerald-50', iconClass: 'text-emerald-600', glowClass: 'bg-emerald-300' },
        { label: 'Por revisar', value: Number(s.pending_review || 0), icon: Clock, bgClass: 'bg-gold-50', iconClass: 'text-gold-700', glowClass: 'bg-gold-300' },
    ];
});

function getInitials(name) {
    if (!name) return '?';
    const parts = name.trim().split(/\s+/);
    const letters = parts.length >= 2 ? parts[0][0] + parts[1][0] : parts[0].slice(0, 2);
    return letters.toUpperCase();
}
</script>
