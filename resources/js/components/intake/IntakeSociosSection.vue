<template>
    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between gap-3">
            <h3 class="font-bold text-slate-900">7. {{ partnerLabel }}s de la empresa</h3>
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
                            >
                            <p
                                v-if="field.tooltip && activeSocioFieldTooltipKey === `${idx}-${field.key}`"
                                class="mt-1.5 rounded-md border border-slate-200 bg-slate-50 px-2 py-1.5 text-xs leading-relaxed text-slate-600"
                            >{{ field.tooltip }}</p>
                        </div>
                    </template>
                </div>

                <div class="mt-5">
                    <p class="text-sm font-medium text-slate-700 mb-3">Documentación requerida:</p>
                    <div class="grid md:grid-cols-2 gap-3">
                        <div
                            v-for="doc in getDocUploadsForType(socio.tipo)"
                            :key="doc.key"
                            class="rounded-lg border border-slate-200 bg-slate-50 p-3"
                        >
                            <div class="flex items-start gap-2">
                                <p class="text-xs font-semibold text-slate-700">{{ doc.label }}</p>
                                <button
                                    v-if="doc.tooltip"
                                    type="button"
                                    class="mt-0.5 inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-full border border-slate-300 bg-white text-[10px] font-bold text-slate-600 hover:bg-slate-100"
                                    @click.stop="toggleDocTooltip(`${idx}-${doc.key}`)"
                                    aria-label="Ver detalle del requisito"
                                >?</button>
                            </div>
                            <div
                                v-if="doc.tooltip && activeDocTooltipKey === `${idx}-${doc.key}`"
                                class="mt-1 rounded-md border border-slate-200 bg-white p-2 text-xs leading-relaxed text-slate-600"
                            >{{ doc.tooltip }}</div>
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button type="button" @click="$emit('add-socio')" class="mt-4 px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 text-sm">
            + Agregar otro {{ partnerLabel.toLowerCase() }}
        </button>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { socioDocUploads, socioTextFieldConfig } from '../../constants/intakeOptions';

defineProps({
    socios: { type: Array, required: true },
    partnerLabel: { type: String, required: true },
    minimumSociosCount: { type: Number, default: 2 },
});

defineEmits(['add-socio', 'remove-socio']);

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
</script>
