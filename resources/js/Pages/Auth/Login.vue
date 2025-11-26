<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import ValidateTransition from '@/Transitions/ValidateTransition.vue';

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
            <Link
                :href="route('home')"
                class="block text-2xl font-semibold text-primary hover:text-primary_hover uppercase text-center mb-5"
            >
                Login to Your Account
            </Link>
            <div v-if="status" class="mb-4 text-sm font-medium text-green-500">
                {{ status }}
            </div>
            <form @submit.prevent="submit" class="space-y-5">
                <div>
                    <div class="flex items-center gap-1">
                        <InputLabel for="email" value="Email" />
                        <ValidateTransition>
                            <InputError :message="form.errors.email" />
                        </ValidateTransition>
                    </div>
                    <TextInput
                        type="email"
                        id="email"
                        v-model="form.email"
                        class="mt-1 block w-full"
                        @input="form.clearErrors('email')"
                        required
                        autofocus
                        autocomplete="username"
                    />
                </div>

                <div>
                    <div class="flex items-center gap-1">
                        <InputLabel for="password" value="Passport" />
                        <ValidateTransition>
                            <InputError :message="form.errors.password" />
                        </ValidateTransition>
                    </div>
                    <TextInput
                        type="password"
                        id="password"
                        class="mt-1 block w-full"
                        @input="form.clearErrors('password')"
                        v-model="form.password"
                        required
                        autocomplete="current-password"
                    />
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
