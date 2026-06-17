<script setup lang="ts">
import { onMounted, ref } from 'vue';

defineProps<{
    modelValue: string;
    label?: string;
    type?: string;
    error?: string;
    placeholder?: string;
    required?: boolean;
    autocomplete?: string;
}>();

defineEmits(['update:modelValue']);

const input = ref<HTMLInputElement | null>(null);

onMounted(() => {
    if (input.value?.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

defineExpose({ focus: () => input.value?.focus() });
</script>

<template>
    <div class="flex flex-col gap-1 w-full text-left">
        <label v-if="label" class="text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">
            {{ label }} <span v-if="required" class="text-red-500">*</span>
        </label>
        <input
            ref="input"
            :type="type || 'text'"
            :value="modelValue"
            @input="$emit('update:modelValue', ($event.target as HTMLInputElement).value)"
            :placeholder="placeholder"
            :required="required"
            :autocomplete="autocomplete"
            class="w-full px-3 py-2 bg-transparent border border-zinc-200 dark:border-zinc-800 rounded focus:border-black dark:focus:border-white focus:outline-none text-sm text-black dark:text-white placeholder-zinc-400 transition-colors duration-250"
            :class="{ 'border-red-500 focus:border-red-500': error }"
        />
        <span v-if="error" class="text-[11px] text-red-500 mt-0.5 font-medium">
            {{ error }}
        </span>
    </div>
</template>
