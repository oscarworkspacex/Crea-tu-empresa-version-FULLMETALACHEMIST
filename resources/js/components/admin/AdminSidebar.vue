<template>
    <!-- Desktop sidebar -->
    <aside class="hidden lg:flex flex-col w-64 bg-slate-900 text-white fixed inset-y-0 left-0 z-40">
        <div class="flex items-center gap-3 px-6 h-20 border-b border-white/10">
            <div class="relative w-9 h-9 flex items-center justify-center">
                <div class="absolute inset-0 bg-gradient-to-tr from-amber-500 to-amber-400 rounded-xl"></div>
                <span class="relative text-slate-900 font-serif font-bold text-lg">L</span>
            </div>
            <span class="text-lg font-serif font-bold tracking-tight">Legal Flow</span>
        </div>

        <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto">
            <button
                v-for="item in navItems"
                :key="item.key"
                type="button"
                @click="$emit('navigate', item.key)"
                class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200"
                :class="currentView === item.key
                    ? 'bg-white/10 text-white shadow-lg shadow-white/5'
                    : 'text-slate-400 hover:text-white hover:bg-white/5'"
            >
                <component :is="item.icon" class="w-5 h-5 shrink-0" />
                <span>{{ item.label }}</span>
                <span
                    v-if="item.badge"
                    class="ml-auto text-xs font-bold bg-amber-500 text-slate-900 rounded-full px-2 py-0.5"
                >{{ item.badge }}</span>
            </button>
        </nav>

        <div class="px-3 pb-6 border-t border-white/10 pt-4">
            <div class="px-4 py-2 mb-2">
                <p class="text-sm font-medium text-white truncate">{{ userName }}</p>
                <p class="text-xs text-slate-400 truncate">{{ userEmail }}</p>
                <span class="inline-block mt-1 text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full"
                    :class="userRole === 'admin' ? 'bg-amber-500/20 text-amber-400' : 'bg-blue-500/20 text-blue-400'"
                >{{ userRole === 'admin' ? 'Administrador' : 'Revisor' }}</span>
            </div>
            <button
                type="button"
                @click="$emit('logout')"
                class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-400 hover:text-white hover:bg-white/5 transition-all"
            >
                <LogoutIcon class="w-5 h-5" />
                <span>Cerrar sesión</span>
            </button>
        </div>
    </aside>

    <!-- Mobile header -->
    <header class="lg:hidden fixed top-0 left-0 right-0 bg-slate-900 text-white z-40 h-16 flex items-center px-4 gap-4">
        <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 rounded-lg hover:bg-white/10">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
        <span class="text-lg font-serif font-bold">Legal Flow</span>
        <span class="ml-auto text-xs font-bold uppercase tracking-wider px-2 py-1 rounded-full"
            :class="userRole === 'admin' ? 'bg-amber-500/20 text-amber-400' : 'bg-blue-500/20 text-blue-400'"
        >{{ userRole === 'admin' ? 'Admin' : 'Revisor' }}</span>
    </header>

    <!-- Mobile sidebar overlay -->
    <div v-if="mobileMenuOpen" class="lg:hidden fixed inset-0 z-50">
        <div class="absolute inset-0 bg-black/60" @click="mobileMenuOpen = false"></div>
        <aside class="relative w-64 bg-slate-900 text-white h-full flex flex-col">
            <div class="flex items-center justify-between px-6 h-16 border-b border-white/10">
                <span class="text-lg font-serif font-bold">Legal Flow</span>
                <button type="button" @click="mobileMenuOpen = false" class="p-1 text-slate-400 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <nav class="flex-1 px-3 py-6 space-y-1">
                <button
                    v-for="item in navItems"
                    :key="item.key"
                    type="button"
                    @click="$emit('navigate', item.key); mobileMenuOpen = false"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all"
                    :class="currentView === item.key ? 'bg-white/10 text-white' : 'text-slate-400 hover:text-white hover:bg-white/5'"
                >
                    <component :is="item.icon" class="w-5 h-5" />
                    <span>{{ item.label }}</span>
                </button>
            </nav>
            <div class="px-3 pb-6 border-t border-white/10 pt-4">
                <button type="button" @click="$emit('logout')" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-400 hover:text-white hover:bg-white/5 transition-all">
                    <LogoutIcon class="w-5 h-5" />
                    <span>Cerrar sesión</span>
                </button>
            </div>
        </aside>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import { DashboardIcon, DocumentIcon, LogoutIcon, NotaryIcon, PaymentIcon, UsersIcon } from '../../constants/adminIcons';

const props = defineProps({
    currentView: { type: String, required: true },
    pendingReviewCount: { type: Number, default: 0 },
    userName: { type: String, default: '' },
    userEmail: { type: String, default: '' },
    userRole: { type: String, default: 'reviewer' },
});

defineEmits(['navigate', 'logout']);

const mobileMenuOpen = ref(false);

const navItems = computed(() => {
    const items = [
        { key: 'dashboard', label: 'Panel de control', icon: DashboardIcon, badge: null },
        { key: 'submissions', label: 'Formularios', icon: DocumentIcon, badge: props.pendingReviewCount || null },
    ];
    if (props.userRole === 'admin') {
        items.splice(1, 0, { key: 'users', label: 'Usuarios', icon: UsersIcon, badge: null });
        items.push({ key: 'notaries', label: 'Directorio', icon: NotaryIcon, badge: null });
        items.push({ key: 'payments', label: 'Pagos', icon: PaymentIcon, badge: null });
    }
    return items;
});
</script>
