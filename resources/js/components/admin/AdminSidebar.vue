<template>
    <!-- Desktop sidebar -->
    <aside class="hidden lg:flex flex-col w-64 fixed inset-y-0 left-0 z-40 bg-gradient-to-b from-midnight-800 via-midnight-700 to-midnight-900 text-white shadow-2xl shadow-black/30 overflow-hidden">
        <!-- Ambient -->
        <div class="absolute top-0 right-0 w-48 h-48 bg-gold-500/10 rounded-full blur-[80px] pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-indigo-500/10 rounded-full blur-[80px] pointer-events-none"></div>

        <div class="relative flex items-center gap-2.5 px-5 h-[72px] border-b border-white/10">
            <img :src="logoLight" alt="Legal Flow" class="h-7 w-auto" />
            <span class="ml-auto text-[9px] font-black uppercase tracking-[0.2em] text-gold-400 bg-gold-500/10 px-2 py-0.5 rounded">Admin</span>
        </div>

        <nav class="relative flex-1 px-3 py-5 space-y-1 overflow-y-auto">
            <button
                v-for="item in navItems"
                :key="item.key"
                type="button"
                @click="$emit('navigate', item.key)"
                class="group relative w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300"
                :class="currentView === item.key
                    ? 'bg-white/10 text-white'
                    : 'text-slate-400 hover:text-white hover:bg-white/5'"
            >
                <span
                    v-if="currentView === item.key"
                    class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-6 bg-gradient-to-b from-gold-400 to-gold-500 rounded-r shadow-lg shadow-gold-500/40"
                ></span>
                <component :is="item.icon" class="w-[18px] h-[18px] shrink-0" :stroke-width="currentView === item.key ? 2.2 : 1.8" />
                <span>{{ item.label }}</span>
                <span
                    v-if="item.badge"
                    class="ml-auto text-[10px] font-black bg-gradient-to-br from-gold-500 to-gold-400 text-midnight-900 rounded-full px-2 py-0.5 shadow-md shadow-gold-500/30"
                >{{ item.badge }}</span>
            </button>
        </nav>

        <div class="relative px-3 pb-5 border-t border-white/10 pt-4">
            <div class="flex items-center gap-3 px-3 py-2.5 mb-2 rounded-xl bg-white/5 border border-white/10">
                <div
                    class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0"
                    :class="userRole === 'admin' ? 'bg-gradient-to-br from-gold-500 to-gold-400 text-midnight-900' : 'bg-indigo-500/30 text-indigo-200 border border-indigo-400/30'"
                >
                    {{ initials }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-white truncate">{{ userName || 'Usuario' }}</p>
                    <p class="text-[11px] text-slate-400 truncate">{{ roleLabel }}</p>
                </div>
            </div>
            <button
                type="button"
                @click="$emit('logout')"
                class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-400 hover:text-white hover:bg-white/5 transition-all"
            >
                <LogOut class="w-[18px] h-[18px]" :stroke-width="1.8" />
                <span>Cerrar sesión</span>
            </button>
        </div>
    </aside>

    <!-- Mobile header -->
    <header class="lg:hidden fixed top-0 left-0 right-0 bg-midnight-800/95 backdrop-blur-xl text-white z-40 h-[60px] flex items-center px-4 gap-3 border-b border-white/10">
        <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 rounded-lg hover:bg-white/10 transition-colors" aria-label="Menú">
            <Menu class="w-5 h-5" :stroke-width="2.2" />
        </button>
        <img :src="logoLight" alt="Legal Flow" class="h-6 w-auto" />
        <span class="ml-auto text-[10px] font-black uppercase tracking-[0.2em] text-gold-400 bg-gold-500/10 px-2 py-0.5 rounded">Admin</span>
    </header>

    <!-- Mobile sidebar -->
    <Transition name="slide">
        <div v-if="mobileMenuOpen" class="lg:hidden fixed inset-0 z-50">
            <div class="absolute inset-0 bg-midnight-900/70 backdrop-blur-sm" @click="mobileMenuOpen = false"></div>
            <aside class="relative w-72 max-w-[85vw] bg-midnight-800 text-white h-full flex flex-col shadow-2xl">
                <div class="flex items-center justify-between px-5 h-[60px] border-b border-white/10">
                    <img :src="logoLight" alt="Legal Flow" class="h-6 w-auto" />
                    <button type="button" @click="mobileMenuOpen = false" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/10">
                        <X class="w-5 h-5" :stroke-width="2.2" />
                    </button>
                </div>
                <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">
                    <button
                        v-for="item in navItems"
                        :key="item.key"
                        type="button"
                        @click="$emit('navigate', item.key); mobileMenuOpen = false"
                        class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all"
                        :class="currentView === item.key
                            ? 'bg-white/10 text-white'
                            : 'text-slate-400 hover:text-white hover:bg-white/5'"
                    >
                        <component :is="item.icon" class="w-[18px] h-[18px]" />
                        <span>{{ item.label }}</span>
                        <span v-if="item.badge" class="ml-auto text-[10px] font-black bg-gold-500 text-midnight-900 rounded-full px-2 py-0.5">{{ item.badge }}</span>
                    </button>
                </nav>
                <div class="px-3 pb-5 border-t border-white/10 pt-4">
                    <button type="button" @click="$emit('logout')" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm text-slate-400 hover:text-white hover:bg-white/5 transition-all">
                        <LogOut class="w-[18px] h-[18px]" />
                        <span>Cerrar sesión</span>
                    </button>
                </div>
            </aside>
        </div>
    </Transition>
</template>

<script setup>
import { BookUser, CreditCard, FileStack, LayoutDashboard, LogOut, Menu, Users, X } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import logoLight from '../../../images/legal-flow-logo-light.svg';

const props = defineProps({
    currentView: { type: String, required: true },
    pendingReviewCount: { type: Number, default: 0 },
    userName: { type: String, default: '' },
    userEmail: { type: String, default: '' },
    userRole: { type: String, default: 'reviewer' },
});

defineEmits(['navigate', 'logout']);

const mobileMenuOpen = ref(false);

const initials = computed(() => {
    const parts = (props.userName || props.userEmail || 'U').trim().split(/\s+/);
    const letters = parts.length >= 2 ? parts[0][0] + parts[1][0] : parts[0].slice(0, 2);
    return letters.toUpperCase();
});

const roleLabel = computed(() => (props.userRole === 'admin' ? 'Administrador' : 'Revisor'));

const navItems = computed(() => {
    const items = [
        { key: 'dashboard', label: 'Panel de control', icon: LayoutDashboard, badge: null },
        { key: 'submissions', label: 'Solicitudes', icon: FileStack, badge: props.pendingReviewCount || null },
    ];
    if (props.userRole === 'admin') {
        items.splice(1, 0, { key: 'users', label: 'Usuarios', icon: Users, badge: null });
        items.push({ key: 'notaries', label: 'Directorio', icon: BookUser, badge: null });
        items.push({ key: 'payments', label: 'Pagos', icon: CreditCard, badge: null });
    }
    return items;
});
</script>

<style scoped>
.slide-enter-active, .slide-leave-active { transition: opacity 0.25s ease; }
.slide-enter-from, .slide-leave-to { opacity: 0; }
.slide-enter-active aside, .slide-leave-active aside { transition: transform 0.3s cubic-bezier(0.65, 0, 0.35, 1); }
.slide-enter-from aside, .slide-leave-to aside { transform: translateX(-100%); }
</style>
