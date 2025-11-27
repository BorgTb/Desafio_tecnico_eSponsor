<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const location = window.location;

const props = defineProps({
    creador: Object,
});

const form = useForm({
    name: props.creador.name,
    slug: props.creador.slug,
    bio: props.creador.bio || '',
    avatar: props.creador.avatar || '',
});

const submit = () => {
    form.patch(route('creador.update'));
};
</script>

<template>
    <Head title="Editar Perfil" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Editar Perfil de Creador
            </h2>
        </template>

        <div class="py-6 sm:py-12">
            <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-4 sm:p-6">
                        <form @submit.prevent="submit" class="space-y-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">
                                    Nombre Público
                                </label>
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required
                                />
                                <div v-if="form.errors.name" class="text-sm text-red-600 mt-1">
                                    {{ form.errors.name }}
                                </div>
                            </div>

                            <div>
                                <label for="slug" class="block text-sm font-medium text-gray-700">
                                    Slug / Username
                                </label>
                                <div class="mt-1 flex rounded-md shadow-sm">
                                    <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
                                        @
                                    </span>
                                    <input
                                        id="slug"
                                        v-model="form.slug"
                                        type="text"
                                        class="flex-1 rounded-none rounded-r-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                        required
                                    />
                                </div>
                                <p class="mt-1 text-sm text-gray-500">
                                    Tu URL será: {{ location.origin }}/@{{ form.slug }}
                                </p>
                                <div v-if="form.errors.slug" class="text-sm text-red-600 mt-1">
                                    {{ form.errors.slug }}
                                </div>
                            </div>

                            <div>
                                <label for="bio" class="block text-sm font-medium text-gray-700">
                                    Bio Corta
                                </label>
                                <textarea
                                    id="bio"
                                    v-model="form.bio"
                                    rows="3"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    placeholder="Cuéntanos sobre ti..."
                                ></textarea>
                                <div v-if="form.errors.bio" class="text-sm text-red-600 mt-1">
                                    {{ form.errors.bio }}
                                </div>
                            </div>

                            <div>
                                <label for="avatar" class="block text-sm font-medium text-gray-700">
                                    URL del Avatar
                                </label>
                                <input
                                    id="avatar"
                                    v-model="form.avatar"
                                    type="url"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    placeholder="https://ejemplo.com/avatar.jpg"
                                />
                                <div v-if="form.errors.avatar" class="text-sm text-red-600 mt-1">
                                    {{ form.errors.avatar }}
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row justify-end gap-3">
                                <a
                                    :href="route('creador.dashboard')"
                                    class="w-full sm:w-auto inline-flex justify-center rounded-md border border-gray-300 bg-white py-2 px-4 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                >
                                    Cancelar
                                </a>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="w-full sm:w-auto inline-flex justify-center rounded-md border border-transparent bg-indigo-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50"
                                >
                                    Guardar Cambios
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
