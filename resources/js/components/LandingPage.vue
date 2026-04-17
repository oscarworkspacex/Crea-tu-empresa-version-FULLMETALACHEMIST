<template>
    <div class="relative min-h-screen bg-canvas-100 font-sans antialiased">
        <LandingNav
            :current-user-name="currentUserName"
            @open-user-auth="openUserAuth"
        />

        <main>
            <LandingHero @open-user-auth="openUserAuth" />
            <LandingTrustBar />
            <LandingHowItWorks />
            <LandingImageCarousel />
            <LandingBenefits />
            <LandingPricing @open-user-auth="openUserAuth" />
            <LandingTestimonials />
            <LandingFAQ />
            <LandingFinalCTA
                :current-user-name="currentUserName"
                @open-user-auth="openUserAuth"
            />
        </main>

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
import { onMounted, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useToast } from '../composables/useToast';
import AdminLoginModal from './landing/AdminLoginModal.vue';
import UserAuthModal from './landing/UserAuthModal.vue';
import LandingBenefits from './landing/sections/LandingBenefits.vue';
import LandingFAQ from './landing/sections/LandingFAQ.vue';
import LandingFinalCTA from './landing/sections/LandingFinalCTA.vue';
import LandingFooter from './landing/sections/LandingFooter.vue';
import LandingHero from './landing/sections/LandingHero.vue';
import LandingHowItWorks from './landing/sections/LandingHowItWorks.vue';
import LandingImageCarousel from './landing/sections/LandingImageCarousel.vue';
import LandingNav from './landing/sections/LandingNav.vue';
import LandingPricing from './landing/sections/LandingPricing.vue';
import LandingTestimonials from './landing/sections/LandingTestimonials.vue';
import LandingTrustBar from './landing/sections/LandingTrustBar.vue';

const props = defineProps({
    currentUserName: { type: String, default: '' },
    googleAuthError: { type: String, default: '' },
});

const route = useRoute();
const router = useRouter();
const toast = useToast();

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

watch(
    () => props.googleAuthError,
    (val) => { if (val) toast.error(val); },
    { immediate: false },
);
</script>
