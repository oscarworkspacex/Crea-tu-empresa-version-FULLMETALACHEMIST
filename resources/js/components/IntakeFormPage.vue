<template>
    <div class="min-h-screen bg-[#F8FAFC] font-sans">
        <nav class="fixed top-0 w-full bg-white/80 backdrop-blur-lg border-b border-slate-200/60 z-50 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-3 group cursor-pointer">
                        <div class="relative w-10 h-10 flex items-center justify-center">
                            <div class="absolute inset-0 bg-gradient-to-tr from-slate-900 to-blue-900 rounded-xl shadow-lg"></div>
                            <span class="relative text-amber-400 font-serif font-bold text-xl">L</span>
                        </div>
                        <span class="text-2xl font-serif font-bold text-slate-900 tracking-tight">Legal Flow</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <a
                            href="/"
                            class="hidden md:inline-flex bg-slate-900 text-white px-6 py-2.5 rounded-full text-sm font-medium hover:bg-blue-900 transition-all duration-300 hover:shadow-lg hover:shadow-blue-900/20 transform hover:-translate-y-0.5"
                        >
                            Volver al inicio
                        </a>
                        <div
                            v-if="currentUserName"
                            class="hidden md:block relative"
                            data-user-menu
                        >
                            <button
                                type="button"
                                @click.stop="toggleUserMenu"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium text-slate-600 bg-slate-100 border border-slate-200 hover:bg-slate-200 transition-colors"
                            >
                                <span>Usuario: {{ currentUserName }}</span>
                                <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div
                                v-if="showUserMenu"
                                class="absolute right-0 mt-2 w-40 bg-white border border-slate-200 rounded-xl shadow-lg p-2 z-50"
                            >
                                <button
                                    type="button"
                                    @click="handleLogout"
                                    class="w-full text-left px-3 py-2 rounded-lg text-sm text-slate-700 hover:bg-slate-100 transition-colors"
                                >
                                    Cerrar sesión
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <section id="iniciar-sesion" class="bg-slate-50 border-y border-slate-200/70 pt-32 pb-20">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="mb-10">
                    <div
                        v-if="googleAuthNotice"
                        class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700"
                    >
                        {{ googleAuthNotice }}
                    </div>
                    <div
                        v-if="googleAuthError"
                        class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700"
                    >
                        {{ googleAuthError }}
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-600">Constitución de una sociedad (México)</p>
                    <h2 class="mt-2 text-3xl lg:text-4xl font-serif font-bold text-slate-900">Información de tu sociedad</h2>
                    <p class="mt-3 text-slate-600 max-w-3xl">
                        Completa esta información para preparar tu expediente legal. Al final podrás revisar y enviar documentos.
                    </p>
                </div>

                <form class="space-y-10" @submit.prevent>
                    <div class="rounded-2xl bg-white border border-slate-200 p-3 shadow-sm">
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-2">
                            <button
                                v-for="tab in tabs"
                                :key="tab.id"
                                type="button"
                                @click="activeTab = tab.id"
                                class="text-left rounded-xl border px-4 py-3 transition"
                                :class="activeTab === tab.id
                                    ? 'bg-blue-900 text-white border-blue-900 shadow-sm'
                                    : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300 hover:bg-slate-50'"
                            >
                                <span class="block text-xs font-semibold uppercase tracking-[0.12em] opacity-80">
                                    Pestaña {{ tab.id }}
                                </span>
                                <span class="block mt-1 text-sm font-semibold">{{ tab.title }}</span>
                                <span class="block mt-1 text-xs opacity-80">{{ tab.subtitle }}</span>
                            </button>
                        </div>
                    </div>

                    <div v-show="activeTab === 1" class="space-y-10">
                        <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                        <div class="flex items-center gap-2">
                            <h3 class="font-bold text-slate-900">1. Nombre de la empresa</h3>
                            <button
                                type="button"
                                @click="showNameGeneratorHelp = !showNameGeneratorHelp"
                                class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-600 text-xs font-bold hover:bg-slate-100"
                                aria-label="Mostrar información sobre denominación social"
                                title="¿Por qué se piden varias opciones?"
                            >
                                ?
                            </button>
                        </div>
                        <p class="text-sm text-slate-500 mt-1">Ingresa hasta 3 opciones, en orden de preferencia. También puedes generarlas por giro.</p>
                        <div
                            v-if="showNameGeneratorHelp"
                            class="mt-3 max-w-3xl rounded-lg border border-blue-100 bg-blue-50 px-3 py-2 text-xs text-slate-700 leading-relaxed"
                        >
                            <p>
                                Para solicitar la autorización de la denominación social ante la Secretaría de Economía, es necesario contar con varias opciones de nombre, ya que alguna puede encontrarse en uso o no ser autorizada.
                            </p>
                            <p class="mt-2">
                                El tiempo de respuesta para la autorización puede variar de una semana a un mes.
                            </p>
                        </div>
                        <div class="mt-4 grid lg:grid-cols-3 gap-4">
                            <div class="lg:col-span-2 space-y-4">
                                <div class="grid md:grid-cols-2 gap-4">
                                    <input v-model="form.nombre1" type="text" placeholder="Nombre opción 1" class="input-base">
                                    <input v-model="form.nombre2" type="text" placeholder="Nombre opción 2" class="input-base">
                                </div>
                                <input v-model="form.nombre3" type="text" placeholder="Nombre opción 3" class="input-base">
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-sm font-semibold text-slate-800">Generador de nombres</p>
                                </div>
                                <p class="text-xs text-slate-500 mt-1">Primero selecciona el giro de la empresa.</p>

                                <select v-model="selectedSector" class="input-base mt-3">
                                    <option disabled value="">Selecciona un giro</option>
                                    <option v-for="sector in businessSectors" :key="sector" :value="sector">{{ sector }}</option>
                                    <option value="Otro">Otro</option>
                                </select>

                                <input
                                    v-if="selectedSector === 'Otro'"
                                    v-model="customSector"
                                    type="text"
                                    class="input-base mt-3"
                                    placeholder="Escribe el giro"
                                >

                                <button
                                    type="button"
                                    @click="generateCompanyNames"
                                    :disabled="isGenerating"
                                    class="mt-3 w-full rounded-lg bg-blue-900 text-white px-4 py-2.5 text-sm font-semibold hover:bg-blue-800 disabled:opacity-60 disabled:cursor-not-allowed"
                                >
                                    {{ isGenerating ? 'Generando...' : 'Generar' }}
                                </button>

                                <p v-if="generationError" class="mt-2 text-xs text-rose-600">{{ generationError }}</p>
                                <p v-if="generationSuccess" class="mt-2 text-xs text-emerald-700">{{ generationSuccess }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                        <h3 class="font-bold text-slate-900">2. Tipo de sociedad</h3>
                        <p class="text-sm text-slate-500 mt-1">Selecciona el tipo de empresa. El término legal se ajusta automáticamente.</p>
                        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-3 mt-4">
                            <label v-for="op in societyOptions" :key="op.value" class="rounded-xl border p-3 cursor-pointer transition"
                                :class="form.tipoSociedad === op.value ? 'border-blue-900 bg-blue-50' : 'border-slate-200 hover:border-slate-300'">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex items-start gap-2">
                                        <input v-model="form.tipoSociedad" :value="op.value" type="radio" class="mt-1">
                                        <span class="font-medium text-slate-800">{{ op.label }}</span>
                                    </div>
                                    <button
                                        type="button"
                                        @click.stop.prevent="toggleSocietyHelp(op.value)"
                                        class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-600 text-[11px] font-bold hover:bg-slate-100"
                                        :aria-label="`Mostrar explicación de ${op.label}`"
                                    >
                                        ?
                                    </button>
                                </div>
                                <span class="block text-xs text-slate-500 mt-1">{{ op.help }}</span>
                                <div
                                    v-if="isSocietyHelpOpen(op.value)"
                                    class="mt-2 rounded-lg border border-blue-100 bg-blue-50 p-2 text-xs leading-relaxed text-slate-700"
                                >
                                    {{ op.description }}
                                </div>
                            </label>
                        </div>
                        <p class="mt-4 text-sm text-blue-900 font-medium">En este tipo de sociedad se usará el término: {{ partnerLabel }}</p>
                    </div>

                    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                        <div class="flex items-center gap-2">
                            <h3 class="font-bold text-slate-900">3. Domicilio de la empresa</h3>
                            <button
                                type="button"
                                @click="showDomicilioHelp = !showDomicilioHelp"
                                class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-600 text-xs font-bold hover:bg-slate-100"
                                aria-label="Mostrar ayuda sobre domicilio"
                                title="¿Qué domicilio debo seleccionar?"
                            >
                                ?
                            </button>
                        </div>
                        <div
                            v-if="showDomicilioHelp"
                            class="mt-3 max-w-3xl rounded-lg border border-blue-100 bg-blue-50 px-3 py-2 text-xs text-slate-700 leading-relaxed"
                        >
                            <p>Selecciona la ubicación oficial de la empresa.</p>
                            <p class="mt-2">Se usará en la constitución y documentación legal.</p>
                        </div>
                        <div class="mt-4">
                            <select v-model="form.domicilio" class="input-base">
                                <option disabled value="">Selecciona una ubicación</option>
                                <option>Ciudad de México</option>
                                <option>Naucalpan de Juárez, Estado de México</option>
                                <option>Tlalnepantla de Baz, Estado de México</option>
                            </select>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                        <h3 class="font-bold text-slate-900">4. Duración de la empresa</h3>
                        <div class="mt-4 flex flex-wrap gap-6">
                            <label class="inline-flex items-center gap-2"><input v-model="form.duracion" value="indefinida" type="radio"> Duración indefinida (recomendado)</label>
                            <label class="inline-flex items-center gap-2"><input v-model="form.duracion" value="determinada" type="radio"> Duración determinada</label>
                        </div>
                        <div v-if="form.duracion === 'determinada'" class="mt-4 max-w-xs">
                            <input v-model.number="form.aniosDuracion" type="number" min="1" placeholder="Número de años" class="input-base">
                        </div>
                    </div>
                    </div>

                    <div v-show="activeTab === 2" class="space-y-10">
                    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                        <div class="flex items-center gap-2">
                            <h3 class="font-bold text-slate-900">5. Actividad de la empresa</h3>
                            <button
                                type="button"
                                @click="showActivityHelp = !showActivityHelp"
                                class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-600 text-xs font-bold hover:bg-slate-100"
                                aria-label="Mostrar ayuda para describir la actividad"
                                title="Ayuda para describir la actividad"
                            >
                                ?
                            </button>
                        </div>
                        <div
                            v-if="showActivityHelp"
                            class="mt-3 max-w-3xl rounded-lg border border-blue-100 bg-blue-50 px-3 py-2 text-xs text-slate-700 leading-relaxed"
                        >
                            Describe tu negocio en pocas palabras.
                            Nosotros lo convertimos en una descripción legal automáticamente.
                        </div>
                        <textarea v-model="form.actividadPrincipal" class="input-base mt-3 min-h-28" placeholder="Describe brevemente la actividad principal"></textarea>
                        <button
                            type="button"
                            @click="generateSocialPurpose"
                            :disabled="isGeneratingSocialPurpose"
                            class="mt-3 rounded-lg bg-blue-900 text-white px-4 py-2.5 text-sm font-semibold hover:bg-blue-800 disabled:opacity-60 disabled:cursor-not-allowed"
                        >
                            {{ isGeneratingSocialPurpose ? 'Generando objeto social...' : 'Generar objeto social' }}
                        </button>
                        <p v-if="socialPurposeError" class="mt-2 text-xs text-rose-600">{{ socialPurposeError }}</p>
                        <p v-if="socialPurposeSuccess" class="mt-2 text-xs text-emerald-700">{{ socialPurposeSuccess }}</p>

                        <label class="mt-4 block text-sm font-semibold text-slate-800">Objeto social sugerido</label>
                        <textarea
                            v-model="form.objetoSocial"
                            class="input-base mt-2 min-h-32"
                            placeholder="Aquí aparecerá una redacción legal sugerida del objeto social."
                        ></textarea>
                    </div>
                    </div>

                    <div v-show="activeTab === 3" class="space-y-10">
                    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="font-bold text-slate-900">6. Capital social</h3>
                            <button
                                type="button"
                                @click="showCapitalHelp = !showCapitalHelp"
                                class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-600 text-xs font-bold hover:bg-slate-100"
                                aria-label="Mostrar explicación sobre capital social"
                            >
                                ?
                            </button>
                        </div>
                        <div
                            v-if="showCapitalHelp"
                            class="mt-3 rounded-lg border border-blue-100 bg-blue-50 px-3 py-2 text-xs text-slate-700 leading-relaxed"
                        >
                            <p>
                                Se recomienda que este monto se determine considerando las necesidades operativas que la empresa podría requerir durante al menos el primer año de operaciones.
                            </p>
                            <p class="mt-2">
                                Lo anterior se sugiere en virtud de que, en caso de que con posterioridad se determine la necesidad de incrementar el capital social, será necesario celebrar la asamblea correspondiente y protocolizar el acta ante un fedatario público, lo cual genera costos adicionales. Asimismo, es importante que los socios cuenten con el capital que se declare.
                            </p>
                        </div>
                        <div class="mt-4 grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-sm text-slate-600">Capital social total (MXN)</label>
                                <input v-model.number="form.capitalTotal" type="number" min="0" class="input-base mt-1" placeholder="$ 0.00">
                            </div>
                        </div>

                        <h4 class="mt-6 font-semibold text-slate-800">
                            {{
                                usesShareDistributionTable
                                    ? 'Distribución de acciones'
                                    : usesSocialPartsTable
                                        ? 'Distribución de partes sociales'
                                        : usesAcContributionsTable
                                            ? 'Distribución de aportaciones (A.C.)'
                                        : `Distribución por ${partnerLabel.toLowerCase()}`
                            }}
                        </h4>

                        <div v-if="usesShareDistributionTable" class="overflow-x-auto mt-3">
                            <table class="min-w-full text-sm">
                                <thead class="bg-slate-100">
                                    <tr>
                                        <th class="text-left p-2">Accionistas</th>
                                        <th class="text-left p-2">Número de acciones</th>
                                        <th class="text-left p-2">Valor por acción (MXN)</th>
                                        <th class="text-left p-2">Valor total (MXN)</th>
                                        <th class="text-left p-2">Porcentaje de participación</th>
                                        <th class="text-left p-2"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(row, idx) in capitalRows" :key="idx" class="border-b border-slate-100">
                                        <td class="p-2 align-top">
                                            <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
                                                <input v-model="row.nombre" type="text" class="input-base w-full min-w-[8rem] sm:max-w-[11rem]" :placeholder="`Accionista ${idx + 1}`">
                                                <select v-if="socios[idx]" v-model="socios[idx].tipo" class="input-base w-full sm:w-64 shrink-0">
                                                    <option value="pf_mex">Persona física mexicana</option>
                                                    <option value="pf_ext">Persona física extranjera</option>
                                                    <option value="pm_mex">Persona moral mexicana</option>
                                                    <option value="pm_ext">Persona moral extranjera</option>
                                                </select>
                                            </div>
                                        </td>
                                        <td class="p-2"><input v-model.number="row.partes" type="number" min="0" class="input-base"></td>
                                        <td class="p-2"><input v-model.number="row.valor" type="number" min="0" class="input-base"></td>
                                        <td class="p-2 font-medium">${{ rowTotalCapital(row).toLocaleString('es-MX') }}</td>
                                        <td class="p-2 font-medium">{{ rowSharePercent(row) }}%</td>
                                        <td class="p-2">
                                            <button
                                                type="button"
                                                class="text-rose-600 hover:underline disabled:opacity-40 disabled:cursor-not-allowed disabled:no-underline"
                                                @click="removeLinkedSocio(idx)"
                                                :disabled="capitalRows.length <= minimumSociosCount"
                                            >
                                                Quitar
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div v-else-if="usesSocialPartsTable" class="overflow-x-auto mt-3">
                            <table class="min-w-full text-sm">
                                <thead class="bg-slate-100">
                                    <tr>
                                        <th class="text-left p-2">Socios</th>
                                        <th class="text-left p-2">Partes sociales</th>
                                        <th class="text-left p-2">Valor de las partes sociales (MXN)</th>
                                        <th class="text-left p-2">Porcentaje de participación</th>
                                        <th class="text-left p-2"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(row, idx) in capitalRows" :key="idx" class="border-b border-slate-100">
                                        <td class="p-2 align-top">
                                            <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
                                                <input v-model="row.nombre" type="text" class="input-base w-full min-w-[8rem] sm:max-w-[11rem]" :placeholder="`Socio ${idx + 1}`">
                                                <select v-if="socios[idx]" v-model="socios[idx].tipo" class="input-base w-full sm:w-64 shrink-0">
                                                    <option value="pf_mex">Persona física mexicana</option>
                                                    <option value="pf_ext">Persona física extranjera</option>
                                                    <option value="pm_mex">Persona moral mexicana</option>
                                                    <option value="pm_ext">Persona moral extranjera</option>
                                                </select>
                                            </div>
                                        </td>
                                        <td class="p-2"><input v-model.number="row.partes" type="number" min="0" class="input-base"></td>
                                        <td class="p-2"><input v-model.number="row.valor" type="number" min="0" class="input-base"></td>
                                        <td class="p-2 font-medium">{{ rowSocialPartsPercent(row) }}%</td>
                                        <td class="p-2">
                                            <button
                                                type="button"
                                                class="text-rose-600 hover:underline disabled:opacity-40 disabled:cursor-not-allowed disabled:no-underline"
                                                @click="removeLinkedSocio(idx)"
                                                :disabled="capitalRows.length <= minimumSociosCount"
                                            >
                                                Quitar
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div v-else-if="usesAcContributionsTable" class="overflow-x-auto mt-3">
                            <table class="min-w-full text-sm">
                                <thead class="bg-slate-100">
                                    <tr>
                                        <th class="text-left p-2">Asociados</th>
                                        <th class="text-left p-2">Aportación (MXN)</th>
                                        <th class="text-left p-2">Tipo de aportación</th>
                                        <th class="text-left p-2"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(row, idx) in capitalRows" :key="idx" class="border-b border-slate-100">
                                        <td class="p-2 align-top">
                                            <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
                                                <input v-model="row.nombre" type="text" class="input-base w-full min-w-[8rem] sm:max-w-[11rem]" :placeholder="`Asociado ${idx + 1}`">
                                                <select v-if="socios[idx]" v-model="socios[idx].tipo" class="input-base w-full sm:w-64 shrink-0">
                                                    <option value="pf_mex">Persona física mexicana</option>
                                                    <option value="pf_ext">Persona física extranjera</option>
                                                    <option value="pm_mex">Persona moral mexicana</option>
                                                    <option value="pm_ext">Persona moral extranjera</option>
                                                </select>
                                            </div>
                                        </td>
                                        <td class="p-2"><input v-model.number="row.valor" type="number" min="0" class="input-base"></td>
                                        <td class="p-2">
                                            <select v-model="row.tipoAportacion" class="input-base">
                                                <option value="efectivo">Efectivo</option>
                                                <option value="bienes">Bienes</option>
                                                <option value="servicios">Servicios</option>
                                            </select>
                                        </td>
                                        <td class="p-2">
                                            <button
                                                type="button"
                                                class="text-rose-600 hover:underline disabled:opacity-40 disabled:cursor-not-allowed disabled:no-underline"
                                                @click="removeLinkedSocio(idx)"
                                                :disabled="capitalRows.length <= minimumSociosCount"
                                            >
                                                Quitar
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div v-else class="overflow-x-auto mt-3">
                            <table class="min-w-full text-sm">
                                <thead class="bg-slate-100">
                                    <tr>
                                        <th class="text-left p-2">Nombre</th>
                                        <th class="text-left p-2">Número de partes sociales</th>
                                        <th class="text-left p-2">Valor (MXN)</th>
                                        <th class="text-left p-2">Porcentaje</th>
                                        <th class="text-left p-2"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(row, idx) in capitalRows" :key="idx" class="border-b border-slate-100">
                                        <td class="p-2 align-top">
                                            <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
                                                <input v-model="row.nombre" type="text" class="input-base w-full min-w-[8rem] sm:max-w-[11rem]">
                                                <select v-if="socios[idx]" v-model="socios[idx].tipo" class="input-base w-full sm:w-64 shrink-0">
                                                    <option value="pf_mex">Persona física mexicana</option>
                                                    <option value="pf_ext">Persona física extranjera</option>
                                                    <option value="pm_mex">Persona moral mexicana</option>
                                                    <option value="pm_ext">Persona moral extranjera</option>
                                                </select>
                                            </div>
                                        </td>
                                        <td class="p-2"><input v-model.number="row.partes" type="number" min="0" class="input-base"></td>
                                        <td class="p-2"><input v-model.number="row.valor" type="number" min="0" class="input-base"></td>
                                        <td class="p-2 font-medium">{{ rowPercent(row.valor) }}%</td>
                                        <td class="p-2">
                                            <button
                                                type="button"
                                                class="text-rose-600 hover:underline disabled:opacity-40 disabled:cursor-not-allowed disabled:no-underline"
                                                @click="removeLinkedSocio(idx)"
                                                :disabled="capitalRows.length <= minimumSociosCount"
                                            >
                                                Quitar
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <button type="button" @click="addCapitalRow" class="mt-4 px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 text-sm">
                            + Agregar {{ usesAcContributionsTable ? 'asociado' : partnerLabel.toLowerCase() }}
                        </button>
                    </div>

                    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                        <h3 class="font-bold text-slate-900">7. {{ partnerLabel }}s de la empresa</h3>
                        <div class="space-y-6 mt-4">
                            <div v-for="(socio, idx) in socios" :key="idx" class="rounded-xl border border-slate-200 p-4">
                                <div class="flex flex-wrap items-center justify-between gap-4">
                                    <h4 class="font-semibold text-slate-800">{{ partnerLabel }} {{ idx + 1 }}</h4>
                                    <button
                                        type="button"
                                        class="text-rose-600 text-sm hover:underline disabled:opacity-40 disabled:cursor-not-allowed disabled:no-underline"
                                        @click="removeLinkedSocio(idx)"
                                        :disabled="socios.length <= minimumSociosCount"
                                    >
                                        Quitar
                                    </button>
                                </div>

                                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-3 mt-4">
                                    <div class="relative">
                                        <input v-model="socio.nombre" type="text" class="input-base pr-10" :placeholder="'Nombre de ' + partnerLabel.toLowerCase()">
                                        <button type="button" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-700" title="Adjuntar documento" @click="openSocioFilePicker(idx, 'nombre')">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21.44 11.05l-8.49 8.49a5.5 5.5 0 01-7.78-7.78l9.19-9.19a3.5 3.5 0 014.95 4.95l-9.2 9.19a1.5 1.5 0 11-2.12-2.12l8.49-8.49"></path>
                                            </svg>
                                        </button>
                                        <input :id="`socio-doc-nombre-${idx}`" type="file" class="hidden" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx" @change="handleSocioDocumentChange(socio, 'nombre', $event)">
                                        <p v-if="getSocioDocumentName(socio, 'nombre')" class="mt-1 text-[11px] text-emerald-700 truncate">
                                            {{ getSocioDocumentName(socio, 'nombre') }}
                                        </p>
                                    </div>
                                    <input v-model="socio.estadoCivil" type="text" class="input-base" placeholder="Estado civil">
                                    <input v-model="socio.ocupacion" type="text" class="input-base" placeholder="Ocupación">
                                    <input v-model="socio.lugarNacimiento" type="text" class="input-base" placeholder="Lugar de nacimiento">
                                    <div class="relative">
                                        <input v-model="socio.direccion" type="text" class="input-base pr-10" placeholder="Dirección">
                                        <button type="button" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-700" title="Adjuntar documento" @click="openSocioFilePicker(idx, 'direccion')">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21.44 11.05l-8.49 8.49a5.5 5.5 0 01-7.78-7.78l9.19-9.19a3.5 3.5 0 014.95 4.95l-9.2 9.19a1.5 1.5 0 11-2.12-2.12l8.49-8.49"></path>
                                            </svg>
                                        </button>
                                        <input :id="`socio-doc-direccion-${idx}`" type="file" class="hidden" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx" @change="handleSocioDocumentChange(socio, 'direccion', $event)">
                                        <p v-if="getSocioDocumentName(socio, 'direccion')" class="mt-1 text-[11px] text-emerald-700 truncate">
                                            {{ getSocioDocumentName(socio, 'direccion') }}
                                        </p>
                                    </div>
                                    <input v-model="socio.email" type="email" class="input-base" placeholder="Correo electrónico">
                                    <input v-model="socio.telefono" type="tel" class="input-base" placeholder="Teléfono">
                                    <div class="relative">
                                        <input v-model="socio.rfc" type="text" class="input-base pr-10" :placeholder="getRfcPlaceholder(socio.tipo)">
                                        <button type="button" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-700" title="Adjuntar documento" @click="openSocioFilePicker(idx, 'rfc')">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21.44 11.05l-8.49 8.49a5.5 5.5 0 01-7.78-7.78l9.19-9.19a3.5 3.5 0 014.95 4.95l-9.2 9.19a1.5 1.5 0 11-2.12-2.12l8.49-8.49"></path>
                                            </svg>
                                        </button>
                                        <input :id="`socio-doc-rfc-${idx}`" type="file" class="hidden" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx" @change="handleSocioDocumentChange(socio, 'rfc', $event)">
                                        <p v-if="getSocioDocumentName(socio, 'rfc')" class="mt-1 text-[11px] text-emerald-700 truncate">
                                            {{ getSocioDocumentName(socio, 'rfc') }}
                                        </p>
                                    </div>
                                    <div class="relative">
                                        <input v-model="socio.curp" type="text" class="input-base pr-10" :placeholder="getCurpPlaceholder(socio.tipo)">
                                        <button type="button" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-700" title="Adjuntar documento" @click="openSocioFilePicker(idx, 'curp')">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21.44 11.05l-8.49 8.49a5.5 5.5 0 01-7.78-7.78l9.19-9.19a3.5 3.5 0 014.95 4.95l-9.2 9.19a1.5 1.5 0 11-2.12-2.12l8.49-8.49"></path>
                                            </svg>
                                        </button>
                                        <input :id="`socio-doc-curp-${idx}`" type="file" class="hidden" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx" @change="handleSocioDocumentChange(socio, 'curp', $event)">
                                        <p v-if="getSocioDocumentName(socio, 'curp')" class="mt-1 text-[11px] text-emerald-700 truncate">
                                            {{ getSocioDocumentName(socio, 'curp') }}
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <p class="text-sm font-medium text-slate-700 mb-2">Documentación requerida:</p>
                                    <ul class="text-sm text-slate-600 list-disc pl-5 space-y-1">
                                        <li
                                            v-for="doc in getVisibleDocsByType(socio.tipo)"
                                            :key="`${socio.tipo}-${doc.baseLabel}-${doc.details}`"
                                        >
                                            <span class="relative inline-flex items-start gap-2">
                                                <span>{{ doc.baseLabel }}</span>
                                                <button
                                                    v-if="doc.details"
                                                    type="button"
                                                    class="mt-0.5 inline-flex h-4 w-4 items-center justify-center rounded-full border border-slate-300 bg-white text-[10px] font-bold text-slate-600 hover:bg-slate-100"
                                                    @click.stop="toggleDocTooltip(`${idx}-${socio.tipo}-${normalizeDocLabel(doc.baseLabel)}`)"
                                                    aria-label="Ver detalle del requisito"
                                                >
                                                    ?
                                                </button>
                                                <div
                                                    v-if="isDocTooltipOpen(`${idx}-${socio.tipo}-${normalizeDocLabel(doc.baseLabel)}`)"
                                                    class="absolute left-0 top-full z-20 mt-1 w-72 rounded-md border border-slate-200 bg-white p-2 text-xs leading-relaxed text-slate-700 shadow-lg"
                                                >
                                                    {{ getDocTooltipText(doc) }}
                                                </div>
                                            </span>
                                        </li>
                                    </ul>
                                    <div class="mt-4 grid md:grid-cols-2 gap-3">
                                        <div class="rounded-lg border border-slate-200 bg-slate-50 p-3">
                                            <p class="text-xs font-semibold text-slate-700">Identificación</p>
                                            <button
                                                type="button"
                                                class="mt-2 inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100"
                                                @click="openSocioFilePicker(idx, 'identificacion')"
                                            >
                                                + Agregar identificación
                                            </button>
                                            <input
                                                :id="`socio-doc-identificacion-${idx}`"
                                                type="file"
                                                class="hidden"
                                                accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx"
                                                @change="handleSocioDocumentChange(socio, 'identificacion', $event)"
                                            >
                                            <p v-if="getSocioDocumentName(socio, 'identificacion')" class="mt-2 text-[11px] text-emerald-700 truncate">
                                                {{ getSocioDocumentName(socio, 'identificacion') }}
                                            </p>
                                        </div>

                                        <div class="rounded-lg border border-slate-200 bg-slate-50 p-3">
                                            <p class="text-xs font-semibold text-slate-700">Constancia de situación fiscal</p>
                                            <button
                                                type="button"
                                                class="mt-2 inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100"
                                                @click="openSocioFilePicker(idx, 'constanciaFiscal')"
                                            >
                                                + Agregar constancia
                                            </button>
                                            <input
                                                :id="`socio-doc-constanciaFiscal-${idx}`"
                                                type="file"
                                                class="hidden"
                                                accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx"
                                                @change="handleSocioDocumentChange(socio, 'constanciaFiscal', $event)"
                                            >
                                            <p v-if="getSocioDocumentName(socio, 'constanciaFiscal')" class="mt-2 text-[11px] text-emerald-700 truncate">
                                                {{ getSocioDocumentName(socio, 'constanciaFiscal') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <button type="button" @click="addLinkedSocio" class="mt-4 px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 text-sm">+ Agregar otro {{ partnerLabel.toLowerCase() }}</button>
                    </div>
                    </div>

                    <div v-show="activeTab === 4" class="space-y-10">
                    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                        <h3 class="font-bold text-slate-900">8. Administración de la empresa</h3>
                        <div class="mt-4 flex flex-wrap gap-6">
                            <label class="inline-flex items-center gap-2"><input v-model="form.adminTipo" value="unico" type="radio"> {{ singleAdminRoleLabel }}</label>
                            <label class="inline-flex items-center gap-2"><input v-model="form.adminTipo" value="consejo" type="radio"> {{ boardRoleLabel }}</label>
                        </div>

                        <div v-if="form.adminTipo === 'unico'" class="mt-4 space-y-3">
                            <input v-model="form.adminUnicoNombre" type="text" class="input-base max-w-lg" :placeholder="singleAdminNamePlaceholder">
                            <p class="text-sm font-medium text-slate-700">Poderes:</p>
                            <div class="grid md:grid-cols-2 gap-2 text-sm">
                                <label v-for="p in powers" :key="p" class="inline-flex items-center gap-2"><input type="checkbox" :value="p" v-model="form.adminPoderes"> {{ p }}</label>
                            </div>
                        </div>

                        <div v-else class="mt-4 grid md:grid-cols-2 gap-4 max-w-2xl">
                            <input v-model="form.consejoPresidente" type="text" class="input-base" placeholder="Presidente">
                            <input v-model="form.consejoSecretario" type="text" class="input-base" placeholder="Secretario">
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                        <h3 class="font-bold text-slate-900">9. Representantes legales adicionales</h3>
                        <div class="mt-4 flex gap-6">
                            <label class="inline-flex items-center gap-2"><input v-model="form.tieneApoderados" :value="true" type="radio"> Sí</label>
                            <label class="inline-flex items-center gap-2"><input v-model="form.tieneApoderados" :value="false" type="radio"> No</label>
                        </div>

                        <div v-if="form.tieneApoderados" class="mt-4 space-y-4">
                            <div v-for="(rep, idx) in representantes" :key="idx" class="rounded-lg border border-slate-200 p-4">
                                <div class="flex justify-between items-center gap-4">
                                    <input v-model="rep.nombre" type="text" class="input-base max-w-md" placeholder="Nombre del apoderado">
                                    <button type="button" class="text-rose-600 text-sm hover:underline" @click="removeRepresentante(idx)" :disabled="representantes.length===1">Quitar</button>
                                </div>
                                <div class="mt-3 grid md:grid-cols-2 gap-2 text-sm">
                                    <label v-for="p in powers" :key="p + idx" class="inline-flex items-center gap-2"><input type="checkbox" :value="p" v-model="rep.poderes"> {{ p }}</label>
                                </div>
                            </div>
                            <button type="button" @click="addRepresentante" class="px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 text-sm">+ Agregar apoderado</button>
                        </div>
                    </div>

                    <div v-if="needsComisario" class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                        <h3 class="font-bold text-slate-900">10. Comisario</h3>
                        <div class="mt-3 space-y-3">
                            <div
                                v-for="(comisario, idx) in comisarios"
                                :key="`comisario-${idx}`"
                                class="flex items-center gap-3 max-w-2xl"
                            >
                                <input
                                    v-model="comisario.nombre"
                                    type="text"
                                    class="input-base"
                                    :placeholder="`Nombre del comisario ${idx + 1}`"
                                >
                                <button
                                    type="button"
                                    class="text-rose-600 text-sm hover:underline"
                                    @click="removeComisario(idx)"
                                    :disabled="comisarios.length === 1"
                                >
                                    Quitar
                                </button>
                            </div>
                            <button
                                type="button"
                                @click="addComisario"
                                class="px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 text-sm"
                            >
                                + Agregar comisario
                            </button>
                        </div>
                    </div>
                    </div>

                    <div v-show="activeTab === 5" class="space-y-10">
                    <div class="rounded-2xl bg-slate-900 text-white p-6 shadow-sm">
                        <h3 class="font-bold">11. Confirmación final</h3>
                        <p class="text-slate-300 text-sm mt-1">Revisa la información antes de enviar documentos.</p>
                        <div class="grid md:grid-cols-2 gap-3 mt-4 text-sm">
                            <p>✔ Nombre: {{ form.nombre1 || 'Pendiente' }}</p>
                            <p>✔ {{ partnerLabel }}s: {{ socios.length }}</p>
                            <p>✔ Capital: ${{ (form.capitalTotal || 0).toLocaleString('es-MX') }} MXN</p>
                            <p>✔ Administración: {{ form.adminTipo === 'unico' ? singleAdminRoleLabel : boardRoleLabel }}</p>
                            <p class="md:col-span-2">✔ Actividad: {{ form.actividadPrincipal || 'Pendiente' }}</p>
                        </div>
                        <button type="button" class="mt-5 px-6 py-3 rounded-xl bg-amber-500 text-slate-900 font-bold hover:bg-amber-400 transition-colors">
                            Enviar documentos
                        </button>
                    </div>
                    </div>
                </form>
            </div>
        </section>
    </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { useIntakeForm } from '../composables/useIntakeForm';

defineProps({
    googleAuthError: {
        type: String,
        default: '',
    },
    googleAuthNotice: {
        type: String,
        default: '',
    },
    currentUserName: {
        type: String,
        default: '',
    },
});

const {
    form,
    capitalRows,
    socios,
    representantes,
    docsByType,
    powers,
    societyOptions,
    partnerLabel,
    needsComisario,
    rowPercent,
    addCapitalRow,
    removeCapitalRow,
    addSocio,
    removeSocio,
    addRepresentante,
    removeRepresentante,
    getRfcPlaceholder,
    getCurpPlaceholder,
} = useIntakeForm();

const showUserMenu = ref(false);

function toggleUserMenu() {
    showUserMenu.value = !showUserMenu.value;
}

async function handleLogout() {
    showUserMenu.value = false;

    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        const response = await fetch('/auth/admin/logout', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
            },
            body: JSON.stringify({}),
        });

        if (!response.ok && response.status !== 401) {
            throw new Error('No se pudo cerrar la sesión');
        }

        window.location.href = '/';
    } catch {
        window.location.href = '/';
    }
}

