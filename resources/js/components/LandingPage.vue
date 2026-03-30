<template>
    <div class="min-h-screen bg-[#F8FAFC] font-sans selection:bg-amber-500 selection:text-white overflow-x-hidden">
        <nav class="fixed top-0 w-full bg-white border-b border-slate-200 z-50 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-3 group cursor-pointer">
                        <img 
                            :src="logoImage" 
                            alt="Legal Flow Logo" 
                            class="w-auto h-16 object-contain transform group-hover:scale-105 transition-transform duration-300"
                        />
                    </div>

                    <div class="hidden md:flex items-center space-x-10">
                        <a href="#contacto" class="text-sm font-medium text-slate-600 hover:text-blue-900 transition-colors relative group">
                            Contacto
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-amber-500 transition-all duration-300 group-hover:w-full"></span>
                        </a>
                    </div>

                    <button class="hidden md:block bg-slate-900 text-white px-6 py-2.5 rounded-full text-sm font-medium hover:bg-blue-900 transition-all duration-300 hover:shadow-lg hover:shadow-blue-900/20 transform hover:-translate-y-0.5">
                        Consulta Gratis
                    </button>

                    <span
                        v-if="currentUserName"
                        class="hidden md:inline-flex ml-3 px-3 py-1.5 rounded-full text-xs font-medium text-slate-600 bg-slate-100 border border-slate-200"
                    >
                        Usuario: {{ currentUserName }}
                    </span>
                </div>
            </div>
        </nav>

        <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden bg-slate-900">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-blue-900/40 via-slate-900 to-slate-950"></div>
            <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 32px 32px;"></div>
            <div class="absolute top-20 left-10 w-72 h-72 bg-blue-600/20 rounded-full blur-[100px] animate-pulse-slow"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-amber-500/10 rounded-full blur-[120px] animate-pulse-slow animation-delay-2000"></div>

            <div class="relative max-w-7xl mx-auto px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div class="animate-fade-in-up space-y-8">
                        <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-white/5 border border-white/10 backdrop-blur-md shadow-xl">
                            <span class="relative flex h-2.5 w-2.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                            </span>
                            <span class="text-slate-300 text-xs font-semibold tracking-wide uppercase">Disponible 24/7</span>
                        </div>

                        <h1 class="text-5xl lg:text-7xl font-serif font-bold text-white leading-[1.1] tracking-tight">
                            Crea tu empresa
                        </h1>

                        <p class="text-lg text-slate-400 max-w-xl leading-relaxed font-light">
                            No es solo constituir. Es empezar con ventaja.
                        </p>

                        <div class="flex flex-col sm:flex-row gap-5 pt-4">
                            <button
                                type="button"
                                @click="toggleAuthMenu"
                                class="px-8 py-4 rounded-xl font-bold text-white bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-500 shadow-xl shadow-blue-900/30 hover:from-indigo-500 hover:via-blue-500 hover:to-cyan-400 transition-all duration-300 hover:-translate-y-1"
                            >
                                Registrar usuario
                            </button>
                        </div>

                        <div v-if="showAuthMenu" class="mt-5 max-w-xl rounded-2xl border border-white/20 bg-slate-900/80 backdrop-blur-xl p-5 shadow-2xl">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h3 class="text-white font-semibold">Continuar con Google</h3>
                                    <p class="text-slate-300 text-sm mt-1">Elige la accion para continuar con tu cuenta de Gmail.</p>
                                </div>
                                <button type="button" class="text-slate-400 hover:text-white" @click="showAuthMenu = false">✕</button>
                            </div>

                            <div class="mt-4 grid sm:grid-cols-2 gap-3">
                                <button
                                    type="button"
                                    @click="continueWithGoogle('login')"
                                    class="w-full rounded-xl border border-slate-600 bg-slate-800/70 px-4 py-3 text-left text-white hover:border-blue-400 hover:bg-slate-800 transition"
                                >
                                    <span class="block font-semibold">Iniciar sesion</span>
                                    <span class="block text-xs text-slate-300 mt-1">Entrar con una cuenta ya registrada.</span>
                                </button>

                                <button
                                    type="button"
                                    @click="continueWithGoogle('register')"
                                    class="w-full rounded-xl border border-cyan-400/50 bg-cyan-500/10 px-4 py-3 text-left text-white hover:bg-cyan-500/20 transition"
                                >
                                    <span class="block font-semibold">Crear cuenta nueva</span>
                                    <span class="block text-xs text-slate-200 mt-1">Registrar nuevo usuario con Google.</span>
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-8 pt-12 border-t border-white/10">
                            <div>
                                <p class="text-3xl font-bold text-white font-serif">+500</p>
                                <p class="text-xs text-slate-500 uppercase tracking-wider mt-1">Casos Exitosos</p>
                            </div>
                            <div>
                                <p class="text-3xl font-bold text-white font-serif">98%</p>
                                <p class="text-xs text-slate-500 uppercase tracking-wider mt-1">Satisfacción</p>
                            </div>
                            <div>
                                <p class="text-3xl font-bold text-white font-serif">24h</p>
                                <p class="text-xs text-slate-500 uppercase tracking-wider mt-1">Tiempo Respuesta</p>
                            </div>
                        </div>
                    </div>

                    <div class="relative lg:h-auto animate-fade-in-left">
                        <div class="relative z-10 bg-slate-800/80 backdrop-blur-xl rounded-2xl border border-white/10 p-8 shadow-2xl transform rotate-1 hover:rotate-0 transition-all duration-500">
                            <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-xl overflow-hidden border border-white/5 p-12 flex items-center justify-center">
                                <img 
                                    :src="heroImage" 
                                    alt="Legal Flow - Servicios Profesionales" 
                                    class="w-full h-auto max-w-md object-contain drop-shadow-2xl rounded-lg"
                                />
                            </div>
                        </div>

                        <div class="absolute -top-10 -right-10 w-40 h-40 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full blur-[80px] opacity-20"></div>
                        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-blue-600 rounded-full blur-[80px] opacity-20"></div>
                    </div>
                </div>
            </div>
        </section>

        <section id="contacto" class="py-16 relative overflow-hidden bg-slate-50">
            <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center relative z-10">
                <h2 class="text-4xl lg:text-5xl font-serif font-bold text-slate-900 mb-6">
                    Su caso merece la mejor defensa.
                </h2>
                <p class="text-xl text-slate-600 mb-10 max-w-2xl mx-auto">
                    Sin citas previas. Sin tarifas ocultas. Solo resultados.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <button @click="showAdminLoginModal = true" class="px-10 py-4 bg-slate-900 text-white rounded-full font-bold text-lg hover:bg-blue-900 transition-all shadow-xl hover:shadow-2xl hover:-translate-y-1">
                        Comenzar Ahora
                    </button>
                    <button class="px-10 py-4 bg-white text-slate-900 border border-slate-200 rounded-full font-bold text-lg hover:bg-slate-50 transition-all hover:border-slate-300">
                        Contactar Soporte
                    </button>
                </div>
            </div>
        </section>

        <footer class="bg-white border-t border-slate-100 pt-16 pb-8">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="grid md:grid-cols-4 gap-12 mb-12">
                    <div class="col-span-1 md:col-span-2">
                        <div class="flex items-center gap-3 mb-6">
                            <span class="text-2xl font-serif font-bold text-slate-900">Legal Flow</span>
                        </div>
                        <p class="text-slate-500 text-sm leading-relaxed max-w-xs">
                            Redefiniendo el acceso a la justicia mediante tecnología propietaria y una red global de expertos legales.
                        </p>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 mb-4">Plataforma</h4>
                        <ul class="space-y-3 text-sm text-slate-600">
                            <li><a href="#" class="hover:text-blue-900 transition-colors">Servicios</a></li>
                            <li><a href="#" class="hover:text-blue-900 transition-colors">Precios</a></li>
                            <li><a href="#" class="hover:text-blue-900 transition-colors">Empresas</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 mb-4">Legal</h4>
                        <ul class="space-y-3 text-sm text-slate-600">
                            <li><a href="#" class="hover:text-blue-900 transition-colors">Privacidad</a></li>
                            <li><a href="#" class="hover:text-blue-900 transition-colors">Términos</a></li>
                            <li><a href="#" class="hover:text-blue-900 transition-colors">Seguridad</a></li>
                        </ul>
                    </div>
                </div>
                <div class="pt-8 border-t border-slate-100 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-slate-400">
                    <p>© 2025 Legal Flow Inc.</p>
                    <div class="flex gap-6">
                        <a href="#" class="hover:text-slate-600 transition-colors">Twitter</a>
                        <a href="#" class="hover:text-slate-600 transition-colors">LinkedIn</a>
                        <a href="#" class="hover:text-slate-600 transition-colors">Instagram</a>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Modal de Login Administrativo -->
        <div v-if="showAdminLoginModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-[9999] p-4" @click.self="closeAdminLoginModal">
            <div class="max-w-md w-full bg-slate-900 rounded-2xl border border-white/20 shadow-2xl p-8 relative animate-fade-in-up">
                <button type="button" class="absolute top-4 right-4 text-slate-400 hover:text-white transition-colors" @click="closeAdminLoginModal">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>

                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-white mb-2">Acceso Administrativo</h3>
                    <p class="text-slate-400 text-sm">Ingrese sus credenciales de administrador</p>
                </div>

                <form @submit.prevent="handleAdminLogin" class="space-y-6">
                    <div v-if="adminLoginError" class="p-4 bg-red-500/10 border border-red-500/30 rounded-xl">
                        <p class="text-red-400 text-sm">{{ adminLoginError }}</p>
                    </div>

                    <div>
                        <label for="admin-email" class="block text-sm font-medium text-slate-300 mb-2">Correo Electrónico</label>
                        <input
                            id="admin-email"
                            v-model="adminLoginForm.email"
                            type="email"
                            required
                            class="w-full px-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 transition-colors"
                            placeholder="admin@legalflow.com"
                        />
                    </div>

                    <div>
                        <label for="admin-password" class="block text-sm font-medium text-slate-300 mb-2">Contraseña</label>
                        <input
                            id="admin-password"
                            v-model="adminLoginForm.password"
                            type="password"
                            required
                            class="w-full px-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 transition-colors"
                            placeholder="••••••••"
                        />
                    </div>

                    <button
                        type="submit"
                        :disabled="adminLoginLoading"
                        class="w-full px-6 py-3 bg-amber-500 text-slate-900 font-bold rounded-xl hover:bg-amber-400 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span v-if="!adminLoginLoading">Iniciar Sesión</span>
                        <span v-else>Validando...</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import logoImage from '../../images/legal-flow-logo.jpg';
