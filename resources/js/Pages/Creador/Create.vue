<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const location = window.location;

const form = useForm({
    name: '',
    slug: '',
    bio: '',
    avatar: '',
});

const submit = () => {
    form.post(route('creador.store'));
};
</script>

<template>
    <Head title="Crear Perfil de Creador" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Crear Perfil de Creador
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
                                    Tu URL será: {{ location.origin }}/@{{ form.slug || 'tu-username' }}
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

                            <div class="flex justify-end">
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex justify-center rounded-md border border-transparent bg-indigo-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50"
                                >
                                    Crear Perfil
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
