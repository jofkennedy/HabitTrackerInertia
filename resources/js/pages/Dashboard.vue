<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';

defineOptions({ layout: AppLayout });

defineProps<{
    users: Array<{
        id: number;
        name: string;
        email: string;
        created_at: string;
    }>;
}>();

const page = usePage();
const user = computed(() => (page.props as any).auth?.user);

const card = ref<HTMLElement | null>(null);

const handleMouseMove = (e: MouseEvent) => {
    if (!card.value) return;
    const rect = card.value.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    
    const xc = rect.width / 2;
    const yc = rect.height / 2;
    const rotateX = -(y - yc) / 50;
    const rotateY = (x - xc) / 50;
    
    card.value.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.002, 1.002, 1.002)`;
};

const handleMouseLeave = () => {
    if (!card.value) return;
    card.value.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
};
</script>

<template>
    <!-- Main Content -->
    <div class="flex-1 max-w-4xl w-full mx-auto py-12 px-6 flex flex-col justify-center items-center">
        <div 
            ref="card"
            @mousemove="handleMouseMove"
            @mouseleave="handleMouseLeave"
            class="w-full bg-white dark:bg-zinc-950 border border-zinc-150 dark:border-zinc-900 rounded-lg p-8 shadow-[0_2px_15px_rgba(0,0,0,0.02)] dark:shadow-[0_2px_25px_rgba(0,0,0,0.6)] space-y-6 transition-all duration-300 ease-out transform-gpu"
        >
            <div class="space-y-1">
                <h2 class="text-lg font-bold tracking-tight">Dashboard</h2>
                <p class="text-xs text-zinc-400 dark:text-zinc-500">
                    Access and manage your account credentials.
                </p>
            </div>

            <div class="border-t border-zinc-150 dark:border-zinc-900 pt-6">
                <h3 class="text-xs font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500 mb-4">User Details</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 bg-zinc-50 dark:bg-zinc-900/50 border border-zinc-150 dark:border-zinc-900 rounded">
                        <span class="text-[10px] font-semibold text-zinc-400 uppercase tracking-widest block mb-1">Name</span>
                        <span class="text-xs font-semibold">{{ user?.name }}</span>
                    </div>
                    <div class="p-4 bg-zinc-50 dark:bg-zinc-900/50 border border-zinc-150 dark:border-zinc-900 rounded">
                        <span class="text-[10px] font-semibold text-zinc-400 uppercase tracking-widest block mb-1">Email Address</span>
                        <span class="text-xs font-semibold">{{ user?.email }}</span>
                    </div>
                </div>
            </div>

            <!-- Database Users List -->
            <div class="border-t border-zinc-150 dark:border-zinc-900 pt-6">
                <h3 class="text-xs font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500 mb-4">All Registered Users</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-zinc-200 dark:border-zinc-800 text-[10px] uppercase tracking-widest text-zinc-400">
                                <th class="py-3 px-2 font-semibold">ID</th>
                                <th class="py-3 px-2 font-semibold">Name</th>
                                <th class="py-3 px-2 font-semibold">Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="u in users" :key="u.id" class="border-b border-zinc-100 dark:border-zinc-900/50 last:border-0 hover:bg-zinc-50 dark:hover:bg-zinc-900/50 transition-colors">
                                <td class="py-3 px-2 text-xs">{{ u.id }}</td>
                                <td class="py-3 px-2 text-xs font-medium">{{ u.name }}</td>
                                <td class="py-3 px-2 text-xs text-zinc-500">{{ u.email }}</td>
                            </tr>
                            <tr v-if="!users || users.length === 0">
                                <td colspan="3" class="py-4 text-center text-xs text-zinc-500">No users found in database.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>
