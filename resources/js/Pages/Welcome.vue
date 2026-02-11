<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    laravelVersion: { type: String, required: true },
    phpVersion: { type: String, required: true },
});

// Animation state
const isVisible = ref(false);

onMounted(() => {
    // Trigger the entrance animations after a tiny delay
    setTimeout(() => {
        isVisible.value = true;
    }, 50);
});
</script>

<template>
    <Head title="Welcome" />
    
    <div class="min-h-screen bg-[#120129] text-white selection:bg-[#9d4edd] selection:text-white font-sans overflow-x-hidden relative">
        
        <div class="fixed top-0 left-1/4 w-[500px] h-[500px] bg-[#5a189a] blur-[150px] rounded-full opacity-20 pointer-events-none z-0 transition-opacity duration-1000" :class="isVisible ? 'opacity-20' : 'opacity-0'"></div>

        <header 
            class="max-w-7xl mx-auto px-6 py-8 flex justify-between items-center relative z-20 transition-all duration-1000 ease-[cubic-bezier(0.16,1,0.3,1)]"
            :class="[isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 -translate-y-4']"
        >
            <div class="text-xl font-bold tracking-tighter border-b-2 border-white pb-1">
            
                Larabry 
            </div>

            <nav v-if="canLogin" class="hidden md:flex items-center space-x-8 text-sm font-medium uppercase tracking-widest">
                <!-- <Link href="/books" class="hover:text-[#c77dff] transition-colors">Books</Link> -->

                <Link :href="route('books.index')" class="hover:text-[#c77dff] transition-colors">Books</Link>
                <Link href="/about" class="hover:text-[#c77dff] transition-colors">About</Link>
                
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
                            v-if="canRegister"
                            :href="route('register')"
                            class="border border-white/30 rounded-full px-6 py-2 hover:bg-white hover:text-[#120129] transition-all duration-300 uppercase text-[10px]"
                        >
                            Let's Get Started
                        </Link>
                    </template>
                </div>
            </nav>
        </header>

        <main class="relative z-10 flex flex-col items-center justify-center pt-24 pb-12 px-6 text-center">
            
            <div 
                class="mb-8 transition-all duration-1000 delay-200 ease-out"
                :class="[isVisible ? 'opacity-50 scale-100' : 'opacity-0 scale-50']"
            >
                <div class="w-16 h-16 border border-white/20 rounded-full flex items-center justify-center rotate-45">
                    <div class="w-12 h-12 border border-white/40 rounded-full flex items-center justify-center">
                        <span class="rotate-[-45deg] text-xs">↓</span>
                    </div>
                </div>
            </div>

            <div 
                class="transition-all duration-1000 delay-400 ease-[cubic-bezier(0.16,1,0.3,1)]"
                :class="[isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10']"
            >
                <h1 class="text-5xl md:text-8xl font-medium tracking-tight max-w-4xl leading-[1.1]">
                    I create <span class="italic font-serif  text-[#c77dff] underline decoration-1 underline-offset-[12px]">beautiful</span> experiences
                </h1>
                
                <p class="mt-8 text-lg text-white/60 max-w-xl mx-auto font-light tracking-wide leading-relaxed">
                    I work with people all over the world to create tailor-made library experiences.
                </p>
            </div>

            <div 
                class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full max-w-6xl mt-24 transition-all duration-1000 delay-700 ease-[cubic-bezier(0.16,1,0.3,1)]"
                :class="[isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-20']"
            >
                <div class="group relative bg-[#7b2cbf] p-10 rounded-[2.5rem] text-left transition-all duration-500 hover:scale-[1.01] hover:shadow-[0_20px_50px_rgba(123,44,191,0.3)]">
                    <h2 class="text-3xl font-medium mb-4">Development</h2>
                    <p class="text-white/80 font-light leading-relaxed mb-8 text-sm">
                        I specialize in cloud-native library systems using Laravel, a powerful framework that allows for easy customization and rapid design.
                    </p>
                    <div class="flex space-x-2">
                        <span class="text-[10px] uppercase tracking-widest border border-white/20 rounded-full px-4 py-1.5">Vue.js</span>
                        <span class="text-[10px] uppercase tracking-widest border border-white/20 rounded-full px-4 py-1.5">Inertia</span>
                    </div>
                </div>

                <div class="group relative bg-[#9d4edd] p-10 rounded-[2.5rem] text-left transition-all duration-500 hover:scale-[1.01] hover:shadow-[0_20px_50px_rgba(157,78,221,0.3)]">
                    <h2 class="text-3xl font-medium mb-4">Art direction</h2>
                    <p class="text-white/80 font-light leading-relaxed mb-8 text-sm">
                        Art direction is the process of bringing together all the creative elements of a project to create a cohesive, visually stunning product.
                    </p>
                    <div class="flex space-x-2">
                        <span class="text-[10px] uppercase tracking-widest border border-white/20 rounded-full px-4 py-1.5">Concept Design</span>
                        <span class="text-[10px] uppercase tracking-widest border border-white/20 rounded-full px-4 py-1.5">Brand Identity</span>
                    </div>
                </div>
            </div>

            <div 
                class="mt-12 text-[10px] uppercase tracking-[0.2em] text-white/40 transition-opacity duration-1000 delay-1000"
                :class="isVisible ? 'opacity-100' : 'opacity-0'"
            >
                Available for freelance work
            </div>
        </main>

        <footer 
            class="py-12 text-center text-[10px] tracking-widest text-white/20 uppercase transition-opacity duration-1000 delay-[1200ms]"
            :class="isVisible ? 'opacity-100' : 'opacity-0'"
        >
            Laravel v{{ laravelVersion }} (PHP v{{ phpVersion }})
        </footer>
    </div>
</template>

<style scoped>
/* Smooth Webflow-like transitions */
.ease-out {
    transition-timing-function: cubic-bezier(0.23, 1, 0.32, 1);
}

@keyframes pulse {
  0%, 100% { opacity: 0.2; }
  50% { opacity: 0.3; }
}

.fixed {
  animation: pulse 8s infinite ease-in-out;
}
</style>