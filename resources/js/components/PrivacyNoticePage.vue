<template>
    <div class="min-h-screen bg-[#F8FAFC] font-sans selection:bg-amber-500 selection:text-white overflow-x-hidden">
        <nav class="fixed top-0 w-full bg-white border-b border-slate-200 z-50">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <a href="/" class="flex items-center gap-3 group">
                        <img
                            :src="logoImage"
                            alt="Logotipo de Legal Flow"
                            class="w-auto h-16 object-contain transform group-hover:scale-105 transition-transform duration-300"
                        />
                    </a>
                    <a
                        href="/"
                        class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-slate-900 transition-colors"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Volver al inicio
                    </a>
                </div>
            </div>
        </nav>

        <header class="relative pt-32 pb-16 lg:pt-40 lg:pb-20 bg-slate-900 overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-blue-900/40 via-slate-900 to-slate-950"></div>
            <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 32px 32px;"></div>
            <div class="absolute top-10 left-10 w-72 h-72 bg-blue-600/20 rounded-full blur-[100px] animate-pulse"></div>
            <div class="absolute bottom-10 right-10 w-64 h-64 bg-amber-500/10 rounded-full blur-[120px] animate-pulse"></div>

            <div class="relative z-10 max-w-4xl mx-auto px-6 lg:px-8 text-center">
                <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full px-4 py-1.5 mb-6">
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span class="text-sm text-slate-300 font-medium">Protección de datos</span>
                </div>
                <h1 class="text-4xl lg:text-5xl font-serif font-bold text-white leading-tight tracking-tight">
                    Aviso de Privacidad
                </h1>
                <p class="mt-4 text-lg text-slate-400 max-w-2xl mx-auto">
                    Tu privacidad es nuestra prioridad. Conoce cómo protegemos y tratamos tu información personal.
                </p>
            </div>
        </header>

        <main class="max-w-4xl mx-auto px-6 lg:px-8 py-12 lg:py-16">
            <div class="flex gap-2 mb-8 bg-white rounded-xl border border-slate-200 p-1.5 shadow-sm">
                <button
                    type="button"
                    @click="activeTab = 'simplified'"
                    :class="[
                        'flex-1 px-4 py-3 rounded-lg text-sm font-semibold transition-all duration-200',
                        activeTab === 'simplified'
                            ? 'bg-slate-900 text-white shadow-md'
                            : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                    ]"
                >
                    <span class="flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Versión simplificada
                    </span>
                </button>
                <button
                    type="button"
                    @click="activeTab = 'complete'"
                    :class="[
                        'flex-1 px-4 py-3 rounded-lg text-sm font-semibold transition-all duration-200',
                        activeTab === 'complete'
                            ? 'bg-slate-900 text-white shadow-md'
                            : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                    ]"
                >
                    <span class="flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Versión completa
                    </span>
                </button>
            </div>

            <transition name="fade" mode="out-in">
                <div v-if="activeTab === 'simplified'" key="simplified">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-8 py-6 border-b border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-xl font-serif font-bold text-slate-900">Aviso de Privacidad Simplificado</h2>
                                    <p class="text-sm text-slate-500 mt-0.5">Resumen de nuestras prácticas de protección de datos</p>
                                </div>
                            </div>
                        </div>

                        <div class="px-8 py-8 space-y-6">
                            <div class="flex gap-4">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center mt-0.5">
                                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-slate-900 mb-1">Responsable</h3>
                                    <p class="text-slate-600 leading-relaxed">
                                        <strong>Legalflow, S.A. de C.V.</strong>, con domicilio en Yácatas número 215, colonia Narvarte Poniente, alcaldía Benito Juárez, código postal 03020, en la Ciudad de México.
                                    </p>
                                </div>
                            </div>

                            <div class="border-t border-slate-100"></div>

                            <div class="flex gap-4">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center mt-0.5">
                                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-slate-900 mb-1">Uso de datos</h3>
                                    <p class="text-slate-600 leading-relaxed">
                                        Utilizará los datos personales aquí recabados para la prestación de los servicios que usted haya solicitado, así como para informarle sobre cambios en los mismos.
                                    </p>
                                </div>
                            </div>

                            <div class="border-t border-slate-100"></div>

                            <div class="flex gap-4">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center mt-0.5">
                                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-slate-900 mb-1">Mayor información</h3>
                                    <p class="text-slate-600 leading-relaxed">
                                        Para mayor información acerca del tratamiento y de los derechos que puede hacer valer, usted puede acceder al aviso de privacidad completo a través de las oficinas que se ubican en Yácatas número 215, colonia Narvarte Poniente, alcaldía Benito Juárez, código postal 03020, en la Ciudad de México o en el número telefónico <a href="tel:+525563829898" class="text-blue-700 hover:text-blue-900 font-medium underline decoration-blue-200 hover:decoration-blue-400 transition-colors">(55) 6382 9898</a>.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-slate-50 px-8 py-5 border-t border-slate-100">
                            <button
                                type="button"
                                @click="activeTab = 'complete'"
                                class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 hover:text-blue-900 transition-colors"
                            >
                                Consultar aviso de privacidad completo
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div v-else key="complete">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="bg-gradient-to-r from-slate-50 to-slate-100 px-8 py-6 border-b border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-slate-200 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-xl font-serif font-bold text-slate-900">Aviso de Privacidad Completo</h2>
                                    <p class="text-sm text-slate-500 mt-0.5">Información detallada sobre el tratamiento de sus datos personales</p>
                                </div>
                            </div>
                        </div>

                        <div class="px-8 py-8 space-y-8">
                            <section>
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="flex-shrink-0 w-6 h-6 rounded-md bg-slate-900 text-white flex items-center justify-center text-xs font-bold">1</span>
                                    <h3 class="text-lg font-serif font-bold text-slate-900">Responsable de sus datos</h3>
                                </div>
                                <p class="text-slate-600 leading-relaxed pl-8">
                                    <strong>Legalflow, S.A. de C.V.</strong>, con domicilio en Yácatas número 215, colonia Narvarte Poniente, alcaldía Benito Juárez, código postal 03020, en la Ciudad de México, es responsable de recabar sus datos personales así como del uso que se le dé a los mismos y de su protección.
                                </p>
                            </section>

                            <div class="border-t border-dashed border-slate-200"></div>

                            <section>
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="flex-shrink-0 w-6 h-6 rounded-md bg-slate-900 text-white flex items-center justify-center text-xs font-bold">2</span>
                                    <h3 class="text-lg font-serif font-bold text-slate-900">Finalidad del tratamiento</h3>
                                </div>
                                <p class="text-slate-600 leading-relaxed pl-8">
                                    Su información personal será utilizada para proveer los servicios jurídicos que ha solicitado, informarle sobre cambios en los mismos y evaluar la calidad del servicio que le brindamos.
                                </p>
                            </section>

                            <div class="border-t border-dashed border-slate-200"></div>

                            <section>
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="flex-shrink-0 w-6 h-6 rounded-md bg-slate-900 text-white flex items-center justify-center text-xs font-bold">3</span>
                                    <h3 class="text-lg font-serif font-bold text-slate-900">Datos personales recabados</h3>
                                </div>
                                <p class="text-slate-600 leading-relaxed pl-8 mb-4">
                                    Para las finalidades antes mencionadas, requerimos obtener los siguientes datos personales:
                                </p>
                                <div class="pl-8 grid sm:grid-cols-2 gap-2">
                                    <div v-for="item in collectedData" :key="item" class="flex items-center gap-2 text-sm text-slate-600">
                                        <svg class="w-4 h-4 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        {{ item }}
                                    </div>
                                </div>
                                <div class="pl-8 mt-4 bg-amber-50 border border-amber-200 rounded-xl px-5 py-4">
                                    <div class="flex gap-3">
                                        <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                        </svg>
                                        <p class="text-sm text-amber-800 leading-relaxed">
                                            Estos datos son considerados como sensibles según la Ley Federal de Protección de Datos Personales en Posesión de los Particulares. Los datos personales que nos sean proporcionados sólo serán hechos del conocimiento de terceros cuando la naturaleza de los servicios contratados así lo exija.
                                        </p>
                                    </div>
                                </div>
                            </section>

                            <div class="border-t border-dashed border-slate-200"></div>

                            <section>
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="flex-shrink-0 w-6 h-6 rounded-md bg-slate-900 text-white flex items-center justify-center text-xs font-bold">4</span>
                                    <h3 class="text-lg font-serif font-bold text-slate-900">Resguardo de documentos</h3>
                                </div>
                                <p class="text-slate-600 leading-relaxed pl-8">
                                    Todos los documentos que nos sean proporcionados, aún los originales, serán resguardados por Legalflow, S.A. de C.V., únicamente por un periodo de <strong>cinco años</strong>, tras lo cual serán destruidos sin responsabilidad para nosotros. En caso de requerir cualquier documento que nos haya sido proporcionado, usted deberá solicitarlo por escrito antes de que fenezca dicho término.
                                </p>
                            </section>

                            <div class="border-t border-dashed border-slate-200"></div>

                            <section>
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="flex-shrink-0 w-6 h-6 rounded-md bg-slate-900 text-white flex items-center justify-center text-xs font-bold">5</span>
                                    <h3 class="text-lg font-serif font-bold text-slate-900">Derechos ARCO</h3>
                                </div>
                                <p class="text-slate-600 leading-relaxed pl-8 mb-4">
                                    Usted tiene derecho a:
                                </p>
                                <div class="pl-8 grid sm:grid-cols-2 gap-3">
                                    <div v-for="right in arcoRights" :key="right.title" class="bg-slate-50 rounded-xl px-4 py-3 border border-slate-100">
                                        <h4 class="text-sm font-bold text-slate-900">{{ right.title }}</h4>
                                        <p class="text-xs text-slate-500 mt-1">{{ right.description }}</p>
                                    </div>
                                </div>
                                <p class="text-slate-600 leading-relaxed pl-8 mt-4">
                                    Para ejercer cualquiera de estos derechos, deberá presentar una solicitud por escrito en la que manifieste su petición, misma que podrá entregarse en el domicilio señalado anteriormente.
                                </p>
                            </section>

                            <div class="border-t border-dashed border-slate-200"></div>

                            <section>
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="flex-shrink-0 w-6 h-6 rounded-md bg-slate-900 text-white flex items-center justify-center text-xs font-bold">6</span>
                                    <h3 class="text-lg font-serif font-bold text-slate-900">Modificaciones al aviso</h3>
                                </div>
                                <p class="text-slate-600 leading-relaxed pl-8">
                                    Cualquier modificación a este aviso de privacidad podrá ser consultada en nuestro domicilio particular o en el número telefónico <a href="tel:+525563829898" class="text-blue-700 hover:text-blue-900 font-medium underline decoration-blue-200 hover:decoration-blue-400 transition-colors">(55) 6382 9898</a>.
                                </p>
                            </section>
                        </div>

                        <div class="bg-slate-50 px-8 py-5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <p class="text-sm text-slate-500">
                                <strong class="text-slate-700">Última actualización:</strong> 23 de marzo de 2026
                            </p>
                            <button
                                type="button"
                                @click="activeTab = 'simplified'"
                                class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 hover:text-blue-900 transition-colors"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18" />
                                </svg>
                                Ver versión simplificada
                            </button>
                        </div>
                    </div>
                </div>
            </transition>

            <div class="mt-10 bg-white rounded-2xl border border-slate-200 shadow-sm px-8 py-6">
                <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-slate-900">¿Tienes dudas sobre tus datos personales?</h3>
                        <p class="text-sm text-slate-500 mt-0.5">Contáctanos y con gusto te ayudamos con cualquier consulta sobre privacidad.</p>
                    </div>
                    <button
                        type="button"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-slate-900 text-white rounded-full text-sm font-bold hover:bg-blue-900 transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5"
                        @click="contactSupportViaWhatsApp"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        Contactar ahora
                    </button>
                </div>
            </div>
        </main>

        <footer class="bg-white border-t border-slate-100 pt-12 pb-8">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <p class="text-sm text-slate-400">&copy; 2026 Legal Flow Inc.</p>
                    <a href="/" class="text-sm text-slate-500 hover:text-blue-900 transition-colors font-medium">Volver al inicio</a>
                </div>
            </div>
        </footer>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import logoImage from '../../images/legal-flow-logo.jpg';
import { contactSupportViaWhatsApp } from '../composables/useWhatsApp';

const activeTab = ref('simplified');

const collectedData = [
    'Nombre completo',
    'Dirección',
    'Números telefónicos',
    'Correo electrónico',
    'Información de facturación',
];

const arcoRights = [
    { title: 'Acceso', description: 'Conocer qué datos personales tenemos de usted.' },
    { title: 'Rectificación', description: 'Solicitar la corrección de sus datos.' },
    { title: 'Cancelación', description: 'Pedir que eliminemos sus datos.' },
    { title: 'Oposición', description: 'Oponerse al uso de sus datos o revocar su consentimiento.' },
];
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.2s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
