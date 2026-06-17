<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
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
</script>

<template>
    <div class="flex-1 max-w-4xl w-full mx-auto py-12 px-6 space-y-12 animate-fade-in">
        <!-- Header -->
        <div class="space-y-1">
            <h2 class="text-xl font-light tracking-tight text-zinc-900 dark:text-zinc-50">Dashboard</h2>
            <p class="text-xs text-zinc-400 dark:text-zinc-500">
                Manage your credentials and view directory users.
            </p>
        </div>

        <!-- User Details Section -->
        <div class="border-t border-zinc-100 dark:border-zinc-900/50 pt-8">
            <h3 class="text-[10px] font-medium uppercase tracking-widest text-zinc-400 dark:text-zinc-500 mb-6">
                Account Details
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                <div class="space-y-1">
                    <span class="text-[9px] font-semibold text-zinc-400 dark:text-zinc-400 uppercase tracking-widest block">Name</span>
                    <span class="text-sm text-zinc-800 dark:text-zinc-200 font-light">{{ user?.name }}</span>
                </div>
                <div class="space-y-1">
                    <span class="text-[9px] font-semibold text-zinc-400 dark:text-zinc-400 uppercase tracking-widest block">Email</span>
                    <span class="text-sm text-zinc-800 dark:text-zinc-200 font-light">{{ user?.email }}</span>
                </div>
            </div>
        </div>

        <!-- All Registered Users Section -->
        <div class="border-t border-zinc-100 dark:border-zinc-900/50 pt-8">
            <h3 class="text-[10px] font-medium uppercase tracking-widest text-zinc-400 dark:text-zinc-500 mb-6">
                Active Directory
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-zinc-100 dark:border-zinc-900/50 text-[9px] uppercase tracking-widest text-zinc-400">
                            <th class="pb-3 pr-4 font-semibold">ID</th>
                            <th class="pb-3 px-4 font-semibold">Name</th>
                            <th class="pb-3 pl-4 font-semibold">Email</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100/50 dark:divide-zinc-900/30">
                        <tr v-for="u in users" :key="u.id" class="text-xs hover:bg-zinc-50/50 dark:hover:bg-zinc-900/10 transition-colors">
                            <td class="py-4 pr-4 font-light text-zinc-400">{{ u.id }}</td>
                            <td class="py-4 px-4 text-zinc-800 dark:text-zinc-200 font-medium">{{ u.name }}</td>
                            <td class="py-4 pl-4 text-zinc-500 dark:text-zinc-400">{{ u.email }}</td>
                        </tr>
                        <tr v-if="!users || users.length === 0">
                            <td colspan="3" class="py-6 text-center text-xs text-zinc-400 font-light">No records found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
</style>
