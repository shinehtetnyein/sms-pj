<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-background px-4 py-12 font-arial">
        <Head title="Log in" />

        <div class="w-full max-w-md bg-white rounded-lg p-8 shadow-md shadow-primary">
            <h1 class="text-2xl font-semibold text-primary text-center mb-6 uppercase">Login to Your Account</h1>
            <div v-if="status" class="mb-4 text-sm font-medium text-green-500">
                {{ status }}
            </div>
            <form @submit.prevent="submit" class="space-y-5">
                <!-- Email -->
                <div>
                    <InputLabel for="email" value="Email" class="text-darklabel mb-1 block" />
                    <TextInput
                        id="email"
                        type="email"
                        class="mt-1 block w-full rounded-md"
                        v-model="form.email"
                        required
                        autofocus
                        autocomplete="username"
                    />
                    <InputError class="mt-1 text-danger text-sm" :message="form.errors.email" />
                </div>
                <!-- Password -->
                <div>
                    <InputLabel for="password" value="Password" class="text-darklabel mb-1 block" />
                    <TextInput
                        id="password"
                        type="password"
                        class="mt-1 block w-full rounded-md"
                        v-model="form.password"
                        required
                        autocomplete="current-password"
                    />
                    <InputError class="mt-1 text-danger text-sm" :message="form.errors.password" />
                </div>
                <!-- Remember Me -->
                <div class="flex items-center">
                    <Checkbox name="remember" v-model:checked="form.remember" class="text-primary focus:ring-primary" />
                    <span class="ms-2 text-sm text-primary">Remember me</span>
                </div>
                <!-- Actions -->
                <div class="flex items-center justify-between">
                    <Link
                        v-if="canResetPassword"
                        :href="route('password.request')"
                        class="text-sm text-danger underline hover:text-danger_hover"
                    >
                        Forgot your password?
                    </Link>
                    <PrimaryButton
                        :class="{ 'opacity-50': form.processing }"
                        :disabled="form.processing"
                    >
                        Log in
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </div>
</template>
