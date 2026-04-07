<template>
    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-serif font-bold text-slate-900">Directorio de contactos</h1>
        <p class="text-slate-500 mt-1">Gestiona notarías y personal interno para el envío de correos</p>
    </div>

    <!-- Tabs -->
    <div class="flex gap-1 mb-6 bg-slate-100 rounded-xl p-1 w-fit">
        <button
            type="button"
            class="px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200"
            :class="activeTab === 'notary'
                ? 'bg-white text-slate-900 shadow-sm'
                : 'text-slate-500 hover:text-slate-700'"
            @click="activeTab = 'notary'"
        >
            Notarías
        </button>
        <button
            type="button"
            class="px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200"
            :class="activeTab === 'internal'
                ? 'bg-white text-slate-900 shadow-sm'
                : 'text-slate-500 hover:text-slate-700'"
            @click="activeTab = 'internal'"
        >
            Personal interno
        </button>
    </div>

    <!-- Add form (admin only) -->
    <div v-if="isAdmin" class="bg-white rounded-2xl border border-slate-200 p-6 mb-6">
        <h2 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-4">
            {{ activeTab === 'notary' ? 'Registrar nueva notaría' : 'Registrar personal interno' }}
        </h2>
        <form class="flex flex-wrap gap-3 items-end" @submit.prevent="createContact">
            <div class="flex-1 min-w-[180px]">
                <label class="block text-sm font-medium text-slate-600 mb-1">Nombre</label>
                <input
                    v-model="newName"
                    type="text"
                    :placeholder="activeTab === 'notary' ? 'Ej: Notaría 5 — Lic. García' : 'Ej: Yosselin López'"
                    required
                    class="w-full px-3 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                />
            </div>
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-slate-600 mb-1">Correo electrónico</label>
                <input
                    v-model="newEmail"
                    type="email"
                    :placeholder="activeTab === 'notary' ? 'notaria5@ejemplo.com' : 'yosselin@legalflow.mx'"
                    required
                    class="w-full px-3 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                />
            </div>
            <button
                type="submit"
                class="shrink-0 px-5 py-2.5 rounded-xl text-sm font-semibold bg-slate-900 text-white hover:bg-blue-900 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                :disabled="creating"
            >
                {{ creating ? 'Registrando…' : 'Registrar' }}
            </button>
        </form>
        <p v-if="createError" class="mt-2 text-sm text-rose-600">{{ createError }}</p>
    </div>

    <!-- List -->
    <div v-if="loading" class="flex items-center justify-center py-20">
        <div class="w-8 h-8 border-4 border-slate-200 border-t-amber-500 rounded-full animate-spin"></div>
    </div>

    <div v-else class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div v-if="!filteredContacts.length" class="px-6 py-16 text-center text-slate-400">
            <NotaryIcon class="w-10 h-10 mx-auto mb-3 text-slate-300" />
            <p>{{ activeTab === 'notary' ? 'No hay notarías registradas.' : 'No hay personal interno registrado.' }}</p>
        </div>
        <table v-else class="w-full">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Correo</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider hidden sm:table-cell">Estado</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider hidden md:table-cell">Registrado</th>
                    <th v-if="isAdmin" class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <tr v-for="contact in filteredContacts" :key="contact.id" class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4">
                        <template v-if="editingId === contact.id">
                            <input
                                v-model="editName"
                                type="text"
                                class="w-full px-2 py-1.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-amber-500"
                            />
                        </template>
                        <span v-else class="font-medium text-slate-900">{{ contact.name }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <template v-if="editingId === contact.id">
                            <input
                                v-model="editEmail"
                                type="email"
                                class="w-full px-2 py-1.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-amber-500"
                            />
                        </template>
                        <span v-else class="text-sm text-slate-600">{{ contact.email }}</span>
                    </td>
                    <td class="px-6 py-4 hidden sm:table-cell">
                        <button
                            v-if="isAdmin"
                            type="button"
                            class="text-xs font-medium px-2.5 py-1 rounded-full transition-colors cursor-pointer"
                            :class="contact.active ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-slate-100 text-slate-500 hover:bg-slate-200'"
                            @click="toggleActive(contact)"
                        >
                            {{ contact.active ? 'Activo' : 'Inactivo' }}
                        </button>
                        <span
                            v-else
                            class="text-xs font-medium px-2.5 py-1 rounded-full"
                            :class="contact.active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500'"
                        >
                            {{ contact.active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 hidden md:table-cell">
                        <span class="text-sm text-slate-500">{{ contact.created_at }}</span>
                    </td>
                    <td v-if="isAdmin" class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <template v-if="editingId === contact.id">
                                <button
                                    type="button"
                                    class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-amber-500 text-slate-900 hover:bg-amber-400 transition-colors disabled:opacity-50"
                                    :disabled="saving"
                                    @click="saveEdit(contact)"
                                >
                                    {{ saving ? 'Guardando…' : 'Guardar' }}
                                </button>
                                <button
                                    type="button"
                                    class="px-3 py-1.5 text-xs font-medium rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors"
                                    @click="cancelEdit"
                                >
                                    Cancelar
                                </button>
                            </template>
                            <template v-else>
                                <button
                                    type="button"
                                    class="px-3 py-1.5 text-xs font-medium rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors"
                                    @click="startEdit(contact)"
                                >
                                    Editar
                                </button>
                                <button
                                    type="button"
                                    class="px-3 py-1.5 text-xs font-medium rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 transition-colors"
                                    @click="confirmDelete(contact)"
                                >
                                    Eliminar
                                </button>
                            </template>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { apiHeaders } from '../../composables/useAuth';
import { NotaryIcon } from '../../constants/adminIcons';

const props = defineProps({
    isAdmin: { type: Boolean, default: false },
});

const emit = defineEmits(['data-changed']);

const activeTab = ref('notary');
const loading = ref(false);
const allContacts = ref([]);
const newName = ref('');
const newEmail = ref('');
const creating = ref(false);
const createError = ref('');

const editingId = ref(null);
const editName = ref('');
const editEmail = ref('');
const saving = ref(false);

const filteredContacts = computed(() =>
    allContacts.value.filter(c => c.type === activeTab.value),
);

async function fetchContacts() {
    loading.value = true;
    try {
        const res = await fetch('/admin/api/notaries', { headers: apiHeaders() });
        if (!res.ok) throw new Error();
        const data = await res.json();
        allContacts.value = data.notaries || [];
    } catch {
        allContacts.value = [];
    } finally {
        loading.value = false;
    }
}

async function createContact() {
    if (!newName.value.trim() || !newEmail.value.trim() || creating.value) return;
    creating.value = true;
    createError.value = '';

    try {
        const res = await fetch('/admin/api/notaries', {
            method: 'POST',
            headers: apiHeaders(),
            body: JSON.stringify({
                name: newName.value.trim(),
                email: newEmail.value.trim(),
                type: activeTab.value,
            }),
        });
        const data = await res.json();

        if (!res.ok) {
            createError.value = data.message || Object.values(data.errors || {}).flat().join(' ') || 'Error al registrar.';
            return;
        }

        newName.value = '';
        newEmail.value = '';
        fetchContacts();
        emit('data-changed');
    } catch {
        createError.value = 'Error de conexión.';
    } finally {
        creating.value = false;
    }
}

function startEdit(contact) {
    editingId.value = contact.id;
    editName.value = contact.name;
    editEmail.value = contact.email;
}

function cancelEdit() {
    editingId.value = null;
}

async function saveEdit(contact) {
    if (saving.value) return;
    saving.value = true;
    try {
        const res = await fetch(`/admin/api/notaries/${contact.id}`, {
            method: 'PATCH',
            headers: apiHeaders(),
            body: JSON.stringify({ name: editName.value.trim(), email: editEmail.value.trim() }),
        });
        if (!res.ok) {
            const data = await res.json();
            alert(data.message || 'Error al actualizar.');
            return;
        }
        editingId.value = null;
        fetchContacts();
        emit('data-changed');
    } catch {
        alert('Error de conexión.');
    } finally {
        saving.value = false;
    }
}

async function toggleActive(contact) {
    try {
        const res = await fetch(`/admin/api/notaries/${contact.id}`, {
            method: 'PATCH',
            headers: apiHeaders(),
            body: JSON.stringify({ active: !contact.active }),
        });
        if (!res.ok) throw new Error();
        contact.active = !contact.active;
        emit('data-changed');
    } catch {
        alert('Error al cambiar estado.');
    }
}

async function confirmDelete(contact) {
    const label = contact.type === 'internal' ? 'contacto interno' : 'notaría';
    if (!window.confirm(`¿Eliminar ${label} "${contact.name}"? Esta acción no se puede deshacer.`)) return;

    try {
        const res = await fetch(`/admin/api/notaries/${contact.id}`, {
            method: 'DELETE',
            headers: apiHeaders(),
        });
        if (!res.ok) throw new Error();
        fetchContacts();
        emit('data-changed');
    } catch {
        alert('Error al eliminar.');
    }
}

watch(activeTab, () => {
    editingId.value = null;
    createError.value = '';
});

onMounted(fetchContacts);
</script>
