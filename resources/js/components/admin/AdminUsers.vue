<template>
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

<script setup>
import { onMounted, ref } from 'vue';
import { apiHeaders } from '../../composables/useAuth';
import { PlusIcon, UsersIcon } from '../../constants/adminIcons';

defineProps({
    userRole: { type: String, default: 'reviewer' },
});

const emit = defineEmits(['data-changed']);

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

const userTabs = [
    { value: 'all', label: 'Todos' },
    { value: 'reviewer', label: 'Revisores' },
    { value: 'user', label: 'Clientes' },
];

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
        emit('data-changed');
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
        emit('data-changed');
    } catch {
        alert('Error de conexión.');
    } finally {
        deleteUserLoading.value = false;
    }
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

onMounted(() => fetchUsers());
</script>
