<template>
    <div class="min-h-screen bg-slate-50 font-sans flex">
        <!-- Sidebar -->
        <aside class="hidden lg:flex flex-col w-64 bg-slate-900 text-white fixed inset-y-0 left-0 z-40">
            <div class="flex items-center gap-3 px-6 h-20 border-b border-white/10">
                <div class="relative w-9 h-9 flex items-center justify-center">
                    <div class="absolute inset-0 bg-gradient-to-tr from-amber-500 to-amber-400 rounded-xl"></div>
                    <span class="relative text-slate-900 font-serif font-bold text-lg">L</span>
                </div>
                <span class="text-lg font-serif font-bold tracking-tight">Legal Flow</span>
            </div>

            <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto">
                <button
                    v-for="item in navItems"
                    :key="item.key"
                    type="button"
                    @click="currentView = item.key"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200"
                    :class="currentView === item.key
                        ? 'bg-white/10 text-white shadow-lg shadow-white/5'
                        : 'text-slate-400 hover:text-white hover:bg-white/5'"
                >
                    <component :is="item.icon" class="w-5 h-5 shrink-0" />
                    <span>{{ item.label }}</span>
                    <span
                        v-if="item.badge"
                        class="ml-auto text-xs font-bold bg-amber-500 text-slate-900 rounded-full px-2 py-0.5"
                    >{{ item.badge }}</span>
                </button>
            </nav>

            <div class="px-3 pb-6 border-t border-white/10 pt-4">
                <div class="px-4 py-2 mb-2">
                    <p class="text-sm font-medium text-white truncate">{{ userName }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ userEmail }}</p>
                    <span class="inline-block mt-1 text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full"
                        :class="userRole === 'admin' ? 'bg-amber-500/20 text-amber-400' : 'bg-blue-500/20 text-blue-400'"
                    >{{ userRole === 'admin' ? 'Administrador' : 'Revisor' }}</span>
                </div>
                <button
                    type="button"
                    @click="handleLogout"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-400 hover:text-white hover:bg-white/5 transition-all"
                >
                    <LogoutIcon class="w-5 h-5" />
                    <span>Cerrar sesión</span>
                </button>
            </div>
        </aside>

        <!-- Mobile header -->
        <header class="lg:hidden fixed top-0 left-0 right-0 bg-slate-900 text-white z-40 h-16 flex items-center px-4 gap-4">
            <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 rounded-lg hover:bg-white/10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
            <span class="text-lg font-serif font-bold">Legal Flow</span>
            <span class="ml-auto text-xs font-bold uppercase tracking-wider px-2 py-1 rounded-full"
                :class="userRole === 'admin' ? 'bg-amber-500/20 text-amber-400' : 'bg-blue-500/20 text-blue-400'"
            >{{ userRole === 'admin' ? 'Admin' : 'Revisor' }}</span>
        </header>

        <!-- Mobile sidebar overlay -->
        <div v-if="mobileMenuOpen" class="lg:hidden fixed inset-0 z-50">
            <div class="absolute inset-0 bg-black/60" @click="mobileMenuOpen = false"></div>
            <aside class="relative w-64 bg-slate-900 text-white h-full flex flex-col">
                <div class="flex items-center justify-between px-6 h-16 border-b border-white/10">
                    <span class="text-lg font-serif font-bold">Legal Flow</span>
                    <button type="button" @click="mobileMenuOpen = false" class="p-1 text-slate-400 hover:text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <nav class="flex-1 px-3 py-6 space-y-1">
                    <button
                        v-for="item in navItems"
                        :key="item.key"
                        type="button"
                        @click="currentView = item.key; mobileMenuOpen = false"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all"
                        :class="currentView === item.key ? 'bg-white/10 text-white' : 'text-slate-400 hover:text-white hover:bg-white/5'"
                    >
                        <component :is="item.icon" class="w-5 h-5" />
                        <span>{{ item.label }}</span>
                    </button>
                </nav>
                <div class="px-3 pb-6 border-t border-white/10 pt-4">
                    <button type="button" @click="handleLogout" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-400 hover:text-white hover:bg-white/5 transition-all">
                        <LogoutIcon class="w-5 h-5" />
                        <span>Cerrar sesión</span>
                    </button>
                </div>
            </aside>
        </div>

        <!-- Main content -->
        <main class="flex-1 lg:ml-64 pt-16 lg:pt-0">
            <div class="p-6 lg:p-10 max-w-7xl mx-auto">
                <!-- Dashboard View -->
                <template v-if="currentView === 'dashboard'">
                    <div class="mb-8">
                        <h1 class="text-2xl lg:text-3xl font-serif font-bold text-slate-900">Panel de Control</h1>
                        <p class="text-slate-500 mt-1">Resumen general del sistema</p>
                    </div>

                    <div v-if="dashboardLoading" class="flex items-center justify-center py-20">
                        <div class="w-8 h-8 border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
                    </div>

                    <template v-else>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
                            <div v-for="card in statsCards" :key="card.label" class="bg-white rounded-2xl border border-slate-200 p-6 hover:shadow-lg hover:shadow-slate-200/50 transition-all duration-300">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-11 h-11 rounded-xl flex items-center justify-center" :class="card.bgClass">
                                        <component :is="card.icon" class="w-5 h-5" :class="card.iconClass" />
                                    </div>
                                    <span v-if="card.trend" class="text-xs font-medium" :class="card.trend > 0 ? 'text-emerald-600' : 'text-slate-400'">
                                        {{ card.trend > 0 ? '+' : '' }}{{ card.trend }}
                                    </span>
                                </div>
                                <p class="text-3xl font-bold text-slate-900">{{ card.value }}</p>
                                <p class="text-sm text-slate-500 mt-1">{{ card.label }}</p>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                            <div class="px-6 py-5 border-b border-slate-100">
                                <h2 class="text-lg font-bold text-slate-900">Formularios recientes</h2>
                            </div>
                            <div v-if="!dashboardData.recent_submissions?.length" class="px-6 py-12 text-center text-slate-400">
                                <DocumentIcon class="w-10 h-10 mx-auto mb-3 text-slate-300" />
                                <p>No hay formularios enviados todavía.</p>
                            </div>
                            <div v-else class="divide-y divide-slate-100">
                                <div v-for="sub in dashboardData.recent_submissions" :key="sub.id" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors">
                                    <div>
                                        <p class="font-medium text-slate-900">{{ sub.client_name }}</p>
                                        <p class="text-sm text-slate-500">{{ sub.client_email }}</p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="text-xs font-medium px-2.5 py-1 rounded-full" :class="paymentBadgeClass(sub.payment_status)">
                                            {{ sub.payment_status === 'paid' ? 'Pagado' : 'Pendiente' }}
                                        </span>
                                        <span class="text-xs text-slate-400">{{ sub.submitted_at }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </template>

                <!-- Users View -->
                <template v-if="currentView === 'users'">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                        <div>
                            <h1 class="text-2xl lg:text-3xl font-serif font-bold text-slate-900">Usuarios</h1>
                            <p class="text-slate-500 mt-1">Gestión de cuentas del sistema</p>
                        </div>
                        <button
                            v-if="userRole === 'admin'"
                            type="button"
                            @click="showCreateReviewer = true"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-900 text-white rounded-xl text-sm font-medium hover:bg-blue-900 transition-all hover:shadow-lg"
                        >
                            <PlusIcon class="w-4 h-4" />
                            Crear revisor
                        </button>
                    </div>

                    <!-- Create Reviewer Modal -->
                    <div v-if="showCreateReviewer" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4" @click.self="closeCreateReviewer">
                        <div class="max-w-md w-full bg-white rounded-2xl border border-slate-200 shadow-2xl p-8">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl font-bold text-slate-900">Crear nuevo revisor</h3>
                                <button type="button" @click="closeCreateReviewer" class="text-slate-400 hover:text-slate-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>

                            <div v-if="createReviewerError" class="mb-4 p-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
                                {{ createReviewerError }}
                            </div>

                            <form @submit.prevent="createReviewer" class="space-y-5">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nombre completo</label>
                                    <input v-model="reviewerForm.name" type="text" required class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all" placeholder="Nombre del revisor" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Correo electrónico</label>
                                    <input v-model="reviewerForm.email" type="email" required class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all" placeholder="revisor@legalflow.com" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Contraseña</label>
                                    <input v-model="reviewerForm.password" type="password" required minlength="8" class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all" placeholder="Mínimo 8 caracteres" />
                                </div>
                                <button type="submit" :disabled="createReviewerLoading" class="w-full py-3 bg-slate-900 text-white font-bold rounded-xl hover:bg-blue-900 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span v-if="!createReviewerLoading">Crear revisor</span>
                                    <span v-else>Creando...</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Role filter tabs -->
                    <div class="flex gap-2 mb-6 overflow-x-auto pb-2">
                        <button
                            v-for="tab in userTabs"
                            :key="tab.value"
                            type="button"
                            @click="usersRoleFilter = tab.value; fetchUsers()"
                            class="px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-all"
                            :class="usersRoleFilter === tab.value
                                ? 'bg-slate-900 text-white shadow-lg'
                                : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                        >{{ tab.label }}</button>
                    </div>

                    <div v-if="usersLoading" class="flex items-center justify-center py-20">
                        <div class="w-8 h-8 border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
                    </div>

                    <div v-else class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                        <div v-if="!usersList.length" class="px-6 py-16 text-center text-slate-400">
                            <UsersIcon class="w-10 h-10 mx-auto mb-3 text-slate-300" />
                            <p>No se encontraron usuarios en esta categoría.</p>
                        </div>
                        <table v-else class="w-full">
                            <thead>
                                <tr class="border-b border-slate-100">
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Usuario</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider hidden sm:table-cell">Rol</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider hidden md:table-cell">Formularios</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider hidden lg:table-cell">Registro</th>
                                    <th v-if="userRole === 'admin'" class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="u in usersList" :key="u.id" class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-slate-900">{{ u.name }}</p>
                                        <p class="text-sm text-slate-500">{{ u.email }}</p>
                                    </td>
                                    <td class="px-6 py-4 hidden sm:table-cell">
                                        <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-full" :class="roleBadgeClass(u.role)">
                                            {{ roleLabel(u.role) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 hidden md:table-cell">
                                        <span class="text-sm text-slate-600">{{ u.submissions_count }}</span>
                                    </td>
                                    <td class="px-6 py-4 hidden lg:table-cell">
                                        <span class="text-sm text-slate-500">{{ u.created_at }}</span>
                                    </td>
                                    <td v-if="userRole === 'admin'" class="px-6 py-4 text-right">
                                        <button
                                            v-if="u.role !== 'admin'"
                                            type="button"
                                            @click="confirmDeleteUser(u)"
                                            class="text-sm text-red-500 hover:text-red-700 font-medium transition-colors"
                                        >Eliminar</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div v-if="usersPagination.last_page > 1" class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
                            <p class="text-sm text-slate-500">Página {{ usersPagination.current_page }} de {{ usersPagination.last_page }}</p>
                            <div class="flex gap-2">
                                <button type="button" @click="fetchUsers(usersPagination.current_page - 1)" :disabled="usersPagination.current_page <= 1" class="px-3 py-1.5 text-sm bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">Anterior</button>
                                <button type="button" @click="fetchUsers(usersPagination.current_page + 1)" :disabled="usersPagination.current_page >= usersPagination.last_page" class="px-3 py-1.5 text-sm bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">Siguiente</button>
                            </div>
                        </div>
                    </div>

                    <!-- Delete Confirmation Modal -->
                    <div v-if="userToDelete" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4" @click.self="userToDelete = null">
                        <div class="max-w-sm w-full bg-white rounded-2xl border border-slate-200 shadow-2xl p-8 text-center">
                            <div class="w-14 h-14 mx-auto mb-4 bg-red-100 rounded-full flex items-center justify-center">
                                <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-2">Eliminar usuario</h3>
                            <p class="text-sm text-slate-500 mb-6">¿Estás seguro de eliminar a <strong>{{ userToDelete.name }}</strong>? Esta acción no se puede deshacer.</p>
                            <div class="flex gap-3">
                                <button type="button" @click="userToDelete = null" class="flex-1 py-2.5 border border-slate-300 text-slate-700 rounded-xl font-medium hover:bg-slate-50 transition-colors">Cancelar</button>
                                <button type="button" @click="deleteUser" :disabled="deleteUserLoading" class="flex-1 py-2.5 bg-red-600 text-white rounded-xl font-medium hover:bg-red-700 transition-colors disabled:opacity-50">
                                    {{ deleteUserLoading ? 'Eliminando...' : 'Eliminar' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Submissions View -->
                <template v-if="currentView === 'submissions'">
                    <div class="mb-8">
                        <h1 class="text-2xl lg:text-3xl font-serif font-bold text-slate-900">Formularios enviados</h1>
                        <p class="text-slate-500 mt-1">Formularios de constitución de los clientes</p>
                    </div>

                    <!-- Filters -->
                    <div class="flex flex-wrap gap-3 mb-6">
                        <input
                            v-model="submissionsSearch"
                            type="text"
                            placeholder="Buscar por nombre o correo..."
                            class="px-4 py-2.5 border border-slate-300 rounded-xl text-sm text-slate-900 w-64 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                            @input="debouncedFetchSubmissions"
                        />
                        <select v-model="submissionsPaymentFilter" @change="fetchSubmissions()" class="px-4 py-2.5 border border-slate-300 rounded-xl text-sm text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                            <option value="">Todos los pagos</option>
                            <option value="paid">Pagado</option>
                            <option value="pending">Pendiente</option>
                        </select>
                        <select v-model="submissionsReviewFilter" @change="fetchSubmissions()" class="px-4 py-2.5 border border-slate-300 rounded-xl text-sm text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                            <option value="">Todos los estados</option>
                            <option value="pending">Pendiente de revisión</option>
                            <option value="in_review">En revisión</option>
                            <option value="completed">Completado</option>
                        </select>
                    </div>

                    <div v-if="submissionsLoading" class="flex items-center justify-center py-20">
                        <div class="w-8 h-8 border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
                    </div>

                    <div v-else class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                        <div v-if="!submissionsList.length" class="px-6 py-16 text-center text-slate-400">
                            <DocumentIcon class="w-10 h-10 mx-auto mb-3 text-slate-300" />
                            <p>No hay formularios que coincidan con los filtros.</p>
                        </div>
                        <table v-else class="w-full">
                            <thead>
                                <tr class="border-b border-slate-100">
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Cliente</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider hidden md:table-cell">Nombres propuestos</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Pago</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider hidden sm:table-cell">Revisión</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider hidden lg:table-cell">Fecha</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Detalle</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="sub in submissionsList" :key="sub.id" class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-slate-900">{{ sub.client_name }}</p>
                                        <p class="text-sm text-slate-500">{{ sub.client_email }}</p>
                                    </td>
                                    <td class="px-6 py-4 hidden md:table-cell">
                                        <div class="flex flex-wrap gap-1">
                                            <span v-for="name in sub.company_names" :key="name" class="text-xs bg-slate-100 text-slate-600 px-2 py-0.5 rounded-lg">{{ name }}</span>
                                            <span v-if="!sub.company_names?.length" class="text-xs text-slate-400">Sin datos</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-xs font-medium px-2.5 py-1 rounded-full" :class="paymentBadgeClass(sub.payment_status)">
                                            {{ sub.payment_status === 'paid' ? 'Pagado' : 'Pendiente' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 hidden sm:table-cell">
                                        <span class="text-xs font-medium px-2.5 py-1 rounded-full" :class="reviewBadgeClass(sub.review_status)">
                                            {{ reviewLabel(sub.review_status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 hidden lg:table-cell">
                                        <span class="text-sm text-slate-500">{{ sub.submitted_at || sub.created_at }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button" @click="openSubmissionDetail(sub.id)" class="text-sm text-blue-600 hover:text-blue-800 font-medium transition-colors">Ver</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div v-if="submissionsPagination.last_page > 1" class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
                            <p class="text-sm text-slate-500">Página {{ submissionsPagination.current_page }} de {{ submissionsPagination.last_page }}</p>
                            <div class="flex gap-2">
                                <button type="button" @click="fetchSubmissions(submissionsPagination.current_page - 1)" :disabled="submissionsPagination.current_page <= 1" class="px-3 py-1.5 text-sm bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">Anterior</button>
                                <button type="button" @click="fetchSubmissions(submissionsPagination.current_page + 1)" :disabled="submissionsPagination.current_page >= submissionsPagination.last_page" class="px-3 py-1.5 text-sm bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">Siguiente</button>
                            </div>
                        </div>
                    </div>

                    <!-- Submission Detail Modal -->
                    <div v-if="selectedSubmission" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4" @click.self="selectedSubmission = null">
                        <div class="max-w-3xl w-full bg-white rounded-2xl border border-slate-200 shadow-2xl max-h-[90vh] flex flex-col">
                            <div class="flex items-center justify-between px-8 py-5 border-b border-slate-100 shrink-0">
                                <div>
                                    <h3 class="text-xl font-bold text-slate-900">Detalle del formulario</h3>
                                    <p class="text-sm text-slate-500">ID: #{{ selectedSubmission.id }}</p>
                                </div>
                                <button type="button" @click="selectedSubmission = null" class="text-slate-400 hover:text-slate-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>

                            <div class="flex-1 overflow-y-auto px-8 py-6 space-y-6">
                                <!-- Client info -->
                                <div class="bg-slate-50 rounded-xl p-5">
                                    <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-3">Datos del cliente</h4>
                                    <div class="grid sm:grid-cols-2 gap-3 text-sm">
                                        <div><span class="text-slate-500">Nombre:</span> <span class="font-medium text-slate-900">{{ selectedSubmission.client?.name }}</span></div>
                                        <div><span class="text-slate-500">Email:</span> <span class="font-medium text-slate-900">{{ selectedSubmission.client?.email }}</span></div>
                                        <div><span class="text-slate-500">Registrado:</span> <span class="text-slate-700">{{ selectedSubmission.client?.registered_at }}</span></div>
                                        <div><span class="text-slate-500">Enviado:</span> <span class="text-slate-700">{{ selectedSubmission.submitted_at }}</span></div>
                                    </div>
                                </div>

                                <!-- Status controls -->
                                <div class="bg-slate-50 rounded-xl p-5">
                                    <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-3">Estado</h4>
                                    <div class="grid sm:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-slate-600 mb-1">Estado de pago</label>
                                            <select
                                                :value="selectedSubmission.payment_status"
                                                @change="updateSubmissionField(selectedSubmission.id, 'payment_status', $event.target.value)"
                                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500"
                                            >
                                                <option value="pending">Pendiente de pago</option>
                                                <option value="paid">Pagado</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-slate-600 mb-1">Estado de revisión</label>
                                            <select
                                                :value="selectedSubmission.review_status"
                                                @change="updateSubmissionField(selectedSubmission.id, 'review_status', $event.target.value)"
                                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500"
                                            >
                                                <option value="pending">Pendiente</option>
                                                <option value="in_review">En revisión</option>
                                                <option value="completed">Completado</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <label class="block text-sm font-medium text-slate-600 mb-1">Notas internas</label>
                                        <textarea
                                            :value="selectedSubmission.admin_notes || ''"
                                            @blur="updateSubmissionField(selectedSubmission.id, 'admin_notes', $event.target.value)"
                                            rows="3"
                                            placeholder="Agregar notas sobre este formulario..."
                                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500 resize-none"
                                        ></textarea>
                                    </div>
                                </div>

                                <!-- Form data sections -->
                                <div v-if="selectedSubmission.form_data" class="space-y-4">
                                    <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Datos del formulario</h4>

                                    <div class="bg-slate-50 rounded-xl p-5">
                                        <h5 class="text-sm font-bold text-slate-700 mb-3">Información de la empresa</h5>
                                        <div class="grid sm:grid-cols-2 gap-3 text-sm">
                                            <div v-if="selectedSubmission.form_data.nombre1"><span class="text-slate-500">Nombre 1:</span> <span class="font-medium text-slate-900">{{ selectedSubmission.form_data.nombre1 }}</span></div>
                                            <div v-if="selectedSubmission.form_data.nombre2"><span class="text-slate-500">Nombre 2:</span> <span class="font-medium text-slate-900">{{ selectedSubmission.form_data.nombre2 }}</span></div>
                                            <div v-if="selectedSubmission.form_data.nombre3"><span class="text-slate-500">Nombre 3:</span> <span class="font-medium text-slate-900">{{ selectedSubmission.form_data.nombre3 }}</span></div>
                                            <div v-if="selectedSubmission.form_data.tipoSociedad"><span class="text-slate-500">Tipo de sociedad:</span> <span class="font-medium text-slate-900">{{ selectedSubmission.form_data.tipoSociedad }}</span></div>
                                            <div v-if="selectedSubmission.form_data.domicilio"><span class="text-slate-500">Domicilio:</span> <span class="font-medium text-slate-900">{{ selectedSubmission.form_data.domicilio }}</span></div>
                                            <div v-if="selectedSubmission.form_data.duracion"><span class="text-slate-500">Duración:</span> <span class="font-medium text-slate-900">{{ selectedSubmission.form_data.duracion }}</span></div>
                                            <div v-if="selectedSubmission.form_data.capitalTotal"><span class="text-slate-500">Capital total:</span> <span class="font-medium text-slate-900">${{ Number(selectedSubmission.form_data.capitalTotal).toLocaleString() }}</span></div>
                                            <div v-if="selectedSubmission.form_data.actividadPrincipal"><span class="text-slate-500">Actividad principal:</span> <span class="font-medium text-slate-900">{{ selectedSubmission.form_data.actividadPrincipal }}</span></div>
                                        </div>
                                        <div v-if="selectedSubmission.form_data.objetoSocial" class="mt-3">
                                            <span class="text-sm text-slate-500">Objeto social:</span>
                                            <p class="text-sm text-slate-900 mt-1 bg-white rounded-lg p-3 border border-slate-200">{{ selectedSubmission.form_data.objetoSocial }}</p>
                                        </div>
                                    </div>

                                    <div v-if="selectedSubmission.form_data.socios?.length" class="bg-slate-50 rounded-xl p-5">
                                        <h5 class="text-sm font-bold text-slate-700 mb-3">Socios ({{ selectedSubmission.form_data.socios.length }})</h5>
                                        <div class="space-y-3">
                                            <div v-for="(socio, idx) in selectedSubmission.form_data.socios" :key="idx" class="bg-white rounded-lg p-3 border border-slate-200 text-sm">
                                                <p class="font-medium text-slate-900 mb-1">Socio {{ idx + 1 }}: {{ socio.nombre || 'Sin nombre' }}</p>
                                                <div class="grid sm:grid-cols-2 gap-1 text-slate-600">
                                                    <span v-if="socio.email">Email: {{ socio.email }}</span>
                                                    <span v-if="socio.telefono">Tel: {{ socio.telefono }}</span>
                                                    <span v-if="socio.rfc">RFC: {{ socio.rfc }}</span>
                                                    <span v-if="socio.curp">CURP: {{ socio.curp }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div v-if="selectedSubmission.form_data.capitalRows?.length" class="bg-slate-50 rounded-xl p-5">
                                        <h5 class="text-sm font-bold text-slate-700 mb-3">Distribución de capital</h5>
                                        <table class="w-full text-sm">
                                            <thead>
                                                <tr class="border-b border-slate-200">
                                                    <th class="text-left py-2 text-slate-500 font-medium">Socio</th>
                                                    <th class="text-right py-2 text-slate-500 font-medium">Partes</th>
                                                    <th class="text-right py-2 text-slate-500 font-medium">Valor</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(row, idx) in selectedSubmission.form_data.capitalRows" :key="idx" class="border-b border-slate-100">
                                                    <td class="py-2 text-slate-900">{{ row.nombre }}</td>
                                                    <td class="py-2 text-right text-slate-700">{{ row.partes }}</td>
                                                    <td class="py-2 text-right text-slate-700">${{ Number(row.valor || 0).toLocaleString() }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </main>
    </div>
</template>

<script setup>
import { computed, h, onMounted, ref } from 'vue';

const props = defineProps({
    userName: { type: String, default: '' },
    userEmail: { type: String, default: '' },
    userRole: { type: String, default: 'reviewer' },
});

const DashboardIcon = { render: () => h('svg', { fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24', 'stroke-width': '1.5' }, [h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', d: 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z' })])};
const UsersIcon = { render: () => h('svg', { fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24', 'stroke-width': '1.5' }, [h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', d: 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z' })])};
const DocumentIcon = { render: () => h('svg', { fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24', 'stroke-width': '1.5' }, [h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', d: 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z' })])};
const LogoutIcon = { render: () => h('svg', { fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24', 'stroke-width': '1.5' }, [h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', d: 'M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9' })])};
const PlusIcon = { render: () => h('svg', { fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24', 'stroke-width': '2' }, [h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', d: 'M12 4.5v15m7.5-7.5h-15' })])};
const MoneyIcon = { render: () => h('svg', { fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24', 'stroke-width': '1.5' }, [h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', d: 'M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z' })])};
const CheckIcon = { render: () => h('svg', { fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24', 'stroke-width': '1.5' }, [h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', d: 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z' })])};
const ClockIcon = { render: () => h('svg', { fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24', 'stroke-width': '1.5' }, [h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', d: 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z' })])};

const currentView = ref('dashboard');
const mobileMenuOpen = ref(false);

const navItems = computed(() => {
    const items = [
        { key: 'dashboard', label: 'Panel de control', icon: DashboardIcon, badge: null },
        { key: 'submissions', label: 'Formularios', icon: DocumentIcon, badge: dashboardData.value.stats?.pending_review || null },
    ];
    if (props.userRole === 'admin') {
        items.splice(1, 0, { key: 'users', label: 'Usuarios', icon: UsersIcon, badge: null });
    }
    return items;
});

const userTabs = [
    { value: 'all', label: 'Todos' },
    { value: 'reviewer', label: 'Revisores' },
    { value: 'user', label: 'Clientes' },
];

// Dashboard
const dashboardLoading = ref(true);
const dashboardData = ref({ stats: {}, recent_submissions: [] });

const statsCards = computed(() => {
    const s = dashboardData.value.stats || {};
    return [
        { label: 'Clientes registrados', value: s.total_clients || 0, icon: UsersIcon, bgClass: 'bg-blue-100', iconClass: 'text-blue-600' },
        { label: 'Formularios enviados', value: s.total_submissions || 0, icon: DocumentIcon, bgClass: 'bg-slate-100', iconClass: 'text-slate-600' },
        { label: 'Pagados', value: s.paid_submissions || 0, icon: MoneyIcon, bgClass: 'bg-emerald-100', iconClass: 'text-emerald-600' },
        { label: 'Pendientes de revisión', value: s.pending_review || 0, icon: ClockIcon, bgClass: 'bg-amber-100', iconClass: 'text-amber-600' },
    ];
});

// Users
const usersLoading = ref(false);
const usersList = ref([]);
const usersRoleFilter = ref('all');
const usersPagination = ref({ current_page: 1, last_page: 1 });
const showCreateReviewer = ref(false);
const reviewerForm = ref({ name: '', email: '', password: '' });
const createReviewerLoading = ref(false);
const createReviewerError = ref('');
const userToDelete = ref(null);
const deleteUserLoading = ref(false);

// Submissions
const submissionsLoading = ref(false);
const submissionsList = ref([]);
const submissionsSearch = ref('');
const submissionsPaymentFilter = ref('');
const submissionsReviewFilter = ref('');
const submissionsPagination = ref({ current_page: 1, last_page: 1 });
const selectedSubmission = ref(null);

let debounceTimer = null;

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content || '';
}

function apiHeaders() {
    return {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': getCsrfToken(),
    };
}

async function fetchDashboard() {
    dashboardLoading.value = true;
    try {
        const res = await fetch('/admin/api/dashboard', { headers: apiHeaders() });
        if (!res.ok) throw new Error();
        dashboardData.value = await res.json();
    } catch {
        dashboardData.value = { stats: {}, recent_submissions: [] };
    } finally {
        dashboardLoading.value = false;
    }
}

async function fetchUsers(page = 1) {
    usersLoading.value = true;
    try {
        const params = new URLSearchParams({ role: usersRoleFilter.value, page: String(page) });
        const res = await fetch(`/admin/api/users?${params}`, { headers: apiHeaders() });
        if (!res.ok) throw new Error();
        const data = await res.json();
        usersList.value = data.data || [];
        usersPagination.value = { current_page: data.current_page, last_page: data.last_page };
    } catch {
        usersList.value = [];
    } finally {
        usersLoading.value = false;
    }
}

async function createReviewer() {
    createReviewerLoading.value = true;
    createReviewerError.value = '';
    try {
        const res = await fetch('/admin/api/users', {
            method: 'POST',
            headers: apiHeaders(),
            body: JSON.stringify(reviewerForm.value),
        });
        const data = await res.json();
        if (!res.ok) {
            createReviewerError.value = data.message || Object.values(data.errors || {}).flat()[0] || 'Error al crear revisor.';
            return;
        }
        closeCreateReviewer();
        fetchUsers();
        fetchDashboard();
    } catch {
        createReviewerError.value = 'Error de conexión.';
    } finally {
        createReviewerLoading.value = false;
    }
}

function closeCreateReviewer() {
    showCreateReviewer.value = false;
    reviewerForm.value = { name: '', email: '', password: '' };
    createReviewerError.value = '';
}

function confirmDeleteUser(user) {
    userToDelete.value = user;
}

async function deleteUser() {
    if (!userToDelete.value) return;
    deleteUserLoading.value = true;
    try {
        const res = await fetch(`/admin/api/users/${userToDelete.value.id}`, {
            method: 'DELETE',
            headers: apiHeaders(),
        });
        if (!res.ok) {
            const data = await res.json();
            alert(data.message || 'Error al eliminar usuario.');
            return;
        }
        userToDelete.value = null;
        fetchUsers();
        fetchDashboard();
    } catch {
        alert('Error de conexión.');
    } finally {
        deleteUserLoading.value = false;
    }
}

async function fetchSubmissions(page = 1) {
    submissionsLoading.value = true;
    try {
        const params = new URLSearchParams({ page: String(page) });
        if (submissionsSearch.value) params.set('search', submissionsSearch.value);
        if (submissionsPaymentFilter.value) params.set('payment_status', submissionsPaymentFilter.value);
        if (submissionsReviewFilter.value) params.set('review_status', submissionsReviewFilter.value);

        const res = await fetch(`/admin/api/submissions?${params}`, { headers: apiHeaders() });
        if (!res.ok) throw new Error();
        const data = await res.json();
        submissionsList.value = data.data || [];
        submissionsPagination.value = { current_page: data.current_page, last_page: data.last_page };
    } catch {
        submissionsList.value = [];
    } finally {
        submissionsLoading.value = false;
    }
}

function debouncedFetchSubmissions() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => fetchSubmissions(), 400);
}

async function openSubmissionDetail(id) {
    try {
        const res = await fetch(`/admin/api/submissions/${id}`, { headers: apiHeaders() });
        if (!res.ok) throw new Error();
        selectedSubmission.value = await res.json();
    } catch {
        alert('Error al cargar el detalle.');
    }
}

async function updateSubmissionField(id, field, value) {
    try {
        const res = await fetch(`/admin/api/submissions/${id}`, {
            method: 'PATCH',
            headers: apiHeaders(),
            body: JSON.stringify({ [field]: value }),
        });
        if (!res.ok) throw new Error();
        if (selectedSubmission.value && selectedSubmission.value.id === id) {
            selectedSubmission.value[field] = value;
        }
        fetchSubmissions(submissionsPagination.value.current_page);
        fetchDashboard();
    } catch {
        alert('Error al actualizar.');
    }
}

async function handleLogout() {
    try {
        await fetch('/auth/admin/logout', {
            method: 'POST',
            headers: apiHeaders(),
            body: JSON.stringify({}),
        });
    } catch { /* proceed to redirect */ }
    window.location.href = '/';
}

function paymentBadgeClass(status) {
    return status === 'paid'
        ? 'bg-emerald-100 text-emerald-700'
        : 'bg-amber-100 text-amber-700';
}

function reviewBadgeClass(status) {
    if (status === 'completed') return 'bg-emerald-100 text-emerald-700';
    if (status === 'in_review') return 'bg-blue-100 text-blue-700';
    return 'bg-slate-100 text-slate-600';
}

function reviewLabel(status) {
    if (status === 'completed') return 'Completado';
    if (status === 'in_review') return 'En revisión';
    return 'Pendiente';
}

function roleBadgeClass(role) {
    if (role === 'admin') return 'bg-amber-100 text-amber-700';
    if (role === 'reviewer') return 'bg-blue-100 text-blue-700';
    return 'bg-slate-100 text-slate-600';
}

function roleLabel(role) {
    if (role === 'admin') return 'Admin';
    if (role === 'reviewer') return 'Revisor';
    return 'Cliente';
}

onMounted(() => {
    fetchDashboard();
    if (props.userRole === 'admin') {
        fetchUsers();
    }
    fetchSubmissions();
});
</script>
