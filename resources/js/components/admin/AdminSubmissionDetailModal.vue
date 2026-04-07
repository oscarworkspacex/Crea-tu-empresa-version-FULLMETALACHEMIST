<template>
    <div
        v-if="submissionId != null"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="submission-detail-title"
        @click.self="close"
    >
        <div v-if="loadError" class="max-w-md w-full bg-white rounded-2xl border border-slate-200 shadow-2xl p-8 text-center">
            <p class="text-slate-700">{{ loadError }}</p>
            <button type="button" class="mt-4 px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-medium" @click="close">
                Cerrar
            </button>
        </div>
        <div v-else-if="loading" class="max-w-sm w-full bg-white rounded-2xl border border-slate-200 shadow-2xl p-12 flex justify-center">
            <div class="w-10 h-10 border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin" />
        </div>
        <div v-else-if="detail" class="max-w-3xl w-full bg-white rounded-2xl border border-slate-200 shadow-2xl max-h-[90vh] flex flex-col">
            <div class="flex items-start justify-between gap-4 px-8 py-5 border-b border-slate-100 shrink-0">
                <div class="flex flex-wrap items-center gap-3 min-w-0 flex-1">
                    <div class="min-w-0">
                        <h3 id="submission-detail-title" class="text-xl font-bold text-slate-900">Detalle del formulario</h3>
                        <p class="text-sm text-slate-500">ID: #{{ detail.id }}</p>
                    </div>
                    <button
                        type="button"
                        class="shrink-0 px-4 py-2 rounded-xl text-sm font-semibold border border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100 transition-colors"
                        @click="openFullReview"
                    >
                        Ver formulario completo
                    </button>
                    <button
                        type="button"
                        class="shrink-0 px-4 py-2 rounded-xl text-sm font-semibold border border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-100 transition-colors"
                        @click="showEmailModal = true"
                    >
                        Enviar por correo
                    </button>
                    <button
                        v-if="isAdmin"
                        type="button"
                        class="shrink-0 px-4 py-2 rounded-xl text-sm font-semibold border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                        :disabled="deleting"
                        @click="confirmAndDelete"
                    >
                        {{ deleting ? 'Eliminando…' : 'Eliminar formulario' }}
                    </button>
                </div>
                <button type="button" class="text-slate-400 hover:text-slate-600 shrink-0 mt-0.5" aria-label="Cerrar" @click="close">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-8 py-6 space-y-6">
                <div class="bg-slate-50 rounded-xl p-5">
                    <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-3">Datos del cliente</h4>
                    <div class="grid sm:grid-cols-2 gap-3 text-sm">
                        <div><span class="text-slate-500">Nombre:</span> <span class="font-medium text-slate-900">{{ detail.client?.name }}</span></div>
                        <div><span class="text-slate-500">Email:</span> <span class="font-medium text-slate-900">{{ detail.client?.email }}</span></div>
                        <div><span class="text-slate-500">Registrado:</span> <span class="text-slate-700">{{ detail.client?.registered_at }}</span></div>
                        <div><span class="text-slate-500">Enviado:</span> <span class="text-slate-700">{{ detail.submitted_at }}</span></div>
                    </div>
                </div>

                <div class="bg-slate-50 rounded-xl p-5">
                    <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-3">Estado</h4>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-1">Estado de pago</label>
                            <select :value="detail.payment_status" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500" @change="updateField('payment_status', $event.target.value)">
                                <option value="pending">Pendiente de pago</option>
                                <option value="paid">Pagado</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-1">Estado de revisión</label>
                            <select :value="detail.review_status" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500" @change="updateField('review_status', $event.target.value)">
                                <option value="pending">Pendiente</option>
                                <option value="in_review">En revisión</option>
                                <option value="completed">Completado</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="block text-sm font-medium text-slate-600 mb-1">Notas internas</label>
                        <textarea :value="detail.admin_notes || ''" rows="3" placeholder="Agregar notas sobre este formulario..." class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500 resize-none" @blur="updateField('admin_notes', $event.target.value)"></textarea>
                    </div>
                </div>

                <div class="bg-slate-50 rounded-xl p-5">
                    <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-3">Seguimiento del proceso</h4>
                    <div class="flex flex-wrap items-end gap-3">
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-sm font-medium text-slate-600 mb-1">Paso actual</label>
                            <select
                                :value="detail.tracking_step || 0"
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500"
                                @change="pendingTrackingStep = Number($event.target.value)"
                            >
                                <option :value="0">Sin iniciar</option>
                                <option :value="1">1. Captura de información</option>
                                <option :value="2">2. Denominación autorizada</option>
                                <option :value="3">3. Revisa tu proyecto</option>
                                <option :value="4">4. Agenda fecha de firma</option>
                                <option :value="5">5. Inscrito en RFC UEFM</option>
                                <option :value="6">6. Estatutos inscritos y entregados</option>
                            </select>
                        </div>
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-sm font-medium text-slate-600 mb-1">Nota (opcional)</label>
                            <input
                                v-model="trackingNote"
                                type="text"
                                placeholder="Nota para el cliente..."
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500"
                            />
                        </div>
                        <button
                            type="button"
                            class="shrink-0 px-4 py-2 rounded-xl text-sm font-semibold bg-amber-500 text-slate-900 hover:bg-amber-400 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                            :disabled="pendingTrackingStep === null || updatingTracking"
                            @click="updateTrackingStep"
                        >
                            {{ updatingTracking ? 'Guardando…' : 'Actualizar paso' }}
                        </button>
                    </div>
                    <p v-if="trackingMessage" class="mt-2 text-sm" :class="trackingMessageError ? 'text-rose-600' : 'text-emerald-600'">{{ trackingMessage }}</p>
                </div>

                <div v-if="detail.form_data" class="space-y-4">
                    <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Datos del formulario</h4>

                    <div class="bg-slate-50 rounded-xl p-5">
                        <h5 class="text-sm font-bold text-slate-700 mb-3">Información de la empresa</h5>
                        <div class="grid sm:grid-cols-2 gap-3 text-sm">
                            <div v-if="detail.form_data.proyectoNombre"><span class="text-slate-500">Nombre del proyecto (cliente):</span> <span class="font-medium text-slate-900">{{ detail.form_data.proyectoNombre }}</span></div>
                            <div v-if="detail.form_data.nombre1"><span class="text-slate-500">Nombre 1:</span> <span class="font-medium text-slate-900">{{ detail.form_data.nombre1 }}</span></div>
                            <div v-if="detail.form_data.nombre2"><span class="text-slate-500">Nombre 2:</span> <span class="font-medium text-slate-900">{{ detail.form_data.nombre2 }}</span></div>
                            <div v-if="detail.form_data.nombre3"><span class="text-slate-500">Nombre 3:</span> <span class="font-medium text-slate-900">{{ detail.form_data.nombre3 }}</span></div>
                            <div v-if="detail.form_data.tipoSociedad"><span class="text-slate-500">Tipo de sociedad:</span> <span class="font-medium text-slate-900">{{ detail.form_data.tipoSociedad }}</span></div>
                            <div v-if="detail.form_data.domicilio"><span class="text-slate-500">Domicilio:</span> <span class="font-medium text-slate-900">{{ detail.form_data.domicilio }}</span></div>
                            <div v-if="detail.form_data.duracion"><span class="text-slate-500">Duración:</span> <span class="font-medium text-slate-900">{{ detail.form_data.duracion }}</span></div>
                            <div v-if="detail.form_data.capitalTotal"><span class="text-slate-500">Capital total:</span> <span class="font-medium text-slate-900">${{ Number(detail.form_data.capitalTotal).toLocaleString() }}</span></div>
                            <div v-if="detail.form_data.actividadPrincipal"><span class="text-slate-500">Actividad principal:</span> <span class="font-medium text-slate-900">{{ detail.form_data.actividadPrincipal }}</span></div>
                        </div>
                        <div v-if="detail.form_data.objetoSocial" class="mt-3">
                            <span class="text-sm text-slate-500">Objeto social:</span>
                            <p class="text-sm text-slate-900 mt-1 bg-white rounded-lg p-3 border border-slate-200">{{ detail.form_data.objetoSocial }}</p>
                        </div>
                    </div>

                    <div v-if="detail.form_data.socios?.length" class="bg-slate-50 rounded-xl p-5">
                        <h5 class="text-sm font-bold text-slate-700 mb-3">Socios ({{ detail.form_data.socios.length }})</h5>
                        <div class="space-y-3">
                            <div v-for="(socio, idx) in detail.form_data.socios" :key="idx" class="bg-white rounded-lg p-3 border border-slate-200 text-sm">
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

                    <div v-if="detail.form_data.capitalRows?.length" class="bg-slate-50 rounded-xl p-5">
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
                                <tr v-for="(row, idx) in detail.form_data.capitalRows" :key="idx" class="border-b border-slate-100">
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

        <SendEmailModal
            :visible="showEmailModal"
            :submission-id="detail?.id ?? null"
            @close="showEmailModal = false"
            @sent="onEmailSent"
        />
    </div>
