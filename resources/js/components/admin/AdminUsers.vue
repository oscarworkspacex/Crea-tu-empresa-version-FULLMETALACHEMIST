<template>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl lg:text-[1.9rem] font-serif font-bold text-slate-900 tracking-tight">Usuarios</h1>
            <p class="text-slate-500 mt-1 text-sm">Cuentas del sistema.</p>
        </div>
        <button
            v-if="userRole === 'admin'"
            type="button"
            @click="showCreateReviewer = true"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-br from-midnight-800 to-midnight-700 text-white rounded-xl text-sm font-bold hover:-translate-y-0.5 transition-all shadow-lg shadow-midnight-700/30"
        >
            <Plus class="w-4 h-4" :stroke-width="2.4" />
            Crear revisor
        </button>
    </div>

    <!-- Create reviewer modal -->
    <Transition name="modal">
        <div v-if="showCreateReviewer" class="fixed inset-0 bg-midnight-900/70 backdrop-blur-sm flex items-center justify-center z-50 p-4" @click.self="closeCreateReviewer">
            <div class="max-w-md w-full bg-white rounded-3xl border border-slate-200 shadow-2xl p-7 modal-panel">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-serif font-bold text-slate-900">Crear nuevo revisor</h3>
                    <button type="button" @click="closeCreateReviewer" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors">
                        <X class="w-4 h-4" :stroke-width="2.4" />
                    </button>
                </div>
                <div v-if="createReviewerError" class="mb-4 p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-sm text-rose-700 flex gap-2">
                    <AlertCircle class="w-4 h-4 flex-shrink-0 mt-0.5" /> {{ createReviewerError }}
                </div>
                <form @submit.prevent="createReviewer" class="space-y-4">
                    <AdminField label="Nombre completo">
                        <input v-model="reviewerForm.name" type="text" required class="admin-input" placeholder="Nombre del revisor" />
                    </AdminField>
                    <AdminField label="Correo electrónico">
                        <input v-model="reviewerForm.email" type="email" required class="admin-input" placeholder="revisor@legalflow.com" />
                    </AdminField>
                    <AdminField label="Contraseña">
                        <input v-model="reviewerForm.password" type="password" required minlength="8" class="admin-input" placeholder="Mínimo 8 caracteres" />
                    </AdminField>
                    <button type="submit" :disabled="createReviewerLoading" class="w-full py-3 bg-gradient-to-br from-midnight-800 to-midnight-700 text-white font-bold rounded-xl hover:-translate-y-0.5 transition-all disabled:opacity-60 disabled:cursor-not-allowed shadow-lg shadow-midnight-700/30">
                        <span v-if="!createReviewerLoading">Crear revisor</span>
                        <span v-else class="flex items-center justify-center gap-2">
                            <span class="w-4 h-4 border-2 border-white/40 border-t-white rounded-full animate-spin"></span>
                            Creando…
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </Transition>

    <!-- Role filter tabs -->
    <div class="sticky top-0 z-20 mb-5 bg-canvas-100/90 backdrop-blur-md py-3 -mx-2 px-2">
        <div class="flex gap-2 overflow-x-auto">
            <button
                v-for="tab in userTabs"
                :key="tab.value"
                type="button"
                @click="usersRoleFilter = tab.value; fetchUsers()"
                class="px-4 py-2 rounded-xl text-sm font-bold whitespace-nowrap transition-all"
                :class="usersRoleFilter === tab.value
                    ? 'bg-midnight-900 text-white shadow-lg shadow-midnight-900/20'
                    : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50'"
            >{{ tab.label }}</button>
        </div>
    </div>

    <div v-if="usersLoading" class="flex items-center justify-center py-20">
        <div class="w-8 h-8 border-4 border-slate-200 border-t-gold-500 rounded-full animate-spin"></div>
    </div>

    <div v-else class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div v-if="!usersList.length" class="px-6 py-16 text-center">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                <Users class="w-7 h-7 text-slate-400" :stroke-width="1.5" />
            </div>
            <p class="text-slate-500">Sin usuarios en esta categoría.</p>
        </div>
        <table v-else class="w-full">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50/60">
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em]">Usuario</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em] hidden sm:table-cell">Rol</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em] hidden md:table-cell">Solicitudes</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em] hidden lg:table-cell">Registro</th>
                    <th v-if="userRole === 'admin'" class="px-6 py-3.5 text-right text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em]">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <tr v-for="u in usersList" :key="u.id" class="hover:bg-gold-50/40 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-gold-200 to-gold-100 text-midnight-900 flex items-center justify-center font-bold text-xs">
                                {{ initials(u.name) }}
                            </div>
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-900 truncate">{{ u.name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ u.email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 hidden sm:table-cell">
                        <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full border" :class="roleBadgeClass(u.role)">
                            {{ roleLabel(u.role) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 hidden md:table-cell">
                        <span class="text-sm font-semibold text-slate-700 tabular-nums">{{ u.submissions_count }}</span>
                    </td>
                    <td class="px-6 py-4 hidden lg:table-cell">
                        <span class="text-sm text-slate-500">{{ u.created_at }}</span>
                    </td>
                    <td v-if="userRole === 'admin'" class="px-6 py-4 text-right">
                        <button
                            v-if="u.role !== 'admin'"
                            type="button"
                            @click="confirmDeleteUser(u)"
                            class="inline-flex items-center gap-1 text-sm text-rose-600 hover:text-rose-800 font-semibold transition-colors"
                        >
                            <Trash2 class="w-3.5 h-3.5" /> Eliminar
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>

        <div v-if="usersPagination.last_page > 1" class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
            <p class="text-sm text-slate-500">Página {{ usersPagination.current_page }} de {{ usersPagination.last_page }}</p>
            <div class="flex gap-2">
                <button type="button" @click="fetchUsers(usersPagination.current_page - 1)" :disabled="usersPagination.current_page <= 1" class="px-3.5 py-1.5 text-sm bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 disabled:opacity-50 disabled:cursor-not-allowed transition-colors font-semibold">Anterior</button>
                <button type="button" @click="fetchUsers(usersPagination.current_page + 1)" :disabled="usersPagination.current_page >= usersPagination.last_page" class="px-3.5 py-1.5 text-sm bg-slate-900 text-white rounded-lg hover:bg-slate-800 disabled:opacity-50 disabled:cursor-not-allowed transition-colors font-semibold">Siguiente</button>
            </div>
        </div>
    </div>

    <!-- Delete confirmation modal -->
    <Transition name="modal">
        <div v-if="userToDelete" class="fixed inset-0 bg-midnight-900/70 backdrop-blur-sm flex items-center justify-center z-50 p-4" @click.self="userToDelete = null">
            <div class="max-w-sm w-full bg-white rounded-3xl border border-slate-200 shadow-2xl p-8 text-center modal-panel">
                <div class="w-14 h-14 mx-auto mb-4 bg-rose-100 rounded-2xl flex items-center justify-center">
                    <AlertTriangle class="w-7 h-7 text-rose-500" :stroke-width="1.8" />
                </div>
                <h3 class="text-lg font-serif font-bold text-slate-900 mb-2">Eliminar usuario</h3>
                <p class="text-sm text-slate-500 mb-6">¿Seguro que quieres eliminar a <strong class="text-slate-700">{{ userToDelete.name }}</strong>? Esta acción no se puede deshacer.</p>
                <div class="flex gap-3">
                    <button type="button" @click="userToDelete = null" class="flex-1 py-2.5 border border-slate-300 text-slate-700 rounded-xl font-semibold hover:bg-slate-50 transition-colors">Cancelar</button>
                    <button type="button" @click="deleteUser" :disabled="deleteUserLoading" class="flex-1 py-2.5 bg-rose-600 text-white rounded-xl font-semibold hover:bg-rose-700 transition-colors disabled:opacity-50">
                        {{ deleteUserLoading ? 'Eliminando…' : 'Eliminar' }}
                    </button>
                </div>
            </div>
        </div>
    </Transition>
</template>

<script setup>
import { AlertCircle, AlertTriangle, Plus, Trash2, Users, X } from 'lucide-vue-next';
import { h, onMounted, ref } from 'vue';
import { apiHeaders } from '../../composables/useAuth';
import { useToast } from '../../composables/useToast';

defineProps({ userRole: { type: String, default: 'reviewer' } });
const emit = defineEmits(['data-changed']);
const toast = useToast();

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
            method: 'POST', headers: apiHeaders(), body: JSON.stringify(reviewerForm.value),
        });
        const data = await res.json();
        if (!res.ok) {
            createReviewerError.value = data.message || Object.values(data.errors || {}).flat()[0] || 'Error al crear revisor.';
            return;
        }
        toast.success('Revisor creado correctamente.');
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

