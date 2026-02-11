<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    books: Array
});
</script>

<template>
    <Head title="Collection - The Library" />
    <div class="bg-[#f4f4f4] text-[#1a1a1a] min-h-screen">
        <nav class="flex justify-between p-8 uppercase tracking-widest text-xs font-bold border-b border-zinc-200">
            <Link :href="route('welcome')">Home</Link>
            <Link :href="route('about')">About</Link>
        </nav>

        <header class="p-8 mt-12">
            <span class="text-xs uppercase font-bold tracking-widest text-[#FF2D20]">Available Works</span>
            <h2 class="text-6xl font-light tracking-tighter mt-2">The Collection</h2>
        </header>

        <main class="mt-12">
            <div v-for="book in books" :key="book.id" 
                class="group relative border-b border-zinc-200 px-8 py-12 flex justify-between items-center hover:bg-black hover:text-white transition-all duration-500 cursor-pointer">
                
                <div class="flex items-baseline space-x-8">
                    <span class="text-sm font-mono opacity-50 group-hover:text-[#FF2D20]">0{{ book.id }}</span>
                    <h3 class="text-4xl md:text-7xl font-medium tracking-tight uppercase group-hover:translate-x-4 transition-transform duration-500">
                        {{ book.title }}
                    </h3>
                </div>

                <div class="hidden md:block text-right">
                    <p class="text-sm uppercase tracking-widest font-bold">{{ book.author }}</p>
                    <p class="text-xs opacity-50">{{ book.category }}</p>
                </div>

                <div class="opacity-0 group-hover:opacity-100 transition-opacity">
                    <Link 
                        :href="route('books.borrow', book.id)" 
                        method="post" as="button"
                        class="bg-[#FF2D20] text-white px-6 py-3 rounded-full text-xs uppercase font-black"
                    >
                        Borrow +
                    </Link>
                </div>
            </div>
        </main>
    </div>
</template>