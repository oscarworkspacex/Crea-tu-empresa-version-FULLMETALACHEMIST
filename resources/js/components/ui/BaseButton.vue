<template>
    <component
        :is="tag"
        :type="tag === 'button' ? type : undefined"
        :to="to"
        :href="href"
        :disabled="tag === 'button' ? (disabled || loading) : undefined"
        :class="[baseClasses, variantClasses, sizeClasses, { 'pointer-events-none opacity-70': disabled || loading }]"
        v-bind="$attrs"
        @click="handleClick"
    >
        <span v-if="loading" class="inline-flex items-center justify-center">
            <span class="inline-block w-4 h-4 rounded-full border-2 border-current border-t-transparent animate-[spinSmooth_0.75s_linear_infinite]"></span>
        </span>
        <slot v-else name="icon-left" />
        <span v-if="!loading" class="inline-flex items-center gap-2">
            <slot />
        </span>
        <slot v-if="!loading" name="icon-right" />
    </component>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    variant: {
        type: String,
        default: 'primary',
        validator: (v) => ['primary', 'gold', 'dark', 'ghost', 'outline', 'white', 'danger'].includes(v),
    },
    size: {
        type: String,
        default: 'md',
        validator: (v) => ['xs', 'sm', 'md', 'lg', 'xl'].includes(v),
    },
    tag: {
        type: String,
        default: 'button',
    },
    type: { type: String, default: 'button' },
    to: { type: [String, Object], default: null },
    href: { type: String, default: null },
    disabled: { type: Boolean, default: false },
    loading: { type: Boolean, default: false },
    block: { type: Boolean, default: false },
});

const emit = defineEmits(['click']);

function handleClick(e) {
    if (props.disabled || props.loading) {
        e.preventDefault();
        return;
    }
    emit('click', e);
}

const baseClasses = computed(() => [
    'relative inline-flex items-center justify-center gap-2 font-semibold rounded-xl',
    'transition-all duration-300 ease-out transform',
    'focus:outline-none focus-visible:ring-4 focus-visible:ring-offset-0',
    'disabled:cursor-not-allowed',
    'btn-shine whitespace-nowrap select-none',
    props.block ? 'w-full' : '',
]);

const variantClasses = computed(() => {
    switch (props.variant) {
        case 'primary':
            return [
                'text-white shadow-lg shadow-blue-600/20',
                'bg-[linear-gradient(120deg,#4F46E5,#2563EB,#06B6D4)] bg-[size:200%_200%]',
                'hover:bg-[position:100%_50%] hover:-translate-y-0.5 hover:shadow-xl hover:shadow-blue-600/30',
                'focus-visible:ring-blue-500/40',
            ];
        case 'gold':
            return [
                'text-midnight-800 shadow-lg shadow-gold-500/25',
                'bg-[linear-gradient(120deg,#E8D5A3,#C8A96A,#A88849)] bg-[size:200%_200%]',
                'hover:bg-[position:100%_50%] hover:-translate-y-0.5',
                'focus-visible:ring-gold-500/40',
            ];
        case 'dark':
            return [
                'bg-midnight-800 text-white hover:bg-midnight-700 shadow-md',
                'hover:-translate-y-0.5 focus-visible:ring-midnight-500/40',
            ];
        case 'outline':
            return [
                'bg-transparent text-slate-900 border border-slate-300',
                'hover:border-slate-900 hover:bg-slate-50 hover:-translate-y-0.5',
                'focus-visible:ring-slate-400/40',
            ];
        case 'ghost':
            return [
                'bg-white/5 text-white border border-white/15 backdrop-blur-sm',
                'hover:bg-white/10 hover:border-white/30 hover:-translate-y-0.5',
                'focus-visible:ring-white/40',
            ];
        case 'white':
            return [
                'bg-white text-midnight-800 border border-slate-200 shadow-sm',
                'hover:shadow-md hover:-translate-y-0.5 hover:border-slate-300',
                'focus-visible:ring-slate-300/40',
            ];
        case 'danger':
            return [
                'bg-rose-600 text-white shadow-md',
                'hover:bg-rose-500 hover:-translate-y-0.5',
                'focus-visible:ring-rose-500/40',
            ];
        default:
            return [];
    }
});

const sizeClasses = computed(() => {
    switch (props.size) {
        case 'xs': return 'px-3 py-1.5 text-xs';
        case 'sm': return 'px-4 py-2 text-sm';
        case 'md': return 'px-5 py-2.5 text-sm';
        case 'lg': return 'px-7 py-3.5 text-base';
        case 'xl': return 'px-9 py-4.5 text-lg';
        default:   return 'px-5 py-2.5 text-sm';
    }
});
</script>

<style>
@keyframes spinSmooth { to { transform: rotate(360deg); } }
</style>
