<template>
    <div>
        <div class="mb-8">
            <h1 class="text-2xl font-serif font-bold text-slate-900">Configuración de pagos</h1>
            <p class="mt-1 text-sm text-slate-500">Administra el modo de pago con Mercado Pago Checkout Pro.</p>
        </div>

        <div v-if="loading" class="flex items-center justify-center py-20">
            <div class="w-8 h-8 border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
        </div>

        <div v-else class="space-y-6">
            <!-- Connection status -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100">
                    <h2 class="font-bold text-slate-900">Conexión con Mercado Pago</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Estado de la integración con Checkout Pro.</p>
                </div>

                <div class="px-6 py-5 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-3 h-3 rounded-full shrink-0" :class="mpStatus.connected ? 'bg-emerald-500' : 'bg-rose-500'"></div>
                        <div>
                            <p class="font-semibold text-slate-900 text-sm">
                                {{ mpStatus.connected ? 'Conectado' : 'No configurado' }}
                            </p>
                            <p class="text-xs text-slate-500">
                                {{ mpStatus.connected
                                    ? 'Las credenciales de Mercado Pago están configuradas correctamente.'
                                    : 'Configura MERCADOPAGO_ACCESS_TOKEN en el archivo .env del servidor.'
                                }}
                            </p>
                        </div>
                    </div>

                    <div v-if="mpStatus.connected" class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium" :class="mpStatus.mode === 'production' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>
                            Modo: <strong>{{ mpStatus.mode === 'production' ? 'PRODUCCIÓN' : 'SANDBOX (Pruebas)' }}</strong>
                        </span>
                    </div>

                    <div v-if="mpStatus.connected && mpStatus.checkout_redirect" class="flex items-start gap-2 px-3 py-2 rounded-lg text-xs font-medium bg-sky-50 text-sky-900">
                        <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                        <span>
                            Checkout Pro redirige a:
                            <strong>{{ mpStatus.checkout_redirect === 'sandbox' ? 'Sandbox (usa tarjetas de prueba del panel)' : 'Producción (tarjetas reales)' }}</strong>.
                            <span v-if="mpStatus.checkout_redirect === 'sandbox'" class="block mt-1 text-sky-800/90">Si ves errores al pagar con tarjeta de prueba, confirma que aquí diga Sandbox y que uses credenciales de prueba en .env.</span>
                        </span>
                    </div>

                    <div
                        v-if="mpStatus.connected && mpStatus.callbacks_public_https === false"
                        class="flex items-start gap-2 px-3 py-3 rounded-xl text-xs font-medium bg-amber-50 text-amber-950 border border-amber-200"
                    >
                        <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <div class="space-y-1.5">
                            <p>
                                <strong>URLs de retorno y webhook no son HTTPS públicas.</strong>
                                Mercado Pago indica que <code class="px-1 py-0.5 rounded bg-amber-100/80 text-amber-900">localhost</code> o HTTP pueden provocar bucles al redirigir en sandbox.
                            </p>
                            <p class="text-amber-900/90">
                                Define <code class="px-1 py-0.5 rounded bg-amber-100/80">MERCADOPAGO_PUBLIC_URL</code> en <code class="px-1 py-0.5 rounded bg-amber-100/80">.env</code> con una URL pública HTTPS (p. ej. túnel ngrok apuntando a tu Laravel), reinicia la app y <strong>entra a Legal Flow usando esa misma URL</strong> para que la sesión coincida al volver del pago.
                            </p>
                            <p class="text-amber-800/80 font-mono text-[11px] break-all">Base actual: {{ mpStatus.callback_base_url || '—' }}</p>
                        </div>
                    </div>

                    <div v-if="mpStatus.webhook_url" class="space-y-1.5">
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider">URL del Webhook</label>
                        <div class="flex items-center gap-2">
                            <input
                                type="text"
                                :value="mpStatus.webhook_url"
                                readonly
                                class="flex-1 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-700 font-mono"
                            />
                            <button
                                type="button"
                                @click="copyWebhookUrl"
                                class="px-3 py-2.5 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors shrink-0"
                            >
                                {{ webhookCopied ? 'Copiado' : 'Copiar' }}
                            </button>
                        </div>
                        <p class="text-xs text-slate-400">Configura esta URL en tu panel de <a href="https://www.mercadopago.com.mx/developers/panel/app" target="_blank" rel="noopener" class="text-amber-600 hover:text-amber-700 underline">Mercado Pago Developers</a> en la sección Webhooks.</p>
                    </div>
                </div>
            </div>

            <!-- Toggle payments -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100">
                    <h2 class="font-bold text-slate-900">Modo de pago</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Activa o desactiva la obligatoriedad de pago para enviar formularios.</p>
                </div>

                <div class="px-6 py-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-slate-900">Pagos obligatorios</p>
                            <p class="text-sm text-slate-500 mt-0.5">
                                {{ settings.payments_enabled
                                    ? 'Los clientes deben pagar antes de enviar su formulario.'
                                    : 'Los formularios se envían sin requerir pago (modo pruebas).'
                                }}
                            </p>
                        </div>

                        <button
                            type="button"
                            role="switch"
                            :aria-checked="settings.payments_enabled"
                            @click="togglePayments"
                            :disabled="saving"
                            class="relative inline-flex h-7 w-[52px] shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500 focus-visible:ring-offset-2 disabled:opacity-50"
                            :class="settings.payments_enabled ? 'bg-emerald-500' : 'bg-slate-300'"
                        >
                            <span class="sr-only">Activar pagos</span>
                            <span
                                class="pointer-events-none relative inline-block h-6 w-6 transform rounded-full bg-white shadow-lg ring-0 transition duration-200 ease-in-out"
                                :class="settings.payments_enabled ? 'translate-x-[25px]' : 'translate-x-0'"
                            >
                                <span
                                    class="absolute inset-0 flex h-full w-full items-center justify-center transition-opacity duration-200"
                                    :class="settings.payments_enabled ? 'opacity-0' : 'opacity-100'"
                                >
                                    <svg class="h-3 w-3 text-slate-400" fill="none" viewBox="0 0 12 12">
                                        <path d="M4 8l2-2m0 0l2-2M6 6L4 4m2 2l2 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <span
                                    class="absolute inset-0 flex h-full w-full items-center justify-center transition-opacity duration-200"
                                    :class="settings.payments_enabled ? 'opacity-100' : 'opacity-0'"
                                >
                                    <svg class="h-3 w-3 text-emerald-600" fill="currentColor" viewBox="0 0 12 12">
                                        <path d="M3.707 5.293a1 1 0 00-1.414 1.414l1.414-1.414zM5 8l-.707.707a1 1 0 001.414 0L5 8zm4.707-3.293a1 1 0 00-1.414-1.414l1.414 1.414zm-7.414 2l2 2 1.414-1.414-2-2-1.414 1.414zm3.414 2l4-4-1.414-1.414-4 4 1.414 1.414z" />
                                    </svg>
                                </span>
                            </span>
                        </button>
                    </div>

                    <div class="mt-4 flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium" :class="settings.payments_enabled ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span v-if="settings.payments_enabled">
                            Estado: <strong>ACTIVO</strong> — Los formularios solo se envían tras confirmar pago.
                        </span>
                        <span v-else>
                            Estado: <strong>INACTIVO</strong> — Los formularios se envían directamente sin pago (modo pruebas).
                        </span>
                    </div>
                </div>
            </div>

            <!-- Payment parameters -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100">
                    <h2 class="font-bold text-slate-900">Parámetros de pago</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Configura el monto y descripción del servicio.</p>
                </div>

                <div class="px-6 py-5 space-y-5">
                    <div>
                        <label for="payment_description" class="block text-sm font-semibold text-slate-700">Descripción del servicio</label>
                        <input
                            id="payment_description"
                            v-model="settings.payment_description"
                            type="text"
                            maxlength="255"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 transition-colors"
                            placeholder="Ej: Constitución de sociedad mercantil"
                        />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="payment_amount" class="block text-sm font-semibold text-slate-700">Monto a cobrar</label>
                            <div class="mt-1.5 relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-sm text-slate-400 font-medium">$</span>
                                <input
                                    id="payment_amount"
                                    v-model.number="settings.payment_amount"
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    class="w-full rounded-xl border border-slate-300 bg-white pl-8 pr-16 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 transition-colors"
                                    placeholder="8500"
                                />
                                <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-sm text-slate-400 font-medium">{{ settings.payment_currency }}</span>
                            </div>
                        </div>

                        <div>
                            <label for="payment_currency" class="block text-sm font-semibold text-slate-700">Moneda</label>
                            <select
                                id="payment_currency"
                                v-model="settings.payment_currency"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 transition-colors"
                            >
                                <option value="MXN">MXN — Peso mexicano</option>
                                <option value="USD">USD — Dólar estadounidense</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                    <p v-if="saveMessage" class="text-sm font-medium" :class="saveError ? 'text-rose-600' : 'text-emerald-600'">
                        {{ saveMessage }}
                    </p>
                    <div v-else></div>
                    <button
                        type="button"
                        :disabled="saving"
                        @click="saveSettings"
                        class="px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition-colors disabled:opacity-50"
                    >
                        {{ saving ? 'Guardando...' : 'Guardar cambios' }}
                    </button>
                </div>
            </div>

            <!-- Checkout Pro info -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100">
                    <h2 class="font-bold text-slate-900">Checkout Pro</h2>
                </div>
                <div class="px-6 py-5">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-[#009ee3]/10 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4 text-[#009ee3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-900 text-sm">Integración activa</p>
                            <p class="text-xs text-slate-500 mt-0.5">Los pagos se procesan a través de Mercado Pago Checkout Pro con redirección segura. Los datos de pago nunca pasan por nuestros servidores.</p>
                            <ul class="mt-3 space-y-1.5 text-xs text-slate-500">
                                <li class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Confirmación automática vía webhooks
                                </li>
                                <li class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Tarjetas, transferencia, OXXO y más métodos de pago
                                </li>
                                <li class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Validación de firma HMAC-SHA256 en webhooks
                                </li>
                                <li class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Sin datos PCI en nuestros servidores
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { apiHeaders } from '../../composables/useAuth';

const loading = ref(true);
const saving = ref(false);
const saveMessage = ref('');
const saveError = ref(false);
const webhookCopied = ref(false);

const settings = ref({
    payments_enabled: false,
    payment_amount: 0,
    payment_description: '',
    payment_currency: 'MXN',
});

const mpStatus = ref({
    connected: false,
    webhook_url: '',
    mode: 'sandbox',
    checkout_redirect: 'sandbox',
    callback_base_url: '',
    callbacks_public_https: false,
});

async function loadSettings() {
    try {
        const [settingsRes, statusRes] = await Promise.all([
            fetch('/admin/api/payment-settings', { headers: apiHeaders() }),
            fetch('/admin/api/payment-settings/status', { headers: apiHeaders() }),
        ]);

        if (settingsRes.ok) {
            const data = await settingsRes.json();
            settings.value = { ...settings.value, ...data };
        }

        if (statusRes.ok) {
            mpStatus.value = await statusRes.json();
        }
    } catch {
        settings.value.payments_enabled = false;
    } finally {
        loading.value = false;
    }
}

async function togglePayments() {
    const newValue = !settings.value.payments_enabled;
    settings.value.payments_enabled = newValue;
    await saveField({ payments_enabled: newValue });
}

async function saveField(fields) {
    saving.value = true;
    saveMessage.value = '';
    saveError.value = false;

    try {
        const res = await fetch('/admin/api/payment-settings', {
            method: 'PATCH',
            headers: apiHeaders(),
            body: JSON.stringify(fields),
        });
        if (!res.ok) throw new Error();
        saveMessage.value = 'Configuración actualizada.';
    } catch {
        saveMessage.value = 'Error al guardar la configuración.';
        saveError.value = true;
    } finally {
        saving.value = false;
        setTimeout(() => { saveMessage.value = ''; }, 3000);
    }
}

async function saveSettings() {
    await saveField({
        payment_amount: settings.value.payment_amount,
        payment_description: settings.value.payment_description,
        payment_currency: settings.value.payment_currency,
    });
}

async function copyWebhookUrl() {
    try {
        await navigator.clipboard.writeText(mpStatus.value.webhook_url);
        webhookCopied.value = true;
        setTimeout(() => { webhookCopied.value = false; }, 2000);
    } catch {
        // Fallback: select the input text
    }
}

onMounted(loadSettings);
</script>
