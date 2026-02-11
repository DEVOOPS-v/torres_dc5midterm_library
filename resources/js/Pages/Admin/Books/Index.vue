<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({ books: Array });

// Access shared flash messages
const page = usePage();
const flashSuccess = computed(() => page.props.flash.message);

const destroy = (id) => {
    if (confirm('Delete this book forever?')) {
        router.delete(route('admin.books.destroy', id));
    }
};
</script>

<template>
    <Head title="Manage Books" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Book Management</h2>
                <Link :href="route('admin.books.create')" class="bg-black text-white px-4 py-2 rounded-md hover:bg-gray-800 transition">
                    + Add New Book
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <div v-if="flashSuccess" class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 flex justify-between items-center shadow-sm rounded-r-lg">
                    <span>{{ flashSuccess }}</span>
                    <button @click="page.props.flash.message = null" class="text-green-500 hover:text-green-700 font-bold">&times;</button>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border border-gray-100">
                    
                    <table v-if="books.length > 0" class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 text-gray-500 text-xs font-medium uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3 text-left">Title</th>
                                <th class="px-6 py-3 text-left">Author</th>
                                <th class="px-6 py-3 text-left">Stock</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr v-for="book in books" :key="book.id" class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ book.title }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ book.author }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ book.available_copies }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-4">
                                    <Link :href="route('admin.books.show', book.id)" class="text-green-600 hover:text-green-900">
    View
</Link>
                                    <Link :href="route('admin.books.edit', book.id)" class="text-indigo-600 hover:text-indigo-900">Edit</Link>
                                    <button @click="destroy(book.id)" class="text-red-600 hover:text-red-900">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div v-else class="py-20 text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 text-gray-400 mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900">No books yet</h3>
                        <p class="text-gray-500 max-w-sm mx-auto mt-1">Your library collection is currently empty. Start by adding your first book to the system.</p>
                        <div class="mt-6">
                            <Link :href="route('admin.books.create')" class="bg-black text-white px-6 py-2 rounded-md hover:bg-gray-800 transition">
                                Add First Book
                            </Link>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>