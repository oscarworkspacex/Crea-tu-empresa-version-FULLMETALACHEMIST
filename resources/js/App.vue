<template>
    <router-view v-slot="{ Component, route }">
        <component
            :is="Component"
            v-bind="routeProps(route)"
        />
    </router-view>
</template>

<script setup>
import { useCurrentUser } from './composables/useCurrentUser';

const { user } = useCurrentUser();

const googleErrorMessages = {
    cancelado: 'Inicio de sesión con Google cancelado por el usuario.',
    ssl_local: 'PHP no pudo validar el certificado SSL con Google (frecuente en Windows). En .env local: borra GOOGLE_HTTP_VERIFY si lo tienes en true, o apunta GOOGLE_CACERT_PATH a cacert.pem.',
    denegado: 'No pudimos completar la conexión con Google en este intento. Vuelve a intentarlo.',
    no_account: 'No encontramos una cuenta con ese Google. Usa "Registrar usuario" para crear una cuenta nueva.',
    config_missing: 'El acceso con Google no está configurado. Define GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET y GOOGLE_REDIRECT_URI en .env.',
};

const googleNoticeMessages = {
    registered: 'Cuenta creada con Google correctamente.',
    already_registered: 'Esta cuenta ya estaba registrada. Iniciaste sesión correctamente.',
};

const params = new URLSearchParams(window.location.search);
const googleError = googleErrorMessages[params.get('google_error')] || '';
const googleNotice = googleNoticeMessages[params.get('google_notice')] || '';

if (params.has('google_error') || params.has('google_notice')) {
    const cleanUrl = window.location.pathname;
    window.history.replaceState({}, '', cleanUrl);
}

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
