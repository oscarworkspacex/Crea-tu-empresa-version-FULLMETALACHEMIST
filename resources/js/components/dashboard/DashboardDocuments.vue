<template>
    <div class="max-w-4xl mx-auto space-y-6">
        <div>
            <h1 class="text-2xl font-serif font-bold text-slate-900">Documentos</h1>
            <p class="text-sm text-slate-500 mt-1">Entregables de tu proceso de constitución</p>
        </div>

        <div v-if="loading" class="flex items-center justify-center py-24">
            <div class="w-8 h-8 border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
        </div>

        <div v-else-if="!activeSubmission" class="bg-white rounded-2xl border border-slate-200 p-8 lg:p-12 shadow-sm text-center">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-slate-100 flex items-center justify-center">
                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <p class="text-slate-600 font-medium mb-1">No hay documentos disponibles</p>
            <p class="text-sm text-slate-400">Inicia una solicitud para ver los entregables de tu proceso</p>
        </div>

        <template v-else>
            <div class="bg-white rounded-2xl border border-slate-200 p-6 lg:p-8 shadow-sm">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">{{ activeSubmission.project_name || 'Mi empresa' }}</h2>
                        <p class="text-sm text-slate-500">Paso {{ activeSubmission.tracking_step }} de {{ totalTrackingSteps }}</p>
                    </div>
                </div>

                <div class="space-y-3">
                    <div
                        v-for="doc in documents"
                        :key="doc.id"
                        class="flex items-center gap-4 p-4 rounded-xl border transition-colors"
                        :class="doc.available ? 'border-emerald-200 bg-emerald-50/50' : 'border-slate-100 bg-slate-50/50'"
                    >
                        <div
                            class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0"
                            :class="doc.available ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-400'"
                        >
                            <svg v-if="doc.available" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium" :class="doc.available ? 'text-slate-900' : 'text-slate-500'">
                                {{ doc.name }}
                            </p>
                            <p class="text-xs mt-0.5" :class="doc.available ? 'text-emerald-600' : 'text-slate-400'">
                                {{ doc.available ? 'Paso completado' : doc.pendingText }}
                            </p>
                        </div>
                        <span
                            class="text-xs font-medium px-2.5 py-1 rounded-full shrink-0"
                            :class="doc.available
                                ? 'bg-emerald-100 text-emerald-700'
                                : 'bg-slate-100 text-slate-500'"
                        >
                            {{ doc.available ? 'Listo' : 'Pendiente' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-blue-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        <p class="text-sm font-medium text-blue-900">Sobre la entrega de documentos</p>
                        <p class="text-sm text-blue-700 mt-1">
                            Los documentos estarán disponibles para descarga conforme avance tu proceso de constitución.
                            Al completarse todos los pasos, podrás acceder a tu acta constitutiva y demás entregables desde esta sección.
                        </p>
                    </div>
                </div>
            </div>
        </template>
    </div>
</template>

<script setup>
import { computed, onMounted } from 'vue';
import { useApi } from '../../composables/useApi';
import { TOTAL_TRACKING_STEPS } from '../../utils/dashboardHelpers';

const { data: dashData, loading, execute: fetchData } = useApi('/api/user/dashboard');

const activeSubmission = computed(() => dashData.value?.active_submission ?? null);

const totalTrackingSteps = computed(() => dashData.value?.stats?.total_steps ?? TOTAL_TRACKING_STEPS);

const documents = computed(() => {
    const step = activeSubmission.value?.tracking_step ?? 0;
    return [
        { id: 'denominacion', name: 'Permiso de denominación (SE)', requiredStep: 2, available: step >= 2, pendingText: 'Disponible al completar paso 2' },
        { id: 'proyecto', name: 'Proyecto de estatutos', requiredStep: 4, available: step >= 4, pendingText: 'Disponible al completar paso 4' },
        { id: 'acta', name: 'Acta constitutiva', requiredStep: 6, available: step >= 6, pendingText: 'Disponible al completar paso 6' },
        { id: 'rfc', name: 'Inscripción en RFC', requiredStep: 7, available: step >= 7, pendingText: 'Disponible al completar paso 7' },
        { id: 'csf', name: 'Constancia de situación fiscal', requiredStep: 7, available: step >= 7, pendingText: 'Disponible al completar paso 7' },
        { id: 'estatutos', name: 'Estatutos inscritos en RPPyC', requiredStep: 8, available: step >= 8, pendingText: 'Disponible al completar paso 8' },
    ];
});

onMounted(fetchData);
</script>
