<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const page = usePage();
const flash = computed(() => (page.props as any).flash || {});

const show = ref(false);
const message = ref('');
const type = ref<'success' | 'error' | 'info'>('success');
let timer: ReturnType<typeof setTimeout>;

const dismiss = () => {
    show.value = false;
};

const triggerToast = (msg: string, msgType: 'success' | 'error' | 'info') => {
    show.value = false;
    clearTimeout(timer);
    
    // Slight delay to allow animation reset
    setTimeout(() => {
        message.value = msg;
        type.value = msgType;
        show.value = true;
        
        timer = setTimeout(() => {
            show.value = false;
        }, 5000);
    }, 50);
};

// Watch flash success messages
watch(
    () => flash.value.success,
    (newVal) => {
        if (newVal) triggerToast(newVal, 'success');
    },
    { immediate: true }
);

// Watch flash error messages
watch(
    () => flash.value.error,
    (newVal) => {
        if (newVal) triggerToast(newVal, 'error');
    },
    { immediate: true }
);

// Watch flash info/message
watch(
    () => flash.value.message,
    (newVal) => {
        if (newVal) triggerToast(newVal, 'info');
    },
    { immediate: true }
);
</script>

<template>
    <Transition name="toast">
        <div 
            v-if="show" 
            class="fixed bottom-6 right-6 z-50 flex items-center justify-between gap-3 w-full max-w-sm p-4 rounded-lg border bg-white dark:bg-zinc-950 text-xs font-medium shadow-[0_4px_20px_rgba(0,0,0,0.08)] dark:shadow-[0_4px_30px_rgba(0,0,0,0.6)] font-sans transition-all duration-300"
            :class="[
                type === 'success' ? 'border-emerald-100 dark:border-emerald-950/50 text-emerald-800 dark:text-emerald-350' : '',
                type === 'error' ? 'border-red-100 dark:border-red-950/50 text-red-800 dark:text-red-350' : '',
                type === 'info' ? 'border-blue-100 dark:border-blue-950/50 text-blue-800 dark:text-blue-350' : '',
            ]"
        >
            <div class="flex items-center gap-2.5 truncate">
                <!-- Success icon -->
                <svg v-if="type === 'success'" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4 text-emerald-500 shrink-0">
                    <path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14Zm3.844-8.791a.75.75 0 0 0-1.188-.918l-3.7 4.79-1.649-1.833a.75.75 0 1 0-1.114 1.004l2.25 2.5a.75.75 0 0 0 1.15-.043l4.241-5.499Z" clip-rule="evenodd" />
                </svg>
                <!-- Error icon -->
                <svg v-else-if="type === 'error'" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4 text-red-500 shrink-0">
                    <path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14ZM8 4a.75.75 0 0 1 .75.75v3a.75.75 0 0 1-1.5 0v-3A.75.75 0 0 1 8 4Zm0 6a.75.75 0 1 0 0 1.5.75.75 0 0 0 0-1.5Z" clip-rule="evenodd" />
                </svg>
                <!-- Info icon -->
                <svg v-else xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4 text-blue-500 shrink-0">
                    <path fill-rule="evenodd" d="M15 8A7 7 0 1 1 1 8a7 7 0 0 1 14 0ZM9 5a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM8 7a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 8 7Z" clip-rule="evenodd" />
                </svg>
                <span class="truncate">{{ message }}</span>
            </div>
            
            <button 
                @click="dismiss" 
                class="text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 transition-colors p-0.5 rounded cursor-pointer"
                aria-label="Dismiss toast"
            >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-3.5 h-3.5">
                    <path d="M5.28 4.22a.75.75 0 0 0-1.06 1.06L6.94 8 4.22 10.72a.75.75 0 1 0 1.06 1.06L8 9.06l2.72 2.72a.75.75 0 1 0 1.06-1.06L9.06 8l2.72-2.72a.75.75 0 0 0-1.06-1.06L8 6.94 5.28 4.22Z" />
                </svg>
            </button>
        </div>
    </Transition>
</template>

<style scoped>
.toast-enter-active {
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}
.toast-leave-active {
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
}
.toast-enter-from {
    opacity: 0;
    transform: translateY(20px) scale(0.95);
}
.toast-leave-to {
    opacity: 0;
    transform: translateY(10px) scale(0.98);
}
</style>
