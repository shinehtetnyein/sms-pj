<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head, router } from '@inertiajs/vue3'
import PrimaryButton from '@/Components/PrimaryButton.vue';
import Pagination from '@/Components/Pagination.vue';
import SelectInput from '@/Components/SelectInput.vue';

const props = defineProps({
    images: Object,
    imageTypes: Array,
    filter: String,
})

const selectedType = ref(props.filter);

function filterImages(){
    router.get(route('user_gallery'), {
        image_type_id: selectedType.value
    }, {
        preserveState: true,
        preserveScroll: true
    });
}

</script>

<template>
    <GuestLayout>
        <Head title="Gallery" />
        <!-- Slider -->
        <section id="gallery" class="relative group w-full h-[50vh] overflow-hidden bg-background">
            <!-- Dark overlay -->
            <div class="absolute inset-0 bg-black/50 z-10"></div>

            <!-- Static text overlay -->
            <div class="absolute inset-0 flex items-center z-20 mx-16">
                <div class="max-w-2xl font-arial">
                    <h1 class="text-3xl font-semibold mb-2 uppercase">
                        <span class="text-warning animate-glow">Our Gallery</span>
                    </h1>
                    <p class="text-lightlabel text-md leading-relaxed bg-black/50 p-3 rounded-md font-semibold">
                        Take a glimpse into life at Victoria Unity College - from vibrant campus events and student activities to academic highlights and everyday moments that make our community unique.
                    </p>
                </div>
            </div>

            <!-- Image -->
            <div class="flex h-full">
                <img src="/images/sample.jpg" alt="Image 1" class="w-full h-full object-cover" />
            </div>
        </section>
        <section class="w-full bg-white py-16 px-4">
            <div class="max-w-screen-xl mx-auto font-arial">
                <!-- Filter -->
                <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <h1 class="text-3xl font-semibold text-primary uppercase text-center md:text-left">
                        Our Activities
                    </h1>

                    <div v-if="images.data.length" class="flex flex-col sm:flex-row gap-2 w-full md:w-auto">
                        <SelectInput
                            class="w-full sm:w-64"
                            :value="imageTypes"
                            v-model="selectedType"
                            @change="filterImages"
                            nameProp="name"
                            :default_option="'All Types'"
                        />
                    </div>
                </div>
                <div v-if="images.data.length == 0" class="bg-danger p-2 text-lightlabel font-arial rounded-md text-center text-lg font-semibold w-1/3 mx-auto uppercase">
                    No Information
                </div>
                <div v-else>
                    <!-- Gallery Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
                        <div v-for="image in images.data" :key="image.id" class="bg-white rounded-lg overflow-hidden shadow-md shadow-primary hover:shadow-lg hover:shadow-primary transition">
                            <img :src="route('file', image.image_path)" :alt="image.image_type" class="w-full h-48 object-cover">
                        </div>
                    </div>
                    <!-- Pagination -->
                    <Pagination :items="images" class="mt-6" />
                </div>
            </div>
        </section>

    </GuestLayout>
</template>
