<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthCard from '@/components/AuthCard.vue';
import TextInput from '@/components/TextInput.vue';
import PrimaryButton from '@/components/PrimaryButton.vue';

defineOptions({ layout: AppLayout });

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Register" />

    <AuthCard title="Create Account" subtitle="Join us to get started">
        <form @submit.prevent="submit" class="space-y-4">
            <TextInput
                v-model="form.name"
                label="Full Name"
                placeholder="John Doe"
                :error="form.errors.name"
                required
                autocomplete="name"
                autofocus
            />

            <TextInput
                v-model="form.email"
                label="Email Address"
                type="email"
                placeholder="john@example.com"
                :error="form.errors.email"
                required
                autocomplete="username"
            />

            <TextInput
                v-model="form.password"
                label="Password"
                type="password"
                placeholder="••••••••"
                :error="form.errors.password"
                required
                autocomplete="new-password"
            />

            <TextInput
                v-model="form.password_confirmation"
                label="Confirm Password"
                type="password"
                placeholder="••••••••"
                :error="form.errors.password_confirmation"
                required
                autocomplete="new-password"
            />

            <PrimaryButton :processing="form.processing">
                Create Account
            </PrimaryButton>

            <p class="text-center text-sm text-slate-500 dark:text-slate-400">
                Already have an account?
                <Link href="/login" class="text-blue-600 hover:text-blue-500 font-medium transition">
                    Sign In
                </Link>
            </p>
        </form>
    </AuthCard>
</template>
