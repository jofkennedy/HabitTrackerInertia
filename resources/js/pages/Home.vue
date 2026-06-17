<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { onMounted } from 'vue';
import { animate, svg, stagger } from 'animejs';

defineOptions({ layout: AppLayout });

onMounted(() => {
    animate(svg.createDrawable('.line'), {
        draw: ['0 0', '0 1', '1 1'],
        ease: 'inOutQuad',
        duration: 2000,
        delay: stagger(100),
        loop: true
    });
});
</script>

<template>
    <!-- Main Hero -->
    <div class="flex-1 flex flex-col items-center justify-center px-6 max-w-lg mx-auto w-full py-16">
        <div class="w-full text-center space-y-8">
            <div class="space-y-4 animate-fade-in">
                <span class="text-[10px] tracking-widest uppercase text-zinc-400 dark:text-zinc-500 font-medium">
                    Minimalist Web Application
                </span>
                
                <!-- SVG Animated Title -->
                <div class="h-16 flex items-center justify-center">
                    <svg viewBox="0 0 320 60" class="w-full max-w-xs text-zinc-900 dark:text-zinc-50">
                        <text 
                            x="50%" 
                            y="40" 
                            text-anchor="middle" 
                            class="line text-3xl font-light tracking-wide fill-none stroke-zinc-900 dark:stroke-zinc-50"
                            stroke-width="1.2"
                            style="font-family: 'Instrument Sans', sans-serif;"
                        >
                            Simple & Clean.
                        </text>
                    </svg>
                </div>

                <p class="text-zinc-500 dark:text-zinc-400 text-xs leading-relaxed max-w-xs mx-auto font-normal">
                    A monochrome, lightweight authentication template built using Laravel, Inertia, and Vue 3.
                </p>
            </div>

            <div class="flex justify-center pt-2">
                <Link
                    v-if="$page.props.auth?.user"
                    href="/dashboard"
                    class="px-6 py-2.5 text-[11px] font-medium uppercase tracking-wider bg-zinc-900 hover:bg-black text-zinc-50 dark:bg-zinc-100 dark:hover:bg-white dark:text-zinc-950 transition duration-200 rounded-sm"
                >
                    Dashboard
                </Link>
                <Link
                    v-else
                    href="/login"
                    class="px-6 py-2.5 text-[11px] font-medium uppercase tracking-wider bg-zinc-900 hover:bg-black text-zinc-50 dark:bg-zinc-100 dark:hover:bg-white dark:text-zinc-950 transition duration-200 rounded-sm"
                >
                    Get Started
                </Link>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
</style>