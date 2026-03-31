import { onBeforeUnmount, onMounted, ref } from 'vue';

export function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content || '';
}

export function apiHeaders() {
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': getCsrfToken(),
    };
}

export async function performLogout() {
    try {
        await fetch('/auth/admin/logout', {
            method: 'POST',
            headers: apiHeaders(),
            body: JSON.stringify({}),
        });
    } catch { /* redirect regardless */ }
    window.location.href = '/';
}

export function useUserMenu() {
    const showUserMenu = ref(false);

    function toggleUserMenu() {
        showUserMenu.value = !showUserMenu.value;
    }

    function onDocumentClick(event) {
        if (!(event.target instanceof Element)) return;
        if (!event.target.closest('[data-user-menu]')) {
            showUserMenu.value = false;
        }
    }

    onMounted(() => document.addEventListener('click', onDocumentClick));
    onBeforeUnmount(() => document.removeEventListener('click', onDocumentClick));

    return { showUserMenu, toggleUserMenu };
}
