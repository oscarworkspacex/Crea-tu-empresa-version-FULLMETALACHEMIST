<template>
    <LandingPage
        v-if="!isIntakePage"
        :current-user-name="currentUserName"
        @go-to-intake="goToIntake"
    />

    <IntakeFormPage
        v-else
        :google-auth-error="googleAuthError"
        :google-auth-notice="googleAuthNotice"
        :current-user-name="currentUserName"
    />
</template>

<script setup>
import IntakeFormPage from './components/IntakeFormPage.vue';
import LandingPage from './components/LandingPage.vue';

const isIntakePage = window.location.pathname === '/iniciar-sesion';
const googleAuthError = getGoogleAuthErrorMessage();
const googleAuthNotice = getGoogleAuthNoticeMessage();
const currentUserName = getCurrentUserName();

function goToIntake() {
    window.location.href = '/iniciar-sesion';
}

function getGoogleAuthErrorMessage() {
    const status = new URLSearchParams(window.location.search).get('google_error');

    if (status === 'cancelado') {
        return 'Inicio de sesion con Google cancelado por el usuario.';
    }

    if (status === 'denegado') {
        return 'No se pudo iniciar sesion con Google. Verifica tu configuracion e intenta nuevamente.';
    }

    if (status === 'no_account') {
        return 'No encontramos una cuenta registrada con ese Google. Elige "Crear cuenta nueva".';
    }

    if (status === 'config_missing') {
        return 'El acceso con Google no está configurado. Define GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET y GOOGLE_REDIRECT_URI en el archivo .env.';
    }

    return '';
}

function getGoogleAuthNoticeMessage() {
    const status = new URLSearchParams(window.location.search).get('google_notice');

    if (status === 'registered') {
        return 'Cuenta creada con Google correctamente.';
    }

    if (status === 'already_registered') {
        return 'Esta cuenta ya estaba registrada. Iniciaste sesion correctamente.';
    }

    return '';
}

function getCurrentUserName() {
    const user = window.__APP_USER__;
    if (!user || typeof user !== 'object') return '';
    return user.name || '';
}
</script>