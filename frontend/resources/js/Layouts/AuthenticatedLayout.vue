<script setup>
import { useAuthStore } from '@/stores/auth';
import { Link, usePage } from '@inertiajs/vue3';

const authStore = useAuthStore();
const page = usePage();

const logout = () => {
    authStore.logout();
};
</script>

<template>
    <div>
        <div class="min-h-screen bg-slate-50 relative selection:bg-indigo-500 selection:text-white font-sans">
            <!-- Decorative background elements -->
            <div class="absolute top-0 inset-x-0 h-64 bg-gradient-to-br from-indigo-500 via-purple-500 to-fuchsia-500 opacity-5 blur-3xl pointer-events-none"></div>
            
            <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-xl border-b border-slate-200/60 shadow-sm transition-all duration-300">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-20">
                        <div class="flex">
                            <div class="shrink-0 flex items-center">
                                <Link href="/dashboard" class="group flex items-center gap-3 font-black text-2xl tracking-tighter bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-fuchsia-600 hover:opacity-80 transition-all">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-purple-600 flex items-center justify-center text-white shadow-lg shadow-indigo-500/30 group-hover:scale-105 transition-transform duration-300">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                    </div>
                                    TaskFlow
                                </Link>
                            </div>
                            <div class="hidden space-x-1 sm:-my-px sm:ml-12 sm:flex sm:items-center">
                                <Link href="/dashboard" :class="[
                                    'px-4 py-2 rounded-full text-sm font-bold transition-all duration-300 ease-in-out',
                                    page.url.startsWith('/dashboard') 
                                        ? 'bg-indigo-50 text-indigo-700 shadow-sm' 
                                        : 'text-slate-500 hover:bg-slate-100 hover:text-slate-800'
                                ]">
                                    Dashboard
                                </Link>
                                <Link href="/tasks" :class="[
                                    'px-4 py-2 rounded-full text-sm font-bold transition-all duration-300 ease-in-out',
                                    page.url.startsWith('/tasks') 
                                        ? 'bg-indigo-50 text-indigo-700 shadow-sm' 
                                        : 'text-slate-500 hover:bg-slate-100 hover:text-slate-800'
                                ]">
                                    Tareas
                                </Link>
                            </div>
                        </div>
                        <div class="hidden sm:flex sm:items-center sm:ml-6">
                            <div class="ml-3 relative flex items-center space-x-5 bg-white pl-2 pr-4 py-1.5 rounded-full shadow-sm border border-slate-200">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold shadow-md ring-2 ring-white">
                                        {{ authStore.user?.name?.charAt(0).toUpperCase() || 'U' }}
                                    </div>
                                    <span class="text-sm font-bold text-slate-700">{{ authStore.user?.name || 'Usuario' }}</span>
                                </div>
                                <div class="h-5 w-px bg-slate-200"></div>
                                <button @click="logout" class="text-sm font-bold text-slate-500 hover:text-red-500 transition-colors duration-200 flex items-center gap-1">
                                    Salir
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <main class="relative z-10 pb-20">
                <slot />
            </main>
        </div>
    </div>
</template>
