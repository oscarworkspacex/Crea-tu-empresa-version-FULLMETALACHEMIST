<template>
    <div class="min-h-screen bg-canvas-100 font-sans antialiased">
        <IntakeNav :current-user-name="currentUserName" :saved-hint="savedHint" />

        <section class="relative pt-28 pb-36 lg:pt-36 lg:pb-40 overflow-hidden">
            <div class="absolute inset-0 bg-dot-grid opacity-40 pointer-events-none"></div>
            <div class="absolute top-0 -right-20 w-[500px] h-[500px] bg-blue-200/40 rounded-full blur-[140px] -z-10"></div>

            <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-[1fr_340px] gap-10">
                    <div>
                        <!-- Header -->
                        <div class="mb-8">
                            <div class="inline-flex items-center gap-2 rounded-full bg-white border border-slate-200 px-3.5 py-1.5 text-xs font-semibold text-gold-600 mb-5">
                                <Sparkles class="w-3.5 h-3.5" />
                                Crea tu empresa
                            </div>
                            <h1 class="font-serif font-bold text-slate-900 leading-[1.05] text-balance"
                                style="font-size: clamp(2rem, 3.5vw, 3rem)">
                                {{ currentTabData.pageTitle }}
                            </h1>
                            <p class="mt-3 text-slate-600 max-w-2xl">
                                {{ currentTabData.pageSubtitle }}
                            </p>
                        </div>

                        <form class="space-y-8" @submit.prevent>
                            <!-- Stepper premium -->
                            <div ref="stepperRef" class="rounded-3xl bg-white border border-slate-200 p-5 lg:p-7 shadow-sm">
                                <!-- Desktop stepper -->
                                <div class="hidden md:flex items-start">
                                    <template v-for="(tab, index) in tabs" :key="tab.id">
                                        <button
                                            type="button"
                                            @click="goToTab(tab.id)"
                                            class="group flex flex-col items-center flex-shrink-0 cursor-pointer transition-transform hover:-translate-y-0.5"
                                        >
                                            <div
                                                class="w-11 h-11 rounded-full flex items-center justify-center text-sm font-bold transition-all duration-300"
                                                :class="stepCircleClass(tab.id)"
                                            >
                                                <Check v-if="tab.id < activeTab" class="w-5 h-5" :stroke-width="2.8" />
                                                <span v-else>{{ tab.id }}</span>
                                            </div>
                                            <span
                                                class="mt-2.5 text-[11px] font-semibold text-center leading-tight max-w-[110px] transition-colors duration-200"
                                                :class="tab.id === activeTab
                                                    ? 'text-slate-900'
                                                    : tab.id < activeTab
                                                        ? 'text-slate-600'
                                                        : 'text-slate-400'"
                                            >{{ tab.shortTitle }}</span>
                                        </button>
                                        <div
                                            v-if="index < tabs.length - 1"
                                            class="flex-1 h-0.5 mx-2 mt-[21px] rounded-full relative overflow-hidden"
                                        >
                                            <div class="absolute inset-0 bg-slate-200"></div>
                                            <div
                                                class="absolute inset-y-0 left-0 bg-gradient-to-r from-indigo-500 via-blue-500 to-cyan-500 transition-[width] duration-700 ease-out"
                                                :style="{ width: tab.id < activeTab ? '100%' : '0%' }"
                                            ></div>
                                        </div>
                                    </template>
                                </div>

                                <!-- Mobile stepper -->
                                <div class="md:hidden">
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="text-xs font-bold text-slate-900 uppercase tracking-wider">Paso {{ activeTab }} de {{ tabs.length }}</span>
                                        <div class="flex gap-1.5 items-center">
                                            <div
                                                v-for="tab in tabs"
                                                :key="'dot-' + tab.id"
                                                class="h-2 rounded-full transition-all duration-300 cursor-pointer"
                                                :class="tab.id === activeTab
                                                    ? 'w-8 bg-gradient-to-r from-indigo-500 via-blue-500 to-cyan-500'
                                                    : tab.id < activeTab
                                                        ? 'w-2 bg-blue-300'
                                                        : 'w-2 bg-slate-300'"
                                                @click="goToTab(tab.id)"
                                            />
                                        </div>
                                    </div>
                                    <p class="text-sm font-bold text-slate-900">{{ currentTabData.title }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ currentTabData.subtitle }}</p>
                                </div>
                            </div>

                            <!-- Tab content with transition -->
                            <Transition :name="transitionName" mode="out-in">
                                <div :key="activeTab" class="space-y-8">
                                    <IntakeTabCompanyInfo
                                        v-if="activeTab === 1"
                                        :form="form"
                                        :generators="generators"
                                    />

                                    <IntakeTabActivity
                                        v-else-if="activeTab === 2"
                                        :form="form"
                                        :generators="generators"
                                    />

                                    <div v-else-if="activeTab === 3" class="space-y-8">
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
                                        v-else-if="activeTab === 4"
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
                                        v-else-if="activeTab === 5"
                                        :form="form"
                                        :socios="socios"
                                        :can-submit="!!currentUserName"
                                        :submitting="submittingIntake"
                                        @submit="submitIntakeDocuments"
                                    />
                                </div>
                            </Transition>
                        </form>
                    </div>

                    <!-- Sticky side summary -->
                    <aside class="hidden lg:block">
                        <div class="sticky top-28 space-y-4">
                            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
                                <div class="flex items-center gap-2 mb-4">
                                    <div class="w-8 h-8 rounded-xl bg-midnight-800 text-gold-400 flex items-center justify-center">
                                        <Briefcase class="w-4 h-4" :stroke-width="2" />
                                    </div>
                                    <div>
                                        <div class="text-[10px] uppercase tracking-[0.18em] font-bold text-slate-500">Tu empresa</div>
                                        <div class="text-sm font-bold text-slate-900 truncate max-w-[220px]">
                                            {{ summaryCompanyName || 'Sin nombre aún' }}
                                        </div>
                                    </div>
                                </div>

                                <dl class="space-y-3 text-sm">
                                    <div class="flex items-start gap-3">
                                        <FileText class="w-4 h-4 text-slate-400 mt-0.5" />
                                        <div>
                                            <dt class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Tipo</dt>
                                            <dd class="text-slate-900 font-medium">{{ summarySocietyLabel }}</dd>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3">
                                        <Users class="w-4 h-4 text-slate-400 mt-0.5" />
                                        <div>
                                            <dt class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">{{ partnerLabel }}s</dt>
                                            <dd class="text-slate-900 font-medium">{{ socios.length }}</dd>
                                        </div>
                                    </div>
                                    <div v-if="summaryCapital" class="flex items-start gap-3">
                                        <Banknote class="w-4 h-4 text-slate-400 mt-0.5" />
                                        <div>
                                            <dt class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Capital</dt>
                                            <dd class="text-slate-900 font-medium">{{ summaryCapital }}</dd>
                                        </div>
                                    </div>
                                    <div v-if="form.domicilio" class="flex items-start gap-3">
                                        <MapPin class="w-4 h-4 text-slate-400 mt-0.5" />
                                        <div class="min-w-0">
                                            <dt class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Domicilio</dt>
                                            <dd class="text-slate-900 font-medium truncate">{{ form.domicilio }}</dd>
                                        </div>
                                    </div>
                                </dl>

                                <div class="mt-5 pt-5 border-t border-slate-100">
                                    <div class="flex items-center justify-between text-xs mb-2">
                                        <span class="font-semibold text-slate-700">Progreso</span>
                                        <span class="text-slate-500">{{ Math.round(progressPercent) }}%</span>
                                    </div>
                                    <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                        <div
                                            class="h-full bg-gradient-to-r from-indigo-500 via-blue-500 to-cyan-500 transition-[width] duration-700 ease-out"
                                            :style="{ width: `${progressPercent}%` }"
                                        ></div>
                                    </div>
                                    <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500">
                                        <Clock class="w-3.5 h-3.5" />
                                        {{ timeRemainingLabel }}
                                    </div>
                                </div>
                            </div>

                            <div class="bg-gradient-to-br from-midnight-800 to-midnight-900 text-white rounded-3xl p-5 relative overflow-hidden">
                                <div class="absolute top-0 right-0 w-32 h-32 bg-gold-500/20 rounded-full blur-[50px]"></div>
                                <div class="relative">
                                    <MessageCircle class="w-5 h-5 text-gold-400 mb-3" :stroke-width="2" />
                                    <p class="text-sm font-semibold mb-1">¿Te atoras con algo?</p>
                                    <p class="text-xs text-slate-300 mb-3">Escríbenos por WhatsApp y te ayudamos en minutos.</p>
                                    <button
                                        type="button"
                                        @click="requestFreeConsultationViaWhatsApp"
                                        class="inline-flex items-center gap-1.5 text-xs font-bold text-gold-300 hover:text-gold-200 transition-colors"
                                    >
                                        Hablar con un asesor
                                        <ArrowRight class="w-3.5 h-3.5" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <SuccessModal
            :visible="showSuccessModal"
            title="¡Tu empresa está en camino!"
            message="Recibimos tu información. Te llevamos a tu panel para que veas el avance en vivo."
            button-text="Ir a mi panel"
            @close="onSuccessModalClose"
        />

        <!-- Fixed bottom nav -->
        <div class="fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200 shadow-[0_-8px_32px_-16px_rgba(15,23,42,0.15)]">
            <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-4 flex items-center justify-between gap-3">
                <BaseButton
                    v-if="activeTab > 1"
                    variant="outline"
                    size="md"
                    @click="goToPrevTab"
                >
                    <template #icon-left>
                        <ArrowLeft class="w-4 h-4" />
                    </template>
                    Atrás
                </BaseButton>
                <div v-else></div>

                <div class="flex items-center gap-3">
                    <span class="hidden sm:inline text-xs text-slate-500">
                        Paso {{ activeTab }} de {{ tabs.length }} · ~{{ Math.max(1, tabs.length - activeTab) * 2 }} min
                    </span>
                    <BaseButton
                        v-if="activeTab < tabs.length"
                        variant="primary"
                        size="md"
                        @click="goToNextTab"
                    >
                        Continuar
                        <template #icon-right>
                            <ArrowRight class="w-4 h-4" />
                        </template>
                    </BaseButton>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ArrowLeft, ArrowRight, Banknote, Briefcase, Check, Clock, FileText, MapPin, MessageCircle, Sparkles, Users } from 'lucide-vue-next';
