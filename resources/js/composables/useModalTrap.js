import { nextTick, watch } from 'vue';

const FOCUSABLE_SELECTOR = [
    'a[href]', 'area[href]',
    'input:not([disabled]):not([type="hidden"])',
    'select:not([disabled])',
    'textarea:not([disabled])',
    'button:not([disabled])',
    'iframe', 'object', 'embed',
    '[tabindex]:not([tabindex="-1"])',
    '[contenteditable="true"]',
].join(',');

export function useModalTrap(visibleRef, containerRef, { onClose } = {}) {
    let previouslyFocused = null;

    function getFocusable() {
        if (!containerRef.value) return [];
        return Array.from(containerRef.value.querySelectorAll(FOCUSABLE_SELECTOR))
            .filter(el => !el.hasAttribute('aria-hidden') && el.offsetParent !== null);
    }

    function handleKeyDown(e) {
        if (!visibleRef.value) return;
        if (e.key === 'Escape') {
            e.stopPropagation();
            onClose?.();
            return;
        }
        if (e.key !== 'Tab') return;

        const items = getFocusable();
        if (items.length === 0) { e.preventDefault(); return; }

        const first = items[0];
        const last = items[items.length - 1];
        const active = document.activeElement;

        if (e.shiftKey && active === first) {
            e.preventDefault();
            last.focus();
        } else if (!e.shiftKey && active === last) {
            e.preventDefault();
            first.focus();
        }
    }

    watch(visibleRef, async (open) => {
        if (open) {
            previouslyFocused = document.activeElement;
            document.body.style.overflow = 'hidden';
            document.addEventListener('keydown', handleKeyDown);
            await nextTick();
            const items = getFocusable();
            const initial = containerRef.value?.querySelector('[data-autofocus]') || items[0];
            initial?.focus?.();
        } else {
            document.body.style.overflow = '';
            document.removeEventListener('keydown', handleKeyDown);
            previouslyFocused?.focus?.();
            previouslyFocused = null;
        }
    }, { immediate: true });
}
