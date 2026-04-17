<template>
    <span ref="elRef">{{ prefix }}{{ formatted }}{{ suffix }}</span>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

const props = defineProps({
    value: { type: Number, required: true },
    duration: { type: Number, default: 1800 },
    prefix: { type: String, default: '' },
    suffix: { type: String, default: '' },
    decimals: { type: Number, default: 0 },
    separator: { type: String, default: ',' },
    delay: { type: Number, default: 0 },
    startOnVisible: { type: Boolean, default: true },
});

const elRef = ref(null);
const current = ref(0);
let rafId = null;
let observer = null;
let started = false;

const formatted = computed(() => {
    const val = current.value;
    const fixed = val.toFixed(props.decimals);
    const [intPart, decPart] = fixed.split('.');
    const withSep = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, props.separator);
    return decPart ? `${withSep}.${decPart}` : withSep;
});

function start() {
    if (started) return;
    started = true;

    const startTime = performance.now() + props.delay;
    const from = 0;
    const to = Number(props.value) || 0;

    const easeOut = (t) => 1 - Math.pow(1 - t, 3);

    function step(now) {
        if (now < startTime) {
            rafId = requestAnimationFrame(step);
            return;
        }
        const elapsed = now - startTime;
        const t = Math.min(1, elapsed / props.duration);
        current.value = from + (to - from) * easeOut(t);
        if (t < 1) {
            rafId = requestAnimationFrame(step);
        } else {
            current.value = to;
        }
    }
    rafId = requestAnimationFrame(step);
}

onMounted(() => {
    if (!props.startOnVisible) {
        start();
        return;
    }

    if (!elRef.value || typeof IntersectionObserver === 'undefined') {
        start();
        return;
    }

    observer = new IntersectionObserver((entries) => {
        if (entries[0]?.isIntersecting) {
            start();
            if (observer) { observer.disconnect(); observer = null; }
        }
    }, { threshold: 0.4 });
    observer.observe(elRef.value);
});

onBeforeUnmount(() => {
    if (rafId) cancelAnimationFrame(rafId);
    if (observer) observer.disconnect();
});
</script>
