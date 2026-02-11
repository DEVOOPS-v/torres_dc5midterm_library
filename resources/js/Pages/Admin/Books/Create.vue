<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

// Access the session flash data
const page = usePage();
const flashSuccess = computed(() => page.props.flash.message);

const form = useForm({
    title: '',
    author: '',
    category: '',
    description: '',
    available_copies: 1,
});

const submit = () => {
    form.post(route('admin.books.store'), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head title="Create Book" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Add New Book</h2>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                
                <transition name="fade">
                    <div v-if="flashSuccess" class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-r-lg shadow-sm flex items-center justify-between">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <p class="text-green-700 font-medium">{{ flashSuccess }}</p>
                        </div>
                        <Link :href="route('admin.books.index')" class="text-xs font-bold uppercase tracking-widest text-green-800 hover:underline">
                            View List →
                        </Link>
                    </div>
                </transition>

                <form @submit.prevent="submit" class="bg-white p-8 shadow sm:rounded-lg space-y-6 border border-gray-200">
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Book Title</label>
                            <input v-model="form.title" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-black focus:border-black" placeholder="e.g. The Great Gatsby" required />
                            <p v-if="form.errors.title" class="text-red-500 text-xs mt-1">{{ form.errors.title }}</p>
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
                            <textarea v-model="form.description" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-black focus:border-black" placeholder="Brief summary of the book..."></textarea>
                        </div>

                        <div class="w-1/3">
                            <label class="block text-sm font-bold text-gray-700">Initial Stock</label>
                            <input v-model="form.available_copies" type="number" min="0" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-black focus:border-black" required />
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-4 border-t pt-6">
                        <Link :href="route('admin.books.index')" class="text-sm text-gray-600 hover:underline">Cancel</Link>
                        <button type="submit" :disabled="form.processing" class="bg-black text-white px-8 py-2 rounded-md hover:bg-gray-800 disabled:opacity-50 transition">
                            Create Book
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.5s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>