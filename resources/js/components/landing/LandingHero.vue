<template>
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden bg-slate-900">
        <div class="absolute inset-0 z-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-blue-900/40 via-slate-900 to-slate-950"></div>
        <div class="absolute inset-0 z-0 opacity-20" style="background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 32px 32px;"></div>
        <div class="absolute top-20 left-10 z-0 w-72 h-72 bg-blue-600/20 rounded-full blur-[100px] animate-pulse-slow"></div>
        <div class="absolute bottom-20 right-10 z-0 w-96 h-96 bg-amber-500/10 rounded-full blur-[120px] animate-pulse-slow animation-delay-2000"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8">
            <div class="mb-6 max-w-xl mx-auto lg:mx-0">
                <FlashMessage :message="googleAuthError" type="error" variant="dark" />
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
                            @click="openAuth('register')"
                            class="px-8 py-4 rounded-xl font-bold text-white bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-500 shadow-xl shadow-blue-900/30 hover:from-indigo-500 hover:via-blue-500 hover:to-cyan-400 transition-all duration-300 hover:-translate-y-1"
                        >
                            Empezar
                        </button>
                        <button
                            type="button"
                            @click="openAuth('login')"
                            class="px-8 py-4 rounded-xl font-semibold text-white border border-white/20 bg-white/5 hover:bg-white/10 transition-all duration-300 hover:-translate-y-1"
                        >
                            Iniciar sesión
                        </button>
                    </div>

                    <p class="text-sm text-slate-400">
                        Puedes entrar con tu correo y contraseña o usar tu cuenta de Google.
                    </p>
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
import heroImage from '../../../images/hero-image.jpg';
import FlashMessage from '../FlashMessage.vue';

defineProps({
    googleAuthError: { type: String, default: '' },
});

const emit = defineEmits(['open-user-auth']);

function openAuth(mode) {
    emit('open-user-auth', mode);
}
</script>
