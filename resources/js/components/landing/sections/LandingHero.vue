<template>
    <section id="hero" class="relative pt-28 pb-20 lg:pt-40 lg:pb-32 overflow-hidden bg-midnight-800 text-white isolate">
        <!-- Ambient gradients -->
        <div class="absolute inset-0 -z-10" style="background: radial-gradient(ellipse 80% 60% at 20% 20%, rgba(37,99,235,0.28), transparent 60%), radial-gradient(ellipse 70% 60% at 80% 80%, rgba(200,169,106,0.16), transparent 60%);"></div>
        <div class="absolute inset-0 -z-10 bg-dot-grid-dark opacity-50"></div>

        <!-- Animated blobs -->
        <div class="absolute top-24 -left-16 -z-10 w-80 h-80 bg-blue-600/30 rounded-full blur-[120px] animate-pulse-slow"></div>
        <div class="absolute bottom-24 -right-16 -z-10 w-96 h-96 bg-gold-500/20 rounded-full blur-[140px] animate-pulse-slow animation-delay-2000"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-[1.05fr_1fr] gap-12 lg:gap-16 items-center">
                <!-- Left / copy -->
                <div class="space-y-7">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/5 border border-white/15 backdrop-blur-md px-3.5 py-1.5 text-xs font-medium text-white/85">
                        <span class="relative flex w-2 h-2">
                            <span class="absolute inline-flex w-full h-full rounded-full bg-emerald-400 opacity-70 animate-ping"></span>
                            <span class="relative inline-flex rounded-full w-2 h-2 bg-emerald-400"></span>
                        </span>
                        100% en línea · Cero filas
                    </div>

                    <h1 class="font-serif font-bold tracking-tight leading-[0.96]"
                        style="font-size: clamp(2.5rem, 6vw, 5.5rem); text-wrap: balance;">
                        Tu empresa,<br />
                        lista para <span class="gradient-text-gold italic">vender</span>.
                    </h1>

                    <p class="text-lg sm:text-xl text-slate-300 max-w-xl leading-relaxed font-light" style="text-wrap: balance;">
                        Lánzala en <span class="text-white font-medium">días</span>, no en meses.
                        Nosotros nos encargamos del papeleo. Tú, del crecimiento.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3 pt-3">
                        <BaseButton
                            variant="gold"
                            size="lg"
                            class="!rounded-full"
                            @click="$emit('open-user-auth', 'register')"
                        >
                            Empezar gratis
                            <template #icon-right>
                                <ArrowRight class="w-5 h-5" :stroke-width="2.3" />
                            </template>
                        </BaseButton>
                        <BaseButton
                            variant="ghost"
                            size="lg"
                            class="!rounded-full"
                            @click="scrollToHow"
                        >
                            <template #icon-left>
                                <Play class="w-4 h-4" :stroke-width="2.4" />
                            </template>
                            Ver cómo funciona
                        </BaseButton>
                    </div>

                    <div class="flex items-center gap-4 pt-3">
                        <div class="flex -space-x-2">
                            <div v-for="(init, i) in avatarInitials" :key="i"
                                class="w-9 h-9 rounded-full border-2 border-midnight-800 flex items-center justify-center text-[11px] font-bold"
                                :class="avatarBg[i]">
                                {{ init }}
                            </div>
                        </div>
                        <div class="text-sm text-slate-300 leading-tight">
                            <div class="flex items-center gap-1 text-gold-400 mb-0.5">
                                <Star v-for="n in 5" :key="n" class="w-3.5 h-3.5 fill-current" :stroke-width="0" />
                            </div>
                            <div><span class="text-white font-semibold">+500 fundadores</span> ya empezaron</div>
                        </div>
                    </div>
                </div>

                <!-- Right / CSS mockup (no external images) -->
                <div class="relative mt-8 lg:mt-0">
                    <!-- Glow -->
                    <div class="absolute -top-10 -right-6 w-56 h-56 bg-gradient-to-br from-gold-400 to-gold-600 rounded-full blur-[90px] opacity-30 -z-10"></div>
                    <div class="absolute -bottom-10 -left-6 w-56 h-56 bg-blue-500 rounded-full blur-[90px] opacity-30 -z-10"></div>

                    <!-- Main mockup card -->
                    <div class="relative rounded-[28px] overflow-hidden border border-white/10 shadow-2xl shadow-black/50 bg-gradient-to-br from-midnight-700 to-midnight-900 backdrop-blur-xl">
                        <!-- Browser bar -->
                        <div class="flex items-center gap-1.5 px-4 py-3 border-b border-white/10 bg-midnight-900/60">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-400/80"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400/80"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400/80"></span>
                            <div class="ml-3 flex-1 bg-white/5 rounded-md px-3 py-1 text-[10px] text-slate-400 font-mono truncate">
                                legalflow.mx/mi-cuenta
                            </div>
                        </div>

                        <!-- Dashboard content mock -->
                        <div class="p-5 sm:p-6 space-y-4">
                            <!-- Header -->
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-[11px] uppercase tracking-[0.2em] text-gold-300/90 font-bold">Tu empresa</div>
                                    <div class="text-lg font-serif text-white mt-0.5">Atlas Ventures S.A.P.I.</div>
                                </div>
                                <div class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-emerald-300 bg-emerald-500/15 border border-emerald-500/20 rounded-full px-2.5 py-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                    En proceso
                                </div>
                            </div>

                            <!-- Progress bar -->
                            <div>
                                <div class="flex items-center justify-between text-[11px] text-slate-400 mb-2">
                                    <span>Paso 6 de 8 · Firma de socios</span>
                                    <span class="text-white font-semibold">75%</span>
                                </div>
                                <div class="relative h-2 bg-white/10 rounded-full overflow-hidden">
                                    <div class="absolute inset-y-0 left-0 w-[75%] bg-gradient-to-r from-gold-400 to-gold-500 rounded-full shadow-lg shadow-gold-500/40"></div>
                                    <div class="absolute inset-y-0 left-0 w-[75%] bg-gradient-to-r from-transparent via-white/30 to-transparent rounded-full animate-shimmer-mask"></div>
                                </div>
                            </div>

                            <!-- Timeline steps -->
                            <div class="space-y-2.5 pt-1">
                                <div v-for="s in steps" :key="s.k" class="flex items-center gap-3 rounded-lg py-1.5 px-2" :class="s.state === 'active' ? 'bg-white/5 border border-white/5' : ''">
                                    <div class="w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0"
                                        :class="s.state === 'done' ? 'bg-emerald-500/20 text-emerald-400' : s.state === 'active' ? 'bg-gold-500/20 text-gold-400 ring-2 ring-gold-500/30' : 'bg-white/5 text-slate-500'">
                                        <Check v-if="s.state === 'done'" class="w-3.5 h-3.5" :stroke-width="3" />
                                        <span v-else-if="s.state === 'active'" class="w-1.5 h-1.5 rounded-full bg-gold-400 animate-pulse"></span>
                                        <span v-else class="text-[10px] font-bold">{{ s.n }}</span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-xs font-semibold truncate" :class="s.state === 'pending' ? 'text-slate-500' : 'text-white'">{{ s.label }}</div>
                                    </div>
                                    <span v-if="s.state === 'done'" class="text-[10px] text-emerald-400 font-semibold">Listo</span>
                                    <span v-else-if="s.state === 'active'" class="text-[10px] text-gold-400 font-semibold animate-pulse">Hoy</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Floating card 1 -->
                    <div class="hidden sm:flex absolute -left-4 lg:-left-10 top-1/3 items-center gap-3 bg-white/95 backdrop-blur-md rounded-2xl pl-2 pr-4 py-2 shadow-xl shadow-black/30 animate-float-subtle">
                        <div class="w-9 h-9 rounded-xl bg-emerald-100 flex items-center justify-center">
                            <CheckCircle2 class="w-5 h-5 text-emerald-600" :stroke-width="2.3" />
                        </div>
                        <div class="text-left">
                            <div class="text-[11px] uppercase tracking-wider text-emerald-600 font-bold">Paso 4 listo</div>
                            <div class="text-xs text-slate-600">Documentos firmados</div>
                        </div>
                    </div>

                    <!-- Floating card 2 -->
                    <div class="hidden sm:flex absolute -right-4 lg:-right-8 bottom-12 items-center gap-3 bg-white/95 backdrop-blur-md rounded-2xl pl-2 pr-4 py-2 shadow-xl shadow-black/30 animate-float-subtle animation-delay-400">
                        <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center">
                            <Zap class="w-5 h-5 text-blue-600 fill-blue-600" :stroke-width="2" />
                        </div>
                        <div class="text-left">
                            <div class="text-[11px] uppercase tracking-wider text-blue-600 font-bold">Solo 8 días</div>
                            <div class="text-xs text-slate-600">Empresa constituida</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll hint -->
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 hidden sm:flex flex-col items-center gap-2 opacity-60">
            <div class="text-[10px] uppercase tracking-[0.2em] text-white/70">Desliza</div>
            <div class="w-px h-8 bg-gradient-to-b from-white/50 to-transparent"></div>
        </div>
    </section>
