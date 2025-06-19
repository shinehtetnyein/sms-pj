<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    href: {
        type: String,
        required: true,
    },
    active: {
        type: Boolean,
    },
});

const classes = computed(() =>
    props.active
        ? 'text-primary hover:text-primary_hover font-arial text-sm'
        : 'text-darklabel hover:text-primary font-arial text-sm'
);
</script>

<template>
    <Link :href="href" :class="classes">
        <slot />
    </Link>
</template>
