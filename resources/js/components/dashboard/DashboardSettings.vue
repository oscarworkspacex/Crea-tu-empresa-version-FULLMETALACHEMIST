<template>
    <div class="max-w-3xl mx-auto space-y-6">
        <div>
            <h1 class="text-2xl font-serif font-bold text-slate-900">Mi perfil</h1>
            <p class="text-sm text-slate-500 mt-1">Información personal y datos de facturación</p>
        </div>

        <div v-if="loadingProfile" class="flex items-center justify-center py-24">
            <div class="w-8 h-8 border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
        </div>

        <template v-else>
            <!-- Personal info -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 lg:p-8 shadow-sm">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-5">Datos personales</h2>
                <div class="flex items-center gap-4 mb-6">
                    <div v-if="profileData.avatar" class="w-16 h-16 rounded-full overflow-hidden ring-4 ring-slate-100 shrink-0">
                        <img :src="profileData.avatar" alt="Avatar" class="w-full h-full object-cover" />
                    </div>
                    <div v-else class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-xl font-bold ring-4 ring-slate-100 shrink-0">
                        {{ (profileData.name || 'U')[0].toUpperCase() }}
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-slate-900">{{ profileData.name || '—' }}</p>
                        <p class="text-sm text-slate-500">{{ profileData.email || '—' }}</p>
                    </div>
                </div>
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

            <!-- Billing section -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 lg:p-8 shadow-sm">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400">Datos de facturación</h2>
                </div>

                <div v-if="!showBillingForm && !hasBillingData" class="text-center py-8 rounded-xl bg-gradient-to-br from-slate-50 to-blue-50/50 border border-slate-200/70">
                    <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-white border border-slate-200 flex items-center justify-center shadow-sm">
                        <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"></path></svg>
                    </div>
                    <p class="text-slate-600 font-medium mb-1">¿Necesitas factura?</p>
                    <p class="text-sm text-slate-400 mb-5 max-w-sm mx-auto">Es completamente opcional. Si lo necesitas, agrega tus datos fiscales aquí.</p>
                    <button
                        type="button"
                        @click="showBillingForm = true"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-bold text-white bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-500 shadow-lg shadow-blue-600/20 hover:shadow-xl hover:shadow-blue-600/30 transition-all duration-300 transform hover:-translate-y-0.5"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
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

            <!-- Password section -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 lg:p-8 shadow-sm">
                <div class="flex items-start justify-between gap-4 mb-5">
                    <div>
                        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400">
                            {{ hasPassword ? 'Cambiar contraseña' : 'Configurar contraseña' }}
                        </h2>
                        <p v-if="!hasPassword" class="text-sm text-slate-500 mt-2 max-w-xl">
                            Tu cuenta se creó con Google, por lo que aún no tienes una contraseña.
                            Si configuras una aquí, podrás iniciar sesión con <strong>{{ profileData.email }}</strong>
                            y esa contraseña, sin necesidad de usar Google la próxima vez.
                        </p>
                    </div>
                    <span
                        v-if="hasGoogle"
                        class="inline-flex items-center gap-1.5 shrink-0 px-2.5 py-1 rounded-full text-[11px] font-medium bg-slate-100 text-slate-600 border border-slate-200"
                    >
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M21.35 11.1h-9.17v2.93h5.51c-.24 1.27-1.48 3.72-5.51 3.72-3.32 0-6.02-2.75-6.02-6.13 0-3.38 2.7-6.13 6.02-6.13 1.89 0 3.16.8 3.88 1.49l2.64-2.54C17.1 3.09 14.86 2 12.18 2 6.97 2 2.75 6.22 2.75 11.42S6.97 20.84 12.18 20.84c7.04 0 9.33-4.94 9.33-7.52 0-.5-.05-.87-.16-2.22z"/></svg>
                        Vinculada con Google
                    </span>
                </div>

                <form @submit.prevent="savePassword" class="space-y-5">
                    <div v-if="hasPassword">
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                            Contraseña actual <span class="text-rose-500">*</span>
                        </label>
                        <input
                            v-model="passwordForm.current_password"
                            type="password"
                            autocomplete="current-password"
                            class="input-base"
                            placeholder="••••••••"
                        />
                        <p v-if="passwordErrors.current_password" class="mt-1 text-xs text-rose-500">
                            {{ passwordErrors.current_password[0] }}
                        </p>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                {{ hasPassword ? 'Nueva contraseña' : 'Contraseña' }} <span class="text-rose-500">*</span>
                            </label>
                            <input
                                v-model="passwordForm.password"
                                type="password"
                                autocomplete="new-password"
                                class="input-base"
                                placeholder="Mínimo 8 caracteres"
                            />
                            <p v-if="passwordErrors.password" class="mt-1 text-xs text-rose-500">
                                {{ passwordErrors.password[0] }}
                            </p>
                            <p v-else class="mt-1 text-xs text-slate-400">
                                Al menos 8 caracteres, con mayúsculas, minúsculas y un número.
                            </p>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                Confirmar contraseña <span class="text-rose-500">*</span>
                            </label>
                            <input
                                v-model="passwordForm.password_confirmation"
                                type="password"
                                autocomplete="new-password"
                                class="input-base"
                                placeholder="Repite la contraseña"
                            />
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pt-2">
                        <button
                            type="submit"
                            :disabled="savingPassword"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-bold text-white bg-slate-900 hover:bg-blue-900 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <div v-if="savingPassword" class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                            <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0-1.657-1.343-3-3-3s-3 1.343-3 3 1.343 3 3 3 3-1.343 3-3zm0 0V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                            {{ hasPassword ? 'Actualizar contraseña' : 'Guardar contraseña' }}
                        </button>
                    </div>

                    <div v-if="passwordSaved" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        {{ passwordSuccessMessage }}
                    </div>

                    <div v-if="passwordError" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        {{ passwordError }}
                    </div>
                </form>
            </div>

            <!-- Account info -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 lg:p-8 shadow-sm">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-5">Cuenta</h2>
                <button
                    type="button"
                    @click="performLogout"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-medium text-rose-600 bg-rose-50 border border-rose-200 hover:bg-rose-100 transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Cerrar sesión
                </button>
            </div>
        </template>
    </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import { apiHeaders, performLogout } from '../../composables/useAuth';
