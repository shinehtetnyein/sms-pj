<script setup>
defineProps({
    id: String,
})

const model = defineModel({
    type: [String, Number],
    required: true,
});

</script>

<template>
    <textarea
        :id="id"
        v-model="model"
        rows="4"
        class="font-arial text-medium bg-panel rounded-md border-border shadow-sm focus:border-primary focus:ring-primary text-label" placeholder="Type here..."
    />
</template>
