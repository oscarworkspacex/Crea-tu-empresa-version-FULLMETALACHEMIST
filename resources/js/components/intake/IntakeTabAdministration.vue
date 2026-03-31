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

            <div v-else class="mt-4 grid md:grid-cols-2 gap-4 max-w-2xl">
                <input v-model="form.consejoPresidente" type="text" class="input-base" placeholder="Presidente">
                <input v-model="form.consejoSecretario" type="text" class="input-base" placeholder="Secretario">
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
            </div>
        </div>

        <div v-if="needsComisario" class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
            <h3 class="font-bold text-slate-900">10. Comisario</h3>
            <div class="mt-3 space-y-3">
                <div
                    v-for="(comisario, idx) in comisarios"
                    :key="`comisario-${idx}`"
                    class="flex items-center gap-3 max-w-2xl"
                >
                    <input v-model="comisario.nombre" type="text" class="input-base" :placeholder="`Nombre del comisario ${idx + 1}`">
                    <button type="button" class="text-rose-600 text-sm hover:underline" @click="$emit('remove-comisario', idx)" :disabled="comisarios.length === 1">Quitar</button>
                </div>
                <button type="button" @click="$emit('add-comisario')" class="px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 text-sm">+ Agregar comisario</button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { powers } from '../../constants/intakeOptions';

const props = defineProps({
    form: { type: Object, required: true },
    representantes: { type: Array, required: true },
    comisarios: { type: Array, required: true },
});

defineEmits(['add-representante', 'remove-representante', 'add-comisario', 'remove-comisario']);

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
