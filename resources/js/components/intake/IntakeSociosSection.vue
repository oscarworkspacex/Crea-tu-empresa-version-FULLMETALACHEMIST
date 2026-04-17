<template>
    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between gap-3">
            <h3 class="font-bold text-slate-900">Datos de cada {{ partnerLabel.toLowerCase() }}</h3>
            <button
                type="button"
                @click="showIntegrantesHelp = !showIntegrantesHelp"
                class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-600 text-xs font-bold hover:bg-slate-100"
                :aria-label="`Mostrar explicación sobre ${partnerLabel}s de la empresa`"
                title="Información sobre los integrantes"
            >?</button>
        </div>
        <div
            v-if="showIntegrantesHelp"
            class="mt-3 rounded-lg border border-blue-100 bg-blue-50 px-3 py-2 text-xs text-slate-700 leading-relaxed"
        >
            <p>Se necesita de al menos dos personas para conformar una empresa. Por favor, a continuación introduzca los datos de las personas que la conformarán.</p>
        </div>
        <div class="space-y-6 mt-4">
            <div v-for="(socio, idx) in socios" :key="idx" class="rounded-xl border border-slate-200 p-4">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <h4 class="font-semibold text-slate-800">{{ partnerLabel }} {{ idx + 1 }}</h4>
                    <button
                        v-if="!isReadonly"
                        type="button"
                        class="text-rose-600 text-sm hover:underline disabled:opacity-40 disabled:cursor-not-allowed disabled:no-underline"
                        @click="$emit('remove-socio', idx)"
                        :disabled="socios.length <= minimumSociosCount"
                    >Quitar</button>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-3 mt-4">
                    <input
                        v-model="socio.nombre"
                        type="text"
                        readonly
                        tabindex="-1"
                        :title="`Se edita en la sección «Capital social» (nombre completo del ${partnerLabel.toLowerCase()}).`"
                        class="input-base bg-slate-50 text-slate-600 cursor-not-allowed"
                        :placeholder="'Nombre de ' + partnerLabel.toLowerCase()"
                    >
                    <template v-for="field in socioTextFieldConfig" :key="field.key">
                        <div v-if="field.types.includes(socio.tipo)" class="min-w-0">
                            <span
                                v-if="field.tooltip"
                                :id="`socio-field-desc-${idx}-${field.key}`"
                                class="sr-only"
                            >{{ field.tooltip }}</span>
                            <div v-if="field.tooltip" class="flex items-start gap-2">
                                <input
                                    v-model="socio[field.key]"
                                    :type="field.inputType || 'text'"
                                    :placeholder="field.placeholder"
                                    class="input-base min-w-0 flex-1"
                                    :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }"
                                    :disabled="isReadonly"
                                    :title="field.tooltip"
                                    :aria-describedby="`socio-field-desc-${idx}-${field.key}`"
                                >
                                <button
                                    type="button"
                                    class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-slate-300 bg-white text-xs font-bold text-slate-600 hover:bg-slate-100"
                                    :aria-label="`Información: ${field.placeholder}`"
                                    @click.stop="toggleSocioFieldTooltip(`${idx}-${field.key}`)"
                                >?</button>
                            </div>
                            <input
                                v-else
                                v-model="socio[field.key]"
                                :type="field.inputType || 'text'"
                                :placeholder="field.placeholder"
                                class="input-base w-full"
                                :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }"
                                :disabled="isReadonly"
                            >
                            <p
                                v-if="field.tooltip && activeSocioFieldTooltipKey === `${idx}-${field.key}`"
                                class="mt-1.5 rounded-md border border-slate-200 bg-slate-50 px-2 py-1.5 text-xs leading-relaxed text-slate-600"
                            >{{ field.tooltip }}</p>
                        </div>
                    </template>
                </div>

                <div class="mt-5">
                    <p class="text-sm font-medium text-slate-700 mb-3">{{ isReadonly ? 'Documentos adjuntos:' : 'Documentación requerida:' }}</p>
                    <div class="grid md:grid-cols-2 gap-3">
                        <div
                            v-for="doc in getDocUploadsForType(socio.tipo)"
                            :key="doc.key"
                            class="rounded-lg border border-slate-200 bg-slate-50 p-3"
                        >
                            <div class="flex items-start gap-2">
                                <p class="text-xs font-semibold text-slate-700">{{ doc.label }}</p>
                                <button
                                    v-if="doc.tooltip && !isReadonly"
                                    type="button"
                                    class="mt-0.5 inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-full border border-slate-300 bg-white text-[10px] font-bold text-slate-600 hover:bg-slate-100"
                                    @click.stop="toggleDocTooltip(`${idx}-${doc.key}`)"
                                    aria-label="Ver detalle del requisito"
                                >?</button>
                            </div>
                            <div
                                v-if="doc.tooltip && !isReadonly && activeDocTooltipKey === `${idx}-${doc.key}`"
                                class="mt-1 rounded-md border border-slate-200 bg-white p-2 text-xs leading-relaxed text-slate-600"
                            >{{ doc.tooltip }}</div>
                            <template v-if="isReadonly">
                                <div v-if="getReadonlyDocMeta(socio, doc.key)" class="mt-2 flex items-center gap-2 text-xs text-slate-600">
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    <span class="truncate font-medium">{{ getReadonlyDocMeta(socio, doc.key).fileName }}</span>
                                    <span v-if="getReadonlyDocMeta(socio, doc.key).size" class="text-slate-400 shrink-0">({{ formatFileSize(getReadonlyDocMeta(socio, doc.key).size) }})</span>
                                </div>
                                <p v-else class="mt-2 text-xs text-slate-400 italic">No se adjuntó documento</p>
                            </template>
                            <template v-else>
                                <button
                                    type="button"
                                    class="mt-2 inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100"
                                    @click="openSocioFilePicker(idx, doc.key)"
                                >+ Agregar documento</button>
                                <input
                                    :id="`socio-doc-${doc.key}-${idx}`"
                                    type="file"
                                    class="hidden"
                                    accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx"
                                    @change="handleSocioDocumentChange(socio, doc.key, $event)"
                                >
                                <p v-if="getSocioDocumentName(socio, doc.key)" class="mt-2 text-[11px] text-emerald-700 truncate">
                                    {{ getSocioDocumentName(socio, doc.key) }}
                                </p>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button v-if="!isReadonly" type="button" @click="$emit('add-socio')" class="mt-4 px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 text-sm">
            + Agregar otro {{ partnerLabel.toLowerCase() }}
        </button>
    </div>
