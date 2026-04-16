<template>
    <div>
        <label :for="id" class="block text-sm font-medium text-slate-300 mb-1.5">
            {{ label }}
        </label>
        <slot />
        <p v-if="error" class="mt-1 text-xs text-red-300">{{ error }}</p>
    </div>
</template>

<script setup>
defineProps({
    id: { type: String, required: true },
    label: { type: String, required: true },
    error: { type: String, default: '' },
});
</script>
