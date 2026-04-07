<template>
    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center gap-2">
            <h3 class="font-bold text-slate-900">6. Capital social</h3>
            <button
                type="button"
                @click="showCapitalHelp = !showCapitalHelp"
                class="inline-flex h-6 w-6 items-center justify-center shrink-0 rounded-full border border-slate-300 bg-white text-slate-600 text-xs font-bold hover:bg-slate-100"
                aria-label="Mostrar información sobre capital social"
                title="Define el monto del capital social considerando lo que la empresa necesitará para operar durante el primer año."
            >?</button>
        </div>
        <div
            v-if="showCapitalHelp"
            class="mt-3 max-w-3xl rounded-lg border border-blue-100 bg-blue-50 px-3 py-2 text-xs text-slate-700 leading-relaxed"
        >
            <p>Define el monto del capital social considerando lo que la empresa necesitará para operar durante el primer año.</p>
            <p class="mt-2">Es importante que dicho monto corresponda a las aportaciones reales de los socios. Aumentarlo posteriormente implica trámites y costos adicionales.</p>
        </div>
        <div class="mt-4 grid md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm text-slate-600">Capital social total (MXN)</label>
                <input v-model.number="form.capitalTotal" type="number" min="0" class="input-base mt-1" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly" placeholder="$ 0.00">
            </div>
        </div>

        <h4 class="mt-6 font-semibold text-slate-800">
            {{ distributionTitle }}
        </h4>

        <!-- Shares table (SA, SACV, SAPI, SAPICV) -->
        <div v-if="usesShareTable" class="overflow-x-auto mt-3">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="text-left p-2 min-w-[14rem] md:min-w-[18rem]">Accionistas</th>
                        <th class="text-left p-2">Nacionalidad</th>
                        <th class="text-left p-2">Número de acciones</th>
                        <th class="text-left p-2">Valor por acción (MXN)</th>
                        <th class="text-left p-2">Valor total (MXN)</th>
                        <th class="text-left p-2">Porcentaje de participación</th>
                        <th v-if="!isReadonly" class="text-left p-2"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(row, idx) in capitalRows" :key="idx" class="border-b border-slate-100">
                        <td class="p-2 align-top min-w-[14rem] md:min-w-[18rem]">
                            <input v-model="row.nombre" type="text" class="input-base w-full min-w-0" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly" placeholder="Nombre completo">
                        </td>
                        <td class="p-2 align-top">
                            <select v-if="socios[idx]" v-model="socios[idx].tipo" class="input-base w-full min-w-[12rem] sm:w-56" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly">
                                <option value="pf_mex">Persona física mexicana</option>
                                <option value="pf_ext">Persona física extranjera</option>
                                <option value="pm_mex">Persona moral mexicana</option>
                                <option value="pm_ext">Persona moral extranjera</option>
                            </select>
                        </td>
                        <td class="p-2"><input v-model.number="row.partes" type="number" min="0" class="input-base" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly"></td>
                        <td class="p-2">
                            <input
                                v-if="idx === 0"
                                v-model.number="row.valor"
                                type="number"
                                min="0"
                                class="input-base"
                                :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }"
                                :disabled="isReadonly"
                            >
                            <input
                                v-else
                                type="number"
                                :value="capitalRows[0]?.valor ?? ''"
                                min="0"
                                readonly
                                disabled
                                class="input-base bg-slate-50 text-slate-600 cursor-not-allowed"
                                tabindex="-1"
                                aria-label="Valor por acción (mismo que el primer accionista)"
                            >
                        </td>
                        <td class="p-2 font-medium">${{ rowTotalCapital(row).toLocaleString('es-MX') }}</td>
                        <td class="p-2 font-medium">{{ rowSharePercent(row) }}%</td>
                        <td v-if="!isReadonly" class="p-2">
                            <button type="button" class="text-rose-600 hover:underline disabled:opacity-40 disabled:cursor-not-allowed disabled:no-underline" @click="$emit('remove-socio', idx)" :disabled="capitalRows.length <= minimumSociosCount">Quitar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Social parts table (SRL, SRLCV, SC) -->
        <div v-else-if="usesSocialPartsTable" class="overflow-x-auto mt-3">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="text-left p-2 min-w-[14rem] md:min-w-[18rem]">Socios</th>
                        <th class="text-left p-2">Nacionalidad</th>
                        <th class="text-left p-2">Partes sociales</th>
                        <th class="text-left p-2">Valor de las partes sociales (MXN)</th>
                        <th class="text-left p-2">Porcentaje de participación</th>
                        <th v-if="!isReadonly" class="text-left p-2"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(row, idx) in capitalRows" :key="idx" class="border-b border-slate-100">
                        <td class="p-2 align-top min-w-[14rem] md:min-w-[18rem]">
                            <input v-model="row.nombre" type="text" class="input-base w-full min-w-0" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly" placeholder="Nombre completo">
                        </td>
                        <td class="p-2 align-top">
                            <select v-if="socios[idx]" v-model="socios[idx].tipo" class="input-base w-full min-w-[12rem] sm:w-56" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly">
                                <option value="pf_mex">Persona física mexicana</option>
                                <option value="pf_ext">Persona física extranjera</option>
                                <option value="pm_mex">Persona moral mexicana</option>
                                <option value="pm_ext">Persona moral extranjera</option>
                            </select>
                        </td>
                        <td class="p-2"><input v-model.number="row.partes" type="number" min="0" class="input-base" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly"></td>
                        <td class="p-2"><input v-model.number="row.valor" type="number" min="0" class="input-base" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly"></td>
                        <td class="p-2 font-medium">{{ rowSocialPartsPercent(row) }}%</td>
                        <td v-if="!isReadonly" class="p-2">
                            <button type="button" class="text-rose-600 hover:underline disabled:opacity-40 disabled:cursor-not-allowed disabled:no-underline" @click="$emit('remove-socio', idx)" :disabled="capitalRows.length <= minimumSociosCount">Quitar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- AC contributions table -->
        <div v-else-if="usesAcTable" class="overflow-x-auto mt-3">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="text-left p-2 min-w-[14rem] md:min-w-[18rem]">Asociados</th>
                        <th class="text-left p-2">Nacionalidad</th>
                        <th class="text-left p-2">Aportación (MXN)</th>
                        <th class="text-left p-2">Tipo de aportación</th>
                        <th v-if="!isReadonly" class="text-left p-2"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(row, idx) in capitalRows" :key="idx" class="border-b border-slate-100">
                        <td class="p-2 align-top min-w-[14rem] md:min-w-[18rem]">
                            <input v-model="row.nombre" type="text" class="input-base w-full min-w-0" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly" placeholder="Nombre completo">
                        </td>
                        <td class="p-2 align-top">
                            <select v-if="socios[idx]" v-model="socios[idx].tipo" class="input-base w-full min-w-[12rem] sm:w-56" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly">
                                <option value="pf_mex">Persona física mexicana</option>
                                <option value="pf_ext">Persona física extranjera</option>
                                <option value="pm_mex">Persona moral mexicana</option>
                                <option value="pm_ext">Persona moral extranjera</option>
                            </select>
                        </td>
                        <td class="p-2"><input v-model.number="row.valor" type="number" min="0" class="input-base" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly"></td>
                        <td class="p-2">
                            <select v-model="row.tipoAportacion" class="input-base" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly">
                                <option value="efectivo">Efectivo</option>
                                <option value="bienes">Bienes</option>
                                <option value="servicios">Servicios</option>
                            </select>
                        </td>
                        <td v-if="!isReadonly" class="p-2">
                            <button type="button" class="text-rose-600 hover:underline disabled:opacity-40 disabled:cursor-not-allowed disabled:no-underline" @click="$emit('remove-socio', idx)" :disabled="capitalRows.length <= minimumSociosCount">Quitar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Default/fallback table -->
        <div v-else class="overflow-x-auto mt-3">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="text-left p-2 min-w-[14rem] md:min-w-[18rem]">Nombre</th>
                        <th class="text-left p-2">Nacionalidad</th>
                        <th class="text-left p-2">Número de partes sociales</th>
                        <th class="text-left p-2">Valor (MXN)</th>
                        <th class="text-left p-2">Porcentaje</th>
                        <th v-if="!isReadonly" class="text-left p-2"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(row, idx) in capitalRows" :key="idx" class="border-b border-slate-100">
                        <td class="p-2 align-top min-w-[14rem] md:min-w-[18rem]">
                            <input v-model="row.nombre" type="text" class="input-base w-full min-w-0" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly" placeholder="Nombre completo">
                        </td>
                        <td class="p-2 align-top">
                            <select v-if="socios[idx]" v-model="socios[idx].tipo" class="input-base w-full min-w-[12rem] sm:w-56" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly">
                                <option value="pf_mex">Persona física mexicana</option>
                                <option value="pf_ext">Persona física extranjera</option>
                                <option value="pm_mex">Persona moral mexicana</option>
                                <option value="pm_ext">Persona moral extranjera</option>
                            </select>
                        </td>
                        <td class="p-2"><input v-model.number="row.partes" type="number" min="0" class="input-base" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly"></td>
                        <td class="p-2"><input v-model.number="row.valor" type="number" min="0" class="input-base" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly"></td>
                        <td class="p-2 font-medium">{{ rowPercent(row.valor) }}%</td>
                        <td v-if="!isReadonly" class="p-2">
                            <button type="button" class="text-rose-600 hover:underline disabled:opacity-40 disabled:cursor-not-allowed disabled:no-underline" @click="$emit('remove-socio', idx)" :disabled="capitalRows.length <= minimumSociosCount">Quitar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <button v-if="!isReadonly" type="button" @click="$emit('add-socio')" class="mt-4 px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 text-sm">
            + Agregar {{ usesAcTable ? 'asociado' : partnerLabel.toLowerCase() }}
        </button>
    </div>
