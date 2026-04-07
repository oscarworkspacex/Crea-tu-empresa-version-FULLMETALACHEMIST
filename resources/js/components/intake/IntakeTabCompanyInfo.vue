<template>
    <div class="space-y-10">
        <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
            <div class="border-b border-slate-100 pb-6 mb-6">
                <h3 class="font-bold text-slate-900">0. Nombre de tu proyecto (solo para ti)</h3>
                <p class="text-sm text-slate-500 mt-1.5 leading-relaxed max-w-3xl">
                    Así verás esta solicitud en «Mi solicitud». No es la denominación ante la Secretaría de Economía.
                </p>
                <label for="intake-proyecto-nombre" class="sr-only">Nombre de tu proyecto</label>
                <input
                    id="intake-proyecto-nombre"
                    v-model="form.proyectoNombre"
                    type="text"
                    maxlength="120"
                    autocomplete="off"
                    placeholder="Ej. Mi negocio CDMX"
                    class="input-base w-full max-w-xl mt-4"
                    :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }"
                    :disabled="isReadonly"
                >
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                <div class="lg:col-span-8 space-y-3">
                    <div class="flex items-center gap-2">
                        <h3 class="font-bold text-slate-900">1. Nombre de la empresa</h3>
                        <button
                            type="button"
                            @click="showNameHelp = !showNameHelp"
                            class="inline-flex h-6 w-6 items-center justify-center shrink-0 rounded-full border border-slate-300 bg-white text-slate-600 text-xs font-bold hover:bg-slate-100"
                            aria-label="Mostrar información sobre denominación social"
                            title="¿Por qué se piden varias opciones?"
                        >?</button>
                    </div>
                    <p class="text-sm text-slate-500">Escribe hasta 3 opciones en orden de preferencia.</p>
                    <div
                        v-if="showNameHelp"
                        class="rounded-lg border border-blue-100 bg-blue-50 px-3 py-2 text-xs text-slate-700 leading-relaxed"
                    >
                        <p>Para solicitar la autorización del nombre de tu empresa ante la Secretaría de Economía, es necesario contar con varias opciones, ya que algunas pueden no estar disponibles o no ser aprobadas.</p>
                        <p class="mt-2">El tiempo de respuesta puede variar de una semana a un mes.</p>
                    </div>
                    <div class="space-y-3 pt-1">
                        <input v-model="form.nombre1" type="text" placeholder="Nombre opción 1" class="input-base w-full" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly">
                        <input v-model="form.nombre2" type="text" placeholder="Nombre opción 2" class="input-base w-full" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly">
                        <input v-model="form.nombre3" type="text" placeholder="Nombre opción 3" class="input-base w-full" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly">
                    </div>
                </div>

                <div v-if="!isReadonly" class="lg:col-span-4">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-sm font-semibold text-slate-900">¿No tienes nombre aún?</p>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Selecciona el giro de tu empresa y te brindamos algunas sugerencias.</p>
                        <label for="intake-sector-select" class="mt-3 block text-xs font-medium text-slate-700">Seleccionar giro</label>
                        <select
                            id="intake-sector-select"
                            v-model="generators.selectedSector.value"
                            class="input-base mt-1.5 w-full"
                        >
                            <option disabled value="">Selecciona un giro</option>
                            <option v-for="sector in businessSectors" :key="sector" :value="sector">{{ sector }}</option>
                            <option value="Otro">Otro</option>
                        </select>
                        <input
                            v-if="generators.selectedSector.value === 'Otro'"
                            v-model="generators.customSector.value"
                            type="text"
                            class="input-base mt-3 w-full"
                            placeholder="Escribe el giro"
                        >
                        <button
                            type="button"
                            @click="generators.generateCompanyNames"
                            :disabled="generators.isGenerating.value"
                            class="mt-3 w-full rounded-lg bg-blue-900 text-white px-4 py-2.5 text-sm font-semibold hover:bg-blue-800 disabled:opacity-60 disabled:cursor-not-allowed"
                        >
                            {{ generators.isGenerating.value ? 'Generando...' : 'Generar opciones' }}
                        </button>
                        <p v-if="generators.generationError.value" class="mt-2 text-xs text-rose-600">{{ generators.generationError.value }}</p>
                        <p v-if="generators.generationSuccess.value" class="mt-2 text-xs text-emerald-700">{{ generators.generationSuccess.value }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
            <h3 class="font-bold text-slate-900">2. Tipo de sociedad</h3>
            <p class="text-sm text-slate-500 mt-1">Selecciona el tipo de empresa. El término legal se ajusta automáticamente.</p>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-3 mt-4">
                <label v-for="op in societyOptions" :key="op.value" class="rounded-xl border p-3 transition"
                    :class="[
                        form.tipoSociedad === op.value ? 'border-blue-900 bg-blue-50' : 'border-slate-200 hover:border-slate-300',
                        isReadonly ? 'cursor-default' : 'cursor-pointer',
                    ]">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-start gap-2">
                            <input v-model="form.tipoSociedad" :value="op.value" type="radio" class="mt-1" :disabled="isReadonly">
                            <span class="font-medium text-slate-800">{{ op.label }}</span>
                        </div>
                        <button
                            type="button"
                            @click.stop.prevent="toggleSocietyHelp(op.value)"
                            class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-600 text-[11px] font-bold hover:bg-slate-100"
                            :aria-label="`Mostrar explicación de ${op.label}`"
                        >?</button>
                    </div>
                    <div
                        v-if="societyHelpByType[op.value]"
                        class="mt-2 rounded-lg border border-blue-100 bg-blue-50 p-2 text-xs leading-relaxed text-slate-700"
                    >{{ op.description }}</div>
                </label>
            </div>
            <p class="mt-4 text-sm text-blue-900 font-medium">En este tipo de sociedad se usará el término: {{ partnerLabel }}</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center gap-2">
                <h3 class="font-bold text-slate-900">3. Domicilio de la empresa</h3>
                <button
                    type="button"
                    @click="showDomicilioHelp = !showDomicilioHelp"
                    class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-600 text-xs font-bold hover:bg-slate-100"
                    aria-label="Información sobre domicilio de la empresa"
                    title="Ciudad o entidad federativa donde se establece legalmente la empresa."
                >?</button>
            </div>
            <div
                v-if="showDomicilioHelp"
                class="mt-3 max-w-3xl rounded-lg border border-blue-100 bg-blue-50 px-3 py-2 text-xs text-slate-700 leading-relaxed"
            >
                <p>Ciudad o entidad federativa donde se establece legalmente la empresa.</p>
            </div>
            <div class="mt-4">
                <select v-model="form.domicilio" class="input-base" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly">
                    <option disabled value="">Selecciona una ubicación</option>
                    <option>Ciudad de México</option>
                    <option>Naucalpan de Juárez, Estado de México</option>
                    <option>Tlalnepantla de Baz, Estado de México</option>
                </select>
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center gap-2">
                <h3 class="font-bold text-slate-900">4. Duración de la empresa</h3>
                <button
                    type="button"
                    @click="showDuracionHelp = !showDuracionHelp"
                    class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-600 text-xs font-bold hover:bg-slate-100"
                    aria-label="Información sobre duración de la empresa"
                    title="Se recomienda que sea indefinida, a fin de que la empresa no tenga un plazo de término y pueda operar de manera continua."
                >?</button>
            </div>
            <div
                v-if="showDuracionHelp"
                class="mt-3 max-w-3xl rounded-lg border border-blue-100 bg-blue-50 px-3 py-2 text-xs text-slate-700 leading-relaxed"
            >
                <p>Se recomienda que sea indefinida, a fin de que la empresa no tenga un plazo de término y pueda operar de manera continua.</p>
            </div>
            <div class="mt-4 flex flex-wrap gap-6">
                <label class="inline-flex items-center gap-2"><input v-model="form.duracion" value="indefinida" type="radio" :disabled="isReadonly"> Duración indefinida</label>
                <label class="inline-flex items-center gap-2"><input v-model="form.duracion" value="determinada" type="radio" :disabled="isReadonly"> Duración determinada</label>
            </div>
            <div v-if="form.duracion === 'determinada'" class="mt-4 max-w-xs">
                <input v-model.number="form.aniosDuracion" type="number" min="1" placeholder="Número de años" class="input-base" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly">
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, inject, reactive, ref } from 'vue';
import { businessSectors, societyOptions } from '../../constants/intakeOptions';

const props = defineProps({
    form: { type: Object, required: true },
    generators: { type: Object, required: true },
});

const isReadonly = inject('intakeReadonly', false);

const showNameHelp = ref(false);
const showDomicilioHelp = ref(false);
const showDuracionHelp = ref(false);
const societyHelpByType = reactive({});

const partnerLabel = computed(() => {
    if (['sa', 'sacv', 'sapi', 'sapicv'].includes(props.form.tipoSociedad)) return 'Accionista';
    if (props.form.tipoSociedad === 'ac') return 'Asociado';
    return 'Socio';
});

function toggleSocietyHelp(type) {
    societyHelpByType[type] = !societyHelpByType[type];
}
</script>