import { computed, nextTick, onMounted, ref, watch } from 'vue';
import { apiHeaders } from '../composables/useAuth';
import { useIntakeForm } from '../composables/useIntakeForm';
import { useIntakeGenerators } from '../composables/useIntakeGenerators';
import { useToast } from '../composables/useToast';
import { requestFreeConsultationViaWhatsApp } from '../composables/useWhatsApp';
import { societyOptions } from '../constants/intakeOptions';
import IntakeCapitalSection from './intake/IntakeCapitalSection.vue';
import IntakeNav from './intake/IntakeNav.vue';
import IntakeSociosSection from './intake/IntakeSociosSection.vue';
import IntakeTabActivity from './intake/IntakeTabActivity.vue';
import IntakeTabAdministration from './intake/IntakeTabAdministration.vue';
import IntakeTabCompanyInfo from './intake/IntakeTabCompanyInfo.vue';
import IntakeTabSummary from './intake/IntakeTabSummary.vue';
import SuccessModal from './SuccessModal.vue';
import BaseButton from './ui/BaseButton.vue';

const props = defineProps({
    googleAuthError: { type: String, default: '' },
    googleAuthNotice: { type: String, default: '' },
    currentUserName: { type: String, default: '' },
});

const toast = useToast();

const {
    form, capitalRows, socios, representantes, consejoIntegrantes, comisarios,
    partnerLabel, addCapitalRow, removeCapitalRow,
    addSocio, removeSocio, addRepresentante, removeRepresentante,
    addConsejoIntegrante, removeConsejoIntegrante, addComisario, removeComisario,
    hydrateFromData,
} = useIntakeForm();

