import { reactive } from 'vue';

const state = reactive({
    toasts: [],
});

let id = 0;

function push(message, type = 'info', duration = 4500) {
    const toastId = ++id;
    state.toasts.push({ id: toastId, message: String(message ?? ''), type, duration });
    if (duration > 0) {
        setTimeout(() => dismiss(toastId), duration);
    }
    return toastId;
}

function dismiss(toastId) {
    const idx = state.toasts.findIndex((t) => t.id === toastId);
    if (idx !== -1) state.toasts.splice(idx, 1);
}

function clear() {
    state.toasts.splice(0);
}

export function useToast() {
    return {
        toasts: state.toasts,
        push,
        success: (msg, duration) => push(msg, 'success', duration),
        error:   (msg, duration) => push(msg, 'error',   duration ?? 5500),
        info:    (msg, duration) => push(msg, 'info',    duration),
        warning: (msg, duration) => push(msg, 'warning', duration),
        dismiss,
        clear,
    };
}