</template>

<script setup>
import { ArrowRight, Check, CheckCircle2, Play, Star, Zap } from 'lucide-vue-next';
import BaseButton from '../../ui/BaseButton.vue';

defineEmits(['open-user-auth']);

const avatarInitials = ['AR', 'LM', 'CV', 'MN'];
const avatarBg = [
    'bg-gradient-to-br from-rose-400 to-rose-500 text-white',
    'bg-gradient-to-br from-indigo-400 to-indigo-500 text-white',
    'bg-gradient-to-br from-amber-400 to-amber-500 text-white',
    'bg-gradient-to-br from-emerald-400 to-emerald-500 text-white',
];

const steps = [
    { k: 'a', n: 1, label: 'Datos de la empresa',    state: 'done' },
    { k: 'b', n: 2, label: 'Socios y capital',        state: 'done' },
    { k: 'c', n: 3, label: 'Objeto social',           state: 'done' },
    { k: 'd', n: 4, label: 'Firma de socios',         state: 'active' },
    { k: 'e', n: 5, label: 'Registro oficial',        state: 'pending' },
];

function scrollToHow() {
    document.querySelector('#como-funciona')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
</script>

<style scoped>
@keyframes shimmerMask {
    0%   { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}
.animate-shimmer-mask {
    animation: shimmerMask 2.2s ease-in-out infinite;
}
</style>
