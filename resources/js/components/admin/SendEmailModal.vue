<template>
    <div
        v-if="visible"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-[60] p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="send-email-title"
        @click.self="close"
    >
        <div class="max-w-lg w-full bg-white rounded-2xl border border-slate-200 shadow-2xl max-h-[90vh] flex flex-col">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 shrink-0">
                <div>
                    <h3 id="send-email-title" class="text-lg font-bold text-slate-900">Enviar por correo</h3>
                    <p class="text-sm text-slate-500">Solicitud #{{ submissionId }}</p>
                </div>
                <button type="button" class="text-slate-400 hover:text-slate-600" aria-label="Cerrar" @click="close">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-6 py-5 space-y-5">
                <div v-if="loadingContacts" class="flex items-center justify-center py-6">
                    <div class="w-7 h-7 border-[3px] border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
                </div>

                <template v-else>
                    <!-- Internal team -->
                    <div v-if="internalContacts.length">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Personal interno</label>
                        <div class="space-y-2 max-h-32 overflow-y-auto rounded-xl border border-slate-200 p-3 bg-blue-50/50">
                            <label
                                v-for="contact in internalContacts"
                                :key="'i-' + contact.id"
                                class="flex items-center gap-3 px-2 py-1.5 rounded-lg hover:bg-white cursor-pointer transition-colors"
                            >
                                <input
                                    type="checkbox"
                                    :value="contact.email"
                                    v-model="selectedEmails"
                                    class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                />
                                <div class="min-w-0">
                                    <span class="text-sm font-medium text-slate-900">{{ contact.name }}</span>
                                    <span class="text-xs text-slate-500 ml-1.5">{{ contact.email }}</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Notaries -->
                    <div v-if="notaryContacts.length">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Notarías</label>
                        <div class="space-y-2 max-h-32 overflow-y-auto rounded-xl border border-slate-200 p-3 bg-amber-50/50">
                            <label
                                v-for="contact in notaryContacts"
                                :key="'n-' + contact.id"
                                class="flex items-center gap-3 px-2 py-1.5 rounded-lg hover:bg-white cursor-pointer transition-colors"
                            >
                                <input
                                    type="checkbox"
                                    :value="contact.email"
                                    v-model="selectedEmails"
                                    class="w-4 h-4 rounded border-slate-300 text-amber-500 focus:ring-amber-500"
                                />
                                <div class="min-w-0">
                                    <span class="text-sm font-medium text-slate-900">{{ contact.name }}</span>
                                    <span class="text-xs text-slate-500 ml-1.5">{{ contact.email }}</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div v-if="!internalContacts.length && !notaryContacts.length" class="rounded-xl bg-amber-50 border border-amber-200 px-4 py-3">
                        <p class="text-sm text-amber-800">No hay contactos registrados. Puedes agregar correos manuales abajo o registrar contactos desde el directorio en el panel.</p>
                    </div>

                    <div>
                        <label for="manual-emails" class="block text-sm font-semibold text-slate-700 mb-1.5">Correos adicionales</label>
                        <input
                            id="manual-emails"
                            v-model="manualEmails"
                            type="text"
                            placeholder="correo1@ejemplo.com, correo2@ejemplo.com"
                            class="w-full px-3 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                        />
                        <p class="text-xs text-slate-400 mt-1">Separa múltiples correos con comas</p>
                    </div>

                    <div>
                        <label for="extra-message" class="block text-sm font-semibold text-slate-700 mb-1.5">Mensaje adicional <span class="font-normal text-slate-400">(opcional)</span></label>
                        <textarea
                            id="extra-message"
                            v-model="extraMessage"
                            rows="3"
                            placeholder="Agrega un mensaje o instrucciones que se incluirán en el correo..."
                            class="w-full px-3 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent resize-none"
                        ></textarea>
                    </div>

                    <div v-if="allRecipients.length" class="rounded-xl bg-slate-50 border border-slate-200 px-4 py-3">
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Destinatarios ({{ allRecipients.length }})</p>
                        <div class="flex flex-wrap gap-1.5">
                            <span
                                v-for="email in allRecipients"
                                :key="email"
                                class="inline-flex items-center text-xs bg-white border border-slate-200 text-slate-700 px-2.5 py-1 rounded-full"
                            >
                                {{ email }}
                            </span>
                        </div>
                    </div>
                </template>

                <div v-if="resultMessage" class="rounded-xl px-4 py-3 text-sm font-medium" :class="resultError ? 'bg-rose-50 border border-rose-200 text-rose-700' : 'bg-emerald-50 border border-emerald-200 text-emerald-700'">
                    {{ resultMessage }}
                </div>
            </div>

            <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-end gap-3 shrink-0">
                <button
                    type="button"
                    class="px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors"
                    :disabled="sending"
                    @click="close"
                >
                    Cancelar
                </button>
                <button
                    type="button"
                    class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-900 bg-amber-500 hover:bg-amber-400 transition-colors disabled:opacity-50 disabled:cursor-not-allowed shadow-sm"
                    :disabled="!canSend || sending"
                    @click="send"
                >
                    {{ sending ? 'Enviando…' : 'Enviar correo' }}
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import { apiHeaders } from '../../composables/useAuth';