const generators = useIntakeGenerators(form);

const activeTab = ref(1);
const previousTab = ref(1);
const submittingIntake = ref(false);
const paymentsEnabled = ref(false);
const stepperRef = ref(null);
const showSuccessModal = ref(false);
const savedHint = ref('');
const transitionName = ref('slide-next');

const STORAGE_KEY = 'lf_intake_draft_v1';

const tabs = [
    { id: 1, shortTitle: 'Tu empresa',       title: 'Cuéntanos de tu empresa',            subtitle: 'Nombre, tipo, domicilio y duración',   pageTitle: 'Cuéntanos de tu empresa',            pageSubtitle: 'Empezamos por lo básico: cómo se va a llamar y qué tipo de sociedad es. Te sugerimos ideas si te atoras.' },
    { id: 2, shortTitle: 'Actividad',        title: '¿A qué se va a dedicar?',            subtitle: 'Actividad principal y objeto social', pageTitle: '¿A qué se va a dedicar?',           pageSubtitle: 'Describe lo que hace tu empresa. Nosotros convertimos tus palabras en el objeto social oficial.' },
    { id: 3, shortTitle: 'Socios',           title: '¿Con quién vas a emprender?',        subtitle: 'Capital y personas que participan',   pageTitle: '¿Con quién vas a emprender?',        pageSubtitle: 'Cuéntanos quiénes son los socios y cómo se reparte el capital. Todo con explicaciones claras.' },
    { id: 4, shortTitle: 'Decisiones',       title: '¿Quién toma las decisiones?',        subtitle: 'Administración y representantes',     pageTitle: '¿Quién toma las decisiones?',        pageSubtitle: 'Define cómo se administra tu empresa. Si no estás seguro, elige la opción más simple y te guiamos.' },
    { id: 5, shortTitle: 'Revisión',         title: 'Última revisión',                    subtitle: 'Confirma y envía',                    pageTitle: 'Última revisión',                    pageSubtitle: 'Revisa que todo esté bien. Cuando envíes, empezamos a trabajar en tu empresa.' },
];