function confirmDeleteUser(user) { userToDelete.value = user; }

async function deleteUser() {
    if (!userToDelete.value) return;
    deleteUserLoading.value = true;
    try {
        const res = await fetch(`/admin/api/users/${userToDelete.value.id}`, {
            method: 'DELETE', headers: apiHeaders(),
        });
        if (!res.ok) {
            const data = await res.json();
            toast.error(data.message || 'Error al eliminar usuario.');
            return;
        }
        toast.success('Usuario eliminado.');
        userToDelete.value = null;
        fetchUsers();
        emit('data-changed');
    } catch {
        toast.error('Error de conexión.');
    } finally {
        deleteUserLoading.value = false;
    }
}

function roleBadgeClass(role) {
    if (role === 'admin') return 'bg-gold-50 text-gold-700 border-gold-200';
    if (role === 'reviewer') return 'bg-indigo-50 text-indigo-700 border-indigo-200';
    return 'bg-slate-50 text-slate-600 border-slate-200';
}

function roleLabel(role) {
    if (role === 'admin') return 'Admin';
    if (role === 'reviewer') return 'Revisor';
    return 'Cliente';
}

function initials(name) {
    if (!name) return '?';
    const parts = name.trim().split(/\s+/);
    const letters = parts.length >= 2 ? parts[0][0] + parts[1][0] : parts[0].slice(0, 2);
    return letters.toUpperCase();
}

const AdminField = {
    props: { label: String },
    setup(p, { slots }) {
        return () => h('div', null, [
            h('label', { class: 'block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5' }, p.label),
            slots.default?.(),
        ]);
    },
};

onMounted(() => fetchUsers());
</script>

<style scoped>
.admin-input {
    width: 100%;
    padding: 0.65rem 0.95rem;
    background: #fff;
    border: 1px solid rgb(226 232 240);
    border-radius: 0.75rem;
    color: rgb(15 23 42);
    transition: all 0.2s ease;
}
.admin-input::placeholder { color: rgb(148 163 184); }
.admin-input:focus {
    outline: none;
    border-color: rgb(212 168 75);
    box-shadow: 0 0 0 3px rgba(212, 168, 75, 0.15);
}

.modal-enter-active, .modal-leave-active { transition: opacity 0.25s ease; }
.modal-enter-from, .modal-leave-to { opacity: 0; }
.modal-enter-active .modal-panel, .modal-leave-active .modal-panel { transition: all 0.3s cubic-bezier(0.65, 0, 0.35, 1); }
.modal-enter-from .modal-panel { transform: translateY(12px) scale(0.97); opacity: 0; }
.modal-leave-to .modal-panel { transform: translateY(8px) scale(0.98); opacity: 0; }
</style>
