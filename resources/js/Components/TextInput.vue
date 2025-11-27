<script setup>
import { onMounted, ref } from 'vue';

const model = defineModel({
    type: [String, Number],
    required: true,
});

const input = ref(null);

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <input
        class="font-arial text-medium bg-panel rounded-md border-border shadow-sm focus:border-primary focus:ring-primary text-label"
        v-model="model"
        ref="input"
    />
</template>
