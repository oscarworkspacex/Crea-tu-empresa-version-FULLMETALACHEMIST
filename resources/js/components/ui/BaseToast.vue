<template>
    <Teleport to="body">
        <div class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-[9999] flex flex-col gap-3 max-w-sm w-[calc(100%-2rem)] sm:w-auto pointer-events-none">
            <TransitionGroup name="toast">
                <div
                    v-for="toast in toasts"
                    :key="toast.id"
                    role="status"
                    :class="toastClasses(toast.type)"
                    class="pointer-events-auto flex items-start gap-3 px-4 py-3.5 rounded-2xl shadow-2xl shadow-slate-900/15 backdrop-blur-xl border"
                >
                    <div class="shrink-0 w-8 h-8 rounded-xl flex items-center justify-center" :class="iconBg(toast.type)">
                        <CheckCircle2   v-if="toast.type === 'success'" class="w-5 h-5" :stroke-width="2.2" />
                        <AlertCircle    v-else-if="toast.type === 'error'"   class="w-5 h-5" :stroke-width="2.2" />
                        <AlertTriangle  v-else-if="toast.type === 'warning'" class="w-5 h-5" :stroke-width="2.2" />
                        <Info           v-else                               class="w-5 h-5" :stroke-width="2.2" />
                    </div>
                    <p class="flex-1 text-sm font-medium leading-snug pt-1">{{ toast.message }}</p>
                    <button
                        type="button"
                        class="shrink-0 rounded-lg p-1 -mr-1 opacity-60 hover:opacity-100 transition-opacity"
                        @click="dismiss(toast.id)"
                        aria-label="Cerrar"
                    >
                        <X class="w-4 h-4" />
                    </button>
                </div>
            </TransitionGroup>
        </div>
    </Teleport>
</template>

<script setup>
import { AlertCircle, AlertTriangle, CheckCircle2, Info, X } from 'lucide-vue-next';
import { useToast } from '../../composables/useToast';

const { toasts, dismiss } = useToast();

function toastClasses(type) {
    switch (type) {
        case 'success': return 'bg-emerald-50/90 border-emerald-200 text-emerald-900';
        case 'error':   return 'bg-rose-50/90 border-rose-200 text-rose-900';
        case 'warning': return 'bg-amber-50/90 border-amber-200 text-amber-900';
        default:        return 'bg-white/90 border-slate-200 text-slate-900';
    }
}

function iconBg(type) {
    switch (type) {
        case 'success': return 'bg-emerald-500 text-white';
        case 'error':   return 'bg-rose-500 text-white';
        case 'warning': return 'bg-amber-500 text-white';
        default:        return 'bg-slate-900 text-white';
    }
}
</script>

<style scoped>
.toast-enter-active,
.toast-leave-active {
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}
.toast-enter-from {
    opacity: 0;
    transform: translateX(30px) scale(0.94);
}
.toast-leave-to {
    opacity: 0;
    transform: translateX(60px) scale(0.94);
}
</style>