</template>

<script setup>
import { ref, watch } from 'vue';
import { apiHeaders } from '../../composables/useAuth';
import SendEmailModal from './SendEmailModal.vue';

const props = defineProps({
    submissionId: {
        validator: (v) => v === null || typeof v === 'number',
        default: null,
    },
    isAdmin: { type: Boolean, default: false },
});

const emit = defineEmits(['close', 'data-changed', 'open-review']);

const detail = ref(null);
const loading = ref(false);
const loadError = ref('');
const deleting = ref(false);
const showEmailModal = ref(false);
const pendingTrackingStep = ref(null);
const trackingNote = ref('');
const updatingTracking = ref(false);
const trackingMessage = ref('');
const trackingMessageError = ref(false);

async function loadDetail(id) {
    loadError.value = '';
    detail.value = null;
    loading.value = true;
    try {
        const res = await fetch(`/admin/api/submissions/${id}`, { headers: apiHeaders() });
        if (!res.ok) throw new Error();
        detail.value = await res.json();
    } catch {
        loadError.value = 'Error al cargar el detalle.';
    } finally {
        loading.value = false;
    }
}

watch(
    () => props.submissionId,
    (id) => {
        pendingTrackingStep.value = null;
        trackingNote.value = '';
        trackingMessage.value = '';
        if (id == null) {
            detail.value = null;
            loadError.value = '';
            return;
        }
        loadDetail(id);
    },
    { immediate: true },
);

