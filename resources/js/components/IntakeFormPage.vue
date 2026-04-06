<template>
    <div class="min-h-screen bg-[#F8FAFC] font-sans">
        <IntakeNav :current-user-name="currentUserName" />

        <section id="iniciar-sesion" class="bg-slate-50 border-y border-slate-200/70 pt-32 pb-20">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="mb-10">
                    <div
                        v-if="googleAuthNotice"
                        class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700"
                    >{{ googleAuthNotice }}</div>
                    <div
                        v-if="googleAuthError"
                        class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700"
                    >{{ googleAuthError }}</div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-600">Constitución de una sociedad (México)</p>
                    <h2 class="mt-2 text-3xl lg:text-4xl font-serif font-bold text-slate-900">Información de tu sociedad</h2>
                    <p class="mt-3 text-slate-600 max-w-3xl">
                        Completa esta información para preparar tu expediente legal. Al final podrás revisar y enviar documentos.
                    </p>
                </div>

                <form class="space-y-10" @submit.prevent>
                    <div class="rounded-2xl bg-white border border-slate-200 p-3 shadow-sm">
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-2">
                            <button
                                v-for="tab in tabs"
                                :key="tab.id"
                                type="button"
                                @click="activeTab = tab.id"
                                class="text-left rounded-xl border px-4 py-3 transition"
                                :class="activeTab === tab.id
                                    ? 'bg-blue-900 text-white border-blue-900 shadow-sm'
                                    : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300 hover:bg-slate-50'"
                            >
                                <span class="block text-xs font-semibold uppercase tracking-[0.12em] opacity-80">Pestaña {{ tab.id }}</span>
                                <span class="block mt-1 text-sm font-semibold">{{ tab.title }}</span>
                                <span class="block mt-1 text-xs opacity-80">{{ tab.subtitle }}</span>
                            </button>
                        </div>
                    </div>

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
                        :comisarios="comisarios"
                        @add-representante="addRepresentante"
                        @remove-representante="removeRepresentante"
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
    </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { apiHeaders } from '../composables/useAuth';
import { useIntakeForm } from '../composables/useIntakeForm';
import { useIntakeGenerators } from '../composables/useIntakeGenerators';
import IntakeCapitalSection from './intake/IntakeCapitalSection.vue';
import IntakeNav from './intake/IntakeNav.vue';
import IntakeSociosSection from './intake/IntakeSociosSection.vue';
import IntakeTabActivity from './intake/IntakeTabActivity.vue';
import IntakeTabAdministration from './intake/IntakeTabAdministration.vue';
import IntakeTabCompanyInfo from './intake/IntakeTabCompanyInfo.vue';
import IntakeTabSummary from './intake/IntakeTabSummary.vue';

const props = defineProps({
    googleAuthError: { type: String, default: '' },
    googleAuthNotice: { type: String, default: '' },
    currentUserName: { type: String, default: '' },
});

const {
    form, capitalRows, socios, representantes,
    partnerLabel, addCapitalRow, removeCapitalRow,
    addSocio, removeSocio, addRepresentante, removeRepresentante,
} = useIntakeForm();

const generators = useIntakeGenerators(form);

const activeTab = ref(1);
const comisarios = ref([{ nombre: '' }]);
const submittingIntake = ref(false);
const paymentsEnabled = ref(false);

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

        alert(data.message || 'Formulario enviado correctamente. El equipo podrá revisarlo en el panel de administración.');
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

function addComisario() {
    comisarios.value.push({ nombre: '' });
}

function removeComisario(idx) {
    if (comisarios.value.length === 1) return;
    comisarios.value.splice(idx, 1);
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

watch(
    comisarios,
    (items) => { form.comisarioNombre = items[0]?.nombre || ''; },
    { deep: true, immediate: true },
);
</script>
