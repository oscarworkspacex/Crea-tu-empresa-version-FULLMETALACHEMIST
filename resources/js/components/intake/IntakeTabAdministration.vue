<template>
    <div class="space-y-10">
        <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
            <h3 class="font-bold text-slate-900">8. Administración de la empresa</h3>
            <div class="mt-4 flex flex-wrap gap-6 items-start">
                <div class="min-w-0 max-w-md">
                    <span id="admin-tipo-desc-unico" class="sr-only">{{ adminTipoTooltips.unico }}</span>
                    <div class="inline-flex flex-wrap items-center gap-1.5">
                        <label class="inline-flex items-center gap-2">
                            <input v-model="form.adminTipo" value="unico" type="radio" :disabled="isReadonly">
                            {{ singleAdminRoleLabel }}
                        </label>
                        <button
                            type="button"
                            class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-slate-300 bg-white text-[10px] font-bold text-slate-600 hover:bg-slate-100"
                            :title="adminTipoTooltips.unico"
                            :aria-label="`Información sobre: ${singleAdminRoleLabel}`"
                            :aria-expanded="activeAdminTipoTooltip === 'unico' ? 'true' : 'false'"
                            aria-describedby="admin-tipo-desc-unico"
                            @click.stop="toggleAdminTipoTooltip('unico')"
                        >?</button>
                    </div>
                    <p
                        v-if="activeAdminTipoTooltip === 'unico'"
                        class="mt-1.5 rounded-md border border-slate-200 bg-slate-50 px-2 py-1.5 text-xs leading-relaxed text-slate-600"
                        role="status"
                    >{{ adminTipoTooltips.unico }}</p>
                </div>
                <div class="min-w-0 max-w-md">
                    <span id="admin-tipo-desc-consejo" class="sr-only">{{ adminTipoTooltips.consejo }}</span>
                    <div class="inline-flex flex-wrap items-center gap-1.5">
                        <label class="inline-flex items-center gap-2">
                            <input v-model="form.adminTipo" value="consejo" type="radio" :disabled="isReadonly">
                            {{ boardRoleLabel }}
                        </label>
                        <button
                            type="button"
                            class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-slate-300 bg-white text-[10px] font-bold text-slate-600 hover:bg-slate-100"
                            :title="adminTipoTooltips.consejo"
                            :aria-label="`Información sobre: ${boardRoleLabel}`"
                            :aria-expanded="activeAdminTipoTooltip === 'consejo' ? 'true' : 'false'"
                            aria-describedby="admin-tipo-desc-consejo"
                            @click.stop="toggleAdminTipoTooltip('consejo')"
                        >?</button>
                    </div>
                    <p
                        v-if="activeAdminTipoTooltip === 'consejo'"
                        class="mt-1.5 rounded-md border border-slate-200 bg-slate-50 px-2 py-1.5 text-xs leading-relaxed text-slate-600"
                        role="status"
                    >{{ adminTipoTooltips.consejo }}</p>
                </div>
            </div>

            <div v-if="form.adminTipo === 'unico'" class="mt-4 space-y-3">
                <input v-model="form.adminUnicoNombre" type="text" class="input-base max-w-lg" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly" :placeholder="singleAdminNamePlaceholder">
                <p class="text-sm font-medium text-slate-700">Poderes:</p>
                <div class="grid md:grid-cols-2 gap-2 text-sm">
                    <div v-for="(p, idx) in powers" :key="p" class="min-w-0">
                        <span :id="`admin-power-desc-${idx}`" class="sr-only">{{ powerTooltips[p] }}</span>
                        <label class="inline-flex items-start gap-2">
                            <input type="checkbox" :value="p" v-model="form.adminPoderes" :disabled="isReadonly" class="mt-0.5 shrink-0">
                            <span class="inline-flex flex-wrap items-center gap-1.5 min-w-0">
                                <span>{{ p }}</span>
                                <button
                                    type="button"
                                    class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-slate-300 bg-white text-[10px] font-bold text-slate-600 hover:bg-slate-100"
                                    :title="powerTooltips[p]"
                                    :aria-label="`Información sobre el poder: ${p}`"
                                    :aria-expanded="activeAdminPowerTooltip === p ? 'true' : 'false'"
                                    :aria-describedby="`admin-power-desc-${idx}`"
                                    @click.stop="toggleAdminPowerTooltip(p)"
                                >?</button>
                            </span>
                        </label>
                        <p
                            v-if="activeAdminPowerTooltip === p"
                            class="mt-1.5 rounded-md border border-slate-200 bg-slate-50 px-2 py-1.5 text-xs leading-relaxed text-slate-600"
                            role="status"
                        >{{ powerTooltips[p] }}</p>
                    </div>
                </div>
            </div>

            <div v-else class="mt-4">
                <DynamicMemberList
                    :members="consejoIntegrantes"
                    add-label="+ Agregar integrante al consejo"
                    cargo-placeholder="Ej. Presidente, Secretario, Vocal…"
                    nombre-placeholder="Nombre completo"
                    helper-text="Se recomienda usar cargos como presidente, secretario o vocal, pero puedes escribir el puesto que necesites."
                    @add="$emit('add-consejo-integrante')"
                    @remove="(idx) => $emit('remove-consejo-integrante', idx)"
                />
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
            <h3 class="font-bold text-slate-900">9. Representantes legales adicionales</h3>
            <div class="mt-4 flex gap-6">
                <label class="inline-flex items-center gap-2"><input v-model="form.tieneApoderados" :value="true" type="radio" :disabled="isReadonly"> Sí</label>
                <label class="inline-flex items-center gap-2"><input v-model="form.tieneApoderados" :value="false" type="radio" :disabled="isReadonly"> No</label>
            </div>

            <div v-if="form.tieneApoderados" class="mt-4 space-y-4">
                <div v-for="(rep, idx) in representantes" :key="idx" class="rounded-lg border border-slate-200 p-4">
                    <div class="flex justify-between items-center gap-4">
                        <input v-model="rep.nombre" type="text" class="input-base max-w-md" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly" placeholder="Nombre del apoderado">
                        <button v-if="!isReadonly" type="button" class="text-rose-600 text-sm hover:underline" @click="$emit('remove-representante', idx)" :disabled="representantes.length === 1">Quitar</button>
                    </div>
                    <div class="mt-3 grid md:grid-cols-2 gap-2 text-sm">
                        <div v-for="(p, pIdx) in powers" :key="`${idx}-${p}`" class="min-w-0">
                            <span :id="`rep-power-desc-${idx}-${pIdx}`" class="sr-only">{{ powerTooltips[p] }}</span>
                            <label class="inline-flex items-start gap-2">
                                <input type="checkbox" :value="p" v-model="rep.poderes" :disabled="isReadonly" class="mt-0.5 shrink-0">
                                <span class="inline-flex flex-wrap items-center gap-1.5 min-w-0">
                                    <span>{{ p }}</span>
                                    <button
                                        type="button"
                                        class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-slate-300 bg-white text-[10px] font-bold text-slate-600 hover:bg-slate-100"
                                        :title="powerTooltips[p]"
                                        :aria-label="`Información sobre el poder: ${p}`"
                                        :aria-expanded="repPowerCellKey(idx, pIdx) === activeRepPowerTooltip ? 'true' : 'false'"
                                        :aria-describedby="`rep-power-desc-${idx}-${pIdx}`"
                                        @click.stop="toggleRepPowerTooltip(idx, pIdx)"
                                    >?</button>
                                </span>
                            </label>
                            <p
                                v-if="repPowerCellKey(idx, pIdx) === activeRepPowerTooltip"
                                class="mt-1.5 rounded-md border border-slate-200 bg-slate-50 px-2 py-1.5 text-xs leading-relaxed text-slate-600"
                                role="status"
                            >{{ powerTooltips[p] }}</p>
                        </div>
                    </div>
                </div>
                <button v-if="!isReadonly" type="button" @click="$emit('add-representante')" class="px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 text-sm">+ Agregar apoderado</button>

                <!-- Limitación de poderes (global) -->
                <div class="mt-6 pt-6 border-t border-slate-200">
                    <h4 class="text-sm font-bold text-slate-900">Limitación de poderes</h4>
                    <p class="mt-1 text-xs text-slate-500">Esta limitación aplica a todos los apoderados registrados.</p>

                    <div class="mt-4 space-y-3">
                        <label class="flex items-start gap-3 rounded-lg border border-slate-200 p-3 transition-colors" :class="[form.limitacionPoderes === 'limite_10000' ? 'border-blue-300 bg-blue-50/40' : '', isReadonly ? 'cursor-default' : 'cursor-pointer hover:bg-slate-50']">
                            <input v-model="form.limitacionPoderes" value="limite_10000" type="radio" class="mt-0.5" :disabled="isReadonly">
                            <span class="text-sm text-slate-700">Los apoderados no podrán celebrar contratos o convenios en representación de la sociedad cuyo monto exceda de <strong>$10,000.00 MXN</strong>.</span>
                        </label>

                        <label class="flex items-start gap-3 rounded-lg border border-slate-200 p-3 transition-colors" :class="[form.limitacionPoderes === 'limite_20000' ? 'border-blue-300 bg-blue-50/40' : '', isReadonly ? 'cursor-default' : 'cursor-pointer hover:bg-slate-50']">
                            <input v-model="form.limitacionPoderes" value="limite_20000" type="radio" class="mt-0.5" :disabled="isReadonly">
                            <span class="text-sm text-slate-700">Los apoderados no podrán celebrar contratos o convenios en representación de la sociedad cuyo monto exceda de <strong>$20,000.00 MXN</strong>.</span>
                        </label>

                        <label class="flex items-start gap-3 rounded-lg border border-slate-200 p-3 transition-colors" :class="[form.limitacionPoderes === 'sin_limitaciones' ? 'border-blue-300 bg-blue-50/40' : '', isReadonly ? 'cursor-default' : 'cursor-pointer hover:bg-slate-50']">
                            <input v-model="form.limitacionPoderes" value="sin_limitaciones" type="radio" class="mt-0.5" :disabled="isReadonly">
                            <span class="text-sm text-slate-700">Sin limitaciones</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="needsComisario" class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
            <h3 class="font-bold text-slate-900">10. Comisario</h3>
            <div class="mt-3">
                <DynamicMemberList
                    :members="comisarios"
                    add-label="+ Agregar comisario"
                    cargo-placeholder="Ej. Comisario, Comisario suplente…"
                    nombre-placeholder="Nombre del comisario"
                    helper-text="Puedes agregar tantos comisarios como necesites e indicar su cargo específico."
                    @add="$emit('add-comisario')"
                    @remove="(idx) => $emit('remove-comisario', idx)"
                />
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, inject, ref } from 'vue';
import { powers, powerTooltips, adminTipoTooltips } from '../../constants/intakeOptions';
import DynamicMemberList from './DynamicMemberList.vue';

