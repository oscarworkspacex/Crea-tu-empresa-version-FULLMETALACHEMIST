<template>
    <div class="min-h-screen bg-[#F8FAFC] font-sans">
        <nav class="fixed top-0 w-full bg-white/80 backdrop-blur-lg border-b border-slate-200/60 z-50 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-3 group cursor-pointer">
                        <div class="relative w-10 h-10 flex items-center justify-center">
                            <div class="absolute inset-0 bg-gradient-to-tr from-slate-900 to-blue-900 rounded-xl shadow-lg"></div>
                            <span class="relative text-amber-400 font-serif font-bold text-xl">L</span>
                        </div>
                        <span class="text-2xl font-serif font-bold text-slate-900 tracking-tight">Legal Flow</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <a
                            href="/mi-cuenta"
                            class="hidden md:inline-flex bg-slate-900 text-white px-6 py-2.5 rounded-full text-sm font-medium hover:bg-blue-900 transition-all duration-300 hover:shadow-lg hover:shadow-blue-900/20 transform hover:-translate-y-0.5"
                        >
                            Mi cuenta
                        </a>
                        <div
                            v-if="currentUserName"
                            class="hidden md:block relative"
                            data-user-menu
                        >
                            <button
                                type="button"
                                @click.stop="toggleUserMenu"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium text-slate-600 bg-slate-100 border border-slate-200 hover:bg-slate-200 transition-colors"
                            >
                                <span>¡Hola, {{ currentUserName }}!</span>
                                <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div
                                v-if="showUserMenu"
                                class="absolute right-0 mt-2 w-40 bg-white border border-slate-200 rounded-xl shadow-lg p-2 z-50"
                            >
                                <button
                                    type="button"
                                    @click="performLogout"
                                    class="w-full text-left px-3 py-2 rounded-lg text-sm text-slate-700 hover:bg-slate-100 transition-colors"
                                >
                                    Cerrar sesión
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <section class="pt-32 pb-20 px-6 lg:px-8">
            <div class="max-w-4xl mx-auto">
                <div v-if="loading" class="flex items-center justify-center py-32">
                    <div class="w-10 h-10 border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
                </div>

                <div v-else-if="loadError" class="text-center py-32">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-rose-50 flex items-center justify-center">
                        <svg class="w-8 h-8 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>
                    </div>
                    <p class="text-slate-600">{{ loadError }}</p>
                    <button type="button" @click="fetchSubmission" class="mt-4 px-5 py-2.5 bg-slate-900 text-white rounded-full text-sm font-medium hover:bg-blue-900 transition-colors">
                        Reintentar
                    </button>
                </div>

                <div v-else-if="!submission" class="text-center py-32">
                    <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-slate-100 flex items-center justify-center">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h2 class="text-2xl font-serif font-bold text-slate-900 mb-2">Aún no hay solicitudes de tu empresa</h2>
                    <p class="text-slate-500 mb-6 max-w-md mx-auto">
                        Cuando completes y envíes el formulario de constitución, aquí podrás dar seguimiento al progreso de tu solicitud.
                    </p>
                    <a
                        href="/iniciar-sesion"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-amber-500 text-slate-900 rounded-full text-sm font-bold hover:bg-amber-400 transition-all duration-300 hover:shadow-lg"
                    >
                        Iniciar mi solicitud
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>

                <div v-else>
                    <div class="mb-10">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-600">Seguimiento</p>
                        <h1 class="mt-2 text-3xl lg:text-4xl font-serif font-bold text-slate-900">Mi solicitud</h1>
                        <p
                            v-if="submission.project_name"
                            class="mt-2 text-lg font-semibold text-slate-800"
                        >
                            {{ submission.project_name }}
                        </p>
                        <div class="mt-3 flex flex-wrap items-center gap-3 text-sm text-slate-500">
                            <span v-if="submission.company_names?.length">
                                <span class="text-slate-500">Denominaciones: </span>
                                <span class="font-medium text-slate-700">{{ submission.company_names.join(' / ') }}</span>
                            </span>
                            <span v-if="submission.society_type" class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-xs font-medium uppercase">
                                {{ submission.society_type }}
                            </span>
                            <span v-if="submission.submitted_at">Enviado el {{ submission.submitted_at }}</span>
                        </div>
                    </div>

                    <!-- Tracking Timeline -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm mb-8">
                        <h2 class="text-lg font-bold text-slate-900 mb-8">Progreso de tu solicitud</h2>

                        <div class="relative">
                            <div class="hidden md:block">
                                <!-- Horizontal line -->
                                <div class="absolute top-6 left-0 right-0 h-0.5 bg-slate-200"></div>
                                <div
                                    class="absolute top-6 left-0 h-0.5 bg-amber-500 transition-all duration-700 ease-out"
                                    :style="{ width: progressWidth }"
                                ></div>

                                <div class="relative flex justify-between">
                                    <div
                                        v-for="(label, stepNum) in submission.tracking_steps"
                                        :key="stepNum"
                                        class="flex flex-col items-center text-center"
                                        :style="{ width: `${100 / totalSteps}%` }"
                                    >
                                        <div
                                            class="relative z-10 w-12 h-12 rounded-full flex items-center justify-center border-2 transition-all duration-500"
                                            :class="stepCircleClass(stepNum)"
                                        >
                                            <svg v-if="stepNum <= submission.tracking_step" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            <span v-else class="text-sm font-bold">{{ stepNum }}</span>
                                        </div>
                                        <p
                                            class="mt-3 text-xs font-semibold leading-tight max-w-[120px] transition-colors duration-300"
                                            :class="stepNum <= submission.tracking_step ? 'text-slate-900' : 'text-slate-400'"
                                        >
                                            {{ label }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Mobile vertical layout -->
                            <div class="md:hidden space-y-0">
                                <div
                                    v-for="(label, stepNum) in submission.tracking_steps"
                                    :key="stepNum"
                                    class="flex items-start gap-4"
                                >
                                    <div class="flex flex-col items-center">
                                        <div
                                            class="w-10 h-10 rounded-full flex items-center justify-center border-2 shrink-0 transition-all duration-500"
                                            :class="stepCircleClass(stepNum)"
                                        >
                                            <svg v-if="stepNum <= submission.tracking_step" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            <span v-else class="text-xs font-bold">{{ stepNum }}</span>
                                        </div>
                                        <div
                                            v-if="Number(stepNum) < totalSteps"
                                            class="w-0.5 h-8 transition-colors duration-500"
                                            :class="stepNum < submission.tracking_step ? 'bg-amber-500' : 'bg-slate-200'"
                                        ></div>
                                    </div>
                                    <div class="pt-2 pb-4">
                                        <p
                                            class="text-sm font-semibold transition-colors duration-300"
                                            :class="stepNum <= submission.tracking_step ? 'text-slate-900' : 'text-slate-400'"
                                        >
                                            {{ label }}
                                        </p>
                                        <p
                                            v-if="stepNum === submission.tracking_step"
                                            class="text-xs text-amber-600 font-medium mt-0.5"
                                        >
                                            En progreso
                                        </p>
                                        <p
                                            v-else-if="stepNum < submission.tracking_step"
                                            class="text-xs text-emerald-600 font-medium mt-0.5"
                                        >
                                            Completado
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-if="submission.tracking_step <= 1" class="mt-8 rounded-xl bg-amber-50 border border-amber-200 p-4">
                            <p class="text-sm text-amber-800 font-medium">Tu solicitud ha sido recibida y está siendo revisada por nuestro equipo. Pronto verás avances aquí.</p>
                        </div>

                        <div v-else-if="submission.tracking_step >= totalSteps" class="mt-8 rounded-xl bg-emerald-50 border border-emerald-200 p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-emerald-800">Proceso completado</p>
                                    <p class="text-xs text-emerald-600">Recibiste tu testimonio y boleta de inscripción ante el RPPyC. Tu empresa está legalmente constituida.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Activity log -->
                    <div v-if="submission.logs?.length" class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
                        <h2 class="text-lg font-bold text-slate-900 mb-6">Historial de actividad</h2>
                        <div class="space-y-4">
                            <div
                                v-for="log in submission.logs"
                                :key="log.id"
                                class="flex items-start gap-4 pb-4 border-b border-slate-100 last:border-0 last:pb-0"
                            >
                                <div class="w-8 h-8 rounded-full shrink-0 flex items-center justify-center" :class="logIconClass(log.action)">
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
                                    <p class="text-xs text-slate-400 mt-1">{{ log.created_at }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { apiHeaders, performLogout, useUserMenu } from '../composables/useAuth';
import { TOTAL_TRACKING_STEPS } from '../utils/dashboardHelpers';

defineProps({
    currentUserName: { type: String, default: '' },
});

const { showUserMenu, toggleUserMenu } = useUserMenu();

const loading = ref(false);
const loadError = ref('');
const submission = ref(null);

const totalSteps = computed(() => {
    const steps = submission.value?.tracking_steps;
    if (!steps || typeof steps !== 'object') return TOTAL_TRACKING_STEPS;
    return Object.keys(steps).length;
});

const progressWidth = computed(() => {
    if (!submission.value || submission.value.tracking_step <= 0) return '0%';
    const n = totalSteps.value;
    if (n <= 1) return '100%';
    const step = Math.min(submission.value.tracking_step, n);
    return `${((step - 1) / (n - 1)) * 100}%`;
});

function stepCircleClass(stepNum) {
    const current = submission.value?.tracking_step ?? 0;
    if (stepNum < current) return 'bg-amber-500 border-amber-500 text-white shadow-lg shadow-amber-500/30';
    if (stepNum === current) return 'bg-amber-500 border-amber-500 text-white shadow-lg shadow-amber-500/30 ring-4 ring-amber-100';
    return 'bg-white border-slate-300 text-slate-400';
}

function logIconClass(action) {
    if (action === 'avanzó') return 'bg-emerald-100 text-emerald-600';
    if (action === 'retrocedió') return 'bg-amber-100 text-amber-600';
    return 'bg-slate-100 text-slate-500';
}

async function fetchSubmission() {
    loading.value = true;
    loadError.value = '';
    try {
        const res = await fetch('/api/my-submission', { headers: apiHeaders() });
        if (!res.ok) throw new Error();
        const data = await res.json();
        submission.value = data.submission;
    } catch {
        loadError.value = 'No pudimos cargar tu solicitud. Inténtalo de nuevo.';
    } finally {
        loading.value = false;
    }
}

onMounted(fetchSubmission);
</script>
