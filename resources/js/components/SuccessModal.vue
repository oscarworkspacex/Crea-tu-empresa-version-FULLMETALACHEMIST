<template>
    <Teleport to="body">
        <Transition name="modal-fade">
            <div
                v-if="visible"
                class="fixed inset-0 z-[9999] flex items-center justify-center"
                @click.self="dismiss"
            >
                <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" />

                <Transition name="modal-scale" appear>
                    <div
                        v-if="visible"
                        class="relative z-10 w-full max-w-md mx-4 rounded-3xl bg-white shadow-2xl p-10 text-center"
                    >
                        <div class="flex justify-center mb-6">
                            <div class="checkmark-circle">
                                <svg class="checkmark-svg" viewBox="0 0 52 52">
                                    <circle
                                        class="checkmark-ring"
                                        cx="26" cy="26" r="24"
                                        fill="none"
                                        stroke-width="3"
                                    />
                                    <path
                                        class="checkmark-tick"
                                        fill="none"
                                        stroke-width="4"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M14 27l7 7 16-16"
                                    />
                                </svg>
                            </div>
                        </div>

                        <h3 class="text-2xl font-serif font-bold text-slate-900 mb-2">
                            {{ title }}
                        </h3>
                        <p class="text-slate-600 text-base leading-relaxed">
                            {{ message }}
                        </p>

                        <div class="mt-8">
                            <button
                                type="button"
                                class="px-8 py-3 rounded-xl bg-blue-900 text-white font-semibold hover:bg-blue-800 transition-colors duration-200 shadow-sm"
                                @click="dismiss"
                            >
                                {{ buttonText }}
                            </button>
                        </div>
                    </div>
                </Transition>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup>
defineProps({
    visible: { type: Boolean, default: false },
    title: { type: String, default: '¡Proceso completado!' },
    message: { type: String, default: 'Tu solicitud ha sido enviada exitosamente.' },
    buttonText: { type: String, default: 'Ir a mis solicitudes' },
});

const emit = defineEmits(['close']);

function dismiss() {
    emit('close');
}
</script>

<style scoped>
/* ── Overlay transition ── */
.modal-fade-enter-active,
.modal-fade-leave-active {
    transition: opacity 0.3s ease;
}
.modal-fade-enter-from,
.modal-fade-leave-to {
    opacity: 0;
}

/* ── Card scale transition ── */
.modal-scale-enter-active {
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.modal-scale-leave-active {
    transition: all 0.2s ease-in;
}
.modal-scale-enter-from {
    opacity: 0;
    transform: scale(0.85);
}
.modal-scale-leave-to {
    opacity: 0;
    transform: scale(0.95);
}

/* ── Animated checkmark ── */
.checkmark-circle {
    width: 96px;
    height: 96px;
}

.checkmark-svg {
    width: 100%;
    height: 100%;
}

.checkmark-ring {
    stroke: #22c55e;
    stroke-dasharray: 151;
    stroke-dashoffset: 151;
    animation: ring-draw 0.6s 0.3s ease-out forwards;
}

.checkmark-tick {
    stroke: #22c55e;
    stroke-dasharray: 40;
    stroke-dashoffset: 40;
    animation: tick-draw 0.4s 0.75s ease-out forwards;
}

@keyframes ring-draw {
    to {
        stroke-dashoffset: 0;
    }
}

@keyframes tick-draw {
    to {
        stroke-dashoffset: 0;
    }
}
</style>
