<script setup>
    defineProps({
        id: String,
        value: Object,
        nameProp: String,
        default_option: {
            type: String,
            required: false,
        }
    })

    const model = defineModel();
</script>
<template>
    <select
        class="font-arial border-border bg-panel mt-1 block w-full text-label focus:border-primary focus:ring-primary rounded-md shadow-sm font-medium text-medium"
        :id="id"
        v-model="model"
    >
        <option value="" class="text-label font-arial text-sm">{{default_option ? default_option : 'Select an option...'}}</option>
        <option v-for="v in value" class="text-label font-arial text-sm" :value="v.id" :key="v.id">{{ v[nameProp] }}</option>
    </select>
</template>
