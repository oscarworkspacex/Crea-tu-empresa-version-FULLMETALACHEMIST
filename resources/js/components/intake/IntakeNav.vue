<template>
    <nav class="fixed top-0 w-full bg-white/80 backdrop-blur-lg border-b border-slate-200/60 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-3 group cursor-pointer">
                    <div class="relative w-10 h-10 flex items-center justify-center">
                        <div class="absolute inset-0 bg-gradient-to-tr from-slate-900 to-blue-900 rounded-xl shadow-lg"></div>
                        <span class="relative text-amber-400 font-serif font-bold text-xl">L</span>
                    </div>
                    <span class="text-2xl font-serif font-bold text-slate-900 tracking-tight">Legal Flow</span>
                </div>
                <div class="flex items-center gap-3">
                    <a
                        href="/mi-cuenta"
                        class="hidden md:inline-flex bg-slate-900 text-white px-6 py-2.5 rounded-full text-sm font-medium hover:bg-blue-900 transition-all duration-300 hover:shadow-lg hover:shadow-blue-900/20 transform hover:-translate-y-0.5"
                    >
                        Mi cuenta
                    </a>
                    <a
                        v-if="currentUserName"
                        href="/mi-cuenta/solicitudes"
                        class="hidden md:inline-flex items-center gap-2 bg-amber-500 text-slate-900 px-6 py-2.5 rounded-full text-sm font-bold hover:bg-amber-400 transition-all duration-300 hover:shadow-lg hover:shadow-amber-500/20 transform hover:-translate-y-0.5"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        Mis solicitudes
                    </a>
                    <div
                        v-if="currentUserName"
                        class="hidden md:block relative"
                        data-user-menu
                    >
                        <button
                            type="button"
                            @click.stop="toggleUserMenu"
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium text-slate-600 bg-slate-100 border border-slate-200 hover:bg-slate-200 transition-colors"
                        >
                            <span>¡Hola, {{ currentUserName }}!</span>
                            <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div
                            v-if="showUserMenu"
                            class="absolute right-0 mt-2 w-40 bg-white border border-slate-200 rounded-xl shadow-lg p-2 z-50"
                        >
                            <button
                                type="button"
                                @click="performLogout"
                                class="w-full text-left px-3 py-2 rounded-lg text-sm text-slate-700 hover:bg-slate-100 transition-colors"
                            >
                                Cerrar sesión
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { performLogout, useUserMenu } from '../../composables/useAuth';

defineProps({
    currentUserName: { type: String, default: '' },
});

const { showUserMenu, toggleUserMenu } = useUserMenu();
</script>
