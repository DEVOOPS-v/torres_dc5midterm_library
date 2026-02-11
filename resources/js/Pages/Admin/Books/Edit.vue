<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

const props = defineProps({ book: Object });

const form = useForm({
    title: props.book.title,
    author: props.book.author,
    category: props.book.category,
    description: props.book.description,
    available_copies: props.book.available_copies,
});

const submit = () => {
    form.put(route('admin.books.update', props.book.id));
};
</script>

<template>
    <Head :title="`Edit ${book.title}`" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Book Details</h2>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <form @submit.prevent="submit" class="bg-white p-8 shadow sm:rounded-lg space-y-6 border border-gray-200">
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Book Title</label>
                        <input v-model="form.title" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-black focus:border-black" required />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Author</label>
                            <input v-model="form.author" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-black focus:border-black" required />
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Category</label>
                            <input v-model="form.category" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-black focus:border-black" required />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">Description</label>
                        <textarea v-model="form.description" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-black focus:border-black"></textarea>
                    </div>

                    <div class="w-1/2 flex items-end space-x-4">
                        <div class="flex-1">
                            <label class="block text-sm font-bold text-gray-700">Update Stock</label>
                            <input v-model="form.available_copies" type="number" min="0" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-black focus:border-black" required />
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-4 border-t pt-6">
                        <Link :href="route('admin.books.index')" class="text-sm text-gray-600 hover:underline">Discard Changes</Link>
                        <button type="submit" :disabled="form.processing" class="bg-blue-600 text-white px-8 py-2 rounded-md hover:bg-blue-700 disabled:opacity-50 transition">
                            Save Updates
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>