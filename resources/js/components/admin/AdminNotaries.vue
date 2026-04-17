<template>
    <div class="mb-8">
        <h1 class="text-2xl lg:text-[1.9rem] font-serif font-bold text-slate-900 tracking-tight">Directorio</h1>
        <p class="text-slate-500 mt-1 text-sm">Contactos para envío de correos.</p>
    </div>

    <!-- Tabs -->
    <div class="sticky top-0 z-20 mb-6 bg-canvas-100/90 backdrop-blur-md py-3 -mx-2 px-2">
        <div class="relative flex gap-1 bg-white border border-slate-200 rounded-xl p-1 w-fit shadow-sm">
            <div
                class="absolute top-1 bottom-1 bg-midnight-900 rounded-lg transition-all duration-500 ease-[cubic-bezier(0.65,0,0.35,1)] shadow-lg shadow-midnight-900/20"
                :style="tabIndicatorStyle"
            ></div>
            <button
                type="button"
                class="relative z-10 px-5 py-2 rounded-lg text-sm font-bold transition-colors"
                :class="activeTab === 'notary' ? 'text-white' : 'text-slate-600 hover:text-slate-900'"
                @click="activeTab = 'notary'"
            >
                Notarías
            </button>
            <button
                type="button"
                class="relative z-10 px-5 py-2 rounded-lg text-sm font-bold transition-colors"
                :class="activeTab === 'internal' ? 'text-white' : 'text-slate-600 hover:text-slate-900'"
                @click="activeTab = 'internal'"
            >
                Personal interno
            </button>
        </div>
    </div>

    <!-- Add form -->
    <div v-if="isAdmin" class="bg-white rounded-2xl border border-slate-200 p-6 mb-6 shadow-sm">
        <h2 class="text-xs font-bold text-slate-500 uppercase tracking-[0.15em] mb-4">
            {{ activeTab === 'notary' ? 'Registrar nueva notaría' : 'Registrar contacto interno' }}
        </h2>
        <form class="flex flex-wrap gap-3 items-end" @submit.prevent="createContact">
            <div class="flex-1 min-w-[180px]">
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Nombre</label>
                <input
                    v-model="newName"
                    type="text"
                    :placeholder="activeTab === 'notary' ? 'Ej: Notaría 5 — Lic. García' : 'Ej: Yosselin López'"
                    required
                    class="notary-input"
                />
            </div>
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Correo electrónico</label>
                <input
                    v-model="newEmail"
                    type="email"
                    :placeholder="activeTab === 'notary' ? 'notaria5@ejemplo.com' : 'yosselin@legalflow.mx'"
                    required
                    class="notary-input"
                />
            </div>
            <button
                type="submit"
                class="shrink-0 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold bg-gradient-to-br from-midnight-800 to-midnight-700 text-white hover:-translate-y-0.5 transition-all disabled:opacity-60 disabled:cursor-not-allowed shadow-lg shadow-midnight-700/30"
                :disabled="creating"
            >
                <Plus v-if="!creating" class="w-4 h-4" :stroke-width="2.4" />
                <span v-if="creating" class="w-4 h-4 border-2 border-white/40 border-t-white rounded-full animate-spin"></span>
                {{ creating ? 'Registrando…' : 'Registrar' }}
            </button>
        </form>
        <p v-if="createError" class="mt-2 text-sm text-rose-600">{{ createError }}</p>
    </div>

    <!-- List -->
    <div v-if="loading" class="flex items-center justify-center py-20">
        <div class="w-8 h-8 border-4 border-slate-200 border-t-gold-500 rounded-full animate-spin"></div>
    </div>

    <div v-else class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div v-if="!filteredContacts.length" class="px-6 py-16 text-center">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                <BookUser class="w-7 h-7 text-slate-400" :stroke-width="1.5" />
            </div>
            <p class="text-slate-500">{{ activeTab === 'notary' ? 'Aún no hay notarías registradas.' : 'Sin contactos internos registrados.' }}</p>
        </div>
        <table v-else class="w-full">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50/60">
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em]">Nombre</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em]">Correo</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em] hidden sm:table-cell">Estado</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em] hidden md:table-cell">Registrado</th>
                    <th v-if="isAdmin" class="px-6 py-3.5 text-right text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em]">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <tr v-for="contact in filteredContacts" :key="contact.id" class="hover:bg-gold-50/40 transition-colors">
                    <td class="px-6 py-4">
                        <template v-if="editingId === contact.id">
                            <input v-model="editName" type="text" class="w-full px-2 py-1.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-gold-400/40 focus:border-gold-400" />
                        </template>
                        <span v-else class="font-semibold text-slate-900">{{ contact.name }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <template v-if="editingId === contact.id">
                            <input v-model="editEmail" type="email" class="w-full px-2 py-1.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-gold-400/40 focus:border-gold-400" />
                        </template>
                        <span v-else class="text-sm text-slate-600">{{ contact.email }}</span>
                    </td>
                    <td class="px-6 py-4 hidden sm:table-cell">
                        <button
                            v-if="isAdmin"
                            type="button"
                            class="inline-flex items-center gap-1 text-[11px] font-bold px-2.5 py-1 rounded-full border transition-colors cursor-pointer"
                            :class="contact.active
                                ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100'
                                : 'bg-slate-50 text-slate-500 border-slate-200 hover:bg-slate-100'"
                            @click="toggleActive(contact)"
                        >
                            <span class="w-1.5 h-1.5 rounded-full" :class="contact.active ? 'bg-emerald-500' : 'bg-slate-400'"></span>
                            {{ contact.active ? 'Activo' : 'Inactivo' }}
                        </button>
                        <span
                            v-else
                            class="inline-flex items-center gap-1 text-[11px] font-bold px-2.5 py-1 rounded-full border"
                            :class="contact.active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-50 text-slate-500 border-slate-200'"
                        >
                            <span class="w-1.5 h-1.5 rounded-full" :class="contact.active ? 'bg-emerald-500' : 'bg-slate-400'"></span>
                            {{ contact.active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 hidden md:table-cell">
                        <span class="text-sm text-slate-500">{{ contact.created_at }}</span>
                    </td>
                    <td v-if="isAdmin" class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <template v-if="editingId === contact.id">
                                <button type="button" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-bold rounded-lg bg-gold-500 text-midnight-900 hover:bg-gold-400 transition-colors disabled:opacity-50" :disabled="saving" @click="saveEdit(contact)">
                                    <Check v-if="!saving" class="w-3.5 h-3.5" /> {{ saving ? 'Guardando…' : 'Guardar' }}
                                </button>
                                <button type="button" class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors" @click="cancelEdit">
                                    Cancelar
                                </button>
                            </template>
                            <template v-else>
                                <button type="button" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors" @click="startEdit(contact)">
                                    <Pencil class="w-3.5 h-3.5" /> Editar
                                </button>
                                <button type="button" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 transition-colors" @click="confirmDelete(contact)">
                                    <Trash2 class="w-3.5 h-3.5" /> Eliminar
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
import { BookUser, Check, Pencil, Plus, Trash2 } from 'lucide-vue-next';
import { computed, onMounted, ref, watch } from 'vue';
import { apiHeaders } from '../../composables/useAuth';
import { useToast } from '../../composables/useToast';

defineProps({ isAdmin: { type: Boolean, default: false } });
const emit = defineEmits(['data-changed']);
const toast = useToast();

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

const filteredContacts = computed(() => allContacts.value.filter(c => c.type === activeTab.value));

const tabIndicatorStyle = computed(() => ({
    left: activeTab.value === 'notary' ? '0.25rem' : 'calc(50% + 0.125rem)',
    width: 'calc(50% - 0.375rem)',
}));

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
            method: 'POST', headers: apiHeaders(),
            body: JSON.stringify({ name: newName.value.trim(), email: newEmail.value.trim(), type: activeTab.value }),
        });
        const data = await res.json();
        if (!res.ok) {
            createError.value = data.message || Object.values(data.errors || {}).flat().join(' ') || 'Error al registrar.';
            return;
        }
        newName.value = ''; newEmail.value = '';
        toast.success('Contacto registrado.');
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
function cancelEdit() { editingId.value = null; }

async function saveEdit(contact) {
    if (saving.value) return;
    saving.value = true;
    try {
        const res = await fetch(`/admin/api/notaries/${contact.id}`, {
            method: 'PATCH', headers: apiHeaders(),
            body: JSON.stringify({ name: editName.value.trim(), email: editEmail.value.trim() }),
        });
        if (!res.ok) {
            const data = await res.json();
            toast.error(data.message || 'Error al actualizar.');
            return;
        }
        editingId.value = null;
        toast.success('Contacto actualizado.');
        fetchContacts();
        emit('data-changed');
    } catch {
        toast.error('Error de conexión.');
    } finally {
        saving.value = false;
    }
}

async function toggleActive(contact) {
    try {
        const res = await fetch(`/admin/api/notaries/${contact.id}`, {
            method: 'PATCH', headers: apiHeaders(),
            body: JSON.stringify({ active: !contact.active }),
        });
        if (!res.ok) throw new Error();
        contact.active = !contact.active;
        emit('data-changed');
    } catch {
        toast.error('Error al cambiar el estado.');
    }
}

async function confirmDelete(contact) {
    const label = contact.type === 'internal' ? 'contacto interno' : 'notaría';
    if (!window.confirm(`¿Eliminar ${label} "${contact.name}"? Esta acción no se puede deshacer.`)) return;
    try {
        const res = await fetch(`/admin/api/notaries/${contact.id}`, {
            method: 'DELETE', headers: apiHeaders(),
        });
        if (!res.ok) throw new Error();
        toast.success('Eliminado.');
        fetchContacts();
        emit('data-changed');
    } catch {
        toast.error('Error al eliminar.');
    }
}

watch(activeTab, () => {
    editingId.value = null;
    createError.value = '';
});

onMounted(fetchContacts);
</script>

<style scoped>
.notary-input {
    width: 100%;
    padding: 0.6rem 0.85rem;
    border: 1px solid rgb(226 232 240);
    border-radius: 0.65rem;
    font-size: 0.875rem;
    color: rgb(15 23 42);
    transition: all 0.2s ease;
}
.notary-input:focus {
    outline: none;
    border-color: rgb(212 168 75);
    box-shadow: 0 0 0 3px rgba(212, 168, 75, 0.15);
}
</style>
