<template>
    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-serif font-bold text-slate-900">Formularios enviados</h1>
        <p class="text-slate-500 mt-1">Formularios de constitución de los clientes</p>
    </div>

    <!-- Filters -->
    <div class="flex flex-wrap gap-3 mb-6">
        <input
            v-model="submissionsSearch"
            type="text"
            placeholder="Buscar por nombre o correo..."
            class="px-4 py-2.5 border border-slate-300 rounded-xl text-sm text-slate-900 w-64 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
            @input="debouncedFetchSubmissions"
        />
        <select v-model="submissionsPaymentFilter" @change="fetchSubmissions()" class="px-4 py-2.5 border border-slate-300 rounded-xl text-sm text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
            <option value="">Todos los pagos</option>
            <option value="paid">Pagado</option>
            <option value="pending">Pendiente</option>
        </select>
        <select v-model="submissionsReviewFilter" @change="fetchSubmissions()" class="px-4 py-2.5 border border-slate-300 rounded-xl text-sm text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
            <option value="">Todos los estados</option>
            <option value="pending">Pendiente de revisión</option>
            <option value="in_review">En revisión</option>
            <option value="completed">Completado</option>
        </select>
    </div>

    <div v-if="submissionsLoading" class="flex items-center justify-center py-20">
        <div class="w-8 h-8 border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
    </div>

    <div v-else class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div v-if="!submissionsList.length" class="px-6 py-16 text-center text-slate-400">
            <DocumentIcon class="w-10 h-10 mx-auto mb-3 text-slate-300" />
            <p>No hay formularios que coincidan con los filtros.</p>
        </div>
        <table v-else class="w-full">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Cliente</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider hidden md:table-cell">Nombres propuestos</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Pago</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider hidden sm:table-cell">Revisión</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider hidden lg:table-cell">Fecha</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Detalle</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <tr
                    v-for="sub in submissionsList"
                    :key="sub.id"
                    tabindex="0"
                    class="hover:bg-slate-50 transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500 focus-visible:ring-inset"
                    :aria-label="`Ver detalle del formulario de ${sub.client_name}`"
                    @click="openSubmissionDetail(sub.id)"
                    @keydown.enter="openSubmissionDetail(sub.id)"
                    @keydown.space.prevent="openSubmissionDetail(sub.id)"
                >
                    <td class="px-6 py-4">
                        <p class="font-medium text-slate-900">{{ sub.client_name }}</p>
                        <p class="text-sm text-slate-500">{{ sub.client_email }}</p>
                    </td>
                    <td class="px-6 py-4 hidden md:table-cell">
                        <div class="flex flex-wrap gap-1">
                            <span v-for="name in sub.company_names" :key="name" class="text-xs bg-slate-100 text-slate-600 px-2 py-0.5 rounded-lg">{{ name }}</span>
                            <span v-if="!sub.company_names?.length" class="text-xs text-slate-400">Sin datos</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full" :class="paymentBadgeClass(sub.payment_status)">
                            {{ sub.payment_status === 'paid' ? 'Pagado' : 'Pendiente' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 hidden sm:table-cell">
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full" :class="reviewBadgeClass(sub.review_status)">
                            {{ reviewLabel(sub.review_status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 hidden lg:table-cell">
                        <span class="text-sm text-slate-500">{{ sub.submitted_at || sub.created_at }}</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <span class="text-sm font-medium text-blue-600 sm:hidden">Ver detalle →</span>
                        <span class="hidden sm:inline text-sm text-blue-600 font-medium">Ver →</span>
                    </td>
                </tr>
            </tbody>
        </table>

        <div v-if="submissionsPagination.last_page > 1" class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
            <p class="text-sm text-slate-500">Página {{ submissionsPagination.current_page }} de {{ submissionsPagination.last_page }}</p>
            <div class="flex gap-2">
                <button type="button" @click="fetchSubmissions(submissionsPagination.current_page - 1)" :disabled="submissionsPagination.current_page <= 1" class="px-3 py-1.5 text-sm bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">Anterior</button>
                <button type="button" @click="fetchSubmissions(submissionsPagination.current_page + 1)" :disabled="submissionsPagination.current_page >= submissionsPagination.last_page" class="px-3 py-1.5 text-sm bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">Siguiente</button>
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
import { onMounted, ref } from 'vue';
import { apiHeaders } from '../../composables/useAuth';
import AdminSubmissionDetailModal from './AdminSubmissionDetailModal.vue';
import { DocumentIcon } from '../../constants/adminIcons';

defineProps({
    userRole: { type: String, default: 'reviewer' },
});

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

function openSubmissionDetail(id) {
    detailSubmissionId.value = id;
}

function onSubmissionDetailChanged() {
    fetchSubmissions(submissionsPagination.value.current_page);
    emit('data-changed');
}

function paymentBadgeClass(status) {
    return status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700';
}

function reviewBadgeClass(status) {
    if (status === 'completed') return 'bg-emerald-100 text-emerald-700';
    if (status === 'in_review') return 'bg-blue-100 text-blue-700';
    return 'bg-slate-100 text-slate-600';
}

function reviewLabel(status) {
    if (status === 'completed') return 'Completado';
    if (status === 'in_review') return 'En revisión';
    return 'Pendiente';
}

onMounted(() => fetchSubmissions());
</script>
