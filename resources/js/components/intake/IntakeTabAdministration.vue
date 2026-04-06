<template>
    <div class="space-y-10">
        <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
            <h3 class="font-bold text-slate-900">8. Administración de la empresa</h3>
            <div class="mt-4 flex flex-wrap gap-6">
                <label class="inline-flex items-center gap-2"><input v-model="form.adminTipo" value="unico" type="radio"> {{ singleAdminRoleLabel }}</label>
                <label class="inline-flex items-center gap-2"><input v-model="form.adminTipo" value="consejo" type="radio"> {{ boardRoleLabel }}</label>
            </div>

            <div v-if="form.adminTipo === 'unico'" class="mt-4 space-y-3">
                <input v-model="form.adminUnicoNombre" type="text" class="input-base max-w-lg" :placeholder="singleAdminNamePlaceholder">
                <p class="text-sm font-medium text-slate-700">Poderes:</p>
                <div class="grid md:grid-cols-2 gap-2 text-sm">
                    <label v-for="p in powers" :key="p" class="inline-flex items-center gap-2"><input type="checkbox" :value="p" v-model="form.adminPoderes"> {{ p }}</label>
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
                <label class="inline-flex items-center gap-2"><input v-model="form.tieneApoderados" :value="true" type="radio"> Sí</label>
                <label class="inline-flex items-center gap-2"><input v-model="form.tieneApoderados" :value="false" type="radio"> No</label>
            </div>

            <div v-if="form.tieneApoderados" class="mt-4 space-y-4">
                <div v-for="(rep, idx) in representantes" :key="idx" class="rounded-lg border border-slate-200 p-4">
                    <div class="flex justify-between items-center gap-4">
                        <input v-model="rep.nombre" type="text" class="input-base max-w-md" placeholder="Nombre del apoderado">
                        <button type="button" class="text-rose-600 text-sm hover:underline" @click="$emit('remove-representante', idx)" :disabled="representantes.length === 1">Quitar</button>
                    </div>
                    <div class="mt-3 grid md:grid-cols-2 gap-2 text-sm">
                        <label v-for="p in powers" :key="p + idx" class="inline-flex items-center gap-2"><input type="checkbox" :value="p" v-model="rep.poderes"> {{ p }}</label>
                    </div>
                </div>
                <button type="button" @click="$emit('add-representante')" class="px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 text-sm">+ Agregar apoderado</button>

                <!-- Limitación de poderes (global) -->
                <div class="mt-6 pt-6 border-t border-slate-200">
                    <h4 class="text-sm font-bold text-slate-900">Limitación de poderes</h4>
                    <p class="mt-1 text-xs text-slate-500">Esta limitación aplica a todos los apoderados registrados.</p>

                    <div class="mt-4 space-y-3">
                        <label class="flex items-start gap-3 rounded-lg border border-slate-200 p-3 cursor-pointer transition-colors hover:bg-slate-50" :class="{ 'border-blue-300 bg-blue-50/40': form.limitacionPoderes === 'limite_10000' }">
                            <input v-model="form.limitacionPoderes" value="limite_10000" type="radio" class="mt-0.5">
                            <span class="text-sm text-slate-700">Los apoderados no podrán celebrar contratos o convenios en representación de la sociedad cuyo monto exceda de <strong>$10,000.00 MXN</strong>.</span>
                        </label>

                        <label class="flex items-start gap-3 rounded-lg border border-slate-200 p-3 cursor-pointer transition-colors hover:bg-slate-50" :class="{ 'border-blue-300 bg-blue-50/40': form.limitacionPoderes === 'limite_20000' }">
                            <input v-model="form.limitacionPoderes" value="limite_20000" type="radio" class="mt-0.5">
                            <span class="text-sm text-slate-700">Los apoderados no podrán celebrar contratos o convenios en representación de la sociedad cuyo monto exceda de <strong>$20,000.00 MXN</strong>.</span>
                        </label>

                        <label class="flex items-start gap-3 rounded-lg border border-slate-200 p-3 cursor-pointer transition-colors hover:bg-slate-50" :class="{ 'border-blue-300 bg-blue-50/40': form.limitacionPoderes === 'sin_limitaciones' }">
                            <input v-model="form.limitacionPoderes" value="sin_limitaciones" type="radio" class="mt-0.5">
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
import { computed } from 'vue';
import { powers } from '../../constants/intakeOptions';
import DynamicMemberList from './DynamicMemberList.vue';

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
