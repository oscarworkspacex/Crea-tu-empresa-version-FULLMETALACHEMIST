<template>
    <div
        v-if="visible"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="client-form-modal-title"
        @click.self="close"
    >
        <div
            v-if="submissionView"
            class="max-w-5xl w-full bg-white rounded-2xl border border-slate-200 shadow-2xl max-h-[92vh] flex flex-col"
        >
            <div class="flex items-start justify-between gap-4 px-6 sm:px-8 py-5 border-b border-slate-100 shrink-0">
                <div class="min-w-0 flex-1">
                    <h3 id="client-form-modal-title" class="text-xl font-bold text-slate-900">Tu formulario enviado</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Información que registraste al enviar la solicitud
                        <span v-if="submissionView.submitted_at">&mdash; {{ submissionView.submitted_at }}</span>
                    </p>
                </div>
                <button type="button" class="text-slate-400 hover:text-slate-600 shrink-0 mt-0.5" aria-label="Cerrar" @click="close">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="px-6 sm:px-8 py-4 border-b border-slate-100 shrink-0 bg-slate-50/80">
                <p class="text-sm text-slate-600">
                    Vista de solo lectura. Si necesitas corregir algún dato, contáctanos y te indicamos los pasos.
                </p>
            </div>

            <div class="flex-1 min-h-0 flex flex-col">
                <div class="flex-1 overflow-y-auto px-6 sm:px-8 py-6">
                    <div v-if="!hasFormPayload" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                        No hay datos detallados del formulario asociados a esta solicitud.
                    </div>

                    <template v-else>
                        <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm mb-8">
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

                    <div class="space-y-10 pb-4">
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

                        <div v-show="activeTab === 5" class="space-y-6">
                            <div class="rounded-2xl bg-slate-900 text-white p-6 shadow-sm">
                                <h3 class="font-bold text-lg">Resumen de tu información</h3>
                                <p class="text-slate-300 text-sm mt-1">Así quedó registrada al momento del envío.</p>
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
                                <h4 class="font-bold text-slate-900 mb-4">Estado de tu solicitud</h4>
                                <div class="grid sm:grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <span class="text-slate-500">ID de solicitud:</span>
                                        <span class="ml-1 font-medium text-slate-900">#{{ submissionView.id }}</span>
                                    </div>
                                    <div>
                                        <span class="text-slate-500">Estado de pago:</span>
                                        <span class="ml-1 font-medium" :class="submissionView.payment_status === 'paid' ? 'text-emerald-700' : 'text-amber-700'">
                                            {{ submissionView.payment_status === 'paid' ? 'Pagado' : 'Pendiente de pago' }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-slate-500">Estado de revisión:</span>
                                        <span class="ml-1 font-medium text-slate-900">{{ reviewStatusLabel }}</span>
                                    </div>
                                    <div>
                                        <span class="text-slate-500">Fecha de envío:</span>
                                        <span class="ml-1 font-medium text-slate-900">{{ submissionView.submitted_at }}</span>
                                    </div>
                                    <div v-if="submissionView.updated_at">
                                        <span class="text-slate-500">Última actualización:</span>
                                        <span class="ml-1 font-medium text-slate-900">{{ submissionView.updated_at }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </template>
                </div>

                <div
                    v-if="hasFormPayload"
                    class="shrink-0 px-6 sm:px-8 py-4 bg-white border-t border-slate-100 flex items-center justify-between gap-4"
                >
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
                        <span class="text-sm text-slate-500 hidden sm:inline">Paso {{ activeTab }} de {{ tabs.length }}</span>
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
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, provide, ref, watch } from 'vue';
import { useIntakeForm } from '../../composables/useIntakeForm';
import { useIntakeGenerators } from '../../composables/useIntakeGenerators';
import IntakeCapitalSection from '../intake/IntakeCapitalSection.vue';
import IntakeSociosSection from '../intake/IntakeSociosSection.vue';
import IntakeTabActivity from '../intake/IntakeTabActivity.vue';
import IntakeTabAdministration from '../intake/IntakeTabAdministration.vue';
import IntakeTabCompanyInfo from '../intake/IntakeTabCompanyInfo.vue';

const props = defineProps({
    visible: { type: Boolean, default: false },
    /** Objeto devuelto por GET /api/my-submissions/{id} (incluye form_data). */
    submission: { type: Object, default: null },
});

const emit = defineEmits(['close']);

provide('intakeReadonly', true);

const {
    form, capitalRows, socios, representantes, consejoIntegrantes, comisarios,
    partnerLabel, hydrateFromData,
} = useIntakeForm();

const generators = useIntakeGenerators(form);

const activeTab = ref(1);

const submissionView = computed(() => (
    props.visible && props.submission ? props.submission : null
));

const tabs = [
    { id: 1, title: 'Nombre, tipo, domicilio y duración', subtitle: 'Secciones 1, 2, 3 y 4' },
    { id: 2, title: 'Actividad de la empresa', subtitle: 'Sección 5' },
    { id: 3, title: 'Capital social e integrantes', subtitle: 'Secciones 6 y 7' },
    { id: 4, title: 'Administración y representantes', subtitle: 'Secciones 8, 9 y 10' },
    { id: 5, title: 'Resumen', subtitle: 'Tu solicitud' },
];

const currentTabData = computed(() => tabs.find((t) => t.id === activeTab.value) || tabs[0]);

const hasFormPayload = computed(() => {
    const fd = submissionView.value?.form_data;
    return fd && typeof fd === 'object' && Object.keys(fd).length > 0;
});

const reviewStatusLabel = computed(() => {
    const s = submissionView.value;
    if (!s) return '';
    if (s.review_status === 'completed') return 'Completado';
    if (s.review_status === 'in_review') return 'En revisión';
    return 'Pendiente';
});

function stepCircleClass(tabId) {
    if (tabId === activeTab.value) return 'bg-blue-900 text-white ring-4 ring-blue-900/20';
    if (tabId < activeTab.value) return 'bg-blue-100 text-blue-900';
    return 'bg-white text-slate-400 border-2 border-slate-200';
}

function close() {
    emit('close');
}

watch(
    submissionView,
    (s) => {
        if (!s) {
            return;
        }
        activeTab.value = 1;
        hydrateFromData(s.form_data || {});
    },
    { immediate: true },
);
</script>