</template>

<script setup>
import { inject, ref } from 'vue';
import { socioDocUploads, socioTextFieldConfig } from '../../constants/intakeOptions';

defineProps({
    socios: { type: Array, required: true },
    partnerLabel: { type: String, required: true },
    minimumSociosCount: { type: Number, default: 2 },
});

defineEmits(['add-socio', 'remove-socio']);

const isReadonly = inject('intakeReadonly', false);

const showIntegrantesHelp = ref(false);
const activeDocTooltipKey = ref('');
const activeSocioFieldTooltipKey = ref('');

function toggleDocTooltip(key) {
    activeDocTooltipKey.value = activeDocTooltipKey.value === key ? '' : key;
}

function toggleSocioFieldTooltip(key) {
    activeSocioFieldTooltipKey.value = activeSocioFieldTooltipKey.value === key ? '' : key;
}

function getDocUploadsForType(tipo) {
    return socioDocUploads[tipo] || [];
}

function ensureSocioDocumentStore(socio) {
    if (!socio.documentos) {
        socio.documentos = {};
    }
}

function openSocioFilePicker(idx, field) {
    const input = document.getElementById(`socio-doc-${field}-${idx}`);
    if (input) input.click();
}

function handleSocioDocumentChange(socio, field, event) {
    ensureSocioDocumentStore(socio);
    socio.documentos[field] = event.target?.files?.[0] || null;
}

function getSocioDocumentName(socio, field) {
    ensureSocioDocumentStore(socio);
    const file = socio.documentos[field];
    return file?.name || '';
}

function getReadonlyDocMeta(socio, field) {
    const doc = socio.documentos?.[field];
    if (!doc || typeof doc !== 'object' || !doc.fileName) return null;
    return doc;
}

function formatFileSize(bytes) {
    if (!bytes) return '';
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1048576) return `${(bytes / 1024).toFixed(1)} KB`;
    return `${(bytes / 1048576).toFixed(1)} MB`;
}
</script>