const currentTabData = computed(() => tabs.find(t => t.id === activeTab.value) || tabs[0]);

const SOCIETY_LABEL_MAP = Object.fromEntries(societyOptions.map((opt) => [opt.value, opt.label]));

const summaryCompanyName = computed(() => form.nombre1 || form.proyectoNombre || '');
const summarySocietyLabel = computed(() => SOCIETY_LABEL_MAP[form.tipoSociedad] || form.tipoSociedad?.toUpperCase() || '—');
const summaryCapital = computed(() => {
    const val = Number(form.capitalTotal);
    if (!val) return '';
    return new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN', maximumFractionDigits: 0 }).format(val);
});

const progressPercent = computed(() => Math.min(100, ((activeTab.value - 1) / (tabs.length - 1)) * 100));
const timeRemainingLabel = computed(() => {
    const left = Math.max(1, (tabs.length - activeTab.value) * 2);
    return activeTab.value === tabs.length ? 'Último paso' : `~${left} min restantes`;
});

async function checkPaymentStatus() {
    try {
        const res = await fetch('/api/payment-status', { headers: apiHeaders() });
        if (res.ok) {
            const data = await res.json();
            paymentsEnabled.value = data.payments_enabled;
        }
    } catch { /* default to false */ }
}

function loadDraft() {
    try {
        const raw = localStorage.getItem(STORAGE_KEY);
        if (!raw) return;
        const data = JSON.parse(raw);
        if (data && typeof data === 'object') hydrateFromData(data);
    } catch { /* ignore corrupt draft */ }
}

let saveTimer = null;
let hintTimer = null;

