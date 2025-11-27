<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import axios from 'axios';

const location = window.location;

const props = defineProps({
    creador: Object,
});

// Estado para los links
const links = ref(props.creador.links || []);
const showLinkForm = ref(false);
const editingLink = ref(null);
const linkForm = ref({
    title: '',
    url: '',
});

// Funciones para gestionar links
const openLinkForm = (link = null) => {
    if (link) {
        editingLink.value = link;
        linkForm.value = { title: link.title, url: link.url };
    } else {
        editingLink.value = null;
        linkForm.value = { title: '', url: '' };
    }
    showLinkForm.value = true;
};

const closeLinkForm = () => {
    showLinkForm.value = false;
    editingLink.value = null;
    linkForm.value = { title: '', url: '' };
};

const saveLink = async () => {
    try {
        if (editingLink.value) {
            const response = await axios.patch(route('links.update', editingLink.value.id), linkForm.value);
            const index = links.value.findIndex(l => l.id === editingLink.value.id);
            links.value[index] = response.data;
        } else {
            const response = await axios.post(route('links.store'), linkForm.value);
            links.value.push(response.data);
        }
        closeLinkForm();
    } catch (error) {
        console.error('Error al guardar link:', error);
        alert('Error al guardar el link');
    }
};

const deleteLink = async (linkId) => {
    if (!confirm('¿Estás seguro de eliminar este link?')) return;
    
    try {
        await axios.delete(route('links.destroy', linkId));
        links.value = links.value.filter(l => l.id !== linkId);
    } catch (error) {
        console.error('Error al eliminar link:', error);
        alert('Error al eliminar el link');
    }
};

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const publicUrl = `${location.origin}/@${props.creador.slug}`;
</script>

<template>
    <Head title="Dashboard del Creador" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 sm:gap-0">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Dashboard del Creador
                </h2>
                <Link
                    :href="route('creador.edit')"
                    class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                >
                    Editar Perfil
                </Link>
            </div>
        </template>

        <div class="py-6 sm:py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">
                <!-- Información del perfil -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4 sm:p-6">
                        <div class="flex flex-col sm:flex-row items-center sm:items-center space-y-4 sm:space-y-0 sm:space-x-4">
                            <img
                                v-if="creador.avatar"
                                :src="creador.avatar"
                                :alt="creador.name"
                                class="w-20 h-20 rounded-full object-cover"
                            />
                            <div v-else class="w-20 h-20 rounded-full bg-indigo-600 flex items-center justify-center text-white text-2xl font-bold">
                                {{ creador.name.charAt(0).toUpperCase() }}
                            </div>
                            <div class="text-center sm:text-left">
                                <h3 class="text-xl sm:text-2xl font-bold text-gray-900">{{ creador.name }}</h3>
                                <p class="text-gray-600">@{{ creador.slug }}</p>
                                <a :href="publicUrl" target="_blank" class="text-sm text-indigo-600 hover:text-indigo-800">
                                    Ver página pública →
                                </a>
                            </div>
                        </div>
                        <p v-if="creador.bio" class="mt-4 text-gray-700">{{ creador.bio }}</p>
                    </div>
                </div>

                <!-- Gestión de Links -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4 sm:p-6">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Mis Links</h3>
                            <button
                                @click="openLinkForm()"
                                class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                            >
                                + Agregar Link
                            </button>
                        </div>

                        <div v-if="links.length === 0" class="text-center py-8 text-gray-500">
                            No tienes links aún. ¡Agrega tu primer link!
                        </div>

                        <div v-else class="space-y-3">
                            <div
                                v-for="link in links"
                                :key="link.id"
                                class="flex flex-col sm:flex-row items-start sm:items-center justify-between p-4 border border-gray-200 rounded-lg hover:border-indigo-300 transition gap-3"
                            >
                                <div class="flex-1 w-full sm:w-auto">
                                    <h4 class="font-medium text-gray-900">{{ link.title }}</h4>
                                    <a :href="link.url" target="_blank" class="text-sm text-indigo-600 hover:text-indigo-800 break-all">
                                        {{ link.url }}
                                    </a>
                                </div>
                                <div class="flex gap-2 w-full sm:w-auto">
                                    <button
                                        @click="openLinkForm(link)"
                                        class="flex-1 sm:flex-none px-3 py-1 text-sm text-indigo-600 hover:text-indigo-800 border border-indigo-600 rounded"
                                    >
                                        Editar
                                    </button>
                                    <button
                                        @click="deleteLink(link.id)"
                                        class="flex-1 sm:flex-none px-3 py-1 text-sm text-red-600 hover:text-red-800 border border-red-600 rounded"
                                    >
                                        Eliminar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lista de Apoyos Recibidos -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4 sm:p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Apoyos Recibidos</h3>
                        
                        <div v-if="creador.apoyos.length === 0" class="text-center py-8 text-gray-500">
                            Aún no has recibido apoyos.
                        </div>

                        <div v-else class="space-y-4">
                            <div
                                v-for="apoyo in creador.apoyos"
                                :key="apoyo.id"
                                class="border border-gray-200 rounded-lg p-4"
                            >
                                <div class="flex flex-col sm:flex-row justify-between items-start gap-2 mb-2">
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-900">{{ apoyo.supporter_name }}</h4>
                                        <p class="text-xs sm:text-sm text-gray-500">{{ formatDate(apoyo.created_at) }}</p>
                                    </div>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        ${{ apoyo.amount }}
                                    </span>
                                </div>
                                <p class="text-sm sm:text-base text-gray-700">{{ apoyo.message }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal para agregar/editar link -->
        <div v-if="showLinkForm" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeLinkForm"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form @submit.prevent="saveLink">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">
                                {{ editingLink ? 'Editar Link' : 'Agregar Nuevo Link' }}
                            </h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label for="link-title" class="block text-sm font-medium text-gray-700">
                                        Título del Link
                                    </label>
                                    <input
                                        id="link-title"
                                        v-model="linkForm.title"
                                        type="text"
                                        required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    />
                                </div>

                                <div>
                                    <label for="link-url" class="block text-sm font-medium text-gray-700">
                                        URL
                                    </label>
                                    <input
                                        id="link-url"
                                        v-model="linkForm.url"
                                        type="url"
                                        required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="https://ejemplo.com"
                                    />
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button
                                type="submit"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm"
                            >
                                {{ editingLink ? 'Actualizar' : 'Agregar' }}
                            </button>
                            <button
                                type="button"
                                @click="closeLinkForm"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
                            >
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
