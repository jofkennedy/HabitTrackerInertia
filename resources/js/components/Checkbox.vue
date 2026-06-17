<script setup lang="ts">
import { computed } from 'vue';

const emit = defineEmits(['update:checked']);

const props = defineProps<{
    checked: boolean;
    value?: any;
    label?: string;
}>();

const proxyChecked = computed({
    get() {
        return props.checked;
    },
    set(val) {
        emit('update:checked', val);
    },
});
</script>

<template>
    <label class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 select-none cursor-pointer">
        <input
            type="checkbox"
            v-model="proxyChecked"
            :value="value"
            class="w-4 h-4 rounded border-zinc-200 dark:border-zinc-800 bg-transparent text-black dark:text-white focus:ring-0 focus:ring-offset-0 focus:outline-none transition cursor-pointer"
        />
        <span v-if="label">{{ label }}</span>
    </label>
</template>