import { useCurrentUser } from '../../composables/useCurrentUser';

const loadingProfile = ref(true);
const showBillingForm = ref(false);
const savingBilling = ref(false);
const billingSaved = ref(false);
const billingError = ref('');
const billingErrors = ref({});
let savedTimer = null;

const hasPassword = ref(false);
const hasGoogle = ref(false);
const savingPassword = ref(false);
const passwordSaved = ref(false);
const passwordError = ref('');
const passwordErrors = ref({});
const passwordSuccessMessage = ref('');
let passwordSavedTimer = null;

const passwordForm = reactive({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const { name, email, avatar } = useCurrentUser();
const profileData = reactive({
    name,
    email,
    avatar,
});

const billingFields = [
    'rfc', 'razon_social', 'regimen_fiscal', 'uso_cfdi',
    'calle', 'numero_exterior', 'numero_interior', 'colonia',
    'codigo_postal', 'ciudad', 'estado', 'email_facturacion',
];

const billing = reactive(Object.fromEntries(billingFields.map(k => [k, ''])));
const hasBillingData = computed(() => !!billing.rfc);

function assignBillingFromApi(source) {
    for (const key of billingFields) {
        billing[key] = source[key] ?? '';
    }
}

async function fetchProfile() {
    loadingProfile.value = true;
    try {
        const res = await fetch('/api/user/profile', { headers: apiHeaders() });
        if (!res.ok) throw new Error();
        const data = await res.json();

        profileData.name = data.user.name;
        profileData.email = data.user.email;
        profileData.avatar = data.user.avatar;
        hasPassword.value = Boolean(data.user.has_password);
        hasGoogle.value = Boolean(data.user.has_google);

        if (data.billing) {
            assignBillingFromApi(data.billing);
            showBillingForm.value = true;
        }
    } catch {
        // defaults remain
    } finally {
        loadingProfile.value = false;
    }
}

async function saveBilling() {
    savingBilling.value = true;
    billingSaved.value = false;
    billingError.value = '';
    billingErrors.value = {};

    const payload = {};
    for (const key of billingFields) {
        payload[key] = billing[key];
    }

    try {
        const res = await fetch('/api/user/billing', {
            method: 'PUT',
            headers: apiHeaders(),
            body: JSON.stringify(payload),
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
        clearTimeout(savedTimer);
        savedTimer = setTimeout(() => { billingSaved.value = false; }, 4000);
    } catch (e) {
        billingError.value = e.message || 'No pudimos guardar los datos. Intenta de nuevo.';
    } finally {
        savingBilling.value = false;
    }
}

async function savePassword() {
    savingPassword.value = true;
    passwordSaved.value = false;
    passwordError.value = '';
    passwordErrors.value = {};

    const payload = {
        password: passwordForm.password,
        password_confirmation: passwordForm.password_confirmation,
    };
    if (hasPassword.value) {
        payload.current_password = passwordForm.current_password;
    }

    try {
        const res = await fetch('/api/user/password', {
            method: 'PUT',
            headers: apiHeaders(),
            body: JSON.stringify(payload),
        });

        let data;
        try {
            data = await res.json();
        } catch {
            throw new Error('Respuesta inesperada del servidor.');
        }

        if (!res.ok) {
            if (res.status === 422 && data.errors) {
                passwordErrors.value = data.errors;
                return;
            }
            throw new Error(data.message || 'No pudimos actualizar la contraseña.');
        }

        passwordSuccessMessage.value = data.message || 'Contraseña actualizada correctamente.';
        passwordSaved.value = true;
        hasPassword.value = true;
        passwordForm.current_password = '';
        passwordForm.password = '';
        passwordForm.password_confirmation = '';

        clearTimeout(passwordSavedTimer);
        passwordSavedTimer = setTimeout(() => { passwordSaved.value = false; }, 5000);
    } catch (e) {
        passwordError.value = e.message || 'No pudimos actualizar la contraseña. Intenta de nuevo.';
    } finally {
        savingPassword.value = false;
    }
}

onBeforeUnmount(() => {
    clearTimeout(savedTimer);
    clearTimeout(passwordSavedTimer);
});
onMounted(fetchProfile);
</script>