function close() {
    emit('close');
}

function openFullReview() {
    if (detail.value) {
        emit('open-review', detail.value.id);
        close();
    }
}

async function updateField(field, value) {
    if (!detail.value || props.submissionId == null) return;
    const id = detail.value.id;
    try {
        const res = await fetch(`/admin/api/submissions/${id}`, {
            method: 'PATCH',
            headers: apiHeaders(),
            body: JSON.stringify({ [field]: value }),
        });
        if (!res.ok) throw new Error();
        if (detail.value && detail.value.id === id) {
            detail.value[field] = value;
        }
        emit('data-changed');
    } catch {
        alert('Error al actualizar.');
    }
}

async function updateTrackingStep() {
    if (pendingTrackingStep.value === null || !detail.value || updatingTracking.value) return;
    updatingTracking.value = true;
    trackingMessage.value = '';
    try {
        const res = await fetch(`/admin/api/submissions/${detail.value.id}/tracking`, {
            method: 'PATCH',
            headers: apiHeaders(),
            body: JSON.stringify({
                tracking_step: pendingTrackingStep.value,
                note: trackingNote.value || null,
            }),
        });
        if (!res.ok) throw new Error();
        const data = await res.json();
        if (detail.value) {
            detail.value.tracking_step = data.tracking_step;
        }
        trackingMessage.value = 'Paso actualizado correctamente.';
        trackingMessageError.value = false;
        trackingNote.value = '';
        pendingTrackingStep.value = null;
        emit('data-changed');
    } catch {
        trackingMessage.value = 'Error al actualizar el paso.';
        trackingMessageError.value = true;
    } finally {
        updatingTracking.value = false;
    }
}

function onEmailSent() {
    emit('data-changed');
}

async function confirmAndDelete() {
    if (!detail.value || !props.isAdmin || deleting.value) return;
    const ok = window.confirm(
        '¿Eliminar este formulario enviado? Esta acción no se puede deshacer. La cuenta del cliente no se elimina; solo este expediente.',
    );
    if (!ok) return;

    deleting.value = true;
    try {
        const res = await fetch(`/admin/api/submissions/${detail.value.id}`, {
            method: 'DELETE',
            headers: apiHeaders(),
        });
        if (res.status === 403) {
            alert('No tienes permiso para eliminar formularios.');
            return;
        }
        if (!res.ok) throw new Error();
        emit('data-changed');
        close();
    } catch {
        alert('No se pudo eliminar el formulario.');
    } finally {
        deleting.value = false;
    }
}
</script>
