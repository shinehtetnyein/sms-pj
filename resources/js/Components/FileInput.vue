<script setup>
import { onMounted, ref } from 'vue';

const model = defineModel({
    type: String,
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
        type="file"
        class="
            block rounded-md ring-1 ring-border w-full text-sm text-darklabel font-arial p-2
            file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:bg-primary file:text-lightlabel
            hover:file:bg-primary_hover"
        ref="input"
    />
</template>