const isReadonly = inject('intakeReadonly', false);

const activeAdminPowerTooltip = ref('');
const activeAdminTipoTooltip = ref('');
const activeRepPowerTooltip = ref('');

function repPowerCellKey(repIdx, powerIdx) {
    return `${repIdx}-${powerIdx}`;
}

function toggleAdminTipoTooltip(tipo) {
    activeAdminTipoTooltip.value = activeAdminTipoTooltip.value === tipo ? '' : tipo;
}

function toggleAdminPowerTooltip(powerLabel) {
    activeAdminPowerTooltip.value = activeAdminPowerTooltip.value === powerLabel ? '' : powerLabel;
}

function toggleRepPowerTooltip(repIdx, powerIdx) {
    const key = repPowerCellKey(repIdx, powerIdx);
    activeRepPowerTooltip.value = activeRepPowerTooltip.value === key ? '' : key;
}

const props = defineProps({
    form: { type: Object, required: true },
    representantes: { type: Array, required: true },
    consejoIntegrantes: { type: Array, required: true },
    comisarios: { type: Array, required: true },
});

defineEmits([
    'add-representante', 'remove-representante',
    'add-consejo-integrante', 'remove-consejo-integrante',
    'add-comisario', 'remove-comisario',
]);

const needsComisario = computed(() => ['sa', 'sacv', 'sapi', 'sapicv'].includes(props.form.tipoSociedad));

const singleAdminRoleLabel = computed(() => {
    if (props.form.tipoSociedad === 'ac') return 'Director';
    if (props.form.tipoSociedad === 'sc') return 'Socio administrador';
    if (['srl', 'srlcv'].includes(props.form.tipoSociedad)) return 'Gerente único';
    return 'Administrador único';
});

const boardRoleLabel = computed(() => {
    if (props.form.tipoSociedad === 'ac') return 'Comité directivo';
    if (['srl', 'srlcv'].includes(props.form.tipoSociedad)) return 'Consejo de gerentes';
    return 'Consejo de administración';
});

const singleAdminNamePlaceholder = computed(() => {
    if (singleAdminRoleLabel.value === 'Director') return 'Nombre del director';
    if (singleAdminRoleLabel.value === 'Socio administrador') return 'Nombre del socio administrador';
    if (singleAdminRoleLabel.value === 'Gerente único') return 'Nombre del gerente único';
    return 'Nombre del administrador único';
});
</script>
