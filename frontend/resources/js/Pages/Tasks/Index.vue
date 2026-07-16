<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { useAuthStore } from '@/stores/auth';
import api from '@/api';
import { ref, onMounted, watch } from 'vue';

const authStore = useAuthStore();
const tasks = ref([]);
const loading = ref(true);

const filters = ref({
    status: '',
    priority: '',
    search: ''
});

const loadTasks = async () => {
    loading.value = true;
    try {
        const response = await api.get('/tasks', { params: filters.value });
        tasks.value = response.data;
    } catch (e) {
        console.error("Failed to load tasks", e);
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    if (!authStore.isAuthenticated) {
        router.visit('/login');
        return;
    }
    loadTasks();
});

let debounceTimer = null;
watch(filters, () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        loadTasks();
    }, 300);
}, { deep: true });

const statusColor = (status) => {
    const colors = {
        pending: 'bg-yellow-100 text-yellow-800',
        in_progress: 'bg-indigo-100 text-indigo-800',
        done: 'bg-green-100 text-green-800'
    };
    return colors[status] || 'bg-gray-100 text-gray-800';
};

const priorityColor = (priority) => {
    const colors = {
        low: 'bg-gray-100 text-gray-800',
        medium: 'bg-orange-100 text-orange-800',
        high: 'bg-red-100 text-red-800'
    };
    return colors[priority] || 'bg-gray-100 text-gray-800';
};

</script>

<template>
    <Head title="Tareas" />

    <AuthenticatedLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
                <div>
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight">Mis Tareas</h2>
                    <p class="text-slate-500 mt-1">Gestiona y organiza tus actividades del día.</p>
                </div>
            </div>

            <!-- Filtros -->
            <div class="bg-white/80 backdrop-blur-lg p-5 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-white mb-8 flex flex-col md:flex-row gap-4 items-end relative z-20">
                <div class="flex-1 w-full">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Buscar</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" v-model="filters.search" placeholder="Buscar por título..." class="block w-full pl-11 pr-4 py-3 bg-slate-50 border-transparent rounded-2xl text-sm focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100 outline-none transition-all duration-300">
                    </div>
                </div>
                <div class="w-full md:w-56">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Estado</label>
                    <select v-model="filters.status" class="block w-full px-4 py-3 bg-slate-50 border-transparent rounded-2xl text-sm focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100 outline-none transition-all duration-300 font-medium text-slate-700">
                        <option value="">Todos los estados</option>
                        <option value="pending">Pendiente</option>
                        <option value="in_progress">En Progreso</option>
                        <option value="done">Completada</option>
                    </select>
                </div>
                <div class="w-full md:w-56">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Prioridad</label>
                    <select v-model="filters.priority" class="block w-full px-4 py-3 bg-slate-50 border-transparent rounded-2xl text-sm focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100 outline-none transition-all duration-300 font-medium text-slate-700">
                        <option value="">Todas las prioridades</option>
                        <option value="low">Baja</option>
                        <option value="medium">Media</option>
                        <option value="high">Alta</option>
                    </select>
                </div>
            </div>

            <!-- Tabla -->
            <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-50 overflow-hidden relative z-10">
                <div v-if="loading" class="p-16 flex flex-col items-center justify-center">
                    <div class="w-12 h-12 border-4 border-indigo-100 border-t-indigo-600 rounded-full animate-spin"></div>
                    <p class="mt-4 text-slate-500 font-medium text-sm">Cargando tareas...</p>
                </div>
                
                <div v-else-if="tasks.length > 0" class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/50">
                                <th class="px-8 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">Tarea</th>
                                <th class="px-8 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">Estado</th>
                                <th class="px-8 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">Prioridad</th>
                                <th class="px-8 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">Fecha Límite</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <tr v-for="task in tasks" :key="task.id" class="hover:bg-slate-50/50 transition-colors group">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-500 shrink-0 group-hover:scale-110 group-hover:bg-indigo-500 group-hover:text-white transition-all duration-300">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-slate-800">{{ task.title }}</div>
                                            <div class="text-sm text-slate-500 mt-0.5 line-clamp-1 max-w-md">{{ task.description }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <span :class="[
                                        'px-3 py-1 text-xs font-bold rounded-full border flex w-max items-center',
                                        task.status === 'pending' ? 'bg-amber-50 text-amber-600 border-amber-200/50' : 
                                        task.status === 'in_progress' ? 'bg-indigo-50 text-indigo-600 border-indigo-200/50' : 
                                        'bg-emerald-50 text-emerald-600 border-emerald-200/50'
                                    ]">
                                        <span class="inline-block w-1.5 h-1.5 rounded-full mr-2" :class="[
                                            task.status === 'pending' ? 'bg-amber-500' : 
                                            task.status === 'in_progress' ? 'bg-indigo-500' : 
                                            'bg-emerald-500'
                                        ]"></span>
                                        {{ task.status === 'pending' ? 'Pendiente' : (task.status === 'in_progress' ? 'En Progreso' : 'Completada') }}
                                    </span>
                                </td>
                                <td class="px-8 py-5">
                                    <span :class="[
                                        'px-3 py-1.5 text-xs font-bold rounded-xl flex w-max',
                                        task.priority === 'low' ? 'bg-slate-100 text-slate-600' : 
                                        task.priority === 'medium' ? 'bg-orange-100 text-orange-600' : 
                                        'bg-rose-100 text-rose-600'
                                    ]">
                                        {{ task.priority === 'low' ? 'Baja' : (task.priority === 'medium' ? 'Media' : 'Alta') }}
                                    </span>
                                </td>
                                <td class="px-8 py-5 text-sm font-semibold text-slate-600">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        {{ task.due_date || 'Sin fecha' }}
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div v-else class="p-20 flex flex-col items-center text-center">
                    <div class="w-24 h-24 bg-slate-50 rounded-3xl flex items-center justify-center mb-6 shadow-inner border border-slate-100">
                        <svg class="w-12 h-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800">No hay tareas</h3>
                    <p class="text-slate-500 mt-2 max-w-sm text-sm">No encontramos ninguna tarea que coincida con tus filtros. Intenta ajustar tu búsqueda.</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
