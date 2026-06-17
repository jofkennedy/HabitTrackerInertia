<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';

defineOptions({ layout: AppLayout });

defineProps<{
    habits: Array<{
        id: number;
        name: string;
        description: string | null;
        frequency: string;
        streak: number;
        completed_today: boolean;
        last_completed_at: string | null;
    }>;
}>();

const toggleHabit = (id: number) => {
    router.post(`/habits/${id}/toggle`, {}, {
        preserveScroll: true,
    });
};

const deleteHabit = (id: number) => {
    if (confirm('Are you sure you want to delete this habit?')) {
        router.delete(`/habits/${id}`);
    }
};
</script>

<template>
    <div class="max-w-4xl w-full mx-auto py-12 px-6 flex-1 flex flex-col justify-start">
        <div class="flex justify-between items-center mb-8">
            <div class="space-y-1">
                <h2 class="text-xl font-bold tracking-tight">Habit Tracker</h2>
                <p class="text-xs text-zinc-450 dark:text-zinc-500">
                    Track your daily and weekly habits to build long-term routines.
                </p>
            </div>
            <Link
                href="/habits/create"
                class="px-4 py-2 text-xs font-bold uppercase tracking-wider bg-black hover:bg-zinc-900 text-white dark:bg-white dark:hover:bg-zinc-100 dark:text-black border border-black dark:border-white transition rounded cursor-pointer duration-200"
            >
                New Habit
            </Link>
        </div>

        <div class="grid grid-cols-1 gap-4">
            <div 
                v-for="habit in habits" 
                :key="habit.id"
                class="w-full bg-white dark:bg-zinc-950 border border-zinc-150 dark:border-zinc-900 rounded-lg p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center shadow-[0_2px_15px_rgba(0,0,0,0.01)] gap-4 transition-all duration-300"
            >
                <div class="space-y-2 flex-1">
                    <div class="flex items-center gap-3">
                        <h3 class="text-sm font-bold tracking-tight" :class="{ 'line-through text-zinc-400 dark:text-zinc-650': habit.completed_today }">
                            {{ habit.name }}
                        </h3>
                        <span class="text-[9px] uppercase font-semibold px-2 py-0.5 border border-zinc-200 dark:border-zinc-800 text-zinc-400 dark:text-zinc-500 rounded-full">
                            {{ habit.frequency }}
                        </span>
                    </div>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 max-w-lg" v-if="habit.description">
                        {{ habit.description }}
                    </p>
                    
                    <div class="flex items-center gap-4 text-[10px] text-zinc-400 font-medium pt-1">
                        <span class="flex items-center gap-1">
                            🔥 Streak: <strong class="text-black dark:text-white">{{ habit.streak }} {{ habit.streak === 1 ? 'day' : 'days' }}</strong>
                        </span>
                        <span v-if="habit.last_completed_at">
                            Last done: {{ new Date(habit.last_completed_at).toLocaleDateString() }}
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-3 w-full sm:w-auto justify-end border-t sm:border-t-0 border-zinc-100 dark:border-zinc-900 pt-3 sm:pt-0">
                    <button
                        @click="toggleHabit(habit.id)"
                        class="px-4 py-2 text-[10px] font-bold uppercase tracking-wider border rounded cursor-pointer transition-all duration-200"
                        :class="habit.completed_today 
                            ? 'bg-zinc-100 border-zinc-200 hover:bg-zinc-200 text-zinc-600 dark:bg-zinc-900 dark:border-zinc-800 dark:hover:bg-zinc-850 dark:text-zinc-400' 
                            : 'bg-black text-white hover:bg-zinc-900 border-black dark:bg-white dark:text-black dark:hover:bg-zinc-100 dark:border-white'"
                    >
                        {{ habit.completed_today ? 'Completed ✓' : 'Mark Complete' }}
                    </button>
                    
                    <Link
                        :href="`/habits/${habit.id}/edit`"
                        class="p-2 text-xs border border-zinc-150 dark:border-zinc-900 hover:bg-zinc-50 dark:hover:bg-zinc-900 rounded text-zinc-500 dark:text-zinc-400 transition"
                    >
                        Edit
                    </Link>

                    <button
                        @click="deleteHabit(habit.id)"
                        class="p-2 text-xs border border-red-100 dark:border-red-950/30 hover:bg-red-50 dark:hover:bg-red-950/20 rounded text-red-650 dark:text-red-400 transition cursor-pointer"
                    >
                        Delete
                    </button>
                </div>
            </div>

            <div 
                v-if="habits.length === 0" 
                class="w-full py-16 text-center bg-zinc-50 dark:bg-zinc-950/30 border border-zinc-150 dark:border-zinc-900 rounded-lg"
            >
                <span class="text-2xl mb-2 block">✨</span>
                <p class="text-xs text-zinc-400 dark:text-zinc-500">
                    No habits created yet. Click "New Habit" to start your tracking journey!
                </p>
            </div>
        </div>
    </div>
</template>
