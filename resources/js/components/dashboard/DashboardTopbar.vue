<template>
    <header class="sticky top-0 z-20 bg-white/80 backdrop-blur-lg border-b border-slate-200/60">
        <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <button
                    type="button"
                    aria-label="Abrir menú"
                    class="lg:hidden -ml-1 p-2 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-700 transition-colors"
                    @click="$emit('toggle-sidebar')"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <nav class="hidden sm:flex items-center gap-1.5 text-sm">
                    <router-link to="/mi-cuenta" class="text-slate-400 hover:text-slate-600 transition-colors">
                        Mi cuenta
                    </router-link>
                    <template v-if="breadcrumbLabel">
                        <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        <span class="text-slate-700 font-medium">{{ breadcrumbLabel }}</span>
                    </template>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <div class="relative" data-user-menu>
                    <button
                        type="button"
                        aria-label="Menú de usuario"
                        :aria-expanded="showMenu"
                        @click.stop="toggleUserMenu"
                        class="flex items-center gap-2.5 px-2 py-1.5 rounded-xl hover:bg-slate-100 transition-colors"
                    >
                        <div v-if="userAvatar" class="w-8 h-8 rounded-full overflow-hidden ring-2 ring-slate-100">
                            <img :src="userAvatar" :alt="userName" class="w-full h-full object-cover" />
                        </div>
                        <div v-else class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-xs font-bold ring-2 ring-slate-100">
                            {{ userInitial }}
                        </div>
                        <span class="hidden sm:block text-sm font-medium text-slate-700 max-w-[120px] truncate">{{ userName }}</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div
                        v-if="showMenu"
                        class="absolute right-0 mt-2 w-48 bg-white border border-slate-200 rounded-xl shadow-lg p-1.5 z-50"
                    >
                        <div class="px-3 py-2 border-b border-slate-100 mb-1">
                            <p class="text-sm font-medium text-slate-900 truncate">{{ userName }}</p>
                            <p class="text-xs text-slate-400 truncate">{{ userEmail }}</p>
                        </div>
                        <router-link
                            to="/mi-cuenta/configuracion"
                            class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-slate-700 hover:bg-slate-100 transition-colors"
                            @click="showMenu = false"
                        >
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Configuración
                        </router-link>
                        <button
                            type="button"
                            @click="performLogout"
                            class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-rose-600 hover:bg-rose-50 transition-colors w-full text-left"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Cerrar sesión
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import { performLogout, useUserMenu } from '../../composables/useAuth';
import { useCurrentUser } from '../../composables/useCurrentUser';

defineEmits(['toggle-sidebar']);

const route = useRoute();
const { name: userName, email: userEmail, avatar: userAvatar, initial: userInitial } = useCurrentUser();
const { showUserMenu: showMenu, toggleUserMenu } = useUserMenu();

const breadcrumbMap = {
    '/mi-cuenta': null,
    '/mi-cuenta/solicitudes': 'Mis solicitudes',
    '/mi-cuenta/documentos': 'Documentos',
    '/mi-cuenta/pagos': 'Pagos',
    '/mi-cuenta/configuracion': 'Mi perfil',
};

const breadcrumbLabel = computed(() => {
    const path = route.path;
    if (breadcrumbMap[path] !== undefined) return breadcrumbMap[path];
    if (path.startsWith('/mi-cuenta/solicitudes/')) return 'Detalle de solicitud';
    return null;
});
</script>
