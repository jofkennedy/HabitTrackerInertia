<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import ThemeToggle from '@/components/ThemeToggle.vue';

const page = usePage();
const user = computed(() => (page.props as any).auth?.user);

const logout = () => {
    router.post('/logout');
};
</script>

<template>
    <nav class="border-b border-zinc-150 dark:border-zinc-900 py-4 px-6 z-10 sticky top-0 bg-white/80 dark:bg-black/80 backdrop-blur-md">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <Link href="/" class="text-sm font-bold uppercase tracking-widest hover:opacity-85 transition-opacity">
                InertiaApp
            </Link>
            
            <div class="flex items-center gap-6">
                <Link
                    href="/"
                    class="text-xs uppercase tracking-wider font-semibold text-zinc-550 hover:text-black dark:text-zinc-400 dark:hover:text-white transition-colors duration-250"
                >
                    Home
                </Link>
                
                <template v-if="user">
                    <Link
                        href="/dashboard"
                        class="text-xs uppercase tracking-wider font-semibold text-zinc-550 hover:text-black dark:text-zinc-400 dark:hover:text-white transition-colors duration-250"
                    >
                        Dashboard
                    </Link>
                    <Link
                        href="/habits"
                        class="text-xs uppercase tracking-wider font-semibold text-zinc-550 hover:text-black dark:text-zinc-400 dark:hover:text-white transition-colors duration-250"
                    >
                        Habits
                    </Link>
                    <span class="text-xs font-semibold text-zinc-400 dark:text-zinc-500 hidden sm:inline">
                        |
                    </span>
                    <span class="text-xs font-semibold text-zinc-550 dark:text-zinc-400">
                        {{ user.name }}
                    </span>
                    <button
                        @click="logout"
                        class="text-xs uppercase tracking-wider font-semibold text-zinc-550 hover:text-black dark:text-zinc-400 dark:hover:text-white transition-colors duration-250 cursor-pointer"
                    >
                        Log Out
                    </button>
                </template>
                
                <template v-else>
                    <Link
                        href="/login"
                        class="text-xs uppercase tracking-wider font-semibold text-zinc-550 hover:text-black dark:text-zinc-400 dark:hover:text-white transition-colors duration-250"
                    >
                        Sign In
                    </Link>
                    <Link
                        href="/register"
                        class="text-xs uppercase tracking-wider font-semibold px-4 py-2 border border-black dark:border-white hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition-all duration-250 rounded"
                    >
                        Register
                    </Link>
                </template>
                
                <ThemeToggle />
            </div>
        </div>
    </nav>
</template>
