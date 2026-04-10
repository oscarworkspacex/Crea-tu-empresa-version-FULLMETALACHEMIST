<template>
    <div class="max-w-6xl mx-auto space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-serif font-bold text-slate-900">Mis solicitudes</h1>
                <p class="text-sm text-slate-500 mt-1">Consulta el estado de tus trámites de constitución</p>
            </div>
            <router-link
                to="/iniciar-sesion"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-slate-900 hover:bg-blue-900 shadow-sm transition-all duration-200 hover:shadow-md self-start"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Nueva solicitud
            </router-link>
        </div>

        <div v-if="loading" class="flex items-center justify-center py-24">
            <div class="w-8 h-8 border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
        </div>

        <div v-else-if="submissions.length === 0" class="bg-white rounded-2xl border border-slate-200 p-8 lg:p-12 shadow-sm text-center">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-slate-100 flex items-center justify-center">
                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <p class="text-slate-600 font-medium mb-1">Aún no tienes solicitudes</p>
            <p class="text-sm text-slate-400 mb-5">Inicia el proceso de constitución de tu empresa</p>
            <router-link to="/iniciar-sesion" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-500 shadow-lg shadow-blue-600/20 hover:shadow-xl transition-all">
                Comenzar ahora
            </router-link>
        </div>

        <div v-else class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-slate-100">
                            <th class="text-left text-xs font-semibold uppercase tracking-wider text-slate-400 px-6 py-4">Proyecto</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wider text-slate-400 px-6 py-4 hidden sm:table-cell">Tipo</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wider text-slate-400 px-6 py-4">Progreso</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wider text-slate-400 px-6 py-4 hidden md:table-cell">Pago</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wider text-slate-400 px-6 py-4 hidden lg:table-cell">Fecha</th>
                            <th class="px-6 py-4"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr
                            v-for="sub in submissions"
                            :key="sub.id"
                            class="group hover:bg-slate-50/50 transition-colors cursor-pointer"
                            @click="$router.push(`/mi-cuenta/solicitudes/${sub.id}`)"
                        >
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-900 truncate max-w-[200px]">{{ sub.project_name || 'Proyecto sin nombre' }}</p>
                                <p class="text-xs text-slate-400 sm:hidden mt-0.5">{{ sub.society_type }}</p>
                            </td>
                            <td class="px-6 py-4 hidden sm:table-cell">
                                <span class="text-xs text-slate-600 uppercase font-medium">{{ sub.society_type || '—' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-16 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                        <div
                                            class="h-full rounded-full transition-all"
                                            :class="sub.tracking_step >= TOTAL_TRACKING_STEPS ? 'bg-emerald-500' : 'bg-blue-600'"
                                            :style="{ width: `${Math.round((Math.min(sub.tracking_step, TOTAL_TRACKING_STEPS) / TOTAL_TRACKING_STEPS) * 100)}%` }"
                                        ></div>
                                    </div>
                                    <span class="text-xs font-medium" :class="sub.tracking_step >= TOTAL_TRACKING_STEPS ? 'text-emerald-600' : 'text-slate-600'">
                                        {{ sub.tracking_step >= TOTAL_TRACKING_STEPS ? 'Completado' : `${sub.tracking_step}/${TOTAL_TRACKING_STEPS}` }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 hidden md:table-cell">
                                <span
                                    class="inline-flex items-center text-xs font-medium px-2.5 py-1 rounded-full"
                                    :class="sub.payment_status === 'paid'
                                        ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                                        : 'bg-amber-50 text-amber-700 border border-amber-200'"
                                >
                                    {{ sub.payment_status === 'paid' ? 'Pagado' : 'Pendiente' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 hidden lg:table-cell">
                                <span class="text-xs text-slate-500">{{ sub.submitted_at }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <svg class="w-4 h-4 text-slate-300 group-hover:text-slate-500 transition-colors inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted } from 'vue';
import { useApi } from '../../composables/useApi';
import { TOTAL_TRACKING_STEPS } from '../../utils/dashboardHelpers';

const { data: rawData, loading, execute: fetchSubmissions } = useApi('/api/my-submissions');
const submissions = computed(() => rawData.value?.submissions ?? []);

onMounted(fetchSubmissions);
</script>
