<script setup>
    defineProps({
        title: String,
        desc: String,
        add_btn: Boolean,
        upload_btn: Boolean,
    })
</script>
<template>
    <div class="w-full p-4 text-center bg-panel border border-border rounded-lg shadow sm:p-8">
        <h5 class="font-arial mb-2 text-3xl font-bold text-primary">{{title}}</h5>
        <p class="font-arial mb-5 text-base text-label sm:text-lg font-semibold">{{ desc }}</p>
        <div v-if="add_btn" class="items-center justify-center space-y-4 sm:flex sm:space-y-0 sm:space-x-4 rtl:space-x-reverse">
            <button @click="$emit('create_modal_open', 'create', null, false)" class="w-full sm:w-auto bg-primary hover:bg-primary_hover focus:ring-4 focus:outline-none focus:ring-primary_hover text-lightlabel rounded-lg inline-flex items-center justify-center px-4 py-2.5">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="me-2 w-7 h-7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <div class="text-left rtl:text-right">
                    <div class="mb-1 text-xs font-arial">Create your</div>
                    <div class="-mt-1 font-arial text-sm font-semibold">{{ title }}</div>
                </div>
            </button>
            <button v-if="upload_btn" @click="$emit('create_modal_open', 'create', null, true)" type="button" class="w-full sm:w-auto bg-success hover:bg-success_hover focus:ring-4 focus:outline-none focus:ring-success_hover text-lightlabel rounded-lg inline-flex items-center justify-center px-4 py-2.5">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 mr-1">
                    <path fill-rule="evenodd" d="M18.97 3.659a2.25 2.25 0 0 0-3.182 0l-10.94 10.94a3.75 3.75 0 1 0 5.304 5.303l7.693-7.693a.75.75 0 0 1 1.06 1.06l-7.693 7.693a5.25 5.25 0 1 1-7.424-7.424l10.939-10.94a3.75 3.75 0 1 1 5.303 5.304L9.097 18.835l-.008.008-.007.007-.002.002-.003.002A2.25 2.25 0 0 1 5.91 15.66l7.81-7.81a.75.75 0 0 1 1.061 1.06l-7.81 7.81a.75.75 0 0 0 1.054 1.068L18.97 6.84a2.25 2.25 0 0 0 0-3.182Z" clip-rule="evenodd" />
                </svg>
                <div class="text-left rtl:text-right">
                    <div class="mb-1 text-xs font-arial">Upload your</div>
                    <div class="-mt-1 font-arial text-sm font-semibold">Excel</div>
                </div>
            </button>
        </div>
    </div>
</template>
