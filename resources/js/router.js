import { createRouter, createWebHistory } from 'vue-router';
import { useCurrentUser } from './composables/useCurrentUser';

import LandingPage from './components/LandingPage.vue';
import IntakeFormPage from './components/IntakeFormPage.vue';

const AdminPanel = () => import('./components/AdminPanel.vue');
const PaymentPage = () => import('./components/PaymentPage.vue');
const PaymentResult = () => import('./components/PaymentResult.vue');
const PrivacyNoticePage = () => import('./components/PrivacyNoticePage.vue');
const ResetPasswordPage = () => import('./components/auth/ResetPasswordPage.vue');

const DashboardLayout = () => import('./components/dashboard/DashboardLayout.vue');
const DashboardHome = () => import('./components/dashboard/DashboardHome.vue');
const DashboardSubmissionsList = () => import('./components/dashboard/DashboardSubmissionsList.vue');
const DashboardSubmissionDetail = () => import('./components/dashboard/DashboardSubmissionDetail.vue');
const DashboardPayments = () => import('./components/dashboard/DashboardPayments.vue');
const DashboardSettings = () => import('./components/dashboard/DashboardSettings.vue');

const routes = [
    { path: '/', name: 'home', component: LandingPage },

    // Wizard de constitución: ruta principal legible + alias legacy para compatibilidad.
    {
        path: '/crear-empresa',
        name: 'intake',
        component: IntakeFormPage,
        alias: ['/iniciar-sesion'],
    },

    { path: '/aviso-de-privacidad', name: 'privacy', component: PrivacyNoticePage },
    { path: '/restablecer-contrasena', name: 'password-reset', component: ResetPasswordPage },
    { path: '/admin', name: 'admin', component: AdminPanel, meta: { requiresAuth: true, requiresRole: 'admin' } },
    { path: '/pago', name: 'pago', component: PaymentPage, meta: { requiresAuth: true } },
    { path: '/pago/resultado', name: 'pago-resultado', component: PaymentResult, meta: { requiresAuth: true } },

    {
        path: '/mi-cuenta',
        component: DashboardLayout,
        meta: { requiresAuth: true },
        children: [
            { path: '', name: 'dashboard', component: DashboardHome },
            { path: 'solicitudes', name: 'submissions', component: DashboardSubmissionsList },
            { path: 'solicitudes/:id', name: 'submission-detail', component: DashboardSubmissionDetail },
            { path: 'pagos', name: 'payments', component: DashboardPayments },
            { path: 'configuracion', name: 'settings', component: DashboardSettings },
        ],
    },

    { path: '/mi-solicitud', redirect: '/mi-cuenta/solicitudes' },
    { path: '/mi-solicitud/:id', redirect: (to) => `/mi-cuenta/solicitudes/${to.params.id}` },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior() {
        return { top: 0 };
    },
});

router.beforeEach((to) => {
    if (to.meta.requiresAuth) {
        const { isAuthenticated, role } = useCurrentUser();
        if (!isAuthenticated) {
            return { name: 'home', query: { auth: 'login' } };
        }
        if (to.meta.requiresRole && !['admin', 'reviewer'].includes(role)) {
            return { name: 'home' };
        }
    }
});

export default router;
