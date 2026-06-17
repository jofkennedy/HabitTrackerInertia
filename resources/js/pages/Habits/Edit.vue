<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import TextInput from '@/components/TextInput.vue';
import PrimaryButton from '@/components/PrimaryButton.vue';

defineOptions({ layout: AppLayout });

const props = defineProps<{
    habit: {
        id: number;
        name: string;
        description: string | null;
        frequency: string;
    };
}>();

const form = useForm({
    name: props.habit.name,
    description: props.habit.description || '',
    frequency: props.habit.frequency,
});

const submit = () => {
    form.put(`/habits/${props.habit.id}`);
};
</script>

<template>
    <div class="max-w-xl w-full mx-auto py-12 px-6 flex-1 flex flex-col justify-start">
        <div class="mb-8 flex items-center gap-2">
            <Link href="/habits" class="text-xs text-zinc-400 dark:text-zinc-500 hover:text-black dark:hover:text-white transition">
                ← Back to Habits
            </Link>
        </div>

        <div class="w-full bg-white dark:bg-zinc-950 border border-zinc-150 dark:border-zinc-900 rounded-lg p-8 shadow-[0_2px_15px_rgba(0,0,0,0.01)]">
            <div class="space-y-1 mb-6">
                <h2 class="text-lg font-bold tracking-tight">Edit Habit</h2>
                <p class="text-xs text-zinc-400 dark:text-zinc-500">
                    Update details or change tracking settings for this habit.
                </p>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <TextInput
                    v-model="form.name"
                    label="Habit Name"
                    placeholder="e.g. 15 Minutes Reading, Workout, Drink Water"
                    :error="form.errors.name"
                    required
                    autofocus
                />

                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500">
                        Description (Optional)
                    </label>
                    <textarea
                        v-model="form.description"
                        rows="3"
                        placeholder="Detail your goals, why this matters, or specific instructions."
                        class="w-full bg-zinc-50 dark:bg-zinc-900/50 border border-zinc-200 dark:border-zinc-800 rounded px-3 py-2 text-xs focus:outline-none focus:border-black dark:focus:border-white transition placeholder-zinc-300 dark:placeholder-zinc-700 text-black dark:text-white"
                    ></textarea>
                    <p class="text-red-500 text-xs mt-1" v-if="form.errors.description">{{ form.errors.description }}</p>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500">
                        Frequency
                    </label>
                    <select
                        v-model="form.frequency"
                        class="w-full bg-zinc-50 dark:bg-zinc-900/50 border border-zinc-200 dark:border-zinc-800 rounded px-3 py-2 text-xs focus:outline-none focus:border-black dark:focus:border-white transition text-black dark:text-white"
                    >
                        <option value="daily">Daily</option>
                        <option value="weekly">Weekly</option>
                    </select>
                    <p class="text-red-500 text-xs mt-1" v-if="form.errors.frequency">{{ form.errors.frequency }}</p>
                </div>

                <div class="pt-2">
                    <PrimaryButton :processing="form.processing">
                        Update Habit
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </div>
</template>
