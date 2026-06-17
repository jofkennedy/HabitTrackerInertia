<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import Navbar from '@/components/Navbar.vue';
import Sidebar from '@/components/Sidebar.vue';
import FlashMessage from '@/components/FlashMessage.vue';

defineProps<{
    title?: string;
}>();

const isSidebarOpen = ref(false);
</script>

<template>
    <Head :title="title" />
    
    <!-- Global Flash Messages -->
    <FlashMessage />

    <div class="min-h-screen flex flex-col justify-between bg-white dark:bg-black text-black dark:text-white transition-colors duration-300 font-sans">
        <!-- Navbar Component -->
        <Navbar @toggle-sidebar="isSidebarOpen = !isSidebarOpen" />

        <div class="flex-1 flex w-full max-w-7xl mx-auto relative">
            <!-- Sidebar Component -->
            <Sidebar :is-open="isSidebarOpen" @close="isSidebarOpen = false" />

            <!-- Main Content -->
            <main class="flex-1 flex flex-col w-full min-w-0">
                <slot />
            </main>
        </div>

        <!-- Footer -->
        <footer class="py-6 text-center text-[10px] uppercase tracking-wider text-zinc-400 dark:text-zinc-600 border-t border-zinc-150 dark:border-zinc-900 mt-12 w-full">
            &copy; 2026 InertiaApp. All rights reserved.
        </footer>
    </div>
</template>
