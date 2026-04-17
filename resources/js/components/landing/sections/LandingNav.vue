<template>
    <nav
        class="fixed top-0 inset-x-0 z-50 transition-all duration-500"
        :class="scrolled ? 'bg-white/80 backdrop-blur-xl border-b border-slate-200/60 shadow-sm' : 'bg-transparent'"
    >
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[72px]">
                <router-link to="/" class="flex items-center gap-2.5 group">
                    <img :src="logoDark"  alt="Legal Flow" class="h-8 sm:h-9 w-auto transition-opacity duration-300" :class="scrolled ? 'opacity-100' : 'opacity-0 absolute -z-10'" />
                    <img :src="logoLight" alt="Legal Flow" class="h-8 sm:h-9 w-auto transition-opacity duration-300" :class="!scrolled ? 'opacity-100' : 'opacity-0 absolute -z-10'" />
                </router-link>

                <div class="hidden lg:flex items-center gap-8">
                    <button
                        v-for="link in navLinks"
                        :key="link.href"
                        type="button"
                        @click="scrollTo(link.href)"
                        class="text-sm font-medium transition-colors duration-200"
                        :class="scrolled ? 'text-slate-600 hover:text-slate-900' : 'text-white/80 hover:text-white'"
                    >
                        {{ link.label }}
                    </button>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    <template v-if="!currentUserName">
                        <button
                            type="button"
                            @click="$emit('open-user-auth', 'login')"
                            class="hidden sm:inline-flex items-center px-4 py-2 rounded-full text-sm font-medium transition-colors"
                            :class="scrolled ? 'text-slate-700 hover:text-slate-900 hover:bg-slate-100' : 'text-white/90 hover:text-white hover:bg-white/10'"
                        >
                            Iniciar sesión
                        </button>
                        <BaseButton
                            variant="dark"
                            size="sm"
                            class="!rounded-full"
                            @click="$emit('open-user-auth', 'register')"
                        >
                            Empezar
                            <template #icon-right>
                                <ArrowRight class="w-4 h-4" />
                            </template>
                        </BaseButton>
                    </template>

                    <div v-else class="relative" data-user-menu>
                        <button
                            type="button"
                            @click.stop="toggleUserMenu"
                            class="inline-flex items-center gap-2.5 pl-1.5 pr-3 py-1.5 rounded-full text-sm font-medium transition-colors"
                            :class="scrolled ? 'bg-white border border-slate-200 hover:border-slate-300 text-slate-900' : 'bg-white/10 border border-white/20 hover:bg-white/20 text-white backdrop-blur-md'"
                        >
                            <span
                                class="w-7 h-7 rounded-full bg-gradient-to-br from-indigo-500 via-blue-500 to-cyan-500 text-white text-xs font-bold flex items-center justify-center shadow-sm"
                            >{{ initial }}</span>
                            <span class="hidden sm:inline max-w-[120px] truncate">{{ currentUserName }}</span>
                            <ChevronDown class="w-4 h-4 opacity-70" />
                        </button>

                        <Transition name="menu">
                            <div
                                v-if="showUserMenu"
                                class="absolute right-0 mt-2 w-56 bg-white border border-slate-200 rounded-2xl shadow-2xl shadow-slate-900/10 p-2 z-50 origin-top-right"
                            >
                                <router-link
                                    to="/mi-cuenta"
                                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition-colors"
                                    @click="closeMenu"
                                >
                                    <LayoutDashboard class="w-4 h-4 text-slate-400" />
                                    Mi cuenta
                                </router-link>
                                <router-link
                                    to="/crear-empresa"
                                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition-colors"
                                    @click="closeMenu"
                                >
                                    <Sparkles class="w-4 h-4 text-gold-500" />
                                    Crear otra empresa
                                </router-link>
                                <div class="h-px bg-slate-100 my-1"></div>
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
import { ArrowRight, ChevronDown, LayoutDashboard, LogOut, Sparkles } from 'lucide-vue-next';
import { onBeforeUnmount, onMounted, ref } from 'vue';
import logoDark  from '../../../../images/legal-flow-logo.svg';
import logoLight from '../../../../images/legal-flow-logo-light.svg';
import { performLogout, useUserMenu } from '../../../composables/useAuth';
import { useCurrentUser } from '../../../composables/useCurrentUser';
import BaseButton from '../../ui/BaseButton.vue';

defineProps({
    currentUserName: { type: String, default: '' },
});

defineEmits(['open-user-auth']);

const { initial } = useCurrentUser();
const { showUserMenu, toggleUserMenu } = useUserMenu();
const scrolled = ref(false);

const navLinks = [
    { label: 'Cómo funciona', href: '#como-funciona' },
    { label: 'Beneficios',    href: '#beneficios' },
    { label: 'Precios',       href: '#precios' },
    { label: 'Preguntas',     href: '#faq' },
];

function onScroll() {
    scrolled.value = window.scrollY > 32;
}

function scrollTo(hash) {
    const el = document.querySelector(hash);
    if (!el) return;
    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function closeMenu() {
    showUserMenu.value = false;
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
