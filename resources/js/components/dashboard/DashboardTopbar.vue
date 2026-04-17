<template>
    <header
        class="sticky top-0 z-20 bg-white/80 backdrop-blur-xl border-b transition-all duration-300"
        :class="scrolled ? 'border-slate-200 shadow-sm' : 'border-transparent'"
    >
        <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <button
                    type="button"
                    aria-label="Abrir menú"
                    class="lg:hidden -ml-1 p-2 rounded-xl text-slate-500 hover:bg-slate-100 hover:text-slate-700 transition-colors"
                    @click="$emit('toggle-sidebar')"
                >
                    <Menu class="w-5 h-5" />
                </button>

                <nav class="hidden sm:flex items-center gap-1.5 text-sm">
                    <router-link to="/mi-cuenta" class="text-slate-400 hover:text-slate-600 transition-colors">
                        Mi cuenta
                    </router-link>
                    <template v-if="breadcrumbLabel">
                        <ChevronRight class="w-3.5 h-3.5 text-slate-300" />
                        <span class="text-slate-900 font-semibold">{{ breadcrumbLabel }}</span>
                    </template>
                </nav>
            </div>

            <div class="flex items-center gap-2">
                <router-link
                    to="/crear-empresa"
                    class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-midnight-800 bg-gold-100 hover:bg-gold-200 px-3.5 py-2 rounded-xl transition-colors"
                >
                    <Sparkles class="w-3.5 h-3.5" />
                    Crear otra empresa
                </router-link>

                <div class="relative" data-user-menu>
                    <button
                        type="button"
                        aria-label="Menú de usuario"
                        :aria-expanded="showMenu"
                        @click.stop="toggleUserMenu"
                        class="flex items-center gap-2.5 p-1.5 pr-3 rounded-full hover:bg-slate-100 transition-colors"
                    >
                        <img v-if="userAvatar" :src="userAvatar" :alt="userName" class="w-8 h-8 rounded-full object-cover ring-2 ring-slate-100" />
                        <div v-else class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 via-blue-500 to-cyan-500 flex items-center justify-center text-white text-xs font-bold">
                            {{ userInitial }}
                        </div>
                        <span class="hidden md:block text-sm font-medium text-slate-700 max-w-[140px] truncate">{{ userName }}</span>
                        <ChevronDown class="w-3.5 h-3.5 text-slate-400" />
                    </button>

                    <Transition name="menu">
                        <div
                            v-if="showMenu"
                            class="absolute right-0 mt-2 w-56 bg-white border border-slate-200 rounded-2xl shadow-2xl shadow-slate-900/10 p-2 z-50"
                        >
                            <div class="px-3 py-2.5 mb-1">
                                <p class="text-sm font-semibold text-slate-900 truncate">{{ userName }}</p>
                                <p class="text-xs text-slate-400 truncate">{{ userEmail }}</p>
                            </div>
                            <div class="h-px bg-slate-100 mb-1"></div>
                            <router-link
                                to="/mi-cuenta/configuracion"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-slate-50 transition-colors"
                                @click="showMenu = false"
                            >
                                <Settings class="w-4 h-4 text-slate-400" />
                                Configuración
                            </router-link>
                            <router-link
                                to="/"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-slate-50 transition-colors"
                                @click="showMenu = false"
                            >
                                <Home class="w-4 h-4 text-slate-400" />
                                Volver al inicio
                            </router-link>
                            <div class="h-px bg-slate-100 my-1"></div>
                            <button
                                type="button"
                                @click="performLogout"
                                class="flex items-center gap-3 w-full text-left px-3 py-2.5 rounded-xl text-sm text-rose-600 hover:bg-rose-50 transition-colors"
                            >
                                <LogOut class="w-4 h-4" />
                                Cerrar sesión
                            </button>
                        </div>
                    </Transition>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import { ChevronDown, ChevronRight, Home, LogOut, Menu, Settings, Sparkles } from 'lucide-vue-next';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import { performLogout, useUserMenu } from '../../composables/useAuth';
import { useCurrentUser } from '../../composables/useCurrentUser';

defineEmits(['toggle-sidebar']);

const route = useRoute();
const { name: userName, email: userEmail, avatar: userAvatar, initial: userInitial } = useCurrentUser();
const { showUserMenu: showMenu, toggleUserMenu } = useUserMenu();

const scrolled = ref(false);
function onScroll() { scrolled.value = window.scrollY > 10; }

onMounted(() => { onScroll(); window.addEventListener('scroll', onScroll, { passive: true }); });
onBeforeUnmount(() => window.removeEventListener('scroll', onScroll));

const breadcrumbMap = {
    '/mi-cuenta': null,
    '/mi-cuenta/solicitudes': 'Mis solicitudes',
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

<style scoped>
.menu-enter-active, .menu-leave-active { transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1); }
.menu-enter-from, .menu-leave-to { opacity: 0; transform: scale(0.96) translateY(-4px); }
</style>
