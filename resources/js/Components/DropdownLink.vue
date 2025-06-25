<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    href: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <Link
        :href="href"
        class="block w-full px-4 py-2 text-start text-sm leading-5 text-darklabel transition duration-150 ease-in-out hover:bg-primary hover:text-lightlabel focus:bg-border focus:outline-none font-arial"
    >
        <slot />
    </Link>
</template>
