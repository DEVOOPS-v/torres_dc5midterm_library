<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    books: Array,
});
</script>

<template>
    <Head title="All Books" />
    
    <div class="min-h-screen bg-[#120129] text-white font-sans p-8">
        <div class="max-w-7xl mx-auto">
            <Link :href="route('welcome')" class="text-xs uppercase tracking-widest text-white/40 hover:text-[#c77dff] transition-colors mb-8 inline-block">
                &larr; Back to Home
            </Link>

            <header class="mb-12">
                <h1 class="text-5xl font-medium tracking-tight">The <span class="italic font-serif text-[#c77dff]">Vault</span></h1>
                <p class="text-white/60 mt-4 max-w-xl">Our complete collection of literature and documentation, available for borrowing.</p>
            </header>

            <div class="mb-12">
                <div class="h-[1px] w-full bg-white/10"></div>
            </div>

            <div v-if="books.length > 0" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-8">
                <div v-for="book in books" :key="book.id" class="group">
                    <div class="aspect-[3/4] bg-white/5 border border-white/10 rounded-2xl mb-4 flex items-center justify-center overflow-hidden transition-all duration-500 group-hover:border-[#c77dff]/50">
                        <svg class="w-12 h-12 text-white/20 group-hover:scale-110 transition-transform duration-500" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium">{{ book.title }}</h3>
                    <p class="text-[#c77dff] text-sm font-serif italic mb-2">{{ book.author }}</p>
                    <div class="flex justify-between items-center mt-4">
                        <span class="text-[10px] uppercase tracking-tighter text-white/40">{{ book.available_copies }} copies available</span>
                        <Link :href="route('login')" class="text-[10px] uppercase font-bold tracking-widest border border-white/20 px-4 py-2 rounded-full hover:bg-white hover:text-[#120129] transition-all">
                            Borrow
                        </Link>
                    </div>
                </div>
            </div>

            <div v-else class="text-center py-24 border border-dashed border-white/10 rounded-3xl">
                <p class="text-white/40 italic">The archives are currently empty.</p>
            </div>
        </div>
    </div>
</template>