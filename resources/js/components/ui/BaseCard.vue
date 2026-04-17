<template>
    <div :class="classes">
        <slot />
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    variant: {
        type: String,
        default: 'solid',
        validator: (v) => ['solid', 'glass', 'glass-dark', 'gradient', 'outline', 'dark'].includes(v),
    },
    hoverable: { type: Boolean, default: false },
    padding: { type: String, default: 'md' },
});

const classes = computed(() => {
    const base = ['rounded-2xl'];

    switch (props.variant) {
        case 'glass':
            base.push('glass shadow-xl shadow-slate-900/5');
            break;
        case 'glass-dark':
            base.push('glass-dark shadow-2xl shadow-black/30');
            break;
        case 'gradient':
            base.push('bg-gradient-to-br from-white via-slate-50 to-white border border-slate-200 shadow-sm');
            break;
        case 'outline':
            base.push('bg-white border border-slate-200');
            break;
        case 'dark':
            base.push('bg-midnight-800 border border-white/10 text-white shadow-xl shadow-midnight-900/50');
            break;
        case 'solid':
        default:
            base.push('bg-white border border-slate-200 shadow-sm');
            break;
    }

    if (props.hoverable) base.push('card-hover');

    switch (props.padding) {
        case 'none': break;
        case 'sm': base.push('p-4'); break;
        case 'lg': base.push('p-8 lg:p-10'); break;
        case 'xl': base.push('p-10 lg:p-14'); break;
        default:   base.push('p-6 lg:p-8');
    }

    return base;
});
</script>
