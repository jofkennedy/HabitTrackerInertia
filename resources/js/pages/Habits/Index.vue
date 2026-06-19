<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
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

const deletingId = ref<number | null>(null);

const toggleHabit = (id: number) => {
    router.post(`/habits/${id}/toggle`, {}, {
        preserveScroll: true,
    });
};

const deleteHabit = (id: number) => {
    deletingId.value = id;
    setTimeout(() => {
        if (confirm('Are you sure you want to remove this habit from your flight plan?')) {
            router.delete(`/habits/${id}`);
        }
        deletingId.value = null;
    }, 100);
};
</script>

<template>
    <div class="flex-1 w-full mx-auto py-10 px-6 animate-fade-in">
        <div class="max-w-5xl mx-auto">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-10">
                <div class="space-y-1">
                    <span class="text-[9px] tracking-[0.25em] uppercase text-sky-500 dark:text-sky-400 font-mono font-bold block">Flight Plan / Habits</span>
                    <h1 class="text-2xl md:text-3xl font-serif font-light tracking-tight text-zinc-950 dark:text-white">Your Habit Runway</h1>
                    <p class="text-xs text-zinc-400 dark:text-zinc-500 font-light">Build, track, and manage your daily routines for a smooth flight ahead.</p>
                </div>
                <Link
                    href="/habits/create"
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-[10px] font-bold uppercase tracking-widest bg-sky-500 hover:bg-sky-600 text-white transition-all duration-300 rounded-lg shadow-lg shadow-sky-500/20 hover:shadow-sky-500/40 hover:-translate-y-0.5"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    New Habit
                </Link>
            </div>

            <!-- Habits Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5" v-if="habits.length > 0">
                <div 
                    v-for="(habit, index) in habits" 
                    :key="habit.id"
                    class="habit-card group bg-white dark:bg-zinc-950 border rounded-2xl p-6 transition-all duration-300 relative overflow-hidden"
                    :class="[
                        habit.completed_today 
                            ? 'border-emerald-200/60 dark:border-emerald-900/40 shadow-sm shadow-emerald-500/5' 
                            : 'border-zinc-100 dark:border-zinc-900 hover:border-sky-200 dark:hover:border-sky-900/50',
                        deletingId === habit.id ? 'scale-95 opacity-50' : ''
                    ]"
                    :style="{ animationDelay: `${index * 60}ms` }"
                >
                    <!-- Blueprint grid overlay on hover -->
                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 dark:group-hover:opacity-[0.02] transition-opacity duration-500" style="background-image: linear-gradient(rgba(56,189,248,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(56,189,248,0.03) 1px, transparent 1px); background-size: 16px 16px;"></div>

                    <!-- Completed ribbon -->
                    <div v-if="habit.completed_today" class="absolute top-0 right-0 w-20 h-20 overflow-hidden">
                        <div class="absolute top-3 -right-5 w-28 text-center text-[8px] font-bold uppercase tracking-widest text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/50 py-0.5 rotate-45">
                            Done
                        </div>
                    </div>
                    
                    <div class="relative z-10">
                        <!-- Top Row: Name & Frequency -->
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div class="flex-1 min-w-0">
                                <h3 
                                    class="text-sm font-bold tracking-tight mb-0.5 transition-colors"
                                    :class="habit.completed_today ? 'text-emerald-700 dark:text-emerald-400' : 'text-zinc-900 dark:text-white'"
                                >
                                    {{ habit.name }}
                                </h3>
                                <p v-if="habit.description" class="text-[11px] text-zinc-400 dark:text-zinc-500 line-clamp-2 leading-relaxed">
                                    {{ habit.description }}
                                </p>
                            </div>
                            <span class="text-[8px] uppercase font-bold px-2 py-1 rounded-md font-mono tracking-wider shrink-0"
                                :class="habit.frequency === 'daily' 
                                    ? 'bg-sky-50 text-sky-600 dark:bg-sky-950/30 dark:text-sky-400' 
                                    : 'bg-violet-50 text-violet-600 dark:bg-violet-950/30 dark:text-violet-400'"
                            >
                                {{ habit.frequency }}
                            </span>
                        </div>

                        <!-- Streak & Last Done -->
                        <div class="flex items-center gap-4 text-[10px] font-mono text-zinc-400 dark:text-zinc-500 mb-5">
                            <span class="flex items-center gap-1.5">
                                <span class="text-sm">🔥</span>
                                <span class="font-semibold" :class="habit.streak > 0 ? 'text-amber-600 dark:text-amber-400' : ''">
                                    {{ habit.streak }}d streak
                                </span>
                            </span>
                            <span v-if="habit.last_completed_at" class="flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ new Date(habit.last_completed_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) }}
                            </span>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2 pt-4 border-t border-zinc-50 dark:border-zinc-900/50">
                            <button
                                @click="toggleHabit(habit.id)"
                                class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 text-[10px] font-bold uppercase tracking-wider rounded-lg cursor-pointer transition-all duration-200"
                                :class="habit.completed_today 
                                    ? 'bg-emerald-50 border border-emerald-200 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-950/20 dark:border-emerald-900/40 dark:text-emerald-400 dark:hover:bg-emerald-950/30' 
                                    : 'bg-zinc-900 text-white hover:bg-zinc-800 dark:bg-white dark:text-black dark:hover:bg-zinc-100 shadow-sm'"
                            >
                                <svg v-if="habit.completed_today" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-3.5 h-3.5">
                                    <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 01.208 1.04l-5 7.5a.75.75 0 01-1.154.114l-3-3a.75.75 0 011.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 011.04-.207z" clip-rule="evenodd" />
                                </svg>
                                {{ habit.completed_today ? 'Completed' : 'Mark Complete' }}
                            </button>
                            
                            <Link
                                :href="`/habits/${habit.id}/edit`"
                                class="p-2.5 rounded-lg border border-zinc-100 dark:border-zinc-900 text-zinc-400 hover:text-sky-500 hover:border-sky-200 dark:hover:border-sky-900/50 transition-all duration-200"
                                title="Edit habit"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3.5 h-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                </svg>
                            </Link>
                            
                            <button
                                @click="deleteHabit(habit.id)"
                                class="p-2.5 rounded-lg border border-zinc-100 dark:border-zinc-900 text-zinc-400 hover:text-red-500 hover:border-red-200 dark:hover:border-red-900/50 transition-all duration-200 cursor-pointer"
                                title="Delete habit"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3.5 h-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="flex flex-col items-center justify-center py-24 text-center">
                <div class="relative mb-8">
                    <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-[#131C2A] to-[#1a2640] border border-[#1e3050] flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="w-10 h-10 text-sky-400">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                        </svg>
                    </div>
                    <!-- Decorative dots -->
                    <div class="absolute -top-2 -right-2 w-3 h-3 rounded-full bg-sky-400/30 animate-pulse"></div>
                    <div class="absolute -bottom-1 -left-3 w-2 h-2 rounded-full bg-violet-400/30 animate-pulse" style="animation-delay: 0.5s"></div>
                </div>
                
                <h3 class="text-lg font-serif font-light text-zinc-900 dark:text-white mb-2">Ready for Takeoff</h3>
                <p class="text-xs text-zinc-400 dark:text-zinc-500 max-w-xs leading-relaxed mb-6">
                    Your flight plan is empty. Create your first habit to begin building momentum and watch your streaks soar.
                </p>
                <Link
                    href="/habits/create"
                    class="inline-flex items-center gap-2 px-6 py-3 text-[10px] font-bold uppercase tracking-widest bg-sky-500 hover:bg-sky-600 text-white rounded-lg transition-all duration-300 shadow-lg shadow-sky-500/20 hover:shadow-sky-500/40 hover:-translate-y-0.5"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Create First Habit
                </Link>
            </div>
        </div>
    </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap');

.font-serif {
    font-family: 'Playfair Display', serif;
}

.font-mono {
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

@keyframes cardIn {
    from { opacity: 0; transform: translateY(12px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.habit-card {
    animation: cardIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
