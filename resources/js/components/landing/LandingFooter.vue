<template>
    <section id="contacto" class="py-16 relative overflow-hidden bg-slate-50">
        <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center relative z-10">
            <h2 class="text-2xl lg:text-3xl font-serif font-bold text-slate-900 mb-6">
                Constituye tu empresa de forma rápida, segura y sin complicaciones.
            </h2>
            <p class="text-base lg:text-lg text-slate-600 mb-10 max-w-2xl mx-auto">
                Nos encargamos del proceso legal para que tú empieces a vender y crecer.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <button
                    v-if="!currentUserName"
                    @click="continueWithGoogle('register')"
                    class="px-10 py-4 bg-slate-900 text-white rounded-full font-bold text-lg hover:bg-blue-900 transition-all shadow-xl hover:shadow-2xl hover:-translate-y-1"
                >
                    Comenzar ahora
                </button>
                <button
                    @click="contactSupportViaWhatsApp"
                    class="px-10 py-4 bg-white text-slate-900 border border-slate-200 rounded-full font-bold text-lg hover:bg-slate-50 transition-all hover:border-slate-300"
                >
                    Contactar soporte
                </button>
            </div>
        </div>
    </section>

    <footer class="bg-white border-t border-slate-100 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-3 mb-6">
                        <span
                            role="button"
                            tabindex="0"
                            title="Acceso administrativo"
                            class="text-2xl font-serif font-bold text-slate-900 cursor-pointer"
                            @click="$emit('open-admin-login')"
                            @keydown.enter.prevent="$emit('open-admin-login')"
                            @keydown.space.prevent="$emit('open-admin-login')"
                        >
                            Legal Flow
                        </span>
                    </div>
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
                <p>&copy; 2026 Legal Flow Inc.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-slate-600 transition-colors">Twitter</a>
                    <a href="#" class="hover:text-slate-600 transition-colors">LinkedIn</a>
                    <a href="#" class="hover:text-slate-600 transition-colors">Instagram</a>
                </div>
            </div>
        </div>
    </footer>
</template>

<script setup>
import { contactSupportViaWhatsApp } from '../../composables/useWhatsApp';

defineProps({
    currentUserName: { type: String, default: '' },
});

defineEmits(['open-admin-login']);

function continueWithGoogle(mode) {
    window.location.href = `/auth/google/redirect?mode=${mode === 'register' ? 'register' : 'login'}`;
}
</script>
