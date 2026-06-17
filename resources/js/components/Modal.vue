<script setup lang="ts">
import { onMounted, onUnmounted, watch } from 'vue';

const props = withDefaults(
    defineProps<{
        show: boolean;
        maxWidth?: 'sm' | 'md' | 'lg' | 'xl' | '2xl';
        closeable?: boolean;
    }>(),
    {
        maxWidth: 'md',
        closeable: true,
    }
);

const emit = defineEmits<{
    (e: 'close'): void;
}>();

watch(
    () => props.show,
    (value) => {
        if (value) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    }
);

const close = () => {
    if (props.closeable) {
        emit('close');
    }
};

const closeOnEscape = (e: KeyboardEvent) => {
    if (e.key === 'Escape' && props.show) {
        close();
    }
};

onMounted(() => document.addEventListener('keydown', closeOnEscape));
onUnmounted(() => {
    document.removeEventListener('keydown', closeOnEscape);
    document.body.style.overflow = '';
});

const maxWidthClass = {
    sm: 'sm:max-w-sm',
    md: 'sm:max-w-md',
    lg: 'sm:max-w-lg',
    xl: 'sm:max-w-xl',
    '2xl': 'sm:max-w-2xl',
}[props.maxWidth];
</script>

<template>
    <Teleport to="body">
        <Transition name="modal-fade">
            <div 
                v-if="show" 
                class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0 flex items-center justify-center"
            >
                <!-- Backdrop -->
                <div 
                    class="fixed inset-0 bg-black/45 backdrop-blur-xs transition-opacity" 
                    @click="close"
                ></div>

                <!-- Modal Dialog -->
                <Transition name="modal-scale">
                    <div 
                        v-if="show"
                        :class="[
                            'w-full bg-white dark:bg-zinc-950 border border-zinc-150 dark:border-zinc-900/60 rounded-xl overflow-hidden shadow-2xl transition-all duration-300 transform-gpu z-10',
                            maxWidthClass
                        ]"
                    >
                        <slot />
                    </div>
                </Transition>
            </div>
        </Transition>
    </Teleport>
</template>

<style scoped>
.modal-fade-enter-active,
.modal-fade-leave-active {
    transition: opacity 0.25s ease;
}
.modal-fade-enter-from,
.modal-fade-leave-to {
    opacity: 0;
}

.modal-scale-enter-active {
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.modal-scale-leave-active {
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}
.modal-scale-enter-from {
    opacity: 0;
    transform: scale(0.92) translateY(8px);
}
.modal-scale-leave-to {
    opacity: 0;
    transform: scale(0.96) translateY(4px);
}
</style>
