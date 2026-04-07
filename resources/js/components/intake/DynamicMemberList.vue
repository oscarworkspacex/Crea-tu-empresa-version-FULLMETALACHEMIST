<template>
    <div class="space-y-3">
        <p v-if="helperText" class="text-xs text-slate-500 flex items-start gap-1.5">
            <svg class="w-4 h-4 text-slate-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
            </svg>
            <span>{{ helperText }}</span>
        </p>

        <div
            v-for="(member, idx) in members"
            :key="idx"
            class="flex items-start gap-3 rounded-lg border border-slate-200 p-4"
        >
            <div class="flex-1 grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Cargo / Puesto</label>
                    <input
                        v-model="member.cargo"
                        type="text"
                        class="input-base w-full"
                        :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }"
                        :placeholder="cargoPlaceholder"
                        :disabled="isReadonly"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nombre</label>
                    <input
                        v-model="member.nombre"
                        type="text"
                        class="input-base w-full"
                        :class="{ 'bg-slate-50 text-slate-700 cursor-default': isReadonly }"
                        :placeholder="nombrePlaceholder"
                        :disabled="isReadonly"
                    >
                </div>
            </div>
            <button
                v-if="!isReadonly"
                type="button"
                class="text-rose-600 text-sm hover:underline mt-7 flex-shrink-0"
                :disabled="members.length <= minItems"
                :class="{ 'opacity-30 cursor-not-allowed': members.length <= minItems }"
                @click="$emit('remove', idx)"
            >Quitar</button>
        </div>

        <button
            v-if="!isReadonly"
            type="button"
            class="px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 text-sm"
            @click="$emit('add')"
        >{{ addLabel }}</button>
    </div>
</template>

<script setup>
import { inject } from 'vue';

defineProps({
    members: { type: Array, required: true },
    addLabel: { type: String, default: '+ Agregar integrante' },
    cargoPlaceholder: { type: String, default: 'Ej. Presidente, Secretario, Vocal\u2026' },
    nombrePlaceholder: { type: String, default: 'Nombre completo' },
    helperText: { type: String, default: '' },
    minItems: { type: Number, default: 1 },
});

defineEmits(['add', 'remove']);

const isReadonly = inject('intakeReadonly', false);
</script>
