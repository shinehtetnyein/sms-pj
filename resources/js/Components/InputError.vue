<script setup>
defineProps({
    message: {
        type: String,
    },
});
</script>

<template>
    <div v-if="message">
        <p class="text-sm font-arial text-danger">
            > {{ message }}
        </p>
    </div>
</template>
