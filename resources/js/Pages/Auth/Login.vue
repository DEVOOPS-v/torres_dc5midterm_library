<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

defineProps({
    canResetPassword: { type: Boolean },
    status: { type: String },
});

// Animation state
const isVisible = ref(false);
onMounted(() => {
    setTimeout(() => { isVisible.value = true; }, 50);
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Log in" />

    <div class="min-h-screen bg-[#120129] text-white selection:bg-[#9d4edd] selection:text-white font-sans overflow-x-hidden relative">
        
        <div class="fixed top-0 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-[#5a189a] blur-[180px] rounded-full opacity-20 pointer-events-none z-0"></div>

        <main class="relative z-10 flex flex-col items-center justify-center min-h-screen py-12 px-6">
            
            <div 
                class="w-full max-w-md transition-all duration-1000 delay-300 ease-[cubic-bezier(0.16,1,0.3,1)]"
                :class="[isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10']"
            >
                <h1 class="text-4xl font-medium tracking-tight mb-2 text-center">Welcome Back</h1>
                <p class="text-white/50 text-center mb-10 font-light">Enter your credentials to access the library.</p>

                <div v-if="status" class="mb-4 text-sm font-medium text-green-400">
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    <div>
                        <InputLabel for="email" value="Email" class="text-white/70 uppercase text-[10px] tracking-widest ml-1 mb-2" />
                        <TextInput
                            id="email"
                            type="email"
                            class="block w-full bg-white/5 border-white/10 text-white focus:border-[#9d4edd] focus:ring-[#9d4edd] rounded-xl py-3"
                            v-model="form.email"
                            required
                            autofocus
                            autocomplete="username"
                        />
                        <InputError class="mt-2 text-red-400 text-xs" :message="form.errors.email" />
                    </div>

                    <div class="mt-4">
                        <div class="flex justify-between items-center ml-1 mb-2">
                            <InputLabel for="password" value="Password" class="text-white/70 uppercase text-[10px] tracking-widest" />
                            <Link
                                v-if="canResetPassword"
                                :href="route('password.request')"
                                class="text-[10px] uppercase tracking-widest text-[#c77dff] hover:text-white transition-colors"
                            >
                                Forgot?
                            </Link>
                        </div>
                        <TextInput
                            id="password"
                            type="password"
                            class="block w-full bg-white/5 border-white/10 text-white focus:border-[#9d4edd] focus:ring-[#9d4edd] rounded-xl py-3"
                            v-model="form.password"
                            required
                            autocomplete="current-password"
                        />
                        <InputError class="mt-2 text-red-400 text-xs" :message="form.errors.password" />
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center cursor-pointer group">
                            <Checkbox 
                                name="remember" 
                                v-model:checked="form.remember" 
                                class="bg-white/5 border-white/20 text-[#9d4edd] focus:ring-[#9d4edd]"
                            />
                            <span class="ms-2 text-xs text-white/50 group-hover:text-white transition-colors">Keep me logged in</span>
                        </label>
                    </div>

                    <div class="pt-4">
                        <button
                            type="submit"
                            class="w-full bg-[#9d4edd] hover:bg-[#7b2cbf] text-white font-medium py-4 rounded-full transition-all duration-300 shadow-lg shadow-purple-900/20 active:scale-[0.98]"
                            :class="{ 'opacity-25': form.processing }"
                            :disabled="form.processing"
                        >
                            Sign In
                        </button>
                    </div>
                </form>

                <p class="mt-8 text-center text-xs text-white/40 uppercase tracking-widest">
                    New here? 
                    <Link :href="route('register')" class="text-white hover:text-[#c77dff] transition-colors ml-1 font-bold">Create Account</Link>
                </p>
            </div>
        </main>
    </div>
</template>

<style scoped>
.ease-out {
    transition-timing-function: cubic-bezier(0.23, 1, 0.32, 1);
}
:deep(input) {
    background-color: rgba(255, 255, 255, 0.05) !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
    color: white !important;
}
:deep(input:focus) {
    border-color: #9d4edd !important;
    box-shadow: 0 0 0 1px #9d4edd !important;
}
</style>