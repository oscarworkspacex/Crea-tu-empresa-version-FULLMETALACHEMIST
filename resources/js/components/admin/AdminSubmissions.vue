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
                <tr v-for="sub in submissionsList" :key="sub.id" class="hover:bg-slate-50 transition-colors">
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
                        <button type="button" @click="openSubmissionDetail(sub.id)" class="text-sm text-blue-600 hover:text-blue-800 font-medium transition-colors">Ver</button>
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

    <!-- Submission Detail Modal -->
    <div v-if="selectedSubmission" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4" @click.self="selectedSubmission = null">
        <div class="max-w-3xl w-full bg-white rounded-2xl border border-slate-200 shadow-2xl max-h-[90vh] flex flex-col">
            <div class="flex items-center justify-between px-8 py-5 border-b border-slate-100 shrink-0">
                <div>
                    <h3 class="text-xl font-bold text-slate-900">Detalle del formulario</h3>
                    <p class="text-sm text-slate-500">ID: #{{ selectedSubmission.id }}</p>
                </div>
                <button type="button" @click="selectedSubmission = null" class="text-slate-400 hover:text-slate-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-8 py-6 space-y-6">
                <div class="bg-slate-50 rounded-xl p-5">
                    <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-3">Datos del cliente</h4>
                    <div class="grid sm:grid-cols-2 gap-3 text-sm">
                        <div><span class="text-slate-500">Nombre:</span> <span class="font-medium text-slate-900">{{ selectedSubmission.client?.name }}</span></div>
                        <div><span class="text-slate-500">Email:</span> <span class="font-medium text-slate-900">{{ selectedSubmission.client?.email }}</span></div>
                        <div><span class="text-slate-500">Registrado:</span> <span class="text-slate-700">{{ selectedSubmission.client?.registered_at }}</span></div>
                        <div><span class="text-slate-500">Enviado:</span> <span class="text-slate-700">{{ selectedSubmission.submitted_at }}</span></div>
                    </div>
                </div>

                <div class="bg-slate-50 rounded-xl p-5">
                    <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-3">Estado</h4>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-1">Estado de pago</label>
                            <select :value="selectedSubmission.payment_status" @change="updateSubmissionField(selectedSubmission.id, 'payment_status', $event.target.value)" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                                <option value="pending">Pendiente de pago</option>
                                <option value="paid">Pagado</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-1">Estado de revisión</label>
                            <select :value="selectedSubmission.review_status" @change="updateSubmissionField(selectedSubmission.id, 'review_status', $event.target.value)" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                                <option value="pending">Pendiente</option>
                                <option value="in_review">En revisión</option>
                                <option value="completed">Completado</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="block text-sm font-medium text-slate-600 mb-1">Notas internas</label>
                        <textarea :value="selectedSubmission.admin_notes || ''" @blur="updateSubmissionField(selectedSubmission.id, 'admin_notes', $event.target.value)" rows="3" placeholder="Agregar notas sobre este formulario..." class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500 resize-none"></textarea>
                    </div>
                </div>

                <div v-if="selectedSubmission.form_data" class="space-y-4">
                    <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Datos del formulario</h4>

                    <div class="bg-slate-50 rounded-xl p-5">
                        <h5 class="text-sm font-bold text-slate-700 mb-3">Información de la empresa</h5>
                        <div class="grid sm:grid-cols-2 gap-3 text-sm">
                            <div v-if="selectedSubmission.form_data.nombre1"><span class="text-slate-500">Nombre 1:</span> <span class="font-medium text-slate-900">{{ selectedSubmission.form_data.nombre1 }}</span></div>
                            <div v-if="selectedSubmission.form_data.nombre2"><span class="text-slate-500">Nombre 2:</span> <span class="font-medium text-slate-900">{{ selectedSubmission.form_data.nombre2 }}</span></div>
                            <div v-if="selectedSubmission.form_data.nombre3"><span class="text-slate-500">Nombre 3:</span> <span class="font-medium text-slate-900">{{ selectedSubmission.form_data.nombre3 }}</span></div>
                            <div v-if="selectedSubmission.form_data.tipoSociedad"><span class="text-slate-500">Tipo de sociedad:</span> <span class="font-medium text-slate-900">{{ selectedSubmission.form_data.tipoSociedad }}</span></div>
                            <div v-if="selectedSubmission.form_data.domicilio"><span class="text-slate-500">Domicilio:</span> <span class="font-medium text-slate-900">{{ selectedSubmission.form_data.domicilio }}</span></div>
                            <div v-if="selectedSubmission.form_data.duracion"><span class="text-slate-500">Duración:</span> <span class="font-medium text-slate-900">{{ selectedSubmission.form_data.duracion }}</span></div>
                            <div v-if="selectedSubmission.form_data.capitalTotal"><span class="text-slate-500">Capital total:</span> <span class="font-medium text-slate-900">${{ Number(selectedSubmission.form_data.capitalTotal).toLocaleString() }}</span></div>
                            <div v-if="selectedSubmission.form_data.actividadPrincipal"><span class="text-slate-500">Actividad principal:</span> <span class="font-medium text-slate-900">{{ selectedSubmission.form_data.actividadPrincipal }}</span></div>
                        </div>
                        <div v-if="selectedSubmission.form_data.objetoSocial" class="mt-3">
                            <span class="text-sm text-slate-500">Objeto social:</span>
                            <p class="text-sm text-slate-900 mt-1 bg-white rounded-lg p-3 border border-slate-200">{{ selectedSubmission.form_data.objetoSocial }}</p>
                        </div>
                    </div>

                    <div v-if="selectedSubmission.form_data.socios?.length" class="bg-slate-50 rounded-xl p-5">
                        <h5 class="text-sm font-bold text-slate-700 mb-3">Socios ({{ selectedSubmission.form_data.socios.length }})</h5>
                        <div class="space-y-3">
                            <div v-for="(socio, idx) in selectedSubmission.form_data.socios" :key="idx" class="bg-white rounded-lg p-3 border border-slate-200 text-sm">
                                <p class="font-medium text-slate-900 mb-1">Socio {{ idx + 1 }}: {{ socio.nombre || 'Sin nombre' }}</p>
                                <div class="grid sm:grid-cols-2 gap-1 text-slate-600">
                                    <span v-if="socio.email">Email: {{ socio.email }}</span>
                                    <span v-if="socio.telefono">Tel: {{ socio.telefono }}</span>
                                    <span v-if="socio.rfc">RFC: {{ socio.rfc }}</span>
                                    <span v-if="socio.curp">CURP: {{ socio.curp }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-if="selectedSubmission.form_data.capitalRows?.length" class="bg-slate-50 rounded-xl p-5">
                        <h5 class="text-sm font-bold text-slate-700 mb-3">Distribución de capital</h5>
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-slate-200">
                                    <th class="text-left py-2 text-slate-500 font-medium">Socio</th>
                                    <th class="text-right py-2 text-slate-500 font-medium">Partes</th>
                                    <th class="text-right py-2 text-slate-500 font-medium">Valor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(row, idx) in selectedSubmission.form_data.capitalRows" :key="idx" class="border-b border-slate-100">
                                    <td class="py-2 text-slate-900">{{ row.nombre }}</td>
                                    <td class="py-2 text-right text-slate-700">{{ row.partes }}</td>
                                    <td class="py-2 text-right text-slate-700">${{ Number(row.valor || 0).toLocaleString() }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { apiHeaders } from '../../composables/useAuth';
import { DocumentIcon } from '../../constants/adminIcons';

const emit = defineEmits(['data-changed']);

const submissionsLoading = ref(false);
const submissionsList = ref([]);
const submissionsSearch = ref('');
const submissionsPaymentFilter = ref('');
const submissionsReviewFilter = ref('');
const submissionsPagination = ref({ current_page: 1, last_page: 1 });
const selectedSubmission = ref(null);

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

async function openSubmissionDetail(id) {
    try {
        const res = await fetch(`/admin/api/submissions/${id}`, { headers: apiHeaders() });
        if (!res.ok) throw new Error();
        selectedSubmission.value = await res.json();
    } catch {
        alert('Error al cargar el detalle.');
    }
}

async function updateSubmissionField(id, field, value) {
    try {
        const res = await fetch(`/admin/api/submissions/${id}`, {
            method: 'PATCH',
            headers: apiHeaders(),
            body: JSON.stringify({ [field]: value }),
        });
        if (!res.ok) throw new Error();
        if (selectedSubmission.value && selectedSubmission.value.id === id) {
            selectedSubmission.value[field] = value;
        }
        fetchSubmissions(submissionsPagination.value.current_page);
        emit('data-changed');
    } catch {
        alert('Error al actualizar.');
    }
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
