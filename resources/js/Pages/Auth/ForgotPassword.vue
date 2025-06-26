<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-background px-4 py-12 font-arial">
        <Head title="Forgot Password" />

        <div class="w-full max-w-md bg-white rounded-lg p-8 shadow-md shadow-primary">
            <h2 class="text-2xl font-bold text-primary text-center mb-6">Forgot Password</h2>

            <p class="text-sm text-darklabel text-center mb-4 leading-relaxed">
                Forgot your password? No problem. Enter your email address and we’ll send you a link to reset it.
            </p>

            <div v-if="status" class="mb-4 text-sm font-medium text-green-600 text-center">
                {{ status }}
            </div>

            <form @submit.prevent="submit" class="space-y-5">
                <!-- Email -->
                <div>
                    <InputLabel for="email" value="Email" class="text-darklabel font-medium" />
                    <TextInput
                        id="email"
                        type="email"
                        class="mt-1 block w-full border border-border rounded-md shadow-sm focus:ring-primary focus:border-primary"
                        v-model="form.email"
                        required
                        autofocus
                        autocomplete="username"
                    />
                    <InputError class="mt-2" :message="form.errors.email" />
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-end">
                    <Link :href="route('login')" class="text-sm bg-success hover:bg-success_hover text-lightlabel focus:outline-none focus:ring-2 focus:ring-success font-arial rounded-full px-4 py-2.5 text-center me-2 mb-2">Back</Link>
                    <PrimaryButton
                        class="bg-primary text-white hover:bg-primary_hover transition duration-200"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                    >
                        Email Password Reset Link
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </div>
</template>

