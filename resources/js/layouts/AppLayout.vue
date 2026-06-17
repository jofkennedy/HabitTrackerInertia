<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Navbar from '@/components/Navbar.vue';

defineProps<{
    title?: string;
}>();
</script>

<template>
    <Head :title="title" />

    <div class="min-h-screen flex flex-col justify-between bg-white dark:bg-black text-black dark:text-white transition-colors duration-300 font-sans">
        <!-- Navbar Component -->
        <Navbar />

        <!-- Main Content -->
        <main class="flex-1 flex flex-col w-full">
            <slot />
        </main>

        <!-- Footer -->
        <footer class="py-6 text-center text-[10px] uppercase tracking-wider text-zinc-400 dark:text-zinc-600 border-t border-zinc-150 dark:border-zinc-900 mt-12">
            &copy; 2026 InertiaApp. All rights reserved.
        </footer>
    </div>
</template>
