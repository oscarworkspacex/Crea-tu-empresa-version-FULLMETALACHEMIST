<template>
    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-serif font-bold text-slate-900">Panel de Control</h1>
        <p class="text-slate-500 mt-1">Resumen general del sistema</p>
    </div>

    <div v-if="loading" class="flex items-center justify-center py-20">
        <div class="w-8 h-8 border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
    </div>

    <template v-else>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
            <div v-for="card in statsCards" :key="card.label" class="bg-white rounded-2xl border border-slate-200 p-6 hover:shadow-lg hover:shadow-slate-200/50 transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center" :class="card.bgClass">
                        <component :is="card.icon" class="w-5 h-5" :class="card.iconClass" />
                    </div>
                </div>
                <p class="text-3xl font-bold text-slate-900">{{ card.value }}</p>
                <p class="text-sm text-slate-500 mt-1">{{ card.label }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-900">Formularios recientes</h2>
            </div>
            <div v-if="!recentSubmissions.length" class="px-6 py-12 text-center text-slate-400">
                <DocumentIcon class="w-10 h-10 mx-auto mb-3 text-slate-300" />
                <p>No hay formularios enviados todavía.</p>
            </div>
            <div v-else class="divide-y divide-slate-100">
                <div
                    v-for="sub in recentSubmissions"
                    :key="sub.id"
                    role="button"
                    tabindex="0"
                    class="px-6 py-4 w-full flex items-center justify-between hover:bg-slate-50 transition-colors cursor-pointer text-left border-0 bg-transparent font-inherit focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500 focus-visible:ring-inset rounded-none"
                    @click="$emit('open-submission', sub.id)"
                    @keydown.enter="$emit('open-submission', sub.id)"
                    @keydown.space.prevent="$emit('open-submission', sub.id)"
                >
                    <div>
                        <p class="font-medium text-slate-900">{{ sub.client_name }}</p>
                        <p class="text-sm text-slate-500">{{ sub.client_email }}</p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full" :class="sub.payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'">
                            {{ sub.payment_status === 'paid' ? 'Pagado' : 'Pendiente' }}
                        </span>
                        <span class="text-xs text-slate-400">{{ sub.submitted_at }}</span>
                        <span class="text-xs font-medium text-blue-600 hidden sm:inline">Ver detalle →</span>
                    </div>
                </div>
            </div>
        </div>
    </template>
</template>

<script setup>
import { computed } from 'vue';
import { ClockIcon, DocumentIcon, MoneyIcon, UsersIcon } from '../../constants/adminIcons';

defineEmits(['open-submission']);

const props = defineProps({
    loading: { type: Boolean, default: true },
    data: { type: Object, default: () => ({ stats: {}, recent_submissions: [] }) },
});

const recentSubmissions = computed(() => {
    const d = props.data || {};
    const raw = d.recent_submissions ?? d.recentSubmissions ?? d.data?.recent_submissions;
    if (Array.isArray(raw)) {
        return raw;
    }
    if (raw && typeof raw === 'object') {
        return Object.values(raw);
    }
    return [];
});

const statsCards = computed(() => {
    const s = props.data.stats || {};
    return [
        { label: 'Clientes registrados', value: s.total_clients || 0, icon: UsersIcon, bgClass: 'bg-blue-100', iconClass: 'text-blue-600' },
        { label: 'Formularios enviados', value: s.total_submissions || 0, icon: DocumentIcon, bgClass: 'bg-slate-100', iconClass: 'text-slate-600' },
        { label: 'Pagados', value: s.paid_submissions || 0, icon: MoneyIcon, bgClass: 'bg-emerald-100', iconClass: 'text-emerald-600' },
        { label: 'Pendientes de revisión', value: s.pending_review || 0, icon: ClockIcon, bgClass: 'bg-amber-100', iconClass: 'text-amber-600' },
    ];
});
</script>