</template>

<script setup>
import { computed, inject, ref, watch } from 'vue';

const isReadonly = inject('intakeReadonly', false);

const props = defineProps({
    form: { type: Object, required: true },
    capitalRows: { type: Array, required: true },
    socios: { type: Array, required: true },
    partnerLabel: { type: String, required: true },
    minimumSociosCount: { type: Number, default: 2 },
});

defineEmits(['add-socio', 'remove-socio']);

const showCapitalHelp = ref(false);

const SHARE_TYPES = ['sacv', 'sapi', 'sapicv', 'sa'];
const SOCIAL_PARTS_TYPES = ['srl', 'srlcv', 'sc'];
const AC_TYPES = ['ac'];

const usesShareTable = computed(() => SHARE_TYPES.includes(props.form.tipoSociedad));
const usesSocialPartsTable = computed(() => SOCIAL_PARTS_TYPES.includes(props.form.tipoSociedad));
const usesAcTable = computed(() => AC_TYPES.includes(props.form.tipoSociedad));

const distributionTitle = computed(() => {
    if (usesShareTable.value) return 'Distribución de acciones';
    if (usesSocialPartsTable.value) return 'Distribución de partes sociales';
    if (usesAcTable.value) return 'Distribución de aportaciones (A.C.)';
    return `Distribución por ${props.partnerLabel.toLowerCase()}`;
});

