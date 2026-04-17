<template>
    <router-view v-slot="{ Component, route }">
        <component
            :is="Component"
            v-bind="routeProps(route)"
        />
    </router-view>
    <BaseToast />
</template>

<script setup>
import { onMounted } from 'vue';
import BaseToast from './components/ui/BaseToast.vue';
import { useCurrentUser } from './composables/useCurrentUser';
import { useToast } from './composables/useToast';
import { startSmoothScroll } from './plugins/lenis';

const { user } = useCurrentUser();
const toast = useToast();

const googleErrorMessages = {
    cancelado: 'Inicio de sesión con Google cancelado.',
    ssl_local: 'No pudimos validar el certificado SSL con Google. Revisa tu configuración en .env.',
    denegado: 'No pudimos completar la conexión con Google. Vuelve a intentarlo.',
    no_account: 'No encontramos una cuenta con ese Google. Crea una cuenta nueva.',
    config_missing: 'El acceso con Google no está configurado aún.',
};

const googleNoticeMessages = {
    registered: '¡Listo! Tu cuenta se creó con Google.',
    already_registered: 'Esta cuenta ya existía. Iniciaste sesión correctamente.',
};

const params = new URLSearchParams(window.location.search);
const googleError = googleErrorMessages[params.get('google_error')] || '';
const googleNotice = googleNoticeMessages[params.get('google_notice')] || '';

if (params.has('google_error') || params.has('google_notice')) {
    const cleanUrl = window.location.pathname;
    window.history.replaceState({}, '', cleanUrl);
}

onMounted(() => {
    startSmoothScroll();
    if (googleError)  toast.error(googleError);
    if (googleNotice) toast.success(googleNotice);
});

function routeProps(route) {
    if (route.name === 'home') {
        return {
            currentUserName: user.name || '',
            googleAuthError: googleError,
        };
    }

    if (route.name === 'intake') {
        return {
            googleAuthError: googleError,
            googleAuthNotice: googleNotice,
            currentUserName: user.name || '',
        };
    }

    if (route.name === 'admin') {
        return {
            userName: user.name || '',
            userEmail: user.email || '',
            userRole: user.role || 'user',
        };
    }

    return {};
}
</script>
