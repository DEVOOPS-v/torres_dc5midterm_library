<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({ book: Object });
</script>

<template>
    <Head :title="book.title" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Book Details</h2>
                <Link :href="route('admin.books.index')" class="text-gray-600 hover:underline text-sm">
                    &larr; Back to List
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 flex flex-col md:flex-row">
                    
                    <div class="md:w-1/3 bg-gray-100 flex items-center justify-center p-8 border-b md:border-b-0 md:border-r border-gray-200">
                        <div class="text-center">
                            <svg class="w-24 h-24 text-gray-300 mx-auto" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 4.804A7.994 7.994 0 002 12a7.994 7.994 0 007 7.196V4.804zM11 4.804v14.392A7.994 7.994 0 0018 12a7.994 7.994 0 00-7-7.196z" />
                            </svg>
                            <p class="mt-4 text-xs font-bold uppercase text-gray-400 tracking-widest">Book Preview</p>
                        </div>
                    </div>

                    <div class="md:w-2/3 p-8">
                        <div class="mb-4">
                            <span class="px-2 py-1 bg-black text-white text-xs font-bold rounded uppercase">
                                {{ book.category }}
                            </span>
                        </div>
                        
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ book.title }}</h1>
                        <p class="text-lg text-gray-600 mb-6 font-medium">by {{ book.author }}</p>

                        <div class="grid grid-cols-2 gap-6 mb-8 bg-gray-50 p-4 rounded-lg">
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-bold">ISBN</p>
                                <p class="text-sm font-mono">{{ book.isbn || 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-bold">Current Stock</p>
                                <p class="text-sm font-bold" :class="book.available_copies > 0 ? 'text-green-600' : 'text-red-600'">
                                    {{ book.available_copies }} copies
                                </p>
                            </div>
                        </div>

                        <div class="mb-8">
                            <p class="text-xs text-gray-500 uppercase font-bold mb-2">Description</p>
                            <p class="text-gray-700 leading-relaxed italic">
                                "{{ book.description || 'No description available for this book.' }}"
                            </p>
                        </div>

                        <div class="flex space-x-4 border-t pt-6">
                            <Link :href="route('admin.books.edit', book.id)" class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                                Edit Book
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>