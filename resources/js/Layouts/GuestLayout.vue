<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="bg-white min-h-screen flex flex-col font-arial">
        <!-- Navbar -->
        <nav class="bg-primary border-b-2 border-warning">
            <div class="max-w-screen-xl flex items-center justify-between p-5 mx-auto">
                <!-- Logo -->
                <a href="#" class="flex items-center space-x-3">
                    <span class="text-medium font-semibold text-lightlabel uppercase">School Management System</span>
                </a>
            </div>
        </nav>
        <slot />
    </div>
</template>