function handleDocumentClick(event) {
    const target = event.target;
    if (!(target instanceof Element)) return;

    if (!target.closest('[data-user-menu]')) {
        showUserMenu.value = false;
    }
}

onMounted(() => {
    document.addEventListener('click', handleDocumentClick);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleDocumentClick);
});

const selectedSector = ref('');
const customSector = ref('');
const isGenerating = ref(false);
const generationError = ref('');
const generationSuccess = ref('');
const showNameGeneratorHelp = ref(false);
const showDomicilioHelp = ref(false);
const showCapitalHelp = ref(false);
const showActivityHelp = ref(false);
const societyHelpByType = ref({});
const activeDocTooltipKey = ref('');
const comisarios = ref([{ nombre: '' }]);
const activeTab = ref(1);
const isGeneratingSocialPurpose = ref(false);
const socialPurposeError = ref('');
const socialPurposeSuccess = ref('');
const tabs = [
    {
        id: 1,
        title: 'Nombre, tipo, domicilio y duración',
        subtitle: 'Secciones 1, 2, 3 y 4',
    },
    {
        id: 2,
        title: 'Actividad de la empresa',
        subtitle: 'Sección 5',
    },
    {
        id: 3,
        title: 'Capital social e integrantes',
        subtitle: 'Secciones 6 y 7',
    },
    {
        id: 4,
        title: 'Administración y representantes',
        subtitle: 'Secciones 8, 9 y 10',
    },
    {
        id: 5,
        title: 'Resumen final',
        subtitle: 'Sección 11',
    },
];

