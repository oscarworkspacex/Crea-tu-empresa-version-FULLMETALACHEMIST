<template>
    <nav
        class="fixed top-0 inset-x-0 z-50 bg-white/85 backdrop-blur-xl border-b transition-all duration-300"
        :class="scrolled ? 'border-slate-200 shadow-sm' : 'border-transparent'"
    >
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-[72px]">
                <router-link to="/" class="flex items-center gap-2.5">
                    <img :src="logo" alt="Legal Flow" class="h-8 sm:h-9 w-auto" />
                </router-link>

                <!-- Autosave indicator -->
                <div v-if="savedHint" class="hidden sm:flex items-center gap-2 text-xs text-slate-500">
                    <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    {{ savedHint }}
                </div>

                <div class="flex items-center gap-2">
                    <router-link
                        to="/mi-cuenta"
                        class="hidden sm:inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 hover:text-slate-900 px-3 py-1.5 rounded-full transition-colors"
                    >
                        <LayoutDashboard class="w-4 h-4" />
                        Mi cuenta
                    </router-link>

                    <div v-if="currentUserName" class="relative" data-user-menu>
                        <button
                            type="button"
                            @click.stop="toggleUserMenu"
                            class="inline-flex items-center gap-2.5 pl-1.5 pr-3 py-1.5 rounded-full text-sm font-medium bg-white border border-slate-200 hover:border-slate-300 text-slate-900 transition-colors"
                        >
                            <span
                                class="w-7 h-7 rounded-full bg-gradient-to-br from-indigo-500 via-blue-500 to-cyan-500 text-white text-xs font-bold flex items-center justify-center"
                            >{{ initial }}</span>
                            <span class="hidden md:inline max-w-[120px] truncate">{{ currentUserName }}</span>
                            <ChevronDown class="w-4 h-4 opacity-70" />
                        </button>

                        <Transition name="menu">
                            <div
                                v-if="showUserMenu"
                                class="absolute right-0 mt-2 w-52 bg-white border border-slate-200 rounded-2xl shadow-2xl shadow-slate-900/10 p-2 z-50"
                            >
                                <router-link
                                    to="/mi-cuenta/solicitudes"
                                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-slate-50 transition-colors"
                                    @click="showUserMenu = false"
                                >
                                    <ClipboardList class="w-4 h-4 text-slate-400" />
                                    Mis solicitudes
                                </router-link>
                                <button
                                    type="button"
                                    @click="performLogout"
                                    class="flex items-center gap-3 w-full text-left px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-rose-50 hover:text-rose-600 transition-colors"
                                >
                                    <LogOut class="w-4 h-4 text-slate-400" />
                                    Cerrar sesión
                                </button>
                            </div>
                        </Transition>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { ChevronDown, ClipboardList, LayoutDashboard, LogOut } from 'lucide-vue-next';
import { onBeforeUnmount, onMounted, ref } from 'vue';
import logo from '../../../images/legal-flow-logo.svg';
import { performLogout, useUserMenu } from '../../composables/useAuth';
import { useCurrentUser } from '../../composables/useCurrentUser';

defineProps({
    currentUserName: { type: String, default: '' },
    savedHint: { type: String, default: '' },
});

const { initial } = useCurrentUser();
const { showUserMenu, toggleUserMenu } = useUserMenu();

const scrolled = ref(false);

function onScroll() {
    scrolled.value = window.scrollY > 8;
}

onMounted(() => {
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
});
onBeforeUnmount(() => window.removeEventListener('scroll', onScroll));
</script>

<style scoped>
.menu-enter-active, .menu-leave-active {
    transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
}
.menu-enter-from, .menu-leave-to {
    opacity: 0;
    transform: scale(0.95) translateY(-4px);
}
</style>