import heroImage from '../../images/hero-image.jpg';

defineProps({
    currentUserName: {
        type: String,
        default: '',
    },
});

const emit = defineEmits(['go-to-intake']);

const showAuthMenu = ref(false);
const showAdminLoginModal = ref(false);
const adminLoginForm = ref({
    email: '',
    password: '',
});
const adminLoginLoading = ref(false);
const adminLoginError = ref('');

function toggleAuthMenu() {
    showAuthMenu.value = !showAuthMenu.value;
}

function continueWithGoogle(mode) {
    const selectedMode = mode === 'register' ? 'register' : 'login';
    window.location.href = `/auth/google/redirect?mode=${selectedMode}`;
}

function closeAdminLoginModal() {
    showAdminLoginModal.value = false;
    adminLoginError.value = '';
    adminLoginForm.value.email = '';
    adminLoginForm.value.password = '';
}

async function handleAdminLogin() {
    adminLoginLoading.value = true;
    adminLoginError.value = '';

    try {
        const response = await fetch('/auth/admin/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                email: adminLoginForm.value.email,
                password: adminLoginForm.value.password,
            }),
        });

        const data = await response.json();

        if (response.ok) {
            emit('go-to-intake');
            closeAdminLoginModal();
        } else {
            if (data.errors && data.errors.email) {
                adminLoginError.value = data.errors.email[0];
            } else {
                adminLoginError.value = data.message || 'Error al iniciar sesión';
            }
        }
    } catch (error) {
        adminLoginError.value = 'Error de conexión. Intente nuevamente.';
    } finally {
        adminLoginLoading.value = false;
    }
}
</script>

<style scoped>
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInLeft {
    from { opacity: 0; transform: translateX(-40px); }
    to { opacity: 1; transform: translateX(0); }
}

@keyframes pulseSlow {
    0%, 100% { opacity: 0.4; transform: scale(1); }
    50% { opacity: 0.7; transform: scale(1.05); }
}

.animate-fade-in-up {
    animation: fadeInUp 1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.animate-fade-in-left {
    animation: fadeInLeft 1s cubic-bezier(0.16, 1, 0.3, 1) 0.2s forwards;
    opacity: 0;
}

.animate-pulse-slow {
    animation: pulseSlow 4s ease-in-out infinite;
}

.animate-on-scroll {
    opacity: 1;
    transform: translateY(0);
    transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
}

.animation-delay-2000 {
    animation-delay: 2s;
}
</style>
