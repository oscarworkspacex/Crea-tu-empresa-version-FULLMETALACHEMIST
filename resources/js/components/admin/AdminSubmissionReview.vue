<template>
    <div>
        <div v-if="loading" class="flex items-center justify-center py-20">
            <div class="w-10 h-10 border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
        </div>

        <div v-else-if="loadError" class="text-center py-20">
            <p class="text-slate-600 mb-4">{{ loadError }}</p>
            <button type="button" class="px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold" @click="$emit('back')">Volver al panel</button>
        </div>

        <template v-else-if="detail">
            <!-- Review banner -->
            <div class="mb-6 rounded-2xl border border-blue-200 bg-blue-50 px-6 py-4 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-blue-900">Modo de revisión</p>
                        <p class="text-sm text-blue-700 truncate">
                            Revisando formulario de <strong>{{ detail.client?.name }}</strong>
                            <span class="text-blue-500">({{ detail.client?.email }})</span>
                            &mdash; Enviado: {{ detail.submitted_at }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button
                        type="button"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold border border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-100 transition-colors"
                        @click="showEmailModal = true"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                        </svg>
                        Enviar por correo
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 transition-colors"
                        @click="$emit('back')"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                        Volver al panel
                    </button>
                </div>
            </div>

            <!-- Stepper -->
            <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm mb-10">
                <div class="hidden md:flex items-start">
                    <template v-for="(tab, index) in tabs" :key="tab.id">
                        <button
                            type="button"
                            class="group flex flex-col items-center flex-shrink-0 cursor-pointer"
                            @click="activeTab = tab.id"
                        >
                            <div
                                class="w-11 h-11 rounded-full flex items-center justify-center text-sm font-bold transition-all duration-200"
                                :class="stepCircleClass(tab.id)"
                            >
                                <svg v-if="tab.id < activeTab" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                <span v-else>{{ tab.id }}</span>
                            </div>
                            <span
                                class="mt-2.5 text-[11px] font-semibold text-center leading-tight max-w-[130px] transition-colors duration-200"
                                :class="tab.id === activeTab
                                    ? 'text-blue-900'
                                    : tab.id < activeTab
                                        ? 'text-slate-600'
                                        : 'text-slate-400'"
                            >{{ tab.title }}</span>
                        </button>
                        <div
                            v-if="index < tabs.length - 1"
                            class="flex-1 h-0.5 mx-2 mt-[21px] rounded-full transition-colors duration-300"
                            :class="tab.id < activeTab ? 'bg-blue-900' : 'bg-slate-200'"
                        />
                    </template>
                </div>

                <div class="md:hidden">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-bold text-blue-900 uppercase tracking-wider">Paso {{ activeTab }} de {{ tabs.length }}</span>
                        <div class="flex gap-1.5 items-center">
                            <div
                                v-for="tab in tabs"
                                :key="'dot-' + tab.id"
                                class="h-2 rounded-full transition-all duration-300 cursor-pointer"
                                :class="tab.id === activeTab
                                    ? 'w-8 bg-blue-900'
                                    : tab.id < activeTab
                                        ? 'w-2 bg-blue-900/40'
                                        : 'w-2 bg-slate-300'"
                                @click="activeTab = tab.id"
                            />
                        </div>
                    </div>
                    <p class="text-sm font-bold text-slate-900">{{ currentTabData.title }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ currentTabData.subtitle }}</p>
                </div>
            </div>

            <!-- Tab content -->
            <div class="space-y-10">
                <IntakeTabCompanyInfo
                    v-show="activeTab === 1"
                    :form="form"
                    :generators="generators"
                />

                <IntakeTabActivity
                    v-show="activeTab === 2"
                    :form="form"
                    :generators="generators"
                />

                <div v-show="activeTab === 3" class="space-y-10">
                    <IntakeCapitalSection
                        :form="form"
                        :capital-rows="capitalRows"
                        :socios="socios"
                        :partner-label="partnerLabel"
                        :minimum-socios-count="1"
                    />
                    <IntakeSociosSection
                        :socios="socios"
                        :partner-label="partnerLabel"
                        :minimum-socios-count="1"
                    />
                </div>

                <IntakeTabAdministration
                    v-show="activeTab === 4"
                    :form="form"
                    :representantes="representantes"
                    :consejo-integrantes="consejoIntegrantes"
                    :comisarios="comisarios"
                />

                <!-- Review info panel instead of summary/submit -->
                <div v-show="activeTab === 5" class="space-y-6">
                    <div class="rounded-2xl bg-slate-900 text-white p-6 shadow-sm">
                        <h3 class="font-bold text-lg">Resumen del formulario</h3>
                        <p class="text-slate-300 text-sm mt-1">Datos enviados por el cliente.</p>
                        <div class="grid md:grid-cols-2 gap-3 mt-4 text-sm">
                            <p v-if="form.proyectoNombre?.trim()">Proyecto: {{ form.proyectoNombre.trim() }}</p>
                            <p>Nombre: {{ form.nombre1 || 'No especificado' }}</p>
                            <p>{{ partnerLabel }}s: {{ socios.length }}</p>
                            <p>Capital: ${{ (form.capitalTotal || 0).toLocaleString('es-MX') }} MXN</p>
                            <p>Administración: {{ form.adminTipo === 'unico' ? 'Administrador único' : 'Consejo' }}</p>
                            <p>Actividad: {{ form.actividadPrincipal || 'No especificada' }}</p>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                        <h4 class="font-bold text-slate-900 mb-4">Información del expediente</h4>
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-slate-500">ID del formulario:</span>
                                <span class="ml-1 font-medium text-slate-900">#{{ detail.id }}</span>
                            </div>
                            <div>
                                <span class="text-slate-500">Estado de pago:</span>
                                <span class="ml-1 font-medium" :class="detail.payment_status === 'paid' ? 'text-emerald-700' : 'text-amber-700'">
                                    {{ detail.payment_status === 'paid' ? 'Pagado' : 'Pendiente' }}
                                </span>
                            </div>
                            <div>
                                <span class="text-slate-500">Estado de revisión:</span>
                                <span class="ml-1 font-medium text-slate-900">{{ reviewStatusLabel }}</span>
                            </div>
                            <div>
                                <span class="text-slate-500">Revisor asignado:</span>
                                <span class="ml-1 font-medium text-slate-900">{{ detail.reviewer_name || 'Sin asignar' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-500">Fecha de envío:</span>
                                <span class="ml-1 font-medium text-slate-900">{{ detail.submitted_at }}</span>
                            </div>
                            <div>
                                <span class="text-slate-500">Última actualización:</span>
                                <span class="ml-1 font-medium text-slate-900">{{ detail.updated_at }}</span>
                            </div>
                        </div>
                        <div v-if="detail.admin_notes" class="mt-4 pt-4 border-t border-slate-100">
                            <span class="text-sm text-slate-500">Notas internas:</span>
                            <p class="mt-1 text-sm text-slate-900 bg-slate-50 rounded-lg p-3 border border-slate-200">{{ detail.admin_notes }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom navigation -->
            <div class="mt-10 flex items-center justify-between">
                <button
                    v-if="activeTab > 1"
                    type="button"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition-colors"
                    @click="activeTab--"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Atrás
                </button>
                <div v-else></div>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-slate-500">Paso {{ activeTab }} de {{ tabs.length }}</span>
                    <button
                        v-if="activeTab < tabs.length"
                        type="button"
                        class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-blue-900 hover:bg-blue-800 shadow-sm transition-colors"
                        @click="activeTab++"
                    >
                        Continuar
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>
        </template>

        <SendEmailModal
            :visible="showEmailModal"
            :submission-id="detail?.id ?? null"
            @close="showEmailModal = false"
            @sent="showEmailModal = false"
        />
    </div>
</template>

<script setup>
import { computed, provide, ref, watch } from 'vue';
import { apiHeaders } from '../../composables/useAuth';
import { useIntakeForm } from '../../composables/useIntakeForm';
import { useIntakeGenerators } from '../../composables/useIntakeGenerators';
import IntakeCapitalSection from '../intake/IntakeCapitalSection.vue';
import IntakeSociosSection from '../intake/IntakeSociosSection.vue';
import IntakeTabActivity from '../intake/IntakeTabActivity.vue';
import IntakeTabAdministration from '../intake/IntakeTabAdministration.vue';
import IntakeTabCompanyInfo from '../intake/IntakeTabCompanyInfo.vue';
import SendEmailModal from './SendEmailModal.vue';

const props = defineProps({
    submissionId: { type: Number, required: true },
});

defineEmits(['back']);

provide('intakeReadonly', true);

const {
    form, capitalRows, socios, representantes, consejoIntegrantes, comisarios,
    partnerLabel, hydrateFromData,
} = useIntakeForm();

const generators = useIntakeGenerators(form);

const detail = ref(null);
const loading = ref(true);
const loadError = ref('');
const activeTab = ref(1);
const showEmailModal = ref(false);

const tabs = [
    { id: 1, title: 'Nombre, tipo, domicilio y duración', subtitle: 'Secciones 1, 2, 3 y 4' },
    { id: 2, title: 'Actividad de la empresa', subtitle: 'Sección 5' },
    { id: 3, title: 'Capital social e integrantes', subtitle: 'Secciones 6 y 7' },
    { id: 4, title: 'Administración y representantes', subtitle: 'Secciones 8, 9 y 10' },
    { id: 5, title: 'Resumen del expediente', subtitle: 'Información del revisor' },
];

const currentTabData = computed(() => tabs.find(t => t.id === activeTab.value) || tabs[0]);

const reviewStatusLabel = computed(() => {
    if (!detail.value) return '';
    if (detail.value.review_status === 'completed') return 'Completado';
    if (detail.value.review_status === 'in_review') return 'En revisión';
    return 'Pendiente';
});

function stepCircleClass(tabId) {
    if (tabId === activeTab.value) return 'bg-blue-900 text-white ring-4 ring-blue-900/20';
    if (tabId < activeTab.value) return 'bg-blue-100 text-blue-900';
    return 'bg-white text-slate-400 border-2 border-slate-200';
}

async function loadSubmission(id) {
    loading.value = true;
    loadError.value = '';
    detail.value = null;
    try {
        const res = await fetch(`/admin/api/submissions/${id}`, { headers: apiHeaders() });
        if (!res.ok) throw new Error();
        const data = await res.json();
        detail.value = data;
        if (data.form_data) {
            hydrateFromData(data.form_data);
        }
    } catch {
        loadError.value = 'No se pudo cargar el formulario. Intenta de nuevo.';
    } finally {
        loading.value = false;
    }
}

watch(
    () => props.submissionId,
    (id) => {
        if (id) {
            activeTab.value = 1;
            loadSubmission(id);
        }
    },
    { immediate: true },
);
</script>
