<script setup lang="ts">
import ThemeToggle from '@/components/ThemeToggle.vue';
import { ref } from 'vue';

defineProps<{
    title: string;
    subtitle?: string;
}>();

const card = ref<HTMLElement | null>(null);

const handleMouseMove = (e: MouseEvent) => {
    if (!card.value) return;
    const rect = card.value.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    
    const xc = rect.width / 2;
    const yc = rect.height / 2;
    const rotateX = -(y - yc) / 30; // Sangat tipis dan smooth
    const rotateY = (x - xc) / 30;
    
    card.value.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.005, 1.005, 1.005)`;
};

const handleMouseLeave = () => {
    if (!card.value) return;
    card.value.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
};
</script>

<template>
    <div class="min-h-screen flex flex-col justify-center items-center bg-white dark:bg-black text-black dark:text-white p-6 relative transition-colors duration-300 font-sans">
        <!-- Theme Toggle -->
        <div class="absolute top-6 right-6">
            <ThemeToggle />
        </div>

        <!-- 3D Card container -->
        <div 
            ref="card"
            @mousemove="handleMouseMove"
            @mouseleave="handleMouseLeave"
            class="w-full max-w-md bg-white dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-900 rounded-lg p-8 space-y-6 shadow-[0_2px_15px_rgba(0,0,0,0.02)] dark:shadow-[0_2px_25px_rgba(0,0,0,0.6)] transition-all duration-300 ease-out transform-gpu"
        >
            <div class="space-y-1.5 text-left">
                <h1 class="text-lg font-bold tracking-tight">{{ title }}</h1>
                <p v-if="subtitle" class="text-xs text-zinc-500 dark:text-zinc-400">{{ subtitle }}</p>
            </div>
            <slot />
        </div>
    </div>
</template>