const totalShareCapital = computed(() =>
    props.capitalRows.reduce((sum, row) => sum + rowTotalCapital(row), 0)
);

function shareUnitValue() {
    return Number(props.capitalRows[0]?.valor) || 0;
}

function rowTotalCapital(row) {
    const unit = usesShareTable.value ? shareUnitValue() : (Number(row.valor) || 0);
    return (Number(row.partes) || 0) * unit;
}

watch(
    [
        () => usesShareTable.value,
        () => props.capitalRows.length,
        () => props.capitalRows[0]?.valor,
    ],
    () => {
        if (!usesShareTable.value || !props.capitalRows.length) return;
        const base = props.capitalRows[0].valor;
        props.capitalRows.forEach((row, i) => {
            if (i > 0) row.valor = base;
        });
    },
    { immediate: true },
);

function rowSharePercent(row) {
    const total = totalShareCapital.value;
    if (!total) return '0.00';
    return ((rowTotalCapital(row) / total) * 100).toFixed(2);
}

function rowSocialPartsPercent(row) {
    const declaredTotal = Number(props.form.capitalTotal) || 0;
    const base = declaredTotal > 0 ? declaredTotal : totalShareCapital.value;
    if (!base) return '0.00';
    return ((rowTotalCapital(row) / base) * 100).toFixed(2);
}

function rowPercent(valor) {
    const total = Number(props.form.capitalTotal) || 0;
    if (!total || !valor) return 0;
    return ((Number(valor) / total) * 100).toFixed(2);
}
</script>
