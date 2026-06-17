<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import ThemeToggle from '@/components/ThemeToggle.vue';

defineEmits<{
    (e: 'toggle-sidebar'): void;
}>();

const page = usePage();
const user = computed(() => (page.props as any).auth?.user);
</script>

<template>
    <nav class="py-4 px-6 z-40 sticky top-0 bg-white/85 dark:bg-black/85 backdrop-blur-md border-b border-zinc-100/80 dark:border-zinc-900/60 transition-all duration-300">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <!-- Brand Logo & Sidebar Toggle (Always visible) -->
            <div class="flex items-center gap-2">
                <button
                    @click="$emit('toggle-sidebar')"
                    class="p-1.5 rounded-lg text-zinc-500 hover:text-black dark:text-zinc-400 dark:hover:text-white hover:bg-zinc-100 dark:hover:bg-zinc-900/50 transition-colors cursor-pointer mr-1"
                    title="Toggle Sidebar"
                    aria-label="Toggle sidebar"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
                    </svg>
                </button>
                <Link href="/" class="text-sm font-black uppercase tracking-widest hover:opacity-80 transition-opacity flex items-center gap-2">
                    <span class="w-5.5 h-5.5 bg-black dark:bg-white rounded-full flex items-center justify-center text-white dark:text-black font-serif text-xs">I</span>
                    <span>InertiaApp</span>
                </Link>
            </div>
            
            <!-- Global Theme Toggle -->
            <div class="flex items-center">
                <ThemeToggle />
            </div>
        </div>
    </nav>
</template>