function saveDraft() {
    try {
        const payload = buildIntakeFormDataPayload();
        localStorage.setItem(STORAGE_KEY, JSON.stringify(payload));
        savedHint.value = 'Guardado automáticamente';
        if (hintTimer) clearTimeout(hintTimer);
        hintTimer = setTimeout(() => { savedHint.value = ''; }, 2500);
    } catch { /* storage may be full */ }
}

function scheduleAutosave() {
    if (saveTimer) clearTimeout(saveTimer);
    saveTimer = setTimeout(saveDraft, 1500);
}

watch([form, capitalRows, socios, representantes, consejoIntegrantes, comisarios], scheduleAutosave, { deep: true });

onMounted(() => {
    loadDraft();
    checkPaymentStatus();
    if (props.googleAuthNotice) toast.success(props.googleAuthNotice);
    if (props.googleAuthError)  toast.error(props.googleAuthError);
});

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
    if (!props.currentUserName) {
        toast.error('Primero inicia sesión para poder enviar tu solicitud.');
        return;
    }
    if (submittingIntake.value) return;

    submittingIntake.value = true;
    try {
        const res = await fetch('/api/intake/submissions', {
            method: 'POST',
            headers: apiHeaders(),
            body: JSON.stringify({ form_data: buildIntakeFormDataPayload() }),
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
            const msg = data.message || (data.errors && Object.values(data.errors).flat().join(' ')) || 'No pudimos enviar tu información. Intenta de nuevo.';
            toast.error(msg);
            return;
        }

        try { localStorage.removeItem(STORAGE_KEY); } catch { /* ignore */ }

        if (paymentsEnabled.value && data.id) {
            try { sessionStorage.setItem('pending_payment_submission_id', String(data.id)); }
            catch { /* proceed anyway */ }
            window.location.href = '/pago';
            return;
        }

        showSuccessModal.value = true;
    } catch {
        toast.error('Fallo de conexión. Revisa tu internet e inténtalo otra vez.');
    } finally {
        submittingIntake.value = false;
    }
}

function onSuccessModalClose() {
    showSuccessModal.value = false;
    window.location.href = '/mi-cuenta/solicitudes';
}

function scrollToStepper() {
    if (!stepperRef.value) return;
    const navHeight = 96;
    const top = stepperRef.value.getBoundingClientRect().top + window.scrollY - navHeight;
    window.scrollTo({ top, behavior: 'smooth' });
}

function goToTab(tabId) {
    transitionName.value = tabId > activeTab.value ? 'slide-next' : 'slide-prev';
    previousTab.value = activeTab.value;
    activeTab.value = tabId;
    nextTick(scrollToStepper);
}

function goToNextTab() {
    if (activeTab.value < tabs.length) {
        transitionName.value = 'slide-next';
        previousTab.value = activeTab.value;
        activeTab.value++;
        nextTick(scrollToStepper);
    }
}

function goToPrevTab() {
    if (activeTab.value > 1) {
        transitionName.value = 'slide-prev';
        previousTab.value = activeTab.value;
        activeTab.value--;
        nextTick(scrollToStepper);
    }
}

function stepCircleClass(tabId) {
    if (tabId === activeTab.value) {
        return 'bg-gradient-to-br from-indigo-600 to-cyan-500 text-white shadow-lg shadow-blue-600/30 ring-4 ring-blue-500/15';
    }
    if (tabId < activeTab.value) {
        return 'bg-emerald-100 text-emerald-700';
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

<style scoped>
.slide-next-enter-active,
.slide-next-leave-active,
.slide-prev-enter-active,
.slide-prev-leave-active {
    transition: opacity 0.4s cubic-bezier(0.16, 1, 0.3, 1), transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}

.slide-next-enter-from {
    opacity: 0;
    transform: translateX(32px);
}

.slide-next-leave-to {
    opacity: 0;
    transform: translateX(-32px);
}

.slide-prev-enter-from {
    opacity: 0;
    transform: translateX(-32px);
}

.slide-prev-leave-to {
    opacity: 0;
    transform: translateX(32px);
}
</style>
