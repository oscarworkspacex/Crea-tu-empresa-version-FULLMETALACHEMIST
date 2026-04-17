<template>
    <footer class="relative bg-white border-t border-slate-200 pt-16 pb-10">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-[1.5fr_1fr_1fr_1fr] gap-10 mb-12">
                <div>
                    <span
                        role="button"
                        tabindex="0"
                        title="Acceso administrativo"
                        class="inline-block cursor-pointer select-none"
                        @click="$emit('open-admin-login')"
                        @keydown.enter.prevent="$emit('open-admin-login')"
                        @keydown.space.prevent="$emit('open-admin-login')"
                    >
                        <img :src="logoDark" alt="Legal Flow" class="h-9 w-auto" />
                    </span>
                    <p class="mt-5 text-sm text-slate-600 max-w-sm leading-relaxed">
                        Ayudamos a fundadores a lanzar su empresa sin fricción. Todo en línea, sin filas, sin dolores de cabeza.
                    </p>
                    <div class="mt-5 flex items-center gap-3">
                        <button
                            type="button"
                            @click="requestFreeConsultationViaWhatsApp"
                            class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-xl text-sm font-semibold transition-colors"
                        >
                            <MessageCircle class="w-4 h-4" />
                            WhatsApp
                        </button>
                    </div>
                </div>

                <div>
                    <h4 class="text-xs uppercase tracking-[0.18em] font-bold text-slate-900 mb-4">Producto</h4>
                    <ul class="space-y-2.5 text-sm text-slate-600">
                        <li><button type="button" @click="scroll('#como-funciona')" class="hover:text-slate-900 transition-colors">Cómo funciona</button></li>
                        <li><button type="button" @click="scroll('#beneficios')" class="hover:text-slate-900 transition-colors">Beneficios</button></li>
                        <li><button type="button" @click="scroll('#precios')" class="hover:text-slate-900 transition-colors">Precios</button></li>
                        <li><button type="button" @click="scroll('#faq')" class="hover:text-slate-900 transition-colors">Preguntas</button></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs uppercase tracking-[0.18em] font-bold text-slate-900 mb-4">Cuenta</h4>
                    <ul class="space-y-2.5 text-sm text-slate-600">
                        <li v-if="!currentUserName"><button type="button" @click="$emit('open-user-auth', 'login')" class="hover:text-slate-900 transition-colors">Iniciar sesión</button></li>
                        <li v-if="!currentUserName"><button type="button" @click="$emit('open-user-auth', 'register')" class="hover:text-slate-900 transition-colors">Crear cuenta</button></li>
                        <li v-if="currentUserName"><router-link to="/mi-cuenta" class="hover:text-slate-900 transition-colors">Mi cuenta</router-link></li>
                        <li><router-link to="/crear-empresa" class="hover:text-slate-900 transition-colors">Crear empresa</router-link></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs uppercase tracking-[0.18em] font-bold text-slate-900 mb-4">Legal</h4>
                    <ul class="space-y-2.5 text-sm text-slate-600">
                        <li><router-link to="/aviso-de-privacidad" class="hover:text-slate-900 transition-colors">Aviso de privacidad</router-link></li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <p>&copy; {{ year }} Legal Flow. Todos los derechos reservados.</p>
                <p class="flex items-center gap-1.5">
                    Hecho con
                    <Heart class="w-3.5 h-3.5 text-rose-500 fill-rose-500" :stroke-width="0" />
                    para fundadores que emprenden en serio.
                </p>
            </div>
        </div>
    </footer>
</template>

<script setup>
import { Heart, MessageCircle } from 'lucide-vue-next';
import logoDark from '../../../../images/legal-flow-logo.svg';
import { requestFreeConsultationViaWhatsApp } from '../../../composables/useWhatsApp';

defineProps({
    currentUserName: { type: String, default: '' },
});

defineEmits(['open-admin-login', 'open-user-auth']);

const year = new Date().getFullYear();

function scroll(sel) {
    document.querySelector(sel)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
</script>
