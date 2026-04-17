<template>
    <section id="como-funciona" class="relative py-24 lg:py-32 bg-canvas-100 overflow-hidden">
        <div class="absolute inset-0 bg-dot-grid opacity-40 pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
            <RevealOnScroll class="max-w-2xl mb-14 lg:mb-20">
                <div class="inline-flex items-center gap-2 rounded-full bg-white border border-slate-200 px-3.5 py-1.5 text-xs font-semibold text-gold-600 mb-5">
                    <Sparkles class="w-3.5 h-3.5" />
                    Cómo funciona
                </div>
                <h2 class="font-serif font-bold text-slate-900 text-balance leading-[1.05]"
                    style="font-size: clamp(2rem, 4vw, 3.5rem)">
                    Tres pasos. <span class="gradient-text italic">Cero enredos.</span>
                </h2>
                <p class="mt-5 text-lg text-slate-600 text-balance max-w-xl">
                    Todo el proceso desde tu casa. Tú nos cuentas de tu negocio, nosotros te entregamos tu empresa lista para facturar.
                </p>
            </RevealOnScroll>

            <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
                <RevealOnScroll
                    v-for="(step, i) in steps"
                    :key="step.number"
                    :delay="i * 140"
                    variant="up"
                    class="relative group"
                >
                    <div class="h-full bg-white border border-slate-200 rounded-3xl p-7 lg:p-9 shadow-sm card-hover overflow-hidden relative">
                        <div class="absolute -top-4 -right-4 text-[110px] font-serif font-bold text-slate-900/[0.04] leading-none select-none">
                            {{ step.number }}
                        </div>
                        <div class="relative">
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-6 bg-gradient-to-br from-midnight-800 to-midnight-600 text-gold-400 shadow-lg shadow-midnight-900/20">
                                <component :is="step.icon" class="w-7 h-7" :stroke-width="1.8" />
                            </div>
                            <div class="text-xs font-bold uppercase tracking-[0.18em] text-gold-600 mb-2">Paso 0{{ step.number }}</div>
                            <h3 class="text-xl lg:text-2xl font-serif font-bold text-slate-900 mb-3 leading-tight">{{ step.title }}</h3>
                            <p class="text-sm lg:text-[15px] text-slate-600 leading-relaxed">{{ step.description }}</p>
                            <div class="mt-6 flex items-center gap-2 text-xs text-slate-400 font-medium">
                                <Clock class="w-3.5 h-3.5" />
                                {{ step.time }}
                            </div>
                        </div>
                    </div>
                </RevealOnScroll>
            </div>
        </div>
    </section>
</template>

<script setup>
import { Clock, FileText, PenLine, Rocket, Sparkles } from 'lucide-vue-next';
import RevealOnScroll from '../../ui/RevealOnScroll.vue';

const steps = [
    { number: 1, icon: PenLine,  title: 'Cuéntanos de tu negocio',   description: 'Respondes preguntas simples sobre tu empresa: nombre, socios, a qué te dedicas. Sin formatos raros ni palabras complicadas.',          time: '~10 minutos' },
    { number: 2, icon: FileText, title: 'Nosotros hacemos el papeleo', description: 'Preparamos los documentos, coordinamos la firma y registramos tu empresa. Tú ves el avance en vivo desde tu panel.',                    time: '5 a 15 días' },
    { number: 3, icon: Rocket,   title: 'Empieza a vender',            description: 'Recibes tu acta y todo lo necesario para abrir cuentas, facturar y contratar. Tu empresa, lista para despegar.',                         time: 'Mismo día al entregar' },
];
</script>
