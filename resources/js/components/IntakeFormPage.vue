<template>
    <div class="min-h-screen bg-[#F8FAFC] font-sans">
        <IntakeNav :current-user-name="currentUserName" />

        <section id="iniciar-sesion" class="bg-slate-50 border-y border-slate-200/70 pt-32 pb-28">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="mb-10">
                    <div class="mb-4">
                        <FlashMessage :message="googleAuthNotice" type="success" variant="light" />
                    </div>
                    <div class="mb-4">
                        <FlashMessage :message="googleAuthError" type="error" variant="light" />
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-600">Constitución de una sociedad (México)</p>
                    <h2 class="mt-2 text-3xl lg:text-4xl font-serif font-bold text-slate-900">Información de tu sociedad</h2>
                    <p class="mt-3 text-slate-600 max-w-3xl">
                        Completa esta información para preparar tu expediente legal. Al final podrás revisar y enviar documentos.
                    </p>
                </div>

                <form class="space-y-10" @submit.prevent>
                    <!-- ── Stepper / Progress indicator ── -->
                    <div ref="stepperRef" class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                        <!-- Desktop stepper -->
                        <div class="hidden md:flex items-start">
                            <template v-for="(tab, index) in tabs" :key="tab.id">
                                <button
                                    type="button"
                                    @click="goToTab(tab.id)"
                                    class="group flex flex-col items-center flex-shrink-0 cursor-pointer"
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

                        <!-- Mobile stepper -->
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
                                        @click="goToTab(tab.id)"
                                    />
                                </div>
                            </div>
                            <p class="text-sm font-bold text-slate-900">{{ currentTabData.title }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">{{ currentTabData.subtitle }}</p>
                        </div>
                    </div>

                    <!-- ── Tab content ── -->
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
                            :minimum-socios-count="minimumSociosCount"
                            @add-socio="addLinkedSocio"
                            @remove-socio="removeLinkedSocio"
                        />
                        <IntakeSociosSection
                            :socios="socios"
                            :partner-label="partnerLabel"
                            :minimum-socios-count="minimumSociosCount"
                            @add-socio="addLinkedSocio"
                            @remove-socio="removeLinkedSocio"
                        />
                    </div>

                    <IntakeTabAdministration
                        v-show="activeTab === 4"
                        :form="form"
                        :representantes="representantes"
                        :consejo-integrantes="consejoIntegrantes"
                        :comisarios="comisarios"
                        @add-representante="addRepresentante"
                        @remove-representante="removeRepresentante"
                        @add-consejo-integrante="addConsejoIntegrante"
                        @remove-consejo-integrante="removeConsejoIntegrante"
                        @add-comisario="addComisario"
                        @remove-comisario="removeComisario"
                    />

                    <IntakeTabSummary
                        v-show="activeTab === 5"
                        :form="form"
                        :socios="socios"
                        :can-submit="!!currentUserName"
                        :submitting="submittingIntake"
                        @submit="submitIntakeDocuments"
                    />
                </form>
            </div>
        </section>

        <SuccessModal
            :visible="showSuccessModal"
            title="¡Proceso completado!"
            message="Tu solicitud ha sido enviada exitosamente. Serás redirigido a tus solicitudes."
            button-text="Ir a mis solicitudes"
            @close="onSuccessModalClose"
        />

        <!-- ── Fixed bottom navigation bar ── -->
        <div class="fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-sm border-t border-slate-200 shadow-[0_-2px_10px_rgba(0,0,0,0.06)]">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 py-3.5 flex items-center justify-between">
                <div>
                    <button
                        v-if="activeTab > 1"
                        type="button"
                        @click="goToPrevTab"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition-colors duration-200"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                        Atrás
                    </button>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-slate-500 hidden sm:inline">
                        Paso {{ activeTab }} de {{ tabs.length }}
                    </span>
                    <button
                        v-if="activeTab < tabs.length"
                        type="button"
                        @click="goToNextTab"
                        class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-blue-900 hover:bg-blue-800 shadow-sm transition-colors duration-200"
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
</template>

<script setup>
import { computed, nextTick, onMounted, ref, watch } from 'vue';
import { apiHeaders } from '../composables/useAuth';
import { useIntakeForm } from '../composables/useIntakeForm';
import { useIntakeGenerators } from '../composables/useIntakeGenerators';
import FlashMessage from './FlashMessage.vue';
import IntakeCapitalSection from './intake/IntakeCapitalSection.vue';
import IntakeNav from './intake/IntakeNav.vue';
import IntakeSociosSection from './intake/IntakeSociosSection.vue';
import IntakeTabActivity from './intake/IntakeTabActivity.vue';
import IntakeTabAdministration from './intake/IntakeTabAdministration.vue';
import IntakeTabCompanyInfo from './intake/IntakeTabCompanyInfo.vue';
import IntakeTabSummary from './intake/IntakeTabSummary.vue';
import SuccessModal from './SuccessModal.vue';

const props = defineProps({
    googleAuthError: { type: String, default: '' },
    googleAuthNotice: { type: String, default: '' },
    currentUserName: { type: String, default: '' },
});

const {
    form, capitalRows, socios, representantes, consejoIntegrantes, comisarios,
    partnerLabel, addCapitalRow, removeCapitalRow,
    addSocio, removeSocio, addRepresentante, removeRepresentante,
    addConsejoIntegrante, removeConsejoIntegrante, addComisario, removeComisario,
} = useIntakeForm();

const generators = useIntakeGenerators(form);

const activeTab = ref(1);
const submittingIntake = ref(false);
const paymentsEnabled = ref(false);
const stepperRef = ref(null);
const showSuccessModal = ref(false);

function onSuccessModalClose() {
    showSuccessModal.value = false;
    window.location.href = '/mi-cuenta/solicitudes';
}

async function checkPaymentStatus() {
    try {
        const res = await fetch('/api/payment-status', { headers: apiHeaders() });
        if (res.ok) {
            const data = await res.json();
            paymentsEnabled.value = data.payments_enabled;
        }
    } catch { /* default to false */ }
}

onMounted(checkPaymentStatus);

function serializeSocioDocumentos(documentos) {
    const out = {};
    Object.entries(documentos || {}).forEach(([key, val]) => {
        if (val instanceof File) {
            out[key] = {
                fileName: val.name,
                size: val.size,
                mimeType: val.type || null,
            };
        } else if (val != null) {
            out[key] = val;
        }
    });
    return out;
}

function buildIntakeFormDataPayload() {
    const base = JSON.parse(JSON.stringify(form));
    return {
        ...base,
        capitalRows: JSON.parse(JSON.stringify(capitalRows.value)),
        socios: socios.value.map((s) => ({
            tipo: s.tipo,
            nombre: s.nombre,
            estadoCivil: s.estadoCivil,
            ocupacion: s.ocupacion,
            lugarNacimiento: s.lugarNacimiento,
            direccion: s.direccion,
            email: s.email,
            telefono: s.telefono,
            rfc: s.rfc,
            curp: s.curp,
            documentos: serializeSocioDocumentos(s.documentos),
        })),
        representantes: JSON.parse(JSON.stringify(representantes.value)),
        consejoIntegrantes: JSON.parse(JSON.stringify(consejoIntegrantes.value)),
        comisarios: JSON.parse(JSON.stringify(comisarios.value)),
    };
}

async function submitIntakeDocuments() {
    if (!props.currentUserName || submittingIntake.value) return;

    submittingIntake.value = true;
    try {
        const res = await fetch('/api/intake/submissions', {
            method: 'POST',
            headers: apiHeaders(),
            body: JSON.stringify({ form_data: buildIntakeFormDataPayload() }),
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
            const msg = data.message || (data.errors && Object.values(data.errors).flat().join(' ')) || 'No se pudo enviar el formulario.';
            alert(msg);
            return;
        }

        if (paymentsEnabled.value && data.id) {
            try {
                sessionStorage.setItem('pending_payment_submission_id', String(data.id));
            } catch { /* proceed anyway */ }
            window.location.href = '/pago';
            return;
        }

        showSuccessModal.value = true;
        setTimeout(() => { window.location.href = '/mi-cuenta/solicitudes'; }, 3000);
    } catch {
        alert('Error de red al enviar. Inténtalo de nuevo.');
    } finally {
        submittingIntake.value = false;
    }
}

const tabs = [
    { id: 1, title: 'Nombre, tipo, domicilio y duración', subtitle: 'Secciones 1, 2, 3 y 4' },
    { id: 2, title: 'Actividad de la empresa', subtitle: 'Sección 5' },
    { id: 3, title: 'Capital social e integrantes', subtitle: 'Secciones 6 y 7' },
    { id: 4, title: 'Administración y representantes', subtitle: 'Secciones 8, 9 y 10' },
    { id: 5, title: 'Resumen final', subtitle: 'Sección 11' },
];

const currentTabData = computed(() => tabs.find(t => t.id === activeTab.value) || tabs[0]);

function scrollToStepper() {
    if (!stepperRef.value) return;
    const navHeight = 100;
    const top = stepperRef.value.getBoundingClientRect().top + window.scrollY - navHeight;
    window.scrollTo({ top, behavior: 'smooth' });
}

function goToTab(tabId) {
    activeTab.value = tabId;
    nextTick(scrollToStepper);
}

function goToNextTab() {
    if (activeTab.value < tabs.length) {
        activeTab.value++;
        nextTick(scrollToStepper);
    }
}

function goToPrevTab() {
    if (activeTab.value > 1) {
        activeTab.value--;
        nextTick(scrollToStepper);
    }
}

function stepCircleClass(tabId) {
    if (tabId === activeTab.value) {
        return 'bg-blue-900 text-white ring-4 ring-blue-900/20';
    }
    if (tabId < activeTab.value) {
        return 'bg-blue-100 text-blue-900';
    }
    return 'bg-white text-slate-400 border-2 border-slate-200';
}

const SHARE_TYPES = ['sacv', 'sapi', 'sapicv', 'sa'];
const SOCIAL_PARTS_TYPES = ['srl', 'srlcv', 'sc'];
const AC_TYPES = ['ac'];

const usesShareDistributionTable = computed(() => SHARE_TYPES.includes(form.tipoSociedad));
const usesSocialPartsTable = computed(() => SOCIAL_PARTS_TYPES.includes(form.tipoSociedad));
const usesAcContributionsTable = computed(() => AC_TYPES.includes(form.tipoSociedad));
const minimumSociosCount = computed(() =>
    (usesShareDistributionTable.value || usesSocialPartsTable.value || usesAcContributionsTable.value) ? 2 : 1
);

function ensureMinimumCapitalRows() {
    while (capitalRows.value.length < 2) addCapitalRow();
}

function normalizeCapitalRowsForType() {
    if (!(usesShareDistributionTable.value || usesSocialPartsTable.value || usesAcContributionsTable.value)) return;

    ensureMinimumCapitalRows();

    const autoNamePattern = /^(Accionista|Socio|Asociado)\s+\d+$/i;

    capitalRows.value.forEach((row) => {
        if (!row.nombre || autoNamePattern.test(String(row.nombre).trim())) {
            row.nombre = '';
        }
        if ((usesShareDistributionTable.value || usesSocialPartsTable.value) && (!row.partes || Number(row.partes) < 1)) {
            row.partes = 1;
        }
        if (usesAcContributionsTable.value && !row.tipoAportacion) {
            row.tipoAportacion = 'efectivo';
        }
    });
}

function syncSociosWithCapitalRows() {
    while (socios.value.length < capitalRows.value.length) addSocio();
    while (socios.value.length > capitalRows.value.length && socios.value.length > minimumSociosCount.value) {
        removeSocio(socios.value.length - 1);
    }
}

function syncSocioNamesWithCapitalRows() {
    capitalRows.value.forEach((row, idx) => {
        if (!socios.value[idx]) return;
        socios.value[idx].nombre = row.nombre || '';
    });
}

function addLinkedSocio() {
    addCapitalRow();
    normalizeCapitalRowsForType();
    syncSociosWithCapitalRows();
    syncSocioNamesWithCapitalRows();
}

function removeLinkedSocio(idx) {
    if (socios.value.length <= minimumSociosCount.value) return;
    removeSocio(idx);
    if (capitalRows.value.length > idx) removeCapitalRow(idx);
    normalizeCapitalRowsForType();
    syncSociosWithCapitalRows();
    syncSocioNamesWithCapitalRows();
}

watch(usesShareDistributionTable, (val) => {
    if (val || usesSocialPartsTable.value || usesAcContributionsTable.value) normalizeCapitalRowsForType();
}, { immediate: true });

watch(usesSocialPartsTable, (val) => {
    if (val || usesShareDistributionTable.value || usesAcContributionsTable.value) normalizeCapitalRowsForType();
}, { immediate: true });

watch(usesAcContributionsTable, (val) => {
    if (val || usesShareDistributionTable.value || usesSocialPartsTable.value) normalizeCapitalRowsForType();
}, { immediate: true });

watch(() => form.tipoSociedad, () => normalizeCapitalRowsForType(), { immediate: true });

watch(() => capitalRows.value.length, () => syncSociosWithCapitalRows(), { immediate: true });

watch(
    () => capitalRows.value.map((row) => row.nombre),
    () => syncSocioNamesWithCapitalRows(),
    { immediate: true },
);

watch(
    () => socios.value.map((s) => s.tipo),
    (tipos, prevTipos) => {
        tipos.forEach((tipo, i) => {
            if (tipo !== 'pf_ext') return;
            if (prevTipos && prevTipos[i] === tipo) return;
            const s = socios.value[i];
            if (!s) return;
            s.direccion = '';
            s.rfc = '';
            s.curp = '';
        });
    },
);

</script>
