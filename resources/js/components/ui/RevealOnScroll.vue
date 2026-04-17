<template>
    <component :is="tag" ref="elRef" :class="[classNames, { 'is-visible': visible }]" :style="style">
        <slot />
    </component>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

const props = defineProps({
    tag: { type: String, default: 'div' },
    variant: {
        type: String,
        default: 'up',
        validator: (v) => ['up', 'left', 'scale', 'fade'].includes(v),
    },
    delay: { type: Number, default: 0 },
    threshold: { type: Number, default: 0.15 },
    once: { type: Boolean, default: true },
});

const elRef = ref(null);
const visible = ref(false);
let observer = null;

const classNames = computed(() => {
    if (props.variant === 'left') return 'reveal-left';
    if (props.variant === 'scale') return 'reveal-scale';
    if (props.variant === 'fade') return 'reveal';
    return 'reveal';
});

const style = computed(() => props.delay ? { transitionDelay: `${props.delay}ms` } : {});

onMounted(() => {
    if (!elRef.value || typeof IntersectionObserver === 'undefined') {
        visible.value = true;
        return;
    }

    observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                visible.value = true;
                if (props.once && observer) {
                    observer.disconnect();
                    observer = null;
                }
            } else if (!props.once) {
                visible.value = false;
            }
        });
    }, { threshold: props.threshold, rootMargin: '0px 0px -60px 0px' });

    observer.observe(elRef.value);
});

onBeforeUnmount(() => {
    if (observer) observer.disconnect();
});
</script>
