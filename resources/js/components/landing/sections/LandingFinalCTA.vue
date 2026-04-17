<template>
    <section class="relative py-24 lg:py-32 overflow-hidden">
        <div class="absolute inset-0 bg-midnight-800"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(200,169,106,0.22),transparent_60%)]"></div>
        <div class="absolute inset-0 bg-dot-grid-dark opacity-40"></div>
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[700px] h-[400px] bg-gold-500/20 rounded-full blur-[180px]"></div>

        <RevealOnScroll variant="scale" class="relative max-w-4xl mx-auto px-5 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 rounded-full bg-white/5 border border-white/15 px-3.5 py-1.5 text-xs font-semibold text-gold-300 mb-6">
                <Sparkles class="w-3.5 h-3.5" />
                Es tu turno
            </div>
            <h2 class="font-serif font-bold text-white text-balance leading-[0.98]"
                style="font-size: clamp(2.5rem, 6vw, 5.5rem)">
                Tu empresa, <span class="gradient-text-gold italic">lista para vender.</span>
            </h2>
            <p class="mt-6 text-lg lg:text-xl text-slate-300 text-balance max-w-xl mx-auto">
                Empieza hoy en menos de 10 minutos. Sin tarjetas, sin compromisos.
            </p>

            <div class="mt-10 flex flex-col sm:flex-row gap-3 justify-center">
                <BaseButton
                    v-if="!currentUserName"
                    variant="gold"
                    size="xl"
                    class="!rounded-full"
                    @click="$emit('open-user-auth', 'register')"
                >
                    Empezar ahora
                    <template #icon-right>
                        <ArrowRight class="w-5 h-5" />
                    </template>
                </BaseButton>
                <BaseButton
                    v-else
                    variant="gold"
                    size="xl"
                    tag="router-link"
                    to="/crear-empresa"
                    class="!rounded-full"
                >
                    Crear mi empresa
                    <template #icon-right>
                        <ArrowRight class="w-5 h-5" />
                    </template>
                </BaseButton>
                <BaseButton
                    variant="ghost"
                    size="xl"
                    class="!rounded-full"
                    @click="requestFreeConsultationViaWhatsApp"
                >
                    <template #icon-left>
                        <MessageCircle class="w-5 h-5" />
                    </template>
                    Hablar por WhatsApp
                </BaseButton>
            </div>

            <p class="mt-6 text-sm text-slate-400">Sin costo por registrarte · Responde en minutos</p>
        </RevealOnScroll>
    </section>
</template>

<script setup>
import { ArrowRight, MessageCircle, Sparkles } from 'lucide-vue-next';
import { requestFreeConsultationViaWhatsApp } from '../../../composables/useWhatsApp';
import BaseButton from '../../ui/BaseButton.vue';
import RevealOnScroll from '../../ui/RevealOnScroll.vue';

defineProps({ currentUserName: { type: String, default: '' } });
defineEmits(['open-user-auth']);
</script>