const businessSectors = [
    'Tecnología',
    'Comercio electrónico',
    'Servicios legales',
    'Construcción',
    'Alimentos y bebidas',
    'Salud',
    'Educación',
    'Logística y transporte',
    'Bienes raíces',
    'Marketing y publicidad',
];

const shareSocietyTypes = ['sacv', 'sapi', 'sapicv', 'sa'];
const socialPartsTypes = ['srl', 'srlcv', 'sc'];
const acTypes = ['ac'];
const usesShareDistributionTable = computed(() => shareSocietyTypes.includes(form.tipoSociedad));
const usesSocialPartsTable = computed(() => socialPartsTypes.includes(form.tipoSociedad));
const usesAcContributionsTable = computed(() => acTypes.includes(form.tipoSociedad));
const totalShareCapital = computed(() => capitalRows.value.reduce((sum, row) => sum + rowTotalCapital(row), 0));
const minimumSociosCount = computed(() => (
    usesShareDistributionTable.value || usesSocialPartsTable.value || usesAcContributionsTable.value ? 2 : 1
));
const singleAdminRoleLabel = computed(() => {
    if (form.tipoSociedad === 'ac') return 'Director';
    if (form.tipoSociedad === 'sc') return 'Socio administrador';
    if (['srl', 'srlcv'].includes(form.tipoSociedad)) return 'Gerente único';
    return 'Administrador único';
});
const boardRoleLabel = computed(() => {
    if (form.tipoSociedad === 'ac') return 'Comité directivo';
    if (['srl', 'srlcv'].includes(form.tipoSociedad)) return 'Consejo de gerentes';
    return 'Consejo de administración';
});
const singleAdminNamePlaceholder = computed(() => {
    if (singleAdminRoleLabel.value === 'Director') return 'Nombre del director';
    if (singleAdminRoleLabel.value === 'Socio administrador') return 'Nombre del socio administrador';
    if (singleAdminRoleLabel.value === 'Gerente único') return 'Nombre del gerente único';
    return 'Nombre del administrador único';
});

