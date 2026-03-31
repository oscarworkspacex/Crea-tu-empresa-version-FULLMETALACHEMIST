<template>
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden bg-slate-900">
        <div class="absolute inset-0 z-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-blue-900/40 via-slate-900 to-slate-950"></div>
        <div class="absolute inset-0 z-0 opacity-20" style="background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 32px 32px;"></div>
        <div class="absolute top-20 left-10 z-0 w-72 h-72 bg-blue-600/20 rounded-full blur-[100px] animate-pulse-slow"></div>
        <div class="absolute bottom-20 right-10 z-0 w-96 h-96 bg-amber-500/10 rounded-full blur-[120px] animate-pulse-slow animation-delay-2000"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8">
            <div
                v-if="googleAuthError"
                class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700"
            >
                {{ googleAuthError }}
            </div>

            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="animate-fade-in-up space-y-8">
                    <h1 class="text-5xl lg:text-7xl font-serif font-bold text-white leading-[1.1] tracking-tight">
                        Crea tu empresa
                    </h1>

                    <p class="text-lg text-slate-400 max-w-xl leading-relaxed font-light">
                        Menos trámites, más crecimiento. Así debería empezar tu negocio.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-5 pt-4">
                        <button
                            type="button"
                            @click="showAuthMenu = !showAuthMenu"
                            class="px-8 py-4 rounded-xl font-bold text-white bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-500 shadow-xl shadow-blue-900/30 hover:from-indigo-500 hover:via-blue-500 hover:to-cyan-400 transition-all duration-300 hover:-translate-y-1"
                        >
                            Empezar
                        </button>
                    </div>

                    <div v-if="showAuthMenu" class="mt-5 max-w-xl rounded-2xl border border-white/20 bg-slate-900/80 backdrop-blur-xl p-5 shadow-2xl">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-white font-semibold">Continuar con Google</h3>
                                <p class="text-slate-300 text-sm mt-1">Elige la acción para continuar con tu cuenta de Gmail.</p>
                            </div>
                            <button type="button" class="text-slate-400 hover:text-white" @click="showAuthMenu = false">✕</button>
                        </div>

                        <div class="mt-4 grid sm:grid-cols-2 gap-3">
                            <button
                                type="button"
                                @click="continueWithGoogle('login')"
                                class="w-full rounded-xl border border-slate-600 bg-slate-800/70 px-4 py-3 text-left text-white hover:border-blue-400 hover:bg-slate-800 transition"
                            >
                                <span class="block font-semibold">Iniciar sesión</span>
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
                </div>

                <div class="relative lg:h-auto animate-fade-in-left">
                    <div class="relative z-10 bg-slate-800/80 backdrop-blur-xl rounded-2xl border border-white/10 p-8 shadow-2xl transform rotate-1 hover:rotate-0 transition-all duration-500">
                        <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-xl overflow-hidden border border-white/5 p-12 flex items-center justify-center">
                            <img
                                :src="heroImage"
                                alt="Legal Flow — servicios profesionales"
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
</template>

<script setup>
import { ref } from 'vue';
import heroImage from '../../../images/hero-image.jpg';

defineProps({
    googleAuthError: { type: String, default: '' },
});

const showAuthMenu = ref(false);

function continueWithGoogle(mode) {
    window.location.href = `/auth/google/redirect?mode=${mode === 'register' ? 'register' : 'login'}`;
}
</script>
