<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps<{
    isOpen: boolean;
}>();

const page = usePage();
const user = computed(() => (page.props as any).auth?.user);

const logout = () => {
    router.post('/logout');
};

const isActive = (path: string) => {
    if (path === '/') {
        return page.url === '/';
    }
    return page.url.startsWith(path);
};
</script>

<template>
    <!-- Sidebar Overlay for Mobile -->
    <div
        v-if="isOpen"
        class="fixed inset-0 z-20 bg-black/40 backdrop-blur-xs transition-opacity md:hidden"
        @click="$emit('close')"
    ></div>

    <!-- Sidebar Aside -->
    <aside
        :class="[
            'fixed top-0 bottom-0 left-0 z-30 w-64 bg-white dark:bg-black border-r border-zinc-100 dark:border-zinc-900 pt-20 px-4 transition-transform duration-300 flex flex-col justify-between md:translate-x-0 md:static md:h-[calc(100vh-65px)] md:pt-6 pb-6',
            isOpen ? 'translate-x-0' : '-translate-x-full'
        ]"
    >
        <div class="space-y-6">
            <div class="px-3">
                <p class="text-[10px] font-semibold text-zinc-400 dark:text-zinc-500 uppercase tracking-widest">
                    Workspace
                </p>
            </div>
            
            <nav class="space-y-1">
                <!-- Home Link -->
                <Link
                    href="/"
                    :class="[
                        'flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-semibold transition-all duration-200',
                        isActive('/') 
                            ? 'bg-zinc-900 text-white dark:bg-zinc-100 dark:text-black shadow-sm' 
                            : 'text-zinc-500 hover:bg-zinc-50 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-900/40 dark:hover:text-zinc-100'
                    ]"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    <span>Home</span>
                </Link>

                <!-- Auth Navigation -->
                <template v-if="user">
                    <Link
                        href="/dashboard"
                        :class="[
                            'flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-semibold transition-all duration-200',
                            isActive('/dashboard') 
                                ? 'bg-zinc-900 text-white dark:bg-zinc-100 dark:text-black shadow-sm' 
                                : 'text-zinc-500 hover:bg-zinc-50 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-900/40 dark:hover:text-zinc-100'
                        ]"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>
                        <span>Dashboard</span>
                    </Link>
                    
                    <Link
                        href="/habits"
                        :class="[
                            'flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-semibold transition-all duration-200',
                            isActive('/habits') 
                                ? 'bg-zinc-900 text-white dark:bg-zinc-100 dark:text-black shadow-sm' 
                                : 'text-zinc-500 hover:bg-zinc-50 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-900/40 dark:hover:text-zinc-100'
                        ]"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.03 0 1.9.693 2.166 1.638m-7.377 12.408l2.25 2.25m0 0l4.5-4.5m-4.5 4.5V12" />
                        </svg>
                        <span>Habits</span>
                    </Link>
                </template>

                <!-- Guest Navigation -->
                <template v-else>
                    <Link
                        href="/login"
                        :class="[
                            'flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-semibold transition-all duration-200',
                            isActive('/login') 
                                ? 'bg-zinc-900 text-white dark:bg-zinc-100 dark:text-black shadow-sm' 
                                : 'text-zinc-500 hover:bg-zinc-50 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-900/40 dark:hover:text-zinc-100'
                        ]"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                        </svg>
                        <span>Sign In</span>
                    </Link>
                    <Link
                        href="/register"
                        :class="[
                            'flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-semibold transition-all duration-200',
                            isActive('/register') 
                                ? 'bg-zinc-900 text-white dark:bg-zinc-100 dark:text-black shadow-sm' 
                                : 'text-zinc-500 hover:bg-zinc-50 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-900/40 dark:hover:text-zinc-100'
                        ]"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                        </svg>
                        <span>Register</span>
                    </Link>
                </template>
            </nav>
        </div>

        <!-- Sidebar Footer (User / Action Area) -->
        <div class="border-t border-zinc-100 dark:border-zinc-900 pt-4 px-3 space-y-4">
            <template v-if="user">
                <div class="flex flex-col gap-0.5">
                    <span class="text-[10px] font-bold text-zinc-400 dark:text-zinc-650 uppercase tracking-widest">
                        Logged in as
                    </span>
                    <span class="text-xs font-semibold text-zinc-850 dark:text-zinc-200 truncate">
                        {{ user.name }}
                    </span>
                    <span class="text-[10px] text-zinc-400 dark:text-zinc-500 truncate">
                        {{ user.email }}
                    </span>
                </div>
                
                <button
                    @click="logout"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-semibold text-red-650 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/20 transition-all duration-200 cursor-pointer"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                    <span>Log Out</span>
                </button>
            </template>
            <template v-else>
                <div class="text-[10px] font-semibold text-zinc-400 dark:text-zinc-500 text-center uppercase tracking-wider py-2">
                    Guest Mode
                </div>
            </template>
        </div>
    </aside>
</template>
