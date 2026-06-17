<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';

defineOptions({ layout: AppLayout });

const hero = ref<HTMLElement | null>(null);

const handleMouseMove = (e: MouseEvent) => {
    if (!hero.value) return;
    const rect = hero.value.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    
    const xc = rect.width / 2;
    const yc = rect.height / 2;
    const rotateX = -(y - yc) / 40;
    const rotateY = (x - xc) / 40;
    
    hero.value.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.005, 1.005, 1.005)`;
};

const handleMouseLeave = () => {
    if (!hero.value) return;
    hero.value.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
};
</script>

<template>
    <!-- Main Hero -->
    <div class="flex-1 flex flex-col items-center justify-center px-6 max-w-xl mx-auto z-10 w-full py-12">
        <div 
            ref="hero"
            @mousemove="handleMouseMove"
            @mouseleave="handleMouseLeave"
            class="w-full bg-white dark:bg-zinc-950 border border-zinc-150 dark:border-zinc-900 rounded-lg p-10 space-y-6 text-center shadow-[0_2px_20px_rgba(0,0,0,0.02)] dark:shadow-[0_2px_30px_rgba(0,0,0,0.5)] transition-all duration-300 ease-out transform-gpu"
        >
            <div class="space-y-3">
                <span class="text-[10px] tracking-widest uppercase text-zinc-400 dark:text-zinc-500 font-semibold">
                    Minimalist Web Application
                </span>
                <h1 class="text-3xl font-extrabold tracking-tight">
                    Simple & Clean.
                    </h1>
                <p class="text-zinc-500 dark:text-zinc-400 text-xs leading-relaxed max-w-sm mx-auto">
                    A monochrome, lightweight authentication template built using Laravel, Inertia, and Vue 3. Focused on DRY & SRP architectures.
                </p>
            </div>

            <div class="pt-4 flex justify-center">
                <Link
                    v-if="$page.props.auth?.user"
                    href="/dashboard"
                    class="px-5 py-2.5 text-xs font-bold uppercase tracking-wider bg-black hover:bg-zinc-900 text-white dark:bg-white dark:hover:bg-zinc-100 dark:text-black border border-black dark:border-white transition rounded cursor-pointer transform-gpu hover:-translate-y-0.5 active:translate-y-0 duration-200"
                >
                    Dashboard
                </Link>
                <Link
                    v-else
                    href="/login"
                    class="px-5 py-2.5 text-xs font-bold uppercase tracking-wider bg-black hover:bg-zinc-900 text-white dark:bg-white dark:hover:bg-zinc-100 dark:text-black border border-black dark:border-white transition rounded cursor-pointer transform-gpu hover:-translate-y-0.5 active:translate-y-0 duration-200"
                >
                    Get Started
                </Link>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}
.flex-1 {
    animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
</style>