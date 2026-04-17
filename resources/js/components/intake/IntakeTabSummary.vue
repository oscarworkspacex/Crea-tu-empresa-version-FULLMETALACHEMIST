<template>
    <div class="space-y-6">
        <!-- Summary card -->
        <div class="relative rounded-3xl bg-gradient-to-br from-midnight-800 via-midnight-700 to-midnight-900 text-white p-7 lg:p-9 shadow-xl shadow-midnight-900/30 overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-gold-500/15 rounded-full blur-[100px]"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-500/15 rounded-full blur-[100px]"></div>

            <div class="relative">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-gold-500/20 flex items-center justify-center">
                        <CheckCircle2 class="w-5 h-5 text-gold-400" :stroke-width="2.2" />
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-[0.18em] font-bold text-gold-300">Última revisión</div>
                        <h3 class="text-xl lg:text-2xl font-serif font-bold">Todo listo para enviar</h3>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-5">
                    <SummaryItem label="Nombre propuesto"   :value="form.nombre1 || 'Por definir'" />
                    <SummaryItem :label="`${partnerLabel}s`" :value="String(socios.length)" />
                    <SummaryItem label="Tipo de sociedad"   :value="societyLabel" />
                    <SummaryItem label="Capital social"     :value="capitalLabel" />
                    <SummaryItem label="Administración"     :value="form.adminTipo === 'unico' ? singleAdminRoleLabel : boardRoleLabel" />
                    <SummaryItem v-if="form.domicilio" label="Domicilio" :value="form.domicilio" />
                    <SummaryItem v-if="form.actividadPrincipal" class="md:col-span-2" label="¿A qué se va a dedicar?" :value="form.actividadPrincipal" />
                </div>
            </div>
        </div>

        <!-- Disclaimer + submit -->
        <div class="rounded-3xl bg-white border border-slate-200 p-6 lg:p-7">
            <div v-if="!canSubmit" class="flex items-start gap-3 p-4 rounded-2xl bg-amber-50 border border-amber-200 mb-5">
                <AlertTriangle class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" />
                <div class="text-sm text-amber-900">
                    Necesitas iniciar sesión para enviar tu información. Puedes hacerlo con Google en un clic.
                </div>
            </div>

            <div class="flex items-start gap-3 mb-5">
                <Shield class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" />
                <p class="text-sm text-slate-600">
                    Al enviar tu información, comenzamos a preparar tu empresa. Te avisamos por correo cada vez que avance un paso.
                </p>
            </div>

            <button
                type="button"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-xl font-bold text-white bg-[linear-gradient(120deg,#4F46E5,#2563EB,#06B6D4)] bg-[size:200%_200%] shadow-lg shadow-blue-600/20 hover:shadow-xl hover:bg-[position:100%_50%] hover:-translate-y-0.5 transition-all duration-300 disabled:opacity-60 disabled:cursor-not-allowed disabled:hover:translate-y-0"
                :disabled="!canSubmit || submitting"
                @click="$emit('submit')"
            >
                <span v-if="submitting" class="inline-block w-4 h-4 rounded-full border-2 border-white/40 border-t-white animate-spin"></span>
                <template v-else>
                    <Send class="w-4 h-4" />
                    Enviar y comenzar mi empresa
                </template>
            </button>
        </div>
    </div>
</template>

<script setup>
import { AlertTriangle, CheckCircle2, Send, Shield } from 'lucide-vue-next';
import { computed, h } from 'vue';
import { societyOptions } from '../../constants/intakeOptions';

defineEmits(['submit']);

const props = defineProps({
    form: { type: Object, required: true },
    socios: { type: Array, required: true },
    canSubmit: { type: Boolean, default: false },
    submitting: { type: Boolean, default: false },
});

const SOCIETY_LABELS = Object.fromEntries(societyOptions.map((o) => [o.value, o.label]));

const societyLabel = computed(() => SOCIETY_LABELS[props.form.tipoSociedad] || props.form.tipoSociedad?.toUpperCase() || '—');
const capitalLabel = computed(() => {
    const val = Number(props.form.capitalTotal || 0);
    if (!val) return 'Por definir';
    return new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN', maximumFractionDigits: 0 }).format(val);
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

const SummaryItem = {
    props: { label: String, value: String },
    render() {
        return h('div', { class: this.$attrs.class }, [
            h('div', { class: 'text-[10px] uppercase tracking-[0.18em] font-bold text-gold-300' }, this.label),
            h('div', { class: 'mt-1 text-sm lg:text-base font-medium text-white' }, this.value || '—'),
        ]);
    },
    inheritAttrs: false,
};
</script>