const props = defineProps({
    visible: { type: Boolean, default: false },
    submissionId: { type: Number, default: null },
});

const emit = defineEmits(['close', 'sent']);

const allContactsRaw = ref([]);
const loadingContacts = ref(false);
const selectedEmails = ref([]);
const manualEmails = ref('');
const extraMessage = ref('');
const sending = ref(false);
const resultMessage = ref('');
const resultError = ref(false);

const internalContacts = computed(() =>
    allContactsRaw.value.filter(c => c.type === 'internal' && c.active),
);

const notaryContacts = computed(() =>
    allContactsRaw.value.filter(c => c.type === 'notary' && c.active),
);

const parsedManualEmails = computed(() => {
    if (!manualEmails.value.trim()) return [];
    return manualEmails.value
        .split(',')
        .map(e => e.trim().toLowerCase())
        .filter(e => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e));
});

const allRecipients = computed(() => {
    const set = new Set([...selectedEmails.value, ...parsedManualEmails.value]);
    return [...set];
});

const canSend = computed(() => allRecipients.value.length > 0);

async function fetchContacts() {
    loadingContacts.value = true;
    try {
        const res = await fetch('/admin/api/notaries', { headers: apiHeaders() });
        if (!res.ok) throw new Error();
        const data = await res.json();
        allContactsRaw.value = data.notaries || [];
    } catch {
        allContactsRaw.value = [];
    } finally {
        loadingContacts.value = false;
    }
}

async function send() {
    if (!canSend.value || sending.value || !props.submissionId) return;

    sending.value = true;
    resultMessage.value = '';

    try {
        const res = await fetch(`/admin/api/submissions/${props.submissionId}/send-email`, {
            method: 'POST',
            headers: apiHeaders(),
            body: JSON.stringify({
                recipients: allRecipients.value,
                extra_message: extraMessage.value.trim() || null,
            }),
        });

        const data = await res.json();

        if (!res.ok) {
            resultError.value = true;
            resultMessage.value = data.message || Object.values(data.errors || {}).flat().join(' ') || 'Error al enviar el correo.';
            return;
        }

        resultError.value = false;
        resultMessage.value = data.message || 'Correo enviado correctamente.';
        emit('sent');

        setTimeout(() => close(), 2000);
    } catch {
        resultError.value = true;
        resultMessage.value = 'Error de conexión al enviar el correo.';
    } finally {
        sending.value = false;
    }
}

function close() {
    emit('close');
}

function reset() {
    selectedEmails.value = [];
    manualEmails.value = '';
    extraMessage.value = '';
    resultMessage.value = '';
    resultError.value = false;
    sending.value = false;
}

watch(
    () => props.visible,
    (val) => {
        if (val) {
            reset();
            fetchContacts();
        }
    },
);
</script>
