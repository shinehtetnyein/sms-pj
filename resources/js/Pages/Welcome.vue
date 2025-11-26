<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <GuestLayout>
        <Head title="Home" />
        <section class="flex-grow flex flex-col items-center justify-center text-center px-4">
            <h1 class="text-4xl md:text-5xl font-bold text-primary mb-6">
                Welcome to Our School!
            </h1>
            <p class="text-md sm:text-lg md:text-xl text-darklabel mb-8 max-w-xl">
                Experience seamless management with our <span class="font-semibold text-primary">School Management System</span> — designed to simplify daily tasks and enhance efficiency.
            </p>

            <Link
                :href="route('login')"
                class="bg-primary text-white px-6 py-3 rounded-lg text-lg font-semibold hover:bg-primary_hover transition"
            >
                Go to Login
            </Link>
        </section>

        <footer class="bg-primary border-t-2 border-warning mt-auto">
            <div class="mx-auto w-full max-w-screen-xl p-4 py-3 lg:py-6 text-center">
                <span class="text-sm text-lightlabel font-arial">
                    © 2025 School Management System. All Rights Reserved.
                </span>
            </div>
        </footer>
    </GuestLayout>
</template>
