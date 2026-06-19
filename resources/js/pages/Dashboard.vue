<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';

defineOptions({ layout: AppLayout });

const props = defineProps<{
    stats: {
        totalHabits: number;
        completedToday: number;
        completionPercentage: number;
        totalStreak: number;
        longestStreak: number;
    };
    habitStats: Array<{
        id: number;
        name: string;
        streak: number;
        completed_today: boolean;
        frequency: string;
    }>;
}>();

const maxStreak = computed(() => {
    if (!props.habitStats.length) return 1;
    return Math.max(...props.habitStats.map(h => h.streak), 1);
});

const circumference = 2 * Math.PI * 54;

const strokeOffset = computed(() => {
    return circumference - (props.stats.completionPercentage / 100) * circumference;
});

const greetingText = computed(() => {
    const hour = new Date().getHours();
    if (hour < 12) return 'Good Morning';
    if (hour < 17) return 'Good Afternoon';
    return 'Good Evening';
});
</script>

<template>
    <div class="flex-1 w-full mx-auto py-10 px-6 space-y-10 animate-fade-in">
        <!-- Header -->
        <div class="max-w-5xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <div class="space-y-1">
                    <span class="text-[9px] tracking-[0.25em] uppercase text-sky-500 dark:text-sky-400 font-mono font-bold block">Flight Deck / Overview</span>
                    <h1 class="text-2xl md:text-3xl font-serif font-light tracking-tight text-zinc-950 dark:text-white">{{ greetingText }}, Pilot.</h1>
                    <p class="text-xs text-zinc-400 dark:text-zinc-500 font-light">Your daily habit flight status at a glance.</p>
                </div>
                <Link
                    href="/habits"
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-[10px] font-bold uppercase tracking-widest bg-sky-500 hover:bg-sky-600 text-white border border-sky-500 hover:border-sky-600 transition-all duration-300 rounded-lg shadow-lg shadow-sky-500/20 hover:shadow-sky-500/40 hover:-translate-y-0.5"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Manage Habits
                </Link>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="max-w-5xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- Completion Ring Card -->
                <div class="md:row-span-2 bg-gradient-to-br from-[#131C2A] to-[#1a2640] border border-[#1e3050] rounded-2xl p-8 flex flex-col items-center justify-center text-center relative overflow-hidden">
                    <!-- Blueprint grid overlay -->
                    <div class="absolute inset-0 opacity-[0.04]" style="background-image: linear-gradient(rgba(255,255,255,0.5) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.5) 1px, transparent 1px); background-size: 20px 20px;"></div>
                    
                    <span class="text-[9px] tracking-[0.25em] uppercase text-sky-400/70 font-mono mb-6 relative z-10">Today's Altitude</span>
                    
                    <!-- SVG Circle Progress -->
                    <div class="relative w-36 h-36 mb-6 z-10">
                        <svg class="w-full h-full -rotate-90" viewBox="0 0 120 120">
                            <circle cx="60" cy="60" r="54" fill="none" stroke="rgba(56,189,248,0.1)" stroke-width="8" />
                            <circle 
                                cx="60" cy="60" r="54" fill="none" 
                                stroke="url(#progressGradient)" 
                                stroke-width="8" 
                                stroke-linecap="round"
                                :stroke-dasharray="circumference"
                                :stroke-dashoffset="strokeOffset"
                                class="transition-all duration-1000 ease-out"
                            />
                            <defs>
                                <linearGradient id="progressGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#38bdf8" />
                                    <stop offset="100%" stop-color="#818cf8" />
                                </linearGradient>
                            </defs>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-4xl font-light text-white font-mono tracking-tighter">{{ stats.completionPercentage }}</span>
                            <span class="text-[10px] text-sky-400/60 uppercase tracking-widest">percent</span>
                        </div>
                    </div>
                    
                    <p class="text-xs text-zinc-400 font-light relative z-10">
                        <span class="text-white font-semibold">{{ stats.completedToday }}</span> of <span class="text-white font-semibold">{{ stats.totalHabits }}</span> habits completed
                    </p>
                </div>

                <!-- Total Habits -->
                <div class="bg-white dark:bg-zinc-950 border border-zinc-100 dark:border-zinc-900 rounded-2xl p-6 flex flex-col justify-between hover:border-sky-200 dark:hover:border-sky-900/50 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-[9px] tracking-[0.2em] uppercase text-zinc-400 dark:text-zinc-500 font-mono">Active Routines</span>
                        <div class="w-8 h-8 rounded-lg bg-sky-50 dark:bg-sky-950/30 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-sky-500">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <span class="text-3xl font-light text-zinc-900 dark:text-white font-mono">{{ stats.totalHabits }}</span>
                        <span class="text-[10px] text-zinc-400 dark:text-zinc-500 block mt-1">habits tracked</span>
                    </div>
                </div>

                <!-- Completed Today -->
                <div class="bg-white dark:bg-zinc-950 border border-zinc-100 dark:border-zinc-900 rounded-2xl p-6 flex flex-col justify-between hover:border-emerald-200 dark:hover:border-emerald-900/50 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-[9px] tracking-[0.2em] uppercase text-zinc-400 dark:text-zinc-500 font-mono">Completed Today</span>
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/30 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-emerald-500">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <span class="text-3xl font-light text-zinc-900 dark:text-white font-mono">{{ stats.completedToday }}</span>
                        <span class="text-[10px] text-zinc-400 dark:text-zinc-500 block mt-1">tasks done today</span>
                    </div>
                </div>

                <!-- Total Streak -->
                <div class="bg-white dark:bg-zinc-950 border border-zinc-100 dark:border-zinc-900 rounded-2xl p-6 flex flex-col justify-between hover:border-amber-200 dark:hover:border-amber-900/50 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-[9px] tracking-[0.2em] uppercase text-zinc-400 dark:text-zinc-500 font-mono">Total Streak</span>
                        <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-950/30 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <span class="text-sm">🔥</span>
                        </div>
                    </div>
                    <div>
                        <span class="text-3xl font-light text-zinc-900 dark:text-white font-mono">{{ stats.totalStreak }}</span>
                        <span class="text-[10px] text-zinc-400 dark:text-zinc-500 block mt-1">cumulative days</span>
                    </div>
                </div>

                <!-- Longest Streak -->
                <div class="bg-white dark:bg-zinc-950 border border-zinc-100 dark:border-zinc-900 rounded-2xl p-6 flex flex-col justify-between hover:border-violet-200 dark:hover:border-violet-900/50 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-[9px] tracking-[0.2em] uppercase text-zinc-400 dark:text-zinc-500 font-mono">Best Streak</span>
                        <div class="w-8 h-8 rounded-lg bg-violet-50 dark:bg-violet-950/30 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-violet-500">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.996.44-1.773 1.17-2.25 2.014M15.75 4.236c.996.44 1.773 1.17 2.25 2.014M12 2.25c1.5 0 2.85.56 3.75 1.486M12 2.25c-1.5 0-2.85.56-3.75 1.486" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <span class="text-3xl font-light text-zinc-900 dark:text-white font-mono">{{ stats.longestStreak }}</span>
                        <span class="text-[10px] text-zinc-400 dark:text-zinc-500 block mt-1">consecutive days</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bar Chart Section -->
        <div class="max-w-5xl mx-auto">
            <div class="bg-white dark:bg-zinc-950 border border-zinc-100 dark:border-zinc-900 rounded-2xl p-8 relative overflow-hidden">
                <!-- Blueprint grid overlay for dark mode -->
                <div class="absolute inset-0 opacity-0 dark:opacity-[0.02]" style="background-image: linear-gradient(rgba(255,255,255,0.5) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.5) 1px, transparent 1px); background-size: 20px 20px;"></div>
                
                <div class="flex items-center justify-between mb-8 relative z-10">
                    <div>
                        <span class="text-[9px] tracking-[0.25em] uppercase text-sky-500 dark:text-sky-400 font-mono font-bold block mb-1">Streak Telemetry</span>
                        <h2 class="text-lg font-serif font-light tracking-tight text-zinc-900 dark:text-white">Habit Streak Overview</h2>
                    </div>
                    <span class="text-[9px] text-zinc-400 font-mono uppercase tracking-wider">{{ habitStats.length }} habit{{ habitStats.length !== 1 ? 's' : '' }}</span>
                </div>

                <!-- Bar Chart -->
                <div v-if="habitStats.length > 0" class="space-y-4 relative z-10">
                    <div 
                        v-for="(habit, index) in habitStats" 
                        :key="habit.id"
                        class="group flex items-center gap-4 bar-item"
                        :style="{ animationDelay: `${index * 80}ms` }"
                    >
                        <!-- Label -->
                        <div class="w-28 sm:w-36 shrink-0 text-right">
                            <span class="text-xs font-medium text-zinc-700 dark:text-zinc-300 truncate block">{{ habit.name }}</span>
                            <span class="text-[9px] text-zinc-400 dark:text-zinc-600 font-mono uppercase">{{ habit.frequency }}</span>
                        </div>
                        
                        <!-- Bar -->
                        <div class="flex-1 flex items-center gap-3">
                            <div class="flex-1 h-9 bg-zinc-50 dark:bg-zinc-900/50 rounded-lg overflow-hidden relative">
                                <div 
                                    class="h-full rounded-lg transition-all duration-1000 ease-out flex items-center justify-end pr-3 bar-fill"
                                    :class="habit.completed_today 
                                        ? 'bg-gradient-to-r from-sky-500/80 to-sky-400' 
                                        : 'bg-gradient-to-r from-zinc-300/60 to-zinc-200/80 dark:from-zinc-700/60 dark:to-zinc-600/40'"
                                    :style="{ width: `${Math.max((habit.streak / maxStreak) * 100, 8)}%` }"
                                >
                                    <span class="text-[10px] font-bold font-mono" :class="habit.completed_today ? 'text-white' : 'text-zinc-500 dark:text-zinc-400'">{{ habit.streak }}d</span>
                                </div>
                            </div>
                            
                            <!-- Status indicator -->
                            <div class="w-5 h-5 rounded-full shrink-0 flex items-center justify-center" :class="habit.completed_today ? 'bg-emerald-100 dark:bg-emerald-950/40' : 'bg-zinc-100 dark:bg-zinc-900'">
                                <svg v-if="habit.completed_today" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-3 h-3 text-emerald-500">
                                    <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 01.208 1.04l-5 7.5a.75.75 0 01-1.154.114l-3-3a.75.75 0 011.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 011.04-.207z" clip-rule="evenodd" />
                                </svg>
                                <div v-else class="w-1.5 h-1.5 rounded-full bg-zinc-300 dark:bg-zinc-700"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="py-16 flex flex-col items-center justify-center relative z-10">
                    <div class="w-16 h-16 rounded-2xl bg-sky-50 dark:bg-sky-950/30 flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="w-8 h-8 text-sky-400">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                        </svg>
                    </div>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400 font-light mb-1">No telemetry data yet</p>
                    <p class="text-[10px] text-zinc-400 dark:text-zinc-600">Create your first habit to start tracking streaks.</p>
                    <Link href="/habits/create" class="mt-5 inline-flex items-center gap-2 px-5 py-2 text-[10px] font-bold uppercase tracking-widest bg-sky-500 hover:bg-sky-600 text-white rounded-lg transition-all duration-300 shadow-lg shadow-sky-500/20">
                        Create First Habit
                    </Link>
                </div>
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

@keyframes slideIn {
    from { opacity: 0; transform: translateX(-12px); }
    to { opacity: 1; transform: translateX(0); }
}

.bar-item {
    animation: slideIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
}

@keyframes barGrow {
    from { width: 0 !important; }
}

.bar-fill {
    animation: barGrow 1.2s cubic-bezier(0.16, 1, 0.3, 1) both;
    animation-delay: 0.3s;
}
</style>