function rowTotalCapital(row) {
    return (Number(row.partes) || 0) * (Number(row.valor) || 0);
}

function rowSharePercent(row) {
    const total = totalShareCapital.value;
    if (!total) return '0.00';
    return ((rowTotalCapital(row) / total) * 100).toFixed(2);
}

function rowSocialPartsPercent(row) {
    const declaredTotal = Number(form.capitalTotal) || 0;
    const base = declaredTotal > 0 ? declaredTotal : totalShareCapital.value;
    if (!base) return '0.00';
    return ((rowTotalCapital(row) / base) * 100).toFixed(2);
}

function ensureMinimumCapitalRows() {
    while (capitalRows.value.length < 2) {
        addCapitalRow();
    }
}

function normalizeCapitalRowsForType() {
    if (!(usesShareDistributionTable.value || usesSocialPartsTable.value || usesAcContributionsTable.value)) {
        return;
    }

    ensureMinimumCapitalRows();

    const roleLabel = usesShareDistributionTable.value
        ? 'Accionista'
        : usesAcContributionsTable.value
            ? 'Asociado'
            : 'Socio';
    const autoNamePattern = /^(Accionista|Socio|Asociado)\s+\d+$/i;

    capitalRows.value.forEach((row, idx) => {
        if (!row.nombre || autoNamePattern.test(String(row.nombre).trim())) {
            row.nombre = `${roleLabel} ${idx + 1}`;
        }

        // Para acciones/partes sociales, inicia con al menos 1 unidad.
        if ((usesShareDistributionTable.value || usesSocialPartsTable.value) && (!row.partes || Number(row.partes) < 1)) {
            row.partes = 1;
        }

        if (usesAcContributionsTable.value && !row.tipoAportacion) {
            row.tipoAportacion = 'efectivo';
        }
    });
}

