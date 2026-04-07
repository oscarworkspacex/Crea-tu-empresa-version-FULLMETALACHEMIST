<template>
    <aside
        role="navigation"
        aria-label="Menú principal"
        class="fixed inset-y-0 left-0 z-40 flex flex-col w-64 bg-slate-900 text-white transition-transform duration-300 lg:translate-x-0"
        :class="open ? 'translate-x-0' : '-translate-x-full'"
    >
        <div class="flex items-center gap-3 px-6 h-16 border-b border-white/10 shrink-0">
            <router-link to="/" class="flex items-center gap-3 group">
                <div class="relative w-9 h-9 flex items-center justify-center">
                    <div class="absolute inset-0 bg-gradient-to-tr from-amber-500 to-amber-400 rounded-lg"></div>
                    <span class="relative text-slate-900 font-serif font-bold text-sm">L</span>
                </div>
                <span class="text-lg font-serif font-bold tracking-tight">Legal Flow</span>
            </router-link>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            <router-link
                v-for="item in mainItems"
                :key="item.to"
                :to="item.to"
                custom
                v-slot="{ isActive, isExactActive, href, navigate }"
            >
                <a
                    :href="href"
                    @click="(e) => { navigate(e); $emit('navigate'); }"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200"
                    :class="(item.exact ? isExactActive : isActive)
                        ? 'bg-white/10 text-white'
                        : 'text-slate-400 hover:bg-white/5 hover:text-white'"
                >
                    <component :is="item.icon" class="w-5 h-5 shrink-0" />
                    <span>{{ item.label }}</span>
                    <span
                        v-if="item.badge"
                        class="ml-auto text-[10px] font-bold bg-amber-500 text-slate-900 px-1.5 py-0.5 rounded-full leading-none"
                    >{{ item.badge }}</span>
                </a>
            </router-link>

            <div class="my-4 border-t border-white/10"></div>

            <button
                type="button"
                @click="openWhatsApp"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-white/5 hover:text-white transition-all duration-200 w-full text-left"
            >
                <IconChat class="w-5 h-5 shrink-0" />
                <span>Soporte</span>
            </button>

            <router-link
                to="/"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-white/5 hover:text-white transition-all duration-200"
            >
                <IconHome class="w-5 h-5 shrink-0" />
                <span>Volver al inicio</span>
            </router-link>
        </nav>

        <div class="px-3 pb-4 shrink-0">
            <div class="border-t border-white/10 pt-4">
                <div class="flex items-center gap-3 px-3 mb-3">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-xs font-bold shrink-0">
                        {{ userInitial }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-medium truncate">{{ userName }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ userEmail }}</p>
                    </div>
                </div>
                <button
                    type="button"
                    @click="handleLogout"
                    class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium text-slate-400 hover:bg-white/5 hover:text-rose-400 transition-all duration-200 w-full text-left"
                >
                    <IconLogout class="w-5 h-5 shrink-0" />
                    <span>Cerrar sesión</span>
                </button>
            </div>
        </div>
    </aside>

    <div
        v-if="open"
        class="fixed inset-0 z-30 bg-black/50 backdrop-blur-sm lg:hidden"
        @click="$emit('close')"
    ></div>
</template>

<script setup>
import { computed, h } from 'vue';
import { performLogout } from '../../composables/useAuth';
import { useCurrentUser } from '../../composables/useCurrentUser';
import { contactSupportViaWhatsApp } from '../../composables/useWhatsApp';

defineProps({
    open: { type: Boolean, default: false },
});

defineEmits(['close', 'navigate']);

const { name: userName, email: userEmail, initial: userInitial } = useCurrentUser();

function handleLogout() {
    performLogout();
}

function openWhatsApp() {
    contactSupportViaWhatsApp();
}

const IconChart = (_, { attrs }) => h('svg', { ...attrs, fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
    h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z' }),
]);

const IconFolder = (_, { attrs }) => h('svg', { ...attrs, fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
    h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z' }),
]);

const IconDocument = (_, { attrs }) => h('svg', { ...attrs, fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
    h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z' }),
]);

const IconCreditCard = (_, { attrs }) => h('svg', { ...attrs, fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
    h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z' }),
]);

const IconUser = (_, { attrs }) => h('svg', { ...attrs, fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
    h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z' }),
]);

const IconChat = (_, { attrs }) => h('svg', { ...attrs, fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
    h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z' }),
]);

const IconHome = (_, { attrs }) => h('svg', { ...attrs, fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
    h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' }),
]);

const IconLogout = (_, { attrs }) => h('svg', { ...attrs, fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
    h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1' }),
]);

const mainItems = computed(() => [
    { to: '/mi-cuenta', label: 'Resumen', icon: IconChart, badge: null, exact: true },
    { to: '/mi-cuenta/solicitudes', label: 'Mis solicitudes', icon: IconFolder, badge: null, exact: false },
    { to: '/mi-cuenta/documentos', label: 'Documentos', icon: IconDocument, badge: null, exact: false },
    { to: '/mi-cuenta/pagos', label: 'Pagos', icon: IconCreditCard, badge: null, exact: false },
    { to: '/mi-cuenta/configuracion', label: 'Mi perfil', icon: IconUser, badge: null, exact: false },
]);
</script>
