<template>
    <AdminPanel
        v-if="isAdminPage"
        :user-name="currentUserName"
        :user-email="currentUserEmail"
        :user-role="currentUserRole"
    />

    <PaymentPage
        v-else-if="isPaymentPage"
    />

    <UserDashboardPage
        v-else-if="isDashboardPage"
        :current-user-name="currentUserName"
        :current-user-email="currentUserEmail"
        :google-auth-notice="googleAuthNotice"
    />

    <MySubmissionPage
        v-else-if="isMySubmissionPage"
        :current-user-name="currentUserName"
    />

    <PrivacyNoticePage
        v-else-if="isPrivacyPage"
    />

    <LandingPage
        v-else-if="!isIntakePage"
        :current-user-name="currentUserName"
        :google-auth-error="googleAuthError"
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
import AdminPanel from './components/AdminPanel.vue';
import IntakeFormPage from './components/IntakeFormPage.vue';
import LandingPage from './components/LandingPage.vue';
import MySubmissionPage from './components/MySubmissionPage.vue';
import PaymentPage from './components/PaymentPage.vue';
import PrivacyNoticePage from './components/PrivacyNoticePage.vue';
import UserDashboardPage from './components/UserDashboardPage.vue';

const isAdminPage = window.location.pathname === '/admin';
const isPaymentPage = window.location.pathname === '/pago';
const isDashboardPage = window.location.pathname === '/mi-cuenta';
const isMySubmissionPage = window.location.pathname === '/mi-solicitud';
const isPrivacyPage = window.location.pathname === '/aviso-de-privacidad';
const isIntakePage = window.location.pathname === '/iniciar-sesion';
const googleAuthError = getGoogleAuthErrorMessage();
const googleAuthNotice = getGoogleAuthNoticeMessage();
const currentUserName = getCurrentUserName();
const currentUserEmail = getCurrentUserEmail();
const currentUserRole = getCurrentUserRole();

function goToIntake() {
    window.location.href = '/iniciar-sesion';
}

function getGoogleAuthErrorMessage() {
    const status = new URLSearchParams(window.location.search).get('google_error');

    if (status === 'cancelado') {
        return 'Inicio de sesión con Google cancelado por el usuario.';
    }

    if (status === 'ssl_local') {
        return 'PHP no pudo validar el certificado SSL con Google (frecuente en Windows). En .env local: borra GOOGLE_HTTP_VERIFY si lo tienes en true, o apunta GOOGLE_CACERT_PATH a cacert.pem (descarga en curl.se/ca/cacert.pem). En producción usa verificación SSL o cacert.pem.';
    }

    if (status === 'denegado') {
        return 'No pudimos completar la conexión con Google en este intento. Vuelve a intentarlo; si el problema continúa, revisa que la URI de redirección en Google coincida con la dirección que usas en el navegador.';
    }

    if (status === 'no_account') {
        return 'No encontramos una cuenta con ese Google. Usa "Registrar usuario" para crear una cuenta nueva, o inicia sesión si ya te registraste.';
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
        return 'Esta cuenta ya estaba registrada. Iniciaste sesión correctamente.';
    }

    return '';
}

function getCurrentUserName() {
    const user = window.__APP_USER__;
    if (!user || typeof user !== 'object') return '';
    return user.name || '';
}

function getCurrentUserEmail() {
    const user = window.__APP_USER__;
    if (!user || typeof user !== 'object') return '';
    return user.email || '';
}

function getCurrentUserRole() {
    const user = window.__APP_USER__;
    if (!user || typeof user !== 'object') return '';
    return user.role || 'user';
}
</script>