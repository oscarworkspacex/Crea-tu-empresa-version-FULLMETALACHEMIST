<template>
    <div
        class="skeleton rounded-xl"
        :class="rounded"
        :style="{ width, height }"
    />
</template>

<script setup>
defineProps({
    width: { type: String, default: '100%' },
    height: { type: String, default: '1rem' },
    rounded: { type: String, default: 'rounded-xl' },
});
</script>
