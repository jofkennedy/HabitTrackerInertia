<script setup lang="ts">
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthCard from '@/components/AuthCard.vue';
import TextInput from '@/components/TextInput.vue';
import PrimaryButton from '@/components/PrimaryButton.vue';

defineOptions({ layout: AppLayout });

import Checkbox from '@/components/Checkbox.vue';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    router.post('/login', {
        email: form.email,
        password: form.password,
        remember: form.remember,
    }, {
        onStart: () => { form.processing = true; },
        onFinish: () => {
            form.processing = false;
            form.reset('password');
        },
        onError: (errors) => {
            form.clearErrors();
            form.setError(errors);
        }
    });
};
</script>

<template>
    <Head title="Log In" />

    <AuthCard title="Welcome Back" subtitle="Log in to access your dashboard">
        <form @submit.prevent="submit" class="space-y-4">
            <TextInput
                v-model="form.email"
                label="Email Address"
                type="email"
                placeholder="you@example.com"
                :error="form.errors.email"
                required
                autocomplete="username"
                autofocus
            />

            <TextInput
                v-model="form.password"
                label="Password"
                type="password"
                placeholder="••••••••"
                :error="form.errors.password"
                required
                autocomplete="current-password"
            />

            <div class="flex items-center justify-between py-1">
                <Checkbox v-model:checked="form.remember" label="Remember me" />
            </div>

            <PrimaryButton :processing="form.processing">
                Sign In
            </PrimaryButton>

            <p class="text-center text-sm text-slate-500 dark:text-slate-400">
                Don't have an account?
                <Link href="/register" class="text-blue-600 hover:text-blue-500 font-medium transition">
                    Register
                </Link>
            </p>
        </form>
    </AuthCard>
</template>
