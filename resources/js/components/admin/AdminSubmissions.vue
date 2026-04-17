<template>
    <div class="mb-8 flex items-start justify-between gap-4 flex-wrap">
        <div>
            <h1 class="text-2xl lg:text-[1.9rem] font-serif font-bold text-slate-900 tracking-tight">Solicitudes</h1>
            <p class="text-slate-500 mt-1 text-sm">Formularios enviados por los clientes.</p>
        </div>
    </div>

    <!-- Sticky filter bar -->
    <div class="sticky top-0 lg:top-0 z-20 mb-5 bg-canvas-100/90 backdrop-blur-md py-3 -mx-2 px-2 rounded-2xl">
        <div class="flex flex-wrap items-center gap-2.5">
            <div class="relative flex-1 min-w-[260px] max-w-md">
                <Search class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" />
                <input
                    v-model="submissionsSearch"
                    type="text"
                    placeholder="Buscar por nombre o correo…"
                    class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-gold-400/40 focus:border-gold-400 transition-colors shadow-sm"
                    @input="debouncedFetchSubmissions"
                />
            </div>
            <select v-model="submissionsPaymentFilter" @change="fetchSubmissions()" class="px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-gold-400/40 focus:border-gold-400 shadow-sm">
                <option value="">Todos los pagos</option>
                <option value="paid">Pagado</option>
                <option value="pending">Pendiente</option>
            </select>
            <select v-model="submissionsReviewFilter" @change="fetchSubmissions()" class="px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-gold-400/40 focus:border-gold-400 shadow-sm">
                <option value="">Todos los estados</option>
                <option value="pending">Pendiente de revisión</option>
                <option value="in_review">En revisión</option>
                <option value="completed">Completado</option>
            </select>
        </div>
    </div>

    <div v-if="submissionsLoading" class="flex items-center justify-center py-20">
        <div class="w-8 h-8 border-4 border-slate-200 border-t-gold-500 rounded-full animate-spin"></div>
    </div>

    <div v-else class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div v-if="!submissionsList.length" class="px-6 py-16 text-center">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                <FileStack class="w-7 h-7 text-slate-400" :stroke-width="1.5" />
            </div>
            <p class="text-slate-500">Sin resultados para estos filtros.</p>
        </div>
        <table v-else class="w-full">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50/60">
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em]">Cliente</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em] hidden md:table-cell">Nombre(s) propuesto(s)</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em]">Pago</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em] hidden sm:table-cell">Revisión</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em] hidden lg:table-cell">Fecha</th>
                    <th class="px-6 py-3.5 text-right text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em]">Detalle</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <tr
                    v-for="sub in submissionsList"
                    :key="sub.id"
                    tabindex="0"
                    class="group hover:bg-gold-50/40 transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-inset"
                    :aria-label="`Ver detalle de ${sub.client_name}`"
                    @click="openSubmissionDetail(sub.id)"
                    @keydown.enter="openSubmissionDetail(sub.id)"
                    @keydown.space.prevent="openSubmissionDetail(sub.id)"
                >
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold text-midnight-900 bg-gradient-to-br from-gold-200 to-gold-100 flex-shrink-0">
                                {{ initials(sub.client_name) }}
                            </div>
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-900 truncate">{{ sub.client_name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ sub.client_email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 hidden md:table-cell max-w-xs">
                        <div class="flex flex-wrap gap-1">
                            <span v-for="name in sub.company_names" :key="name" class="text-xs bg-slate-100 text-slate-700 px-2 py-0.5 rounded">{{ name }}</span>
                            <span v-if="!sub.company_names?.length" class="text-xs text-slate-400">—</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span
                            class="inline-flex items-center gap-1 text-[11px] font-bold px-2.5 py-1 rounded-full border"
                            :class="paymentBadgeClass(sub.payment_status)"
                        >
                            <span class="w-1.5 h-1.5 rounded-full" :class="sub.payment_status === 'paid' ? 'bg-emerald-500' : 'bg-amber-500'"></span>
                            {{ sub.payment_status === 'paid' ? 'Pagado' : 'Pendiente' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 hidden sm:table-cell">
                        <span class="text-[11px] font-bold px-2.5 py-1 rounded-full border" :class="reviewBadgeClass(sub.review_status)">
                            {{ reviewLabel(sub.review_status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 hidden lg:table-cell">
                        <span class="text-sm text-slate-500">{{ sub.submitted_at || sub.created_at }}</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <ChevronRight class="inline w-4 h-4 text-slate-400 group-hover:text-gold-600 group-hover:translate-x-0.5 transition-all" />
                    </td>
                </tr>
            </tbody>
        </table>

        <div v-if="submissionsPagination.last_page > 1" class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
            <p class="text-sm text-slate-500">Página {{ submissionsPagination.current_page }} de {{ submissionsPagination.last_page }}</p>
            <div class="flex gap-2">
                <button type="button" @click="fetchSubmissions(submissionsPagination.current_page - 1)" :disabled="submissionsPagination.current_page <= 1" class="px-3.5 py-1.5 text-sm bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 disabled:opacity-50 disabled:cursor-not-allowed transition-colors font-semibold">Anterior</button>
                <button type="button" @click="fetchSubmissions(submissionsPagination.current_page + 1)" :disabled="submissionsPagination.current_page >= submissionsPagination.last_page" class="px-3.5 py-1.5 text-sm bg-slate-900 text-white rounded-lg hover:bg-slate-800 disabled:opacity-50 disabled:cursor-not-allowed transition-colors font-semibold">Siguiente</button>
            </div>
        </div>
    </div>

    <AdminSubmissionDetailModal
        :submission-id="detailSubmissionId"
        :is-admin="userRole === 'admin'"
        @close="detailSubmissionId = null"
        @data-changed="onSubmissionDetailChanged"
        @open-review="(id) => { detailSubmissionId = null; emit('open-review', id); }"
    />
</template>

<script setup>
import { ChevronRight, FileStack, Search } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';
import { apiHeaders } from '../../composables/useAuth';
import AdminSubmissionDetailModal from './AdminSubmissionDetailModal.vue';

defineProps({ userRole: { type: String, default: 'reviewer' } });
const emit = defineEmits(['data-changed', 'open-review']);

const submissionsLoading = ref(false);
const submissionsList = ref([]);
const submissionsSearch = ref('');
const submissionsPaymentFilter = ref('');
const submissionsReviewFilter = ref('');
const submissionsPagination = ref({ current_page: 1, last_page: 1 });
const detailSubmissionId = ref(null);

let debounceTimer = null;

async function fetchSubmissions(page = 1) {
    submissionsLoading.value = true;
    try {
        const params = new URLSearchParams({ page: String(page) });
        if (submissionsSearch.value) params.set('search', submissionsSearch.value);
        if (submissionsPaymentFilter.value) params.set('payment_status', submissionsPaymentFilter.value);
        if (submissionsReviewFilter.value) params.set('review_status', submissionsReviewFilter.value);

        const res = await fetch(`/admin/api/submissions?${params}`, { headers: apiHeaders() });
        if (!res.ok) throw new Error();
        const data = await res.json();
        submissionsList.value = data.data || [];
        submissionsPagination.value = { current_page: data.current_page, last_page: data.last_page };
    } catch {
        submissionsList.value = [];
    } finally {
        submissionsLoading.value = false;
    }
}

function debouncedFetchSubmissions() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => fetchSubmissions(), 400);
}

function openSubmissionDetail(id) { detailSubmissionId.value = id; }

function onSubmissionDetailChanged() {
    fetchSubmissions(submissionsPagination.value.current_page);
    emit('data-changed');
}

function paymentBadgeClass(status) {
    return status === 'paid'
        ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
        : 'bg-amber-50 text-amber-700 border-amber-200';
}

function reviewBadgeClass(status) {
    if (status === 'completed') return 'bg-emerald-50 text-emerald-700 border-emerald-200';
    if (status === 'in_review') return 'bg-indigo-50 text-indigo-700 border-indigo-200';
    return 'bg-slate-50 text-slate-600 border-slate-200';
}

function reviewLabel(status) {
    if (status === 'completed') return 'Completado';
    if (status === 'in_review') return 'En revisión';
    return 'Pendiente';
}

function initials(name) {
    if (!name) return '?';
    const parts = name.trim().split(/\s+/);
    const letters = parts.length >= 2 ? parts[0][0] + parts[1][0] : parts[0].slice(0, 2);
    return letters.toUpperCase();
}

onMounted(() => fetchSubmissions());
</script>
