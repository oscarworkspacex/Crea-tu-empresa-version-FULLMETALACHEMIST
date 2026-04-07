<template>
    <Transition
        enter-active-class="transition duration-500 ease-out"
        enter-from-class="opacity-0 -translate-y-3 scale-95"
        enter-to-class="opacity-100 translate-y-0 scale-100"
        leave-active-class="transition duration-400 ease-in"
        leave-from-class="opacity-100 translate-y-0 scale-100"
        leave-to-class="opacity-0 -translate-y-2 scale-95"
    >
        <div
            v-if="visible"
            class="flex items-center gap-3 rounded-xl border px-5 py-3 text-sm shadow-lg"
            :class="classes"
            role="alert"
        >
            <svg v-if="type === 'success'" class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <svg v-else class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
            </svg>

            <span class="flex-1">{{ message }}</span>

            <button
                type="button"
                class="shrink-0 rounded-lg p-1 opacity-60 hover:opacity-100 transition-opacity"
                @click="dismiss"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </Transition>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';

const props = defineProps({
    message: { type: String, default: '' },
    type: { type: String, default: 'success', validator: (v) => ['success', 'error'].includes(v) },
    variant: { type: String, default: 'light', validator: (v) => ['light', 'dark'].includes(v) },
    duration: { type: Number, default: 3000 },
});

const visible = ref(false);
let timer = null;

const classMap = {
    'success-light': 'border-emerald-200 bg-emerald-50 text-emerald-700',
    'error-light': 'border-rose-200 bg-rose-50 text-rose-700',
    'success-dark': 'border-emerald-400/30 bg-emerald-500/10 backdrop-blur text-emerald-200',
    'error-dark': 'border-rose-400/30 bg-rose-500/10 backdrop-blur text-rose-200',
};

const classes = computed(() => classMap[`${props.type}-${props.variant}`] || classMap['success-light']);

function startTimer() {
    clearTimeout(timer);
    if (props.duration > 0) {
        timer = setTimeout(dismiss, props.duration);
    }
}

function dismiss() {
    clearTimeout(timer);
    visible.value = false;
}

watch(
    () => props.message,
    (msg) => {
        if (msg) {
            visible.value = true;
            startTimer();
        } else {
            visible.value = false;
        }
    },
    { immediate: true },
);

onMounted(() => {
    if (props.message) {
        visible.value = true;
        startTimer();
    }
});

onBeforeUnmount(() => clearTimeout(timer));
</script>
