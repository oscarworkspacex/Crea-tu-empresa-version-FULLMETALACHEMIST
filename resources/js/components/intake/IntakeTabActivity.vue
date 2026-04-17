<template>
    <div class="space-y-10">
        <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center gap-2">
                <h3 class="font-bold text-slate-900">¿A qué se dedica tu empresa?</h3>
                <button
                    type="button"
                    @click="showActivityHelp = !showActivityHelp"
                    class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-600 text-xs font-bold hover:bg-slate-100"
                    aria-label="Mostrar ayuda para describir la actividad"
                    title="Ayuda para describir la actividad"
                >?</button>
            </div>
            <div
                v-if="showActivityHelp"
                class="mt-3 max-w-3xl rounded-lg border border-blue-100 bg-blue-50 px-3 py-2 text-xs text-slate-700 leading-relaxed"
            >
                Describe tu negocio en pocas palabras. Nosotros lo convertimos en una descripción legal automáticamente.
            </div>
            <textarea v-model="form.actividadPrincipal" class="input-base mt-3 min-h-28" :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }" :disabled="isReadonly" placeholder="Describe brevemente la actividad principal"></textarea>
            <template v-if="!isReadonly">
                <button
                    type="button"
                    @click="generators.generateSocialPurpose"
                    :disabled="generators.isGeneratingSocialPurpose.value"
                    class="mt-3 rounded-lg bg-blue-900 text-white px-4 py-2.5 text-sm font-semibold hover:bg-blue-800 disabled:opacity-60 disabled:cursor-not-allowed"
                >
                    {{ generators.isGeneratingSocialPurpose.value ? 'Generando objeto social...' : 'Generar objeto social' }}
                </button>
                <p v-if="generators.socialPurposeError.value" class="mt-2 text-xs text-rose-600">{{ generators.socialPurposeError.value }}</p>
                <p v-if="generators.socialPurposeSuccess.value" class="mt-2 text-xs text-emerald-700">{{ generators.socialPurposeSuccess.value }}</p>
            </template>

            <label class="mt-4 block text-sm font-semibold text-slate-800">Objeto social sugerido</label>
            <textarea
                v-model="form.objetoSocial"
                class="input-base mt-2 min-h-32"
                :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }"
                :disabled="isReadonly"
                placeholder="Aquí aparecerá una redacción legal sugerida del objeto social."
            ></textarea>
        </div>
    </div>
</template>

<script setup>
import { inject, ref } from 'vue';

defineProps({
    form: { type: Object, required: true },
    generators: { type: Object, required: true },
});

const isReadonly = inject('intakeReadonly', false);
const showActivityHelp = ref(false);
</script>