function syncSociosWithCapitalRows() {
    while (socios.value.length < capitalRows.value.length) {
        addSocio();
    }

    while (socios.value.length > capitalRows.value.length && socios.value.length > minimumSociosCount.value) {
        removeSocio(socios.value.length - 1);
    }
}

function syncSocioNamesWithCapitalRows() {
    capitalRows.value.forEach((row, idx) => {
        if (!socios.value[idx]) return;
        socios.value[idx].nombre = row.nombre || '';
    });
}

function addLinkedSocio() {
    addCapitalRow();
    normalizeCapitalRowsForType();
    syncSociosWithCapitalRows();
    syncSocioNamesWithCapitalRows();
}

function removeLinkedSocio(idx) {
    if (socios.value.length <= minimumSociosCount.value) return;

    removeSocio(idx);

    if (capitalRows.value.length > idx) {
        removeCapitalRow(idx);
    }

    normalizeCapitalRowsForType();
    syncSociosWithCapitalRows();
    syncSocioNamesWithCapitalRows();
}

function ensureSocioDocumentStore(socio) {
    if (!socio.documentos) {
        socio.documentos = {
            nombre: null,
            direccion: null,
            rfc: null,
            curp: null,
            identificacion: null,
            constanciaFiscal: null,
        };
    }
}

