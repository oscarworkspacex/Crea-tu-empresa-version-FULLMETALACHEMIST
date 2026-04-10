<template>
    <div class="min-h-screen bg-[#F8FAFC] font-sans selection:bg-amber-500 selection:text-white">
        <!-- Nav -->
        <nav class="fixed top-0 w-full bg-white/80 backdrop-blur-lg border-b border-slate-200/60 z-50 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <a href="/" class="flex items-center gap-3 group cursor-pointer">
                        <div class="relative w-10 h-10 flex items-center justify-center">
                            <div class="absolute inset-0 bg-gradient-to-tr from-slate-900 to-blue-900 rounded-xl shadow-lg"></div>
                            <span class="relative text-amber-400 font-serif font-bold text-xl">L</span>
                        </div>
                        <span class="text-2xl font-serif font-bold text-slate-900 tracking-tight">Legal Flow</span>
                    </a>
                    <div class="flex items-center gap-3">
                        <a
                            href="/"
                            class="hidden md:inline-flex bg-slate-900 text-white px-6 py-2.5 rounded-full text-sm font-medium hover:bg-blue-900 transition-all duration-300 hover:shadow-lg hover:shadow-blue-900/20 transform hover:-translate-y-0.5"
                        >
                            Volver al inicio
                        </a>
                        <div
                            v-if="currentUserName"
                            class="hidden md:block relative"
                            data-user-menu
                        >
                            <button
                                type="button"
                                @click.stop="toggleUserMenu"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium text-slate-600 bg-slate-100 border border-slate-200 hover:bg-slate-200 transition-colors"
                            >
                                <span>¡Hola, {{ currentUserName }}!</span>
                                <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div
                                v-if="showUserMenu"
                                class="absolute right-0 mt-2 w-40 bg-white border border-slate-200 rounded-xl shadow-lg p-2 z-50"
                            >
                                <button
                                    type="button"
                                    @click="performLogout"
                                    class="w-full text-left px-3 py-2 rounded-lg text-sm text-slate-700 hover:bg-slate-100 transition-colors"
                                >
                                    Cerrar sesión
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero CTA -->
        <section class="relative pt-32 pb-16 lg:pt-44 lg:pb-24 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-800 to-blue-900"></div>
            <div class="absolute inset-0 opacity-15" style="background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 32px 32px;"></div>
            <div class="absolute top-10 left-10 w-72 h-72 bg-blue-600/20 rounded-full blur-[100px] animate-pulse-slow"></div>
            <div class="absolute bottom-10 right-10 w-96 h-96 bg-amber-500/10 rounded-full blur-[120px] animate-pulse-slow animation-delay-2000"></div>

            <div class="relative z-10 max-w-4xl mx-auto px-6 lg:px-8 text-center">
                <div class="mb-8 mx-auto max-w-xl">
                    <FlashMessage :message="googleAuthNotice" type="success" variant="dark" />
                </div>

                <h1 class="animate-fade-in-up text-4xl sm:text-5xl lg:text-7xl font-serif font-bold text-white leading-[1.1] tracking-tight">
                    ¿Listo para empezar?
                </h1>

                <p class="animate-fade-in-up mt-6 text-lg text-slate-300 max-w-xl mx-auto leading-relaxed font-light" style="animation-delay: .15s">
                    Todo lo que necesitas para constituir tu empresa está a un clic de distancia.
                </p>

                <div class="animate-fade-in-up mt-10" style="animation-delay: .3s">
                    <a
                        href="/iniciar-sesion"
                        class="inline-block px-12 py-5 rounded-2xl text-xl font-bold text-white bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-500 shadow-xl shadow-blue-900/40 hover:shadow-2xl hover:shadow-blue-800/50 transition-all duration-300 transform hover:scale-110"
                    >
                        ¡Comencemos!
                    </a>
                </div>
            </div>
        </section>

        <!-- Dashboard cards -->
        <section class="relative -mt-8 pb-20 px-6 lg:px-8">
            <div class="max-w-5xl mx-auto space-y-6">

                <!-- Mis proyectos -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden transition-all duration-300 hover:shadow-md">
                    <button
                        type="button"
                        @click="toggleProjects"
                        class="w-full flex items-center justify-between p-6 lg:p-8 text-left group"
                    >
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center shadow-lg shadow-amber-500/20 group-hover:shadow-amber-500/40 transition-shadow">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-slate-900">Mi lista de proyectos</h2>
                                <p class="text-sm text-slate-500 mt-0.5">Consulta el estado de tus solicitudes</p>
                            </div>
                        </div>
                        <svg
                            class="w-5 h-5 text-slate-400 transition-transform duration-300"
                            :class="{ 'rotate-180': showProjects }"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div v-if="showProjects" class="px-6 pb-6 lg:px-8 lg:pb-8 border-t border-slate-100">
                        <div v-if="loadingProfile" class="flex items-center justify-center py-12">
                            <div class="w-8 h-8 border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
                        </div>

                        <div v-else-if="submissions.length === 0" class="text-center py-12">
                            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-slate-100 flex items-center justify-center">
                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <p class="text-slate-600 font-medium">Aún no tienes proyectos</p>
                            <p class="text-sm text-slate-400 mt-1">Crea tu primer proyecto con el botón de arriba</p>
                        </div>

                        <div v-else class="divide-y divide-slate-100 mt-4">
                            <a
                                v-for="sub in submissions"
                                :key="sub.id"
                                href="/mi-solicitud"
                                class="flex items-center justify-between py-4 group/item hover:bg-slate-50 -mx-2 px-2 rounded-xl transition-colors"
                            >
                                <div class="flex items-center gap-4 min-w-0">
                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0" :class="projectStatusColor(sub)">
                                        <svg v-if="sub.tracking_step >= TOTAL_TRACKING_STEPS" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-900 truncate">{{ sub.project_name || 'Proyecto sin nombre' }}</p>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span v-if="sub.society_type" class="text-xs text-slate-500 uppercase font-medium">{{ sub.society_type }}</span>
                                            <span class="text-xs text-slate-400">{{ sub.submitted_at }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 shrink-0 ml-4">
                                    <span class="hidden sm:inline-block text-xs font-medium px-2.5 py-1 rounded-full" :class="projectStatusBadge(sub)">
                                        {{ sub.tracking_steps[sub.tracking_step] || 'En proceso' }}
                                    </span>
                                    <svg class="w-4 h-4 text-slate-300 group-hover/item:text-slate-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Mis datos -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden transition-all duration-300 hover:shadow-md">
                    <button
                        type="button"
                        @click="toggleProfile"
                        class="w-full flex items-center justify-between p-6 lg:p-8 text-left group"
                    >
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center shadow-lg shadow-blue-600/20 group-hover:shadow-blue-600/40 transition-shadow">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-slate-900">Mis datos</h2>
                                <p class="text-sm text-slate-500 mt-0.5">Información personal y facturación</p>
                            </div>
                        </div>
                        <svg
                            class="w-5 h-5 text-slate-400 transition-transform duration-300"
                            :class="{ 'rotate-180': showProfile }"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div v-if="showProfile" class="px-6 pb-6 lg:px-8 lg:pb-8 border-t border-slate-100">
                        <div v-if="loadingProfile" class="flex items-center justify-center py-12">
                            <div class="w-8 h-8 border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
                        </div>

                        <div v-else class="mt-6 space-y-8">
                            <!-- Datos personales -->
                            <div>
                                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-4">Datos personales</h3>
                                <div class="grid sm:grid-cols-2 gap-4">
                                    <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-4">
                                        <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">Nombre</p>
                                        <p class="mt-1 text-slate-900 font-semibold">{{ profileData.name || '—' }}</p>
                                    </div>
                                    <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-4">
                                        <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">Correo electrónico</p>
                                        <p class="mt-1 text-slate-900 font-semibold truncate">{{ profileData.email || '—' }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Facturacion toggle -->
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400">Datos de facturación</h3>
                                </div>

                                <div v-if="!showBillingForm && !hasBillingData" class="text-center py-8 rounded-xl bg-gradient-to-br from-slate-50 to-blue-50/50 border border-slate-200/70">
                                    <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-white border border-slate-200 flex items-center justify-center shadow-sm">
                                        <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"></path>
                                        </svg>
                                    </div>
                                    <p class="text-slate-600 font-medium mb-1">¿Necesitas factura?</p>
                                    <p class="text-sm text-slate-400 mb-5 max-w-sm mx-auto">Es completamente opcional. Si lo necesitas, agrega tus datos fiscales aquí.</p>
                                    <button
                                        type="button"
                                        @click="showBillingForm = true"
                                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-bold text-white bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-500 shadow-lg shadow-blue-600/20 hover:shadow-xl hover:shadow-blue-600/30 transition-all duration-300 transform hover:-translate-y-0.5"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        Sí, deseo facturar
                                    </button>
                                </div>

                                <div v-if="showBillingForm || hasBillingData">
                                    <form @submit.prevent="saveBilling" class="space-y-5">
                                        <div class="grid sm:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">RFC <span class="text-rose-500">*</span></label>
                                                <input v-model="billing.rfc" type="text" maxlength="13" class="input-base" placeholder="XAXX010101000" />
                                                <p v-if="billingErrors.rfc" class="mt-1 text-xs text-rose-500">{{ billingErrors.rfc[0] }}</p>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Razón social <span class="text-rose-500">*</span></label>
                                                <input v-model="billing.razon_social" type="text" class="input-base" placeholder="Mi Empresa S.A. de C.V." />
                                                <p v-if="billingErrors.razon_social" class="mt-1 text-xs text-rose-500">{{ billingErrors.razon_social[0] }}</p>
                                            </div>
                                        </div>

                                        <div class="grid sm:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Régimen fiscal</label>
                                                <input v-model="billing.regimen_fiscal" type="text" class="input-base" placeholder="601 - General de Ley" />
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Uso de CFDI</label>
                                                <input v-model="billing.uso_cfdi" type="text" class="input-base" placeholder="G03 - Gastos en general" />
                                            </div>
                                        </div>

                                        <div class="pt-2">
                                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Domicilio fiscal</h4>
                                            <div class="grid sm:grid-cols-2 gap-4">
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Calle</label>
                                                    <input v-model="billing.calle" type="text" class="input-base" placeholder="Av. Reforma" />
                                                </div>
                                                <div class="grid grid-cols-2 gap-3">
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">No. Ext.</label>
                                                        <input v-model="billing.numero_exterior" type="text" class="input-base" placeholder="123" />
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">No. Int.</label>
                                                        <input v-model="billing.numero_interior" type="text" class="input-base" placeholder="4-B" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="grid sm:grid-cols-3 gap-4 mt-4">
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Colonia</label>
                                                    <input v-model="billing.colonia" type="text" class="input-base" placeholder="Centro" />
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">C.P.</label>
                                                    <input v-model="billing.codigo_postal" type="text" maxlength="5" class="input-base" placeholder="06600" />
                                                    <p v-if="billingErrors.codigo_postal" class="mt-1 text-xs text-rose-500">{{ billingErrors.codigo_postal[0] }}</p>
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Ciudad</label>
                                                    <input v-model="billing.ciudad" type="text" class="input-base" placeholder="Ciudad de México" />
                                                </div>
                                            </div>
                                            <div class="grid sm:grid-cols-2 gap-4 mt-4">
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Estado</label>
                                                    <input v-model="billing.estado" type="text" class="input-base" placeholder="CDMX" />
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Correo de facturación</label>
                                                    <input v-model="billing.email_facturacion" type="email" class="input-base" placeholder="facturacion@empresa.com" />
                                                    <p v-if="billingErrors.email_facturacion" class="mt-1 text-xs text-rose-500">{{ billingErrors.email_facturacion[0] }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-4 pt-4">
                                            <button
                                                type="submit"
                                                :disabled="savingBilling"
                                                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-bold text-white bg-slate-900 hover:bg-blue-900 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed"
                                            >
                                                <div v-if="savingBilling" class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                                                <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                Guardar datos de facturación
                                            </button>
                                            <button
                                                v-if="!hasBillingData"
                                                type="button"
                                                @click="showBillingForm = false"
                                                class="text-sm text-slate-500 hover:text-slate-700 transition-colors"
                                            >
                                                Cancelar
                                            </button>
                                        </div>

                                        <div v-if="billingSaved" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 flex items-center gap-2">
                                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            Datos de facturación guardados correctamente.
                                        </div>

                                        <div v-if="billingError" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                                            {{ billingError }}
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue';
import { apiHeaders, performLogout, useUserMenu } from '../composables/useAuth';
import { TOTAL_TRACKING_STEPS } from '../utils/dashboardHelpers';
import FlashMessage from './FlashMessage.vue';

const props = defineProps({
    currentUserName: { type: String, default: '' },
    currentUserEmail: { type: String, default: '' },
    googleAuthNotice: { type: String, default: '' },
});

const { showUserMenu, toggleUserMenu } = useUserMenu();

const loadingProfile = ref(false);
const profileFetched = ref(false);
const showProjects = ref(false);
const showProfile = ref(false);
const showBillingForm = ref(false);
const savingBilling = ref(false);
const billingSaved = ref(false);
const billingError = ref('');
const billingErrors = ref({});
const submissions = ref([]);
const profileData = reactive({ name: props.currentUserName, email: props.currentUserEmail });

const billingFields = [
    'rfc', 'razon_social', 'regimen_fiscal', 'uso_cfdi',
    'calle', 'numero_exterior', 'numero_interior', 'colonia',
    'codigo_postal', 'ciudad', 'estado', 'email_facturacion',
];

const billing = reactive({
    rfc: '',
    razon_social: '',
    regimen_fiscal: '',
    uso_cfdi: '',
    calle: '',
    numero_exterior: '',
    numero_interior: '',
    colonia: '',
    codigo_postal: '',
    ciudad: '',
    estado: '',
    email_facturacion: '',
});

const hasBillingData = computed(() => !!billing.rfc);

function assignBillingFromApi(source) {
    for (const key of billingFields) {
        billing[key] = source[key] ?? '';
    }
}

function billingPayload() {
    const payload = {};
    for (const key of billingFields) {
        payload[key] = billing[key];
    }
    return payload;
}

async function fetchProfile() {
    loadingProfile.value = true;
    try {
        const res = await fetch('/api/user/profile', { headers: apiHeaders() });
        if (!res.ok) throw new Error();
        const data = await res.json();

        profileData.name = data.user.name;
        profileData.email = data.user.email;
        submissions.value = data.submissions || [];

        if (data.billing) {
            assignBillingFromApi(data.billing);
            showBillingForm.value = true;
        }

        profileFetched.value = true;
    } catch {
        // profile will show props defaults
    } finally {
        loadingProfile.value = false;
    }
}

async function saveBilling() {
    savingBilling.value = true;
    billingSaved.value = false;
    billingError.value = '';
    billingErrors.value = {};

    try {
        const res = await fetch('/api/user/billing', {
            method: 'PUT',
            headers: apiHeaders(),
            body: JSON.stringify(billingPayload()),
        });

        let data;
        try {
            data = await res.json();
        } catch {
            throw new Error('Respuesta inesperada del servidor.');
        }

        if (!res.ok) {
            if (res.status === 422 && data.errors) {
                billingErrors.value = data.errors;
                return;
            }
            throw new Error(data.message || 'Error al guardar');
        }

        if (data.billing) {
            assignBillingFromApi(data.billing);
        }
        billingSaved.value = true;
        setTimeout(() => { billingSaved.value = false; }, 4000);
    } catch (e) {
        billingError.value = e.message || 'No pudimos guardar los datos. Intenta de nuevo.';
    } finally {
        savingBilling.value = false;
    }
}

function toggleProjects() {
    showProjects.value = !showProjects.value;
    if (showProjects.value && !profileFetched.value && !loadingProfile.value) {
        fetchProfile();
    }
}

function toggleProfile() {
    showProfile.value = !showProfile.value;
    if (showProfile.value && !profileFetched.value && !loadingProfile.value) {
        fetchProfile();
    }
}

function projectStatusColor(sub) {
    if (sub.tracking_step >= TOTAL_TRACKING_STEPS) return 'bg-emerald-100 text-emerald-600';
    return 'bg-amber-100 text-amber-600';
}

function projectStatusBadge(sub) {
    if (sub.tracking_step >= TOTAL_TRACKING_STEPS) return 'bg-emerald-50 text-emerald-700 border border-emerald-200';
    return 'bg-amber-50 text-amber-700 border border-amber-200';
}

onMounted(fetchProfile);
</script>
