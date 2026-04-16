<template>
    <div class="min-h-screen bg-[#F8FAFC] font-sans selection:bg-amber-500 selection:text-white overflow-x-hidden">
        <nav class="fixed top-0 w-full bg-white border-b border-slate-200 z-50 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-3 group cursor-pointer">
                        <img
                            :src="logoImage"
                            alt="Logotipo de Legal Flow"
                            class="w-auto h-16 object-contain transform group-hover:scale-105 transition-transform duration-300"
                        />
                    </div>

                    <button type="button" @click="requestFreeConsultationViaWhatsApp" class="hidden md:block bg-slate-900 text-white px-6 py-2.5 rounded-full text-sm font-medium hover:bg-blue-900 transition-all duration-300 hover:shadow-lg hover:shadow-blue-900/20 transform hover:-translate-y-0.5">
                        Consulta gratis
                    </button>

                    <a
                        v-if="currentUserName"
                        href="/mi-cuenta"
                        class="hidden md:inline-flex items-center gap-2 bg-amber-500 text-slate-900 px-6 py-2.5 rounded-full text-sm font-bold hover:bg-amber-400 transition-all duration-300 hover:shadow-lg hover:shadow-amber-500/20 transform hover:-translate-y-0.5"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        Mi cuenta
                    </a>

                    <div v-if="currentUserName" class="hidden md:block relative ml-3" data-user-menu>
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
        </nav>

        <LandingHero
            :google-auth-error="googleAuthError"
            @open-user-auth="openUserAuth"
        />

        <LandingFooter
            :current-user-name="currentUserName"
            @open-admin-login="showAdminLogin = true"
            @open-user-auth="openUserAuth"
        />

        <UserAuthModal
            :visible="showUserAuth"
            :initial-mode="userAuthMode"
            @close="closeUserAuth"
        />

        <AdminLoginModal
            :visible="showAdminLogin"
            @close="showAdminLogin = false"
        />
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import logoImage from '../../images/legal-flow-logo.jpg';
import { performLogout, useUserMenu } from '../composables/useAuth';
import { requestFreeConsultationViaWhatsApp } from '../composables/useWhatsApp';
import AdminLoginModal from './landing/AdminLoginModal.vue';
import LandingFooter from './landing/LandingFooter.vue';
import LandingHero from './landing/LandingHero.vue';
import UserAuthModal from './landing/UserAuthModal.vue';

defineProps({
    currentUserName: { type: String, default: '' },
    googleAuthError: { type: String, default: '' },
});

defineEmits(['go-to-intake']);

const route = useRoute();
const router = useRouter();

const { showUserMenu, toggleUserMenu } = useUserMenu();
const showAdminLogin = ref(false);
const showUserAuth = ref(false);
const userAuthMode = ref('login');

function openUserAuth(mode) {
    userAuthMode.value = mode === 'register' ? 'register' : 'login';
    showUserAuth.value = true;
}

function closeUserAuth() {
    showUserAuth.value = false;
    if (route.query.auth) {
        const query = { ...route.query };
        delete query.auth;
        router.replace({ path: route.path, query });
    }
}

onMounted(() => {
    const mode = route.query.auth;
    if (mode === 'login' || mode === 'register') {
        openUserAuth(mode);
    }
});
</script>
