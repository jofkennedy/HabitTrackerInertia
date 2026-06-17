<script setup lang="ts">
interface Props {
    variant?: 'text' | 'card' | 'table' | 'list';
    rows?: number;
}

withDefaults(defineProps<Props>(), {
    variant: 'text',
    rows: 3,
});
</script>

<template>
    <div class="w-full animate-pulse space-y-4 font-sans">
        <!-- Card Variant -->
        <template v-if="variant === 'card'">
            <div 
                v-for="r in rows" 
                :key="r" 
                class="w-full p-6 border border-zinc-100 dark:border-zinc-900 rounded-xl bg-zinc-50/50 dark:bg-zinc-950/20 space-y-4"
            >
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-zinc-200 dark:bg-zinc-800"></div>
                    <div class="space-y-2 flex-1">
                        <div class="h-3 w-1/3 bg-zinc-200 dark:bg-zinc-800 rounded"></div>
                        <div class="h-2.5 w-1/4 bg-zinc-200 dark:bg-zinc-800 rounded"></div>
                    </div>
                </div>
                <div class="space-y-2">
                    <div class="h-2.5 w-full bg-zinc-200 dark:bg-zinc-800 rounded"></div>
                    <div class="h-2.5 w-5/6 bg-zinc-200 dark:bg-zinc-800 rounded"></div>
                    <div class="h-2.5 w-2/3 bg-zinc-200 dark:bg-zinc-800 rounded"></div>
                </div>
            </div>
        </template>

        <!-- Table Variant -->
        <template v-else-if="variant === 'table'">
            <div class="border border-zinc-100 dark:border-zinc-900 rounded-xl overflow-hidden bg-white dark:bg-zinc-950">
                <div class="border-b border-zinc-100 dark:border-zinc-900 bg-zinc-50/50 dark:bg-zinc-900/30 px-6 py-4 flex gap-4">
                    <div class="h-3 w-12 bg-zinc-200 dark:bg-zinc-800 rounded"></div>
                    <div class="h-3 w-32 bg-zinc-200 dark:bg-zinc-800 rounded"></div>
                    <div class="h-3 w-40 bg-zinc-200 dark:bg-zinc-800 rounded flex-1"></div>
                </div>
                <div class="divide-y divide-zinc-100 dark:divide-zinc-900">
                    <div v-for="r in rows" :key="r" class="px-6 py-5 flex gap-4">
                        <div class="h-3 w-12 bg-zinc-200 dark:bg-zinc-800 rounded"></div>
                        <div class="h-3 w-32 bg-zinc-200 dark:bg-zinc-800 rounded"></div>
                        <div class="h-3 w-40 bg-zinc-200 dark:bg-zinc-800 rounded flex-1"></div>
                    </div>
                </div>
            </div>
        </template>

        <!-- List Variant -->
        <template v-else-if="variant === 'list'">
            <div class="divide-y divide-zinc-100 dark:divide-zinc-900 bg-white dark:bg-zinc-950 rounded-xl border border-zinc-100 dark:border-zinc-900">
                <div v-for="r in rows" :key="r" class="p-4 flex justify-between items-center gap-4">
                    <div class="flex items-center gap-3 flex-1">
                        <div class="w-8 h-8 rounded-lg bg-zinc-200 dark:bg-zinc-800"></div>
                        <div class="space-y-1.5 flex-1">
                            <div class="h-3 w-1/4 bg-zinc-200 dark:bg-zinc-800 rounded"></div>
                            <div class="h-2.5 w-1/3 bg-zinc-200 dark:bg-zinc-800 rounded"></div>
                        </div>
                    </div>
                    <div class="w-16 h-6 rounded bg-zinc-200 dark:bg-zinc-800"></div>
                </div>
            </div>
        </template>

        <!-- Text Variant -->
        <template v-else>
            <div v-for="r in rows" :key="r" class="space-y-2">
                <div class="h-3 w-1/4 bg-zinc-200 dark:bg-zinc-800 rounded"></div>
                <div class="h-2.5 w-full bg-zinc-200 dark:bg-zinc-800 rounded"></div>
                <div class="h-2.5 w-5/6 bg-zinc-200 dark:bg-zinc-800 rounded"></div>
            </div>
        </template>
    </div>
</template>
