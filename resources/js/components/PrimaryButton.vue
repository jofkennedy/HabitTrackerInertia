<script setup lang="ts">
defineProps<{
    type?: 'submit' | 'button' | 'reset';
    processing?: boolean;
}>();
</script>

<template>
    <button
        :type="type || 'submit'"
        :disabled="processing"
        class="w-full flex items-center justify-center px-4 py-2.5 bg-black hover:bg-zinc-900 dark:bg-white dark:hover:bg-zinc-100 disabled:bg-zinc-200 dark:disabled:bg-zinc-800 text-white dark:text-black disabled:text-zinc-400 dark:disabled:text-zinc-500 font-semibold rounded text-sm transition transform-gpu hover:-translate-y-0.5 active:translate-y-0 duration-200 cursor-pointer disabled:cursor-not-allowed border border-black dark:border-white shadow-sm"
    >
        <span v-if="processing" class="inline-block mr-2 w-3.5 h-3.5 border-2 border-white dark:border-black border-t-transparent rounded-full animate-spin"></span>
        <slot />
    </button>
</template>