function openSocioFilePicker(idx, field) {
    const input = document.getElementById(`socio-doc-${field}-${idx}`);
    if (input) {
        input.click();
    }
}

function handleSocioDocumentChange(socio, field, event) {
    ensureSocioDocumentStore(socio);
    const file = event.target?.files?.[0] || null;
    socio.documentos[field] = file;
}

function getSocioDocumentName(socio, field) {
    ensureSocioDocumentStore(socio);
    const file = socio.documentos[field];
    return file && file.name ? file.name : '';
}

function parseDocItem(doc) {
    const value = String(doc || '').trim();
    const match = value.match(/^(.+?)\s*\((.+)\)\s*$/);

    if (!match) {
        return {
            baseLabel: value,
            details: '',
        };
    }

    return {
        baseLabel: match[1].trim(),
        details: match[2].trim(),
    };
}

function normalizeDocLabel(value) {
    return String(value || '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .trim();
}

function isCoveredByExistingInput(baseLabel) {
    const normalized = normalizeDocLabel(baseLabel);
    const coveredLabels = new Set([
        'estado civil',
        'ocupacion',
        'lugar de nacimiento',
        'direccion',
        'correo electronico',
        'telefono',
        'rfc',
        'curp',
    ]);

    return coveredLabels.has(normalized);
}

function getVisibleDocsByType(type) {
    const docs = docsByType[type] || [];

    return docs
        .map(parseDocItem)
        .filter((doc) => !isCoveredByExistingInput(doc.baseLabel));
}

function getDocTooltipText(doc) {
    const normalizedLabel = normalizeDocLabel(doc?.baseLabel || '');

    if (normalizedLabel === 'identificacion oficial') {
        return 'Tarjeta de residente permanente o temporal y/o pasaporte.';
    }

    return doc?.details || '';
}

function toggleDocTooltip(key) {
    activeDocTooltipKey.value = activeDocTooltipKey.value === key ? '' : key;
}

function isDocTooltipOpen(key) {
    return activeDocTooltipKey.value === key;
}

function addComisario() {
    comisarios.value.push({ nombre: '' });
}

function removeComisario(idx) {
    if (comisarios.value.length === 1) return;
    comisarios.value.splice(idx, 1);
}

watch(usesShareDistributionTable, (isShareType) => {
    if (isShareType || usesSocialPartsTable.value || usesAcContributionsTable.value) {
        normalizeCapitalRowsForType();
    }
}, { immediate: true });

watch(usesSocialPartsTable, (isSocialPartsType) => {
    if (isSocialPartsType || usesShareDistributionTable.value || usesAcContributionsTable.value) {
        normalizeCapitalRowsForType();
    }
}, { immediate: true });

watch(usesAcContributionsTable, (isAcType) => {
    if (isAcType || usesShareDistributionTable.value || usesSocialPartsTable.value) {
        normalizeCapitalRowsForType();
    }
}, { immediate: true });

watch(() => form.tipoSociedad, () => {
    normalizeCapitalRowsForType();
}, { immediate: true });

watch(() => capitalRows.value.length, () => {
    syncSociosWithCapitalRows();
}, { immediate: true });

watch(
    () => capitalRows.value.map((row) => row.nombre),
    () => {
        syncSocioNamesWithCapitalRows();
    },
    { immediate: true }
);

watch(
    comisarios,
    (items) => {
        form.comisarioNombre = items[0]?.nombre || '';
    },
    { deep: true, immediate: true }
);

function toggleSocietyHelp(type) {
    societyHelpByType.value[type] = !societyHelpByType.value[type];
}

function isSocietyHelpOpen(type) {
    return Boolean(societyHelpByType.value[type]);
}

async function generateCompanyNames() {
    generationError.value = '';
    generationSuccess.value = '';

    const giro = selectedSector.value === 'Otro' ? customSector.value.trim() : selectedSector.value;
    if (!giro) {
        generationError.value = 'Selecciona un giro antes de generar nombres.';
        return;
    }

    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (!token) {
        generationError.value = 'No se encontró token de seguridad para generar nombres.';
        return;
    }

    isGenerating.value = true;

    try {
        const response = await fetch('/api/company-name-suggestions', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
            },
            body: JSON.stringify({ giro }),
        });

        const data = await response.json();
        if (!response.ok) {
            generationError.value = data.message || 'No fue posible generar sugerencias.';
            return;
        }

        const suggestions = Array.isArray(data.suggestions) ? data.suggestions : [];
        if (suggestions.length < 3) {
            generationError.value = 'No se obtuvieron suficientes sugerencias. Intenta nuevamente.';
            return;
        }

        form.nombre1 = suggestions[0] || form.nombre1;
        form.nombre2 = suggestions[1] || form.nombre2;
        form.nombre3 = suggestions[2] || form.nombre3;
        generationSuccess.value = 'Se generaron 3 opciones de nombre correctamente.';
    } catch {
        generationError.value = 'Error de conexión al generar nombres.';
    } finally {
        isGenerating.value = false;
    }
}

