<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

// Animation state
const isVisible = ref(false);

onMounted(() => {
    setTimeout(() => {
        isVisible.value = true;
    }, 50);
});
</script>

<template>
    <Head title="About - Larabry" />
    
    <div class="min-h-screen bg-[#120129] text-white selection:bg-[#9d4edd] selection:text-white font-sans overflow-x-hidden relative">
        
        <div class="fixed top-0 right-1/4 w-[600px] h-[600px] bg-[#5a189a] blur-[180px] rounded-full opacity-10 pointer-events-none z-0"></div>

        <header 
            class="max-w-7xl mx-auto px-6 py-8 flex justify-between items-center relative z-20 transition-all duration-1000 ease-[cubic-bezier(0.16,1,0.3,1)]"
            :class="[isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 -translate-y-4']"
        >
            <Link :href="route('welcome')" class="text-xl font-bold tracking-tighter border-b-2 border-white pb-1 hover:border-[#c77dff] transition-all">
                Larabry
            </Link>

            <nav class="hidden md:flex items-center space-x-8 text-sm font-medium uppercase tracking-widest">
                <Link :href="route('welcome')" class="hover:text-[#c77dff] transition-colors">Books</Link>
                <Link :href="route('about')" class="text-[#c77dff] transition-colors">About</Link>
                
                <div class="flex items-center ml-4">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('dashboard')"
                        class="border border-white/30 rounded-full px-6 py-2 hover:bg-white hover:text-[#120129] transition-all duration-300"
                    >
                        Dashboard
                    </Link>

                    <template v-else>
                        <Link :href="route('login')" class="mr-6 hover:text-[#c77dff] transition-colors">Log in</Link>
                        <Link
                            v-if="true" 
                            :href="route('register')"
                            class="border border-white/30 rounded-full px-6 py-2 hover:bg-white hover:text-[#120129] transition-all duration-300 uppercase text-[10px]"
                        >
                            Let's Get Started
                        </Link>
                    </template>
                </div>
            </nav>
        </header>

        <main class="max-w-7xl mx-auto px-8 pb-24 relative z-10">
            <section class="mt-20 mb-32">
                <h1 
                    class="text-[12vw] leading-[0.85] font-medium tracking-tighter transition-all duration-1000 delay-300 ease-[cubic-bezier(0.16,1,0.3,1)]"
                    :class="[isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-20']"
                >
                    The New <br /> 
                    <span class="italic font-serif text-[#c77dff]">Standard</span>
                    <span class="text-[#9d4edd]">.</span>
                </h1>
            </section>

            <div class="grid grid-cols-12 gap-8">
                <div 
                    class="col-span-12 md:col-span-7 transition-all duration-1000 delay-500"
                    :class="[isVisible ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-10']"
                >
                    <p class="text-3xl md:text-5xl leading-[1.1] font-light border-l border-white/10 pl-8 md:pl-12">
                        We don't just store books; we <span class="text-white/40">curate experiences.</span> Our library is a digital monolith dedicated to high-fidelity knowledge.
                    </p>
                </div>

                <div 
                    class="col-span-12 md:col-span-4 md:col-start-9 space-y-16 mt-16 md:mt-0 transition-all duration-1000 delay-700"
                    :class="[isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10']"
                >
                    <div>
                        <h3 class="uppercase text-[10px] font-bold text-[#c77dff] mb-6 tracking-[0.3em]">Philosophy</h3>
                        <p class="text-sm leading-relaxed text-white/50 font-light">
                            In an age of digital noise, we prioritize the signal. Every volume in our collection is hand-selected for impact.
                        </p>
                    </div>
                    
                    <div>
                        <h3 class="uppercase text-[10px] font-bold text-[#c77dff] mb-6 tracking-[0.3em]">Technology</h3>
                        <p class="text-sm leading-relaxed text-white/50 font-light">
                            Built on the bleeding edge of Laravel and Inertia.js, offering a seamless reading journey.
                        </p>
                    </div>
                </div>
            </div>
        </main>

        <footer 
            class="py-12 text-center text-[10px] tracking-widest text-white/10 uppercase transition-opacity duration-1000 delay-1000"
            :class="isVisible ? 'opacity-100' : 'opacity-0'"
        >
            Crafted for the future of reading.
        </footer>
    </div>
</template>

<style scoped>
.ease-out {
    transition-timing-function: cubic-bezier(0.23, 1, 0.32, 1);
}
</style>