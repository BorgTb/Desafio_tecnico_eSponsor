<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import axios from 'axios';

const props = defineProps({
    creador: Object,
});

// Estado del modal de apoyo
const showApoyoModal = ref(false);
const apoyoForm = ref({
    supporter_name: '',
    message: '',
    amount: 5,
});
const isSubmitting = ref(false);
const showSuccessMessage = ref(false);

const openApoyoModal = () => {
    showApoyoModal.value = true;
    showSuccessMessage.value = false;
};

const closeApoyoModal = () => {
    showApoyoModal.value = false;
    apoyoForm.value = {
        supporter_name: '',
        message: '',
        amount: 5,
    };
};

const submitApoyo = async () => {
    isSubmitting.value = true;
    try {
        await axios.post(route('apoyo.store', props.creador.slug), apoyoForm.value);
        showSuccessMessage.value = true;
        setTimeout(() => {
            closeApoyoModal();
        }, 2000);
    } catch (error) {
        console.error('Error al enviar apoyo:', error);
        alert('Error al enviar el apoyo. Por favor, intenta de nuevo.');
    } finally {
        isSubmitting.value = false;
    }
};
</script>

<template>
    <Head :title="creador.name" />

    <GuestLayout>
        <div class="min-h-screen bg-gradient-to-br from-indigo-50 to-purple-50 py-6 sm:py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto">
                <!-- Perfil del creador -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 h-24 sm:h-32"></div>
                    
                    <div class="px-4 sm:px-6 pb-6">
                        <div class="flex flex-col items-center -mt-12 sm:-mt-16">
                            <!-- Avatar -->
                            <div v-if="creador.avatar" class="w-24 h-24 sm:w-32 sm:h-32 rounded-full border-4 border-white shadow-lg overflow-hidden bg-white">
                                <img
                                    :src="creador.avatar"
                                    :alt="creador.name"
                                    class="w-full h-full object-cover"
                                />
                            </div>
                            <div v-else class="w-24 h-24 sm:w-32 sm:h-32 rounded-full border-4 border-white shadow-lg bg-indigo-600 flex items-center justify-center text-white text-3xl sm:text-4xl font-bold">
                                {{ creador.name.charAt(0).toUpperCase() }}
                            </div>

                            <!-- Nombre y slug -->
                            <h1 class="mt-4 text-2xl sm:text-3xl font-bold text-gray-900">{{ creador.name }}</h1>
                            <p class="text-gray-600 text-base sm:text-lg">@{{ creador.slug }}</p>

                            <!-- Bio -->
                            <p v-if="creador.bio" class="mt-4 text-center text-gray-700 max-w-xl">
                                {{ creador.bio }}
                            </p>

                            <!-- Botón de apoyo -->
                            <button
                                @click="openApoyoModal"
                                class="mt-6 w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 border border-transparent rounded-full font-semibold text-white text-base sm:text-lg hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200 transform hover:scale-105"
                            >
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" />
                                </svg>
                                Apoyar al Creador
                            </button>
                        </div>

                        <!-- Links -->
                        <div v-if="creador.links && creador.links.length > 0" class="mt-8 space-y-3">
                            <a
                                v-for="link in creador.links"
                                :key="link.id"
                                :href="link.url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="block w-full p-4 bg-white border-2 border-gray-200 rounded-xl text-center font-medium text-gray-900 hover:border-indigo-500 hover:bg-indigo-50 transition-all duration-200 transform hover:scale-105"
                            >
                                {{ link.title }}
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="mt-8 text-center text-gray-600">
                    <p class="text-sm">Powered by eSponsor</p>
                </div>
            </div>
        </div>

        <!-- Modal de Apoyo -->
        <div v-if="showApoyoModal" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeApoyoModal"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div v-if="showSuccessMessage" class="bg-green-50 p-8 text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100">
                            <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">¡Gracias por tu apoyo!</h3>
                        <p class="mt-2 text-sm text-gray-600">Tu mensaje ha sido enviado exitosamente.</p>
                    </div>

                    <form v-else @submit.prevent="submitApoyo">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="text-center mb-4">
                                <h3 class="text-2xl font-bold text-gray-900">
                                    Apoyar a {{ creador.name }}
                                </h3>
                                <p class="mt-1 text-sm text-gray-600">
                                    Tu apoyo significa mucho
                                </p>
                            </div>
                            
                            <div class="space-y-4">
                                <div>
                                    <label for="supporter-name" class="block text-sm font-medium text-gray-700">
                                        Tu Nombre
                                    </label>
                                    <input
                                        id="supporter-name"
                                        v-model="apoyoForm.supporter_name"
                                        type="text"
                                        required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="Ingresa tu nombre"
                                    />
                                </div>

                                <div>
                                    <label for="message" class="block text-sm font-medium text-gray-700">
                                        Mensaje
                                    </label>
                                    <textarea
                                        id="message"
                                        v-model="apoyoForm.message"
                                        rows="4"
                                        required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="Escribe un mensaje de apoyo..."
                                    ></textarea>
                                </div>

                                <div>
                                    <label for="amount" class="block text-sm font-medium text-gray-700">
                                        Monto (simbólico)
                                    </label>
                                    <div class="mt-1 relative rounded-md shadow-sm">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">$</span>
                                        </div>
                                        <input
                                            id="amount"
                                            v-model.number="apoyoForm.amount"
                                            type="number"
                                            min="1"
                                            max="100"
                                            required
                                            class="pl-7 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        />
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500">Cantidad entre $1 y $100</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button
                                type="submit"
                                :disabled="isSubmitting"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                {{ isSubmitting ? 'Enviando...' : 'Enviar Apoyo' }}
                            </button>
                            <button
                                type="button"
                                @click="closeApoyoModal"
                                :disabled="isSubmitting"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

<style scoped>
/* Animación suave para el modal */
.fade-enter-active, .fade-leave-active {
    transition: opacity 0.3s;
}
.fade-enter-from, .fade-leave-to {
    opacity: 0;
}
</style>
