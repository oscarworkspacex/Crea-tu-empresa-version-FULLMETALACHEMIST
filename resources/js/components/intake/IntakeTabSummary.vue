<template>
    <div class="space-y-10">
        <div class="rounded-2xl bg-slate-900 text-white p-6 shadow-sm">
            <h3 class="font-bold">11. Confirmación final</h3>
            <p class="text-slate-300 text-sm mt-1">Revisa la información antes de enviar documentos.</p>
            <div class="grid md:grid-cols-2 gap-3 mt-4 text-sm">
                <p v-if="form.proyectoNombre?.trim()" class="md:col-span-2">✔ Tu proyecto: {{ form.proyectoNombre.trim() }}</p>
                <p>✔ Nombre: {{ form.nombre1 || 'Pendiente' }}</p>
                <p>✔ {{ partnerLabel }}s: {{ socios.length }}</p>
                <p>✔ Capital: ${{ (form.capitalTotal || 0).toLocaleString('es-MX') }} MXN</p>
                <p>✔ Administración: {{ form.adminTipo === 'unico' ? singleAdminRoleLabel : boardRoleLabel }}</p>
                <p class="md:col-span-2">✔ Actividad: {{ form.actividadPrincipal || 'Pendiente' }}</p>
            </div>
            <p v-if="!canSubmit" class="mt-4 text-amber-200/90 text-sm">
                Debes iniciar sesión (por ejemplo con Google desde el inicio) para enviar el expediente.
            </p>
            <button
                type="button"
                class="mt-5 px-6 py-3 rounded-xl bg-amber-500 text-slate-900 font-bold hover:bg-amber-400 transition-colors disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-amber-500"
                :disabled="!canSubmit || submitting"
                @click="$emit('submit')"
            >
                {{ submitting ? 'Enviando…' : 'Enviar documentos' }}
            </button>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

defineEmits(['submit']);

const props = defineProps({
    form: { type: Object, required: true },
    socios: { type: Array, required: true },
    canSubmit: { type: Boolean, default: false },
    submitting: { type: Boolean, default: false },
});

const partnerLabel = computed(() => {
    if (['sa', 'sacv', 'sapi', 'sapicv'].includes(props.form.tipoSociedad)) return 'Accionista';
    if (props.form.tipoSociedad === 'ac') return 'Asociado';
    return 'Socio';
});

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
</script>
