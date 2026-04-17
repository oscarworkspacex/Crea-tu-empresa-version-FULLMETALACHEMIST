<template>
    <aside
        role="navigation"
        aria-label="Menú principal"
        class="fixed inset-y-0 left-0 z-40 flex flex-col w-72 transition-transform duration-500 ease-out lg:translate-x-0 bg-midnight-800 text-white"
        :class="open ? 'translate-x-0' : '-translate-x-full'"
    >
        <!-- Ambient backgrounds -->
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_60%_40%_at_50%_0%,rgba(200,169,106,0.18),transparent_70%)] pointer-events-none"></div>
        <div class="absolute inset-0 bg-dot-grid-dark opacity-40 pointer-events-none"></div>

        <div class="relative flex items-center justify-between gap-3 px-5 h-[72px] border-b border-white/10 shrink-0">
            <router-link to="/" class="flex items-center gap-2">
                <img :src="logoLight" alt="Legal Flow" class="h-8 w-auto" />
            </router-link>
            <button
                type="button"
                class="lg:hidden rounded-lg p-1.5 text-white/60 hover:text-white hover:bg-white/10 transition-colors"
                @click="$emit('close')"
                aria-label="Cerrar menú"
            >
                <X class="w-5 h-5" />
            </button>
        </div>

        <nav class="relative flex-1 overflow-y-auto py-5 px-4 space-y-1">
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
                    class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-300 group"
                    :class="(item.exact ? isExactActive : isActive)
                        ? 'bg-white/10 text-white shadow-inner'
                        : 'text-slate-400 hover:bg-white/5 hover:text-white'"
                >
                    <span
                        v-if="(item.exact ? isExactActive : isActive)"
                        class="absolute left-0 top-2 bottom-2 w-0.5 bg-gradient-to-b from-gold-400 to-gold-600 rounded-r-full"
                    ></span>
                    <component :is="item.icon" class="w-4.5 h-4.5 shrink-0 transition-colors"
                        :class="(item.exact ? isExactActive : isActive) ? 'text-gold-400' : 'text-slate-400 group-hover:text-slate-200'"
                        :stroke-width="1.9" />
                    <span>{{ item.label }}</span>
                </a>
            </router-link>

            <div class="my-5 border-t border-white/10"></div>

            <button
                type="button"
                @click="openWhatsApp"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-white/5 hover:text-white transition-all w-full text-left group"
            >
                <MessageCircle class="w-4.5 h-4.5 shrink-0 text-emerald-400/70 group-hover:text-emerald-400" :stroke-width="1.9" />
                <span>Soporte</span>
            </button>

            <router-link
                to="/"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-white/5 hover:text-white transition-all"
            >
                <Home class="w-4.5 h-4.5 shrink-0" :stroke-width="1.9" />
                <span>Volver al inicio</span>
            </router-link>
        </nav>

        <div class="relative px-4 pb-4 shrink-0">
            <div class="border-t border-white/10 pt-4">
                <div class="flex items-center gap-3 px-2 mb-3">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 via-blue-500 to-cyan-500 flex items-center justify-center text-xs font-bold shrink-0">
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
                    class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium text-slate-400 hover:bg-rose-500/10 hover:text-rose-300 transition-all w-full text-left"
                >
                    <LogOut class="w-4 h-4 shrink-0" :stroke-width="1.9" />
                    <span>Cerrar sesión</span>
                </button>
            </div>
        </div>
    </aside>

    <Transition name="overlay">
        <div
            v-if="open"
            class="fixed inset-0 z-30 bg-black/50 backdrop-blur-sm lg:hidden"
            @click="$emit('close')"
        ></div>
    </Transition>
</template>

<script setup>
import { CreditCard, FolderKanban, Home, LayoutDashboard, LogOut, MessageCircle, UserCircle, X } from 'lucide-vue-next';
import logoLight from '../../../images/legal-flow-logo-light.svg';
import { performLogout } from '../../composables/useAuth';
import { useCurrentUser } from '../../composables/useCurrentUser';
import { contactSupportViaWhatsApp } from '../../composables/useWhatsApp';

defineProps({ open: { type: Boolean, default: false } });
defineEmits(['close', 'navigate']);

const { name: userName, email: userEmail, initial: userInitial } = useCurrentUser();

function handleLogout() { performLogout(); }
function openWhatsApp() { contactSupportViaWhatsApp(); }

const mainItems = [
    { to: '/mi-cuenta',               label: 'Resumen',        icon: LayoutDashboard, exact: true },
    { to: '/mi-cuenta/solicitudes',   label: 'Mis solicitudes', icon: FolderKanban,    exact: false },
    { to: '/mi-cuenta/pagos',         label: 'Pagos',           icon: CreditCard,      exact: false },
    { to: '/mi-cuenta/configuracion', label: 'Mi perfil',       icon: UserCircle,      exact: false },
];
</script>

<style scoped>
.overlay-enter-active, .overlay-leave-active { transition: opacity 0.3s ease; }
.overlay-enter-from, .overlay-leave-to { opacity: 0; }
</style>
