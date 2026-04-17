<template>
    <div class="max-w-6xl mx-auto space-y-6">
        <!-- Welcome header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl lg:text-3xl font-serif font-bold text-slate-900 leading-tight">
                    Hola, <span class="gradient-text">{{ userName || 'emprendedor' }}</span>
                </h1>
                <p class="text-sm text-slate-500 mt-1 capitalize">{{ todayFormatted }}</p>
            </div>
            <BaseButton
                v-if="data && data.stats.projects_count > 0"
                tag="router-link"
                to="/crear-empresa"
                variant="dark"
                size="md"
                class="!rounded-xl self-start"
            >
                <template #icon-left><Plus class="w-4 h-4" /></template>
                Crear otra empresa
            </BaseButton>
        </div>

        <!-- Loading skeleton -->
        <div v-if="loading" class="space-y-5">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div v-for="i in 4" :key="i" class="bg-white rounded-2xl border border-slate-200 p-5">
                    <BaseSkeleton height="2.5rem" width="2.5rem" rounded="rounded-xl" />
                    <BaseSkeleton height="2rem" width="60%" rounded="rounded-lg" class="mt-4" />
                    <BaseSkeleton height="0.75rem" width="40%" class="mt-2" />
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-8 space-y-4">
                <BaseSkeleton height="1.25rem" width="30%" />
                <BaseSkeleton height="0.5rem" width="100%" />
                <div class="grid grid-cols-4 gap-4 pt-4">
                    <BaseSkeleton v-for="i in 4" :key="i" height="4rem" />
                </div>
            </div>
        </div>

        <!-- Error -->
        <div v-else-if="error" class="text-center py-20">
            <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-rose-50 flex items-center justify-center">
                <AlertTriangle class="w-7 h-7 text-rose-400" />
            </div>
            <p class="text-slate-600">{{ error }}</p>
            <BaseButton variant="dark" size="md" class="mt-4" @click="fetchDashboard">Reintentar</BaseButton>
        </div>

        <template v-else-if="data">
            <!-- Stats cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <RevealOnScroll v-for="(stat, i) in statsCards" :key="stat.key" :delay="i * 60">
                    <div class="relative bg-white rounded-2xl border border-slate-200 p-5 overflow-hidden group hover:border-slate-300 transition-all card-hover">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-11 h-11 rounded-xl flex items-center justify-center" :class="stat.iconBg">
                                <component :is="stat.icon" class="w-5 h-5" :class="stat.iconColor" :stroke-width="2" />
                            </div>
                        </div>
                        <div class="text-2xl lg:text-3xl font-bold text-slate-900 tracking-tight">
                            <template v-if="stat.counter !== null">
                                <AnimatedCounter :value="stat.counter" />
                                <span v-if="stat.suffix" class="text-slate-400 text-base font-semibold">{{ stat.suffix }}</span>
                            </template>
                            <template v-else>{{ stat.label }}</template>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">{{ stat.caption }}</p>
                    </div>
                </RevealOnScroll>
            </div>

            <!-- Pending actions -->
            <div v-if="data.pending_actions.length > 0" class="space-y-3">
                <RevealOnScroll
                    v-for="(action, idx) in data.pending_actions"
                    :key="idx"
                    :delay="idx * 60"
                >
                    <div
                        class="flex items-center gap-4 bg-white rounded-2xl border p-5 shadow-sm transition-all hover:shadow-md group"
                        :class="actionBorderClass(action.type)"
                    >
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0" :class="actionIconBg(action.type)">
                            <Plus       v-if="action.icon === 'plus'"        class="w-5 h-5" :stroke-width="2" />
                            <CreditCard v-else-if="action.icon === 'credit-card'" class="w-5 h-5" :stroke-width="2" />
                            <Eye        v-else-if="action.icon === 'eye'"     class="w-5 h-5" :stroke-width="2" />
                            <Calendar   v-else                                class="w-5 h-5" :stroke-width="2" />
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-slate-900">{{ action.title }}</p>
                            <p class="text-sm text-slate-500 mt-0.5">{{ action.description }}</p>
                        </div>
                        <router-link
                            v-if="action.action_url"
                            :to="action.action_url"
                            class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold text-white bg-slate-900 hover:bg-slate-800 transition-colors shadow-sm"
                        >
                            {{ action.action_label }}
                            <ArrowRight class="w-3.5 h-3.5" />
                        </router-link>
                    </div>
                </RevealOnScroll>
            </div>

            <!-- Active project progress -->
            <RevealOnScroll v-if="data.active_submission" variant="up">
                <div class="bg-white rounded-3xl border border-slate-200 p-6 lg:p-8 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                        <div>
                            <div class="text-xs font-bold uppercase tracking-[0.15em] text-gold-600 mb-1">Tu empresa</div>
                            <h2 class="text-xl font-serif font-bold text-slate-900">
                                {{ data.active_submission.project_name || 'Mi empresa' }}
                            </h2>
                            <div v-if="data.active_submission.society_type" class="mt-1 inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 uppercase tracking-wider">
                                <FileBadge2 class="w-3.5 h-3.5" />
                                {{ data.active_submission.society_type }}
                            </div>
                        </div>
                        <router-link
                            :to="`/mi-cuenta/solicitudes/${data.active_submission.id}`"
                            class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue-700 hover:text-blue-900 transition-colors self-start"
                        >
                            Ver detalles
                            <ArrowRight class="w-4 h-4" />
                        </router-link>
                    </div>

                    <!-- Progress bar with shimmer -->
                    <div class="relative mb-3">
                        <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div
                                class="relative h-full rounded-full transition-[width] duration-1000 ease-out"
                                :class="data.active_submission.tracking_step >= data.stats.total_steps
                                    ? 'bg-gradient-to-r from-emerald-500 to-emerald-400'
                                    : 'bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-500'"
                                :style="{ width: progressPercent }"
                            >
                                <div class="absolute inset-0 bg-[linear-gradient(90deg,transparent,rgba(255,255,255,0.45),transparent)] bg-[length:200%_100%] animate-[shimmer_2.5s_linear_infinite]"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Desktop steps -->
                    <div class="hidden md:grid md:grid-cols-4 lg:grid-cols-8 gap-1 mt-5">
                        <div
                            v-for="(label, stepNum) in data.active_submission.tracking_steps"
                            :key="stepNum"
                            class="text-center"
                        >
                            <div
                                class="relative w-9 h-9 mx-auto rounded-full flex items-center justify-center text-xs font-bold transition-all duration-500 mb-2"
                                :class="stepClass(stepNum)"
                            >
                                <Check v-if="stepNum < data.active_submission.tracking_step" class="w-4 h-4" :stroke-width="2.8" />
                                <span v-else>{{ stepNum }}</span>
                            </div>
                            <p
                                class="text-[10px] leading-tight font-medium"
                                :class="stepNum <= data.active_submission.tracking_step ? 'text-slate-700' : 'text-slate-400'"
                            >{{ label }}</p>
                        </div>
                    </div>

                    <!-- Mobile steps -->
                    <div class="md:hidden mt-5">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-semibold text-slate-900">Paso {{ data.active_submission.tracking_step }} de {{ data.stats.total_steps }}</span>
                            <span class="text-slate-500">{{ data.active_submission.tracking_steps[data.active_submission.tracking_step] || 'En proceso' }}</span>
                        </div>
                    </div>

                    <!-- Completion message -->
                    <div v-if="data.active_submission.tracking_step >= data.stats.total_steps" class="mt-6 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100/50 border border-emerald-200 p-4 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0">
                            <PartyPopper class="w-5 h-5" :stroke-width="2" />
                        </div>
                        <div>
                            <p class="text-sm font-bold text-emerald-800">¡Tu empresa está lista!</p>
                            <p class="text-xs text-emerald-700">Todo el papeleo entregado. Ya puedes abrir cuentas, facturar y contratar.</p>
                        </div>
                    </div>
                </div>
            </RevealOnScroll>

            <!-- Recent activity timeline -->
            <RevealOnScroll v-if="data.recent_logs.length > 0">
                <div class="bg-white rounded-3xl border border-slate-200 p-6 lg:p-8 shadow-sm">
                    <div class="flex items-center gap-2 mb-5">
                        <Activity class="w-4 h-4 text-slate-400" />
                        <h2 class="text-lg font-bold text-slate-900">Actividad reciente</h2>
                    </div>
                    <div class="relative space-y-4">
                        <div class="absolute left-[15px] top-2 bottom-2 w-px bg-gradient-to-b from-slate-200 via-slate-200 to-transparent"></div>
                        <div
                            v-for="log in data.recent_logs"
                            :key="log.id"
                            class="relative flex items-start gap-3"
                        >
                            <div class="relative z-10 w-8 h-8 rounded-full shrink-0 flex items-center justify-center ring-4 ring-white" :class="logIconClass(log.action)">
                                <ArrowUp   v-if="log.action === 'avanzó'"     class="w-4 h-4" :stroke-width="2.4" />
                                <ArrowDown v-else-if="log.action === 'retrocedió'" class="w-4 h-4" :stroke-width="2.4" />
                                <RefreshCw v-else                             class="w-4 h-4" :stroke-width="2.4" />
                            </div>
                            <div class="flex-1 min-w-0 pt-0.5">
                                <p class="text-sm text-slate-900">
                                    <span class="font-semibold">{{ log.step_label }}</span>
                                    <span class="text-slate-500"> — {{ log.action }}</span>
                                </p>
                                <p v-if="log.note" class="text-sm text-slate-600 mt-1.5 bg-slate-50 rounded-xl px-3 py-2">{{ log.note }}</p>
                                <p class="text-xs text-slate-400 mt-1">{{ log.created_at_diff }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </RevealOnScroll>

            <!-- Empty state premium -->
            <RevealOnScroll v-if="data.stats.projects_count === 0" variant="scale">
                <div class="relative overflow-hidden bg-gradient-to-br from-white via-canvas-100 to-blue-50/60 rounded-3xl border border-slate-200 p-8 lg:p-14 shadow-sm text-center">
                    <div class="absolute -top-8 -right-8 w-64 h-64 bg-blue-500/10 rounded-full blur-[80px]"></div>
                    <div class="absolute -bottom-8 -left-8 w-64 h-64 bg-gold-500/10 rounded-full blur-[80px]"></div>

                    <div class="relative">
                        <div class="w-20 h-20 mx-auto mb-6 rounded-3xl bg-gradient-to-br from-midnight-800 to-midnight-600 flex items-center justify-center shadow-xl shadow-midnight-900/20">
                            <Rocket class="w-10 h-10 text-gold-400" :stroke-width="1.6" />
                        </div>
                        <h3 class="text-2xl font-serif font-bold text-slate-900 mb-2">Lanza tu empresa</h3>
                        <p class="text-slate-600 max-w-md mx-auto mb-7">
                            Responde unas preguntas simples y nosotros preparamos todo el papeleo. En días tendrás tu empresa lista para operar.
                        </p>
                        <BaseButton
                            tag="router-link"
                            to="/crear-empresa"
                            variant="primary"
                            size="lg"
                            class="!rounded-full"
                        >
                            Comenzar ahora
                            <template #icon-right><ArrowRight class="w-4 h-4" /></template>
                        </BaseButton>
                        <p class="mt-4 text-xs text-slate-400">Toma ~10 minutos · Sin costo para registrarte</p>
                    </div>
                </div>
            </RevealOnScroll>
        </template>
    </div>
</template>

<script setup>
import {
    Activity, AlertTriangle, ArrowDown, ArrowRight, ArrowUp, Calendar, Check, CreditCard, Eye, FileBadge2,
    FolderKanban, PartyPopper, Plus, RefreshCw, Rocket, Zap,
} from 'lucide-vue-next';
import { computed, onMounted } from 'vue';
import { useApi } from '../../composables/useApi';
import { useCurrentUser } from '../../composables/useCurrentUser';
import {
    actionBorderClass,
    actionIconBg,
    logIconClass,
    progressPercent as calcProgress,
    stepClass as calcStepClass,
} from '../../utils/dashboardHelpers';
import AnimatedCounter from '../ui/AnimatedCounter.vue';
import BaseButton from '../ui/BaseButton.vue';
import BaseSkeleton from '../ui/BaseSkeleton.vue';
import RevealOnScroll from '../ui/RevealOnScroll.vue';

const { name: userName } = useCurrentUser();
const { data, loading, error, execute: fetchDashboard } = useApi('/api/user/dashboard');

const todayFormatted = new Date().toLocaleDateString('es-MX', {
    weekday: 'long', year: 'numeric', month: 'long', day: 'numeric',
});

const paymentLabel = computed(() => {
    if (!data.value) return '—';
    const status = data.value.stats.payment_status;
    if (status === 'paid') return 'Pagado';
    if (status === 'pending') return 'Pendiente';
    return '—';
});

const statsCards = computed(() => {
    if (!data.value) return [];
    const s = data.value.stats;
    return [
        { key: 'projects', icon: FolderKanban,  iconBg: 'bg-blue-50',    iconColor: 'text-blue-600',    counter: s.projects_count, suffix: '',                caption: 'Proyectos' },
        { key: 'step',     icon: Zap,           iconBg: 'bg-amber-50',   iconColor: 'text-amber-600',   counter: s.active_step > 0 ? s.active_step : null, suffix: s.active_step > 0 ? `/${s.total_steps}` : '', label: s.active_step > 0 ? '' : '—', caption: 'Paso actual' },
        { key: 'payment',  icon: CreditCard,    iconBg: s.payment_status === 'paid' ? 'bg-emerald-50' : 'bg-rose-50', iconColor: s.payment_status === 'paid' ? 'text-emerald-600' : 'text-rose-500', counter: null, label: paymentLabel.value, caption: 'Estado de pago' },
        { key: 'days',     icon: Calendar,      iconBg: 'bg-indigo-50',  iconColor: 'text-indigo-600',  counter: s.days_since ?? null, suffix: '', label: s.days_since === null ? '—' : '', caption: 'Días desde envío' },
    ];
});

const progressPercent = computed(() => {
    if (!data.value?.active_submission) return '0%';
    return calcProgress(data.value.active_submission.tracking_step);
});

function stepClass(stepNum) {
    return calcStepClass(stepNum, data.value?.active_submission?.tracking_step ?? 0);
}

onMounted(fetchDashboard);
</script>
