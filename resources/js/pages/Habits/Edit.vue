<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';

defineOptions({ layout: AppLayout });

const props = defineProps<{
    habit: {
        id: number;
        name: string;
        description: string | null;
        frequency: string;
    };
}>();

const form = useForm({
    name: props.habit.name,
    description: props.habit.description || '',
    frequency: props.habit.frequency,
});

const submit = () => {
    form.put(`/habits/${props.habit.id}`);
};
</script>

<template>
    <div class="flex-1 w-full mx-auto py-10 px-6 animate-fade-in">
        <div class="max-w-xl mx-auto">
            <!-- Back Link -->
            <div class="mb-8">
                <Link href="/habits" class="inline-flex items-center gap-2 text-xs text-zinc-400 dark:text-zinc-500 hover:text-sky-500 dark:hover:text-sky-400 transition-colors group">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3.5 h-3.5 group-hover:-translate-x-0.5 transition-transform">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    Back to Flight Plan
                </Link>
            </div>

            <!-- Form Card -->
            <div class="bg-white dark:bg-zinc-950 border border-zinc-100 dark:border-zinc-900 rounded-2xl overflow-hidden">
                <!-- Card Header -->
                <div class="bg-gradient-to-r from-[#131C2A] to-[#1a2640] p-6 relative overflow-hidden">
                    <div class="absolute inset-0 opacity-[0.04]" style="background-image: linear-gradient(rgba(255,255,255,0.5) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.5) 1px, transparent 1px); background-size: 20px 20px;"></div>
                    <span class="text-[9px] tracking-[0.25em] uppercase text-sky-400/70 font-mono block mb-2 relative z-10">Route Configuration</span>
                    <h2 class="text-lg font-serif font-light text-white relative z-10">Edit Habit</h2>
                    <p class="text-[11px] text-zinc-400 mt-1 relative z-10">Update the details of <span class="text-sky-400">{{ habit.name }}</span></p>
                </div>

                <!-- Form Body -->
                <form @submit.prevent="submit" class="p-6 space-y-6">
                    <!-- Name -->
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-zinc-400 dark:text-zinc-500 flex items-center gap-2">
                            <span class="w-1 h-1 rounded-full bg-sky-400"></span>
                            Habit Name
                        </label>
                        <input
                            v-model="form.name"
                            type="text"
                            placeholder="e.g. Morning Run, Read 15 Minutes, Drink Water"
                            class="w-full bg-zinc-50 dark:bg-zinc-900/50 border border-zinc-200 dark:border-zinc-800 rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-sky-400 dark:focus:border-sky-500 focus:ring-1 focus:ring-sky-400/20 transition-all placeholder-zinc-300 dark:placeholder-zinc-700 text-zinc-900 dark:text-white"
                            required
                            autofocus
                        />
                        <p class="text-red-500 text-[11px] mt-1" v-if="form.errors.name">{{ form.errors.name }}</p>
                    </div>

                    <!-- Description -->
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-zinc-400 dark:text-zinc-500 flex items-center gap-2">
                            <span class="w-1 h-1 rounded-full bg-violet-400"></span>
                            Description
                            <span class="font-normal normal-case tracking-normal text-zinc-300 dark:text-zinc-700">(optional)</span>
                        </label>
                        <textarea
                            v-model="form.description"
                            rows="3"
                            placeholder="Why this habit matters, specific goals, or daily targets..."
                            class="w-full bg-zinc-50 dark:bg-zinc-900/50 border border-zinc-200 dark:border-zinc-800 rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-sky-400 dark:focus:border-sky-500 focus:ring-1 focus:ring-sky-400/20 transition-all placeholder-zinc-300 dark:placeholder-zinc-700 text-zinc-900 dark:text-white resize-none"
                        ></textarea>
                        <p class="text-red-500 text-[11px] mt-1" v-if="form.errors.description">{{ form.errors.description }}</p>
                    </div>

                    <!-- Frequency -->
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-zinc-400 dark:text-zinc-500 flex items-center gap-2">
                            <span class="w-1 h-1 rounded-full bg-amber-400"></span>
                            Frequency
                        </label>
                        <div class="grid grid-cols-2 gap-3">
                            <button
                                type="button"
                                @click="form.frequency = 'daily'"
                                class="px-4 py-3 rounded-lg border text-xs font-semibold uppercase tracking-wider transition-all duration-200 cursor-pointer"
                                :class="form.frequency === 'daily'
                                    ? 'bg-sky-500 border-sky-500 text-white shadow-lg shadow-sky-500/20'
                                    : 'bg-zinc-50 dark:bg-zinc-900/50 border-zinc-200 dark:border-zinc-800 text-zinc-500 dark:text-zinc-400 hover:border-sky-300 dark:hover:border-sky-900'"
                            >
                                ☀️ Daily
                            </button>
                            <button
                                type="button"
                                @click="form.frequency = 'weekly'"
                                class="px-4 py-3 rounded-lg border text-xs font-semibold uppercase tracking-wider transition-all duration-200 cursor-pointer"
                                :class="form.frequency === 'weekly'
                                    ? 'bg-violet-500 border-violet-500 text-white shadow-lg shadow-violet-500/20'
                                    : 'bg-zinc-50 dark:bg-zinc-900/50 border-zinc-200 dark:border-zinc-800 text-zinc-500 dark:text-zinc-400 hover:border-violet-300 dark:hover:border-violet-900'"
                            >
                                📅 Weekly
                            </button>
                        </div>
                        <p class="text-red-500 text-[11px] mt-1" v-if="form.errors.frequency">{{ form.errors.frequency }}</p>
                    </div>

                    <!-- Submit -->
                    <div class="pt-4 border-t border-zinc-100 dark:border-zinc-900/50 flex items-center gap-3">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 text-[10px] font-bold uppercase tracking-widest bg-zinc-900 hover:bg-zinc-800 text-white dark:bg-white dark:hover:bg-zinc-100 dark:text-black rounded-lg transition-all duration-200 shadow-sm disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                        >
                            <svg v-if="form.processing" class="animate-spin w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            {{ form.processing ? 'Updating...' : 'Update Flight Plan' }}
                        </button>
                        <Link href="/habits" class="px-6 py-3 text-[10px] font-bold uppercase tracking-widest text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300 transition-colors">
                            Cancel
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap');

.font-serif {
    font-family: 'Playfair Display', serif;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
</style>