async function generateSocialPurpose() {
    socialPurposeError.value = '';
    socialPurposeSuccess.value = '';

    const actividad = String(form.actividadPrincipal || '').trim();
    if (!actividad) {
        socialPurposeError.value = 'Escribe primero la actividad principal para generar el objeto social.';
        return;
    }

    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (!token) {
        socialPurposeError.value = 'No se encontró token de seguridad para generar el objeto social.';
        return;
    }

    isGeneratingSocialPurpose.value = true;

    try {
        const response = await fetch('/api/company-social-purpose', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
            },
            body: JSON.stringify({ actividad }),
        });

        const data = await response.json();
        if (!response.ok) {
            socialPurposeError.value = data.message || 'No fue posible generar el objeto social.';
            return;
        }

        const generatedText = String(data.socialPurpose || '').trim();
        if (!generatedText) {
            socialPurposeError.value = 'No se obtuvo una sugerencia válida. Intenta nuevamente.';
            return;
        }

        form.objetoSocial = generatedText;
        socialPurposeSuccess.value = 'Objeto social generado correctamente. Puedes editarlo si lo necesitas.';
    } catch {
        socialPurposeError.value = 'Error de conexión al generar el objeto social.';
    } finally {
        isGeneratingSocialPurpose.value = false;
    }
}
</script>

<style scoped>
.input-base {
    width: 100%;
    border-radius: 0.5rem;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    padding: 0.625rem 0.75rem;
    font-size: 0.875rem;
    color: #1e293b;
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.input-base:focus {
    border-color: #1d4ed8;
    box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
}
</style>
