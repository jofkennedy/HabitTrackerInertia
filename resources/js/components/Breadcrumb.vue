<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

defineProps<{
    items: Array<{
        label: string;
        url?: string;
    }>;
}>();
</script>

<template>
    <nav aria-label="Breadcrumb" class="flex py-2 text-zinc-500 dark:text-zinc-400 font-sans text-xs">
        <ol class="inline-flex items-center space-x-1.5 md:space-x-2">
            <li class="inline-flex items-center">
                <Link 
                    href="/" 
                    class="inline-flex items-center gap-1.5 hover:text-zinc-900 dark:hover:text-zinc-50 transition-colors"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-3.5 h-3.5">
                        <path fill-rule="evenodd" d="M8 2a.75.75 0 0 1 .588.28l4.5 5.5a.75.75 0 0 1-.225 1.22l-1.085.39a.75.75 0 0 1-1.018-.62V13a1 1 0 0 1-1 1H9v-3.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5V14H5a1 1 0 0 1-1-1V8.77l-1.085-.39a.75.75 0 0 1-.225-1.22l4.5-5.5A.75.75 0 0 1 8 2Z" clip-rule="evenodd" />
                    </svg>
                    <span>Home</span>
                </Link>
            </li>
            <li v-for="(item, idx) in items" :key="idx" class="inline-flex items-center gap-1.5 md:gap-2">
                <!-- Chevron divider -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-3 h-3 text-zinc-300 dark:text-zinc-700 shrink-0">
                    <path fill-rule="evenodd" d="M6.22 4.22a.75.75 0 0 1 1.06 0l3.25 3.25a.75.75 0 0 1 0 1.06l-3.25 3.25a.75.75 0 0 1-1.06-1.06L9.19 8 6.22 5.03a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                </svg>
                
                <Link
                    v-if="item.url && idx < items.length - 1"
                    :href="item.url"
                    class="hover:text-zinc-900 dark:hover:text-zinc-50 transition-colors font-medium"
                >
                    {{ item.label }}
                </Link>
                <span 
                    v-else 
                    class="font-semibold text-zinc-900 dark:text-zinc-50 cursor-default"
                >
                    {{ item.label }}
                </span>
            </li>
        </ol>
    </nav>
</template>
