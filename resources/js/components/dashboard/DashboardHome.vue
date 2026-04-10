<template>
    <div class="max-w-6xl mx-auto space-y-6">
        <!-- Welcome header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl lg:text-3xl font-serif font-bold text-slate-900">
                    Bienvenido, {{ userName }}
                </h1>
                <p class="text-sm text-slate-500 mt-1">{{ todayFormatted }}</p>
            </div>
            <router-link
                v-if="data && data.stats.projects_count > 0"
                to="/iniciar-sesion"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-slate-900 hover:bg-blue-900 shadow-sm transition-all duration-200 hover:shadow-md self-start"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Nueva solicitud
            </router-link>
        </div>

        <!-- Loading -->
        <div v-if="loading" class="flex items-center justify-center py-24">
            <div class="w-8 h-8 border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
        </div>

        <!-- Error -->
        <div v-else-if="error" class="text-center py-20">
            <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-rose-50 flex items-center justify-center">
                <svg class="w-7 h-7 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>
            </div>
            <p class="text-slate-600">{{ error }}</p>
            <button type="button" @click="fetchDashboard" class="mt-4 px-5 py-2.5 bg-slate-900 text-white rounded-xl text-sm font-medium hover:bg-blue-900 transition-colors">
                Reintentar
            </button>
        </div>

        <template v-else-if="data">
            <!-- Stats cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                        </div>
                    </div>
                    <p class="text-2xl font-bold text-slate-900">{{ data.stats.projects_count }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">Proyectos</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                    </div>
                    <p class="text-2xl font-bold text-slate-900">
                        {{ data.stats.active_step > 0 ? `${data.stats.active_step}/${data.stats.total_steps}` : '—' }}
                    </p>
                    <p class="text-xs text-slate-500 mt-0.5">Paso actual</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center" :class="data.stats.payment_status === 'paid' ? 'bg-emerald-50' : 'bg-rose-50'">
                            <svg class="w-5 h-5" :class="data.stats.payment_status === 'paid' ? 'text-emerald-600' : 'text-rose-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        </div>
                    </div>
                    <p class="text-2xl font-bold text-slate-900">{{ paymentLabel }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">Estado de pago</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    </div>
                    <p class="text-2xl font-bold text-slate-900">{{ data.stats.days_since !== null ? data.stats.days_since : '—' }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">Días desde envío</p>
                </div>
            </div>

            <!-- Pending actions -->
            <div v-if="data.pending_actions.length > 0" class="space-y-3">
                <div
                    v-for="(action, idx) in data.pending_actions"
                    :key="idx"
                    class="flex items-center gap-4 bg-white rounded-2xl border p-5 shadow-sm transition-all hover:shadow-md"
                    :class="actionBorderClass(action.type)"
                >
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0" :class="actionIconBg(action.type)">
                        <svg v-if="action.icon === 'plus'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        <svg v-else-if="action.icon === 'credit-card'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        <svg v-else-if="action.icon === 'eye'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-slate-900">{{ action.title }}</p>
                        <p class="text-sm text-slate-500 mt-0.5">{{ action.description }}</p>
                    </div>
                    <router-link
                        v-if="action.action_url"
                        :to="action.action_url"
                        class="shrink-0 px-4 py-2 rounded-xl text-sm font-semibold text-white bg-slate-900 hover:bg-blue-900 transition-colors shadow-sm"
                    >
                        {{ action.action_label }}
                    </router-link>
                </div>
            </div>

            <!-- Active project progress -->
            <div v-if="data.active_submission" class="bg-white rounded-2xl border border-slate-200 p-6 lg:p-8 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Progreso del proyecto</h2>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-sm text-slate-600 font-medium">{{ data.active_submission.project_name || 'Mi empresa' }}</span>
                            <span v-if="data.active_submission.society_type" class="text-xs text-slate-400 uppercase font-medium px-2 py-0.5 rounded-full bg-slate-100">{{ data.active_submission.society_type }}</span>
                        </div>
                    </div>
                    <router-link
                        :to="`/mi-cuenta/solicitudes/${data.active_submission.id}`"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue-700 hover:text-blue-900 transition-colors self-start"
                    >
                        Ver detalles
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </router-link>
                </div>

                <!-- Progress bar -->
                <div class="relative mb-3">
                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div
                            class="h-full rounded-full transition-all duration-700 ease-out"
                            :class="data.active_submission.tracking_step >= data.stats.total_steps ? 'bg-emerald-500' : 'bg-gradient-to-r from-blue-600 to-cyan-500'"
                            :style="{ width: progressPercent }"
                        ></div>
                    </div>
                </div>

                <!-- Steps -->
                <div class="hidden md:grid md:grid-cols-4 lg:grid-cols-8 gap-1 mt-4">
                    <div
                        v-for="(label, stepNum) in data.active_submission.tracking_steps"
                        :key="stepNum"
                        class="text-center"
                    >
                        <div
                            class="w-8 h-8 mx-auto rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300 mb-1.5"
                            :class="stepClass(stepNum)"
                        >
                            <svg v-if="stepNum < data.active_submission.tracking_step" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            <span v-else>{{ stepNum }}</span>
                        </div>
                        <p class="text-[10px] leading-tight font-medium" :class="stepNum <= data.active_submission.tracking_step ? 'text-slate-700' : 'text-slate-400'">
                            {{ label }}
                        </p>
                    </div>
                </div>

                <!-- Mobile steps -->
                <div class="md:hidden mt-4">
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-medium text-slate-700">
                            Paso {{ data.active_submission.tracking_step }} de {{ data.stats.total_steps }}
                        </span>
                        <span class="text-slate-500">
                            {{ data.active_submission.tracking_steps[data.active_submission.tracking_step] || 'En proceso' }}
                        </span>
                    </div>
                </div>

                <!-- Completion message -->
                <div v-if="data.active_submission.tracking_step >= data.stats.total_steps" class="mt-6 rounded-xl bg-emerald-50 border border-emerald-200 p-4 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-emerald-800">Proceso completado</p>
                        <p class="text-xs text-emerald-600">Testimonio y boleta de inscripción ante el RPPyC entregados. Tu empresa está legalmente constituida.</p>
                    </div>
                </div>
            </div>

            <!-- Recent activity -->
            <div v-if="data.recent_logs.length > 0" class="bg-white rounded-2xl border border-slate-200 p-6 lg:p-8 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900 mb-5">Actividad reciente</h2>
                <div class="space-y-4">
                    <div
                        v-for="log in data.recent_logs"
                        :key="log.id"
                        class="flex items-start gap-3"
                    >
                        <div class="w-8 h-8 rounded-full shrink-0 flex items-center justify-center mt-0.5" :class="logIconClass(log.action)">
                            <svg v-if="log.action === 'avanzó'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                            <svg v-else-if="log.action === 'retrocedió'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                            <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-slate-900">
                                <span class="font-semibold">{{ log.step_label }}</span>
                                <span class="text-slate-500"> — {{ log.action }}</span>
                            </p>
                            <p v-if="log.note" class="text-sm text-slate-600 mt-1 bg-slate-50 rounded-lg px-3 py-2">{{ log.note }}</p>
                            <p class="text-xs text-slate-400 mt-1">{{ log.created_at_diff }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty state -->
            <div v-if="data.stats.projects_count === 0" class="bg-white rounded-2xl border border-slate-200 p-8 lg:p-12 shadow-sm text-center">
                <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50 flex items-center justify-center">
                    <svg class="w-10 h-10 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <h3 class="text-xl font-serif font-bold text-slate-900 mb-2">Constituye tu empresa</h3>
                <p class="text-slate-500 max-w-md mx-auto mb-6">
                    Completa el formulario de constitución y nuestro equipo se encargará del proceso legal para que empieces a operar.
                </p>
                <router-link
                    to="/iniciar-sesion"
                    class="inline-flex items-center gap-2 px-8 py-3.5 rounded-xl text-base font-bold text-white bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-500 shadow-lg shadow-blue-600/20 hover:shadow-xl hover:shadow-blue-600/30 transition-all duration-300 transform hover:-translate-y-0.5"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Comenzar ahora
                </router-link>
            </div>
        </template>
    </div>
</template>

<script setup>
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

const { name: userName } = useCurrentUser();

const { data, loading, error, execute: fetchDashboard } = useApi('/api/user/dashboard');

const todayFormatted = new Date().toLocaleDateString('es-MX', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric',
});

const paymentLabel = computed(() => {
    if (!data.value) return '—';
    const status = data.value.stats.payment_status;
    if (status === 'paid') return 'Pagado';
    if (status === 'pending') return 'Pendiente';
    return '—';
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
