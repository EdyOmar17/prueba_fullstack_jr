<script setup>
import { ref } from 'vue';
import { useAuthStore } from '@/stores/auth';
import { Head, router } from '@inertiajs/vue3';

const authStore = useAuthStore();

const form = ref({
    email: '',
    password: '',
});

const error = ref(null);
const processing = ref(false);

const submit = async () => {
    error.value = null;
    processing.value = true;
    try {
        await authStore.login(form.value);
        router.visit('/dashboard');
    } catch (e) {
        if (e.response && e.response.status === 401) {
            error.value = 'Credenciales inválidas.';
        } else {
            error.value = 'Ocurrió un error al iniciar sesión.';
        }
    } finally {
        processing.value = false;
    }
};
</script>

<template>
    <Head title="Log in" />

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-slate-50 relative selection:bg-indigo-500 selection:text-white font-sans overflow-hidden">
        
        <!-- Decorative background elements -->
        <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-indigo-500/20 rounded-full mix-blend-multiply filter blur-3xl opacity-70 pointer-events-none"></div>
        <div class="absolute top-[20%] right-[-10%] w-96 h-96 bg-purple-500/20 rounded-full mix-blend-multiply filter blur-3xl opacity-70 pointer-events-none"></div>
        <div class="absolute bottom-[-20%] left-[20%] w-96 h-96 bg-fuchsia-500/20 rounded-full mix-blend-multiply filter blur-3xl opacity-70 pointer-events-none"></div>

        <div class="w-full sm:max-w-md mt-6 px-10 py-12 bg-white/80 backdrop-blur-xl shadow-[0_20px_60px_-15px_rgba(0,0,0,0.1)] border border-white/50 overflow-hidden sm:rounded-[2.5rem] relative z-10">
            
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-indigo-600 to-purple-600 flex items-center justify-center text-white shadow-lg shadow-indigo-500/30">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                </div>
            </div>

            <div class="mb-8 text-center text-3xl font-black text-slate-800 tracking-tight">Bienvenido de nuevo</div>
            
            <div v-if="error" class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-100 flex items-start gap-3">
                <svg class="w-5 h-5 text-red-500 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div class="font-medium text-sm text-red-600">
                    {{ error }}
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Correo Electrónico</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <input
                            id="email"
                            type="email"
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 border-transparent rounded-2xl text-sm focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100 outline-none transition-all duration-300 font-medium text-slate-700 placeholder-slate-400"
                            placeholder="tu@email.com"
                            v-model="form.email"
                            required
                            autofocus
                        />
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Contraseña</label>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input
                            id="password"
                            type="password"
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 border-transparent rounded-2xl text-sm focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100 outline-none transition-all duration-300 font-medium text-slate-700 placeholder-slate-400"
                            placeholder="••••••••"
                            v-model="form.password"
                            required
                        />
                    </div>
                </div>

                <div class="pt-2">
                    <button class="w-full flex justify-center items-center gap-2 py-4 px-4 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl font-bold text-sm text-white hover:from-indigo-500 hover:to-purple-500 hover:shadow-lg hover:shadow-indigo-500/25 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transform transition-all duration-300 hover:-translate-y-1 active:translate-y-0" :class="{ 'opacity-70 cursor-wait': processing }" :disabled="processing">
                        <svg v-if="processing" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span class="text-base tracking-wide">{{ processing ? 'Iniciando sesión...' : 'INICIAR SESIÓN' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
