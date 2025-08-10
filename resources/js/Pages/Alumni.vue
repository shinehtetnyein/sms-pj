<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head, router } from '@inertiajs/vue3'
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { debounce } from '@/Composables/debounce';
import SelectInput from '@/Components/SelectInput.vue';
import TextInput from '@/Components/TextInput.vue';
import Pagination from '@/Components/Pagination.vue';

const scrollContainer = ref(null);

const props = defineProps({
    alumnis : Object,
    majors: Object,
    filter_major: [String, Number],
    filter_year: [String, Number],
    filter_student_name: String,
});

const selectedMajor = ref(props.filter_major ?? '');
const search_year = ref(props.filter_year ?? '');
const search_student_name = ref(props.filter_student_name ?? '');

watch([selectedMajor, search_year, search_student_name], debounce(function([new_major, new_year, new_student_name]){
    router.get(route('user_alumni'), {
        major : new_major,
        year: new_year,
        student_name: new_student_name,
    }, {
        preserveState: true,
    });
}));

</script>

<template>
    <GuestLayout>
        <Head title="Alumni" />
        <!-- Slider -->
        <section id="alumni" class="relative group w-full h-[50vh] overflow-hidden bg-background">
            <!-- Dark overlay -->
            <div class="absolute inset-0 bg-black/50 z-10"></div>

            <!-- Static text overlay -->
            <div class="absolute inset-0 flex items-center z-20 mx-16">
                <div class="max-w-2xl font-arial">
                    <h1 class="text-3xl font-semibold mb-2 uppercase">
                        <span class="text-warning animate-glow">Every Story Has a Start</span>
                    </h1>
                    <p class="text-lightlabel text-md leading-relaxed bg-black/50 p-3 rounded-md font-semibold">
                        Every journey begins with a single step. At Victoria Unity College, we are proud to be the starting point for countless inspiring stories - where ambition meets opportunity and futures are shaped.
                    </p>
                </div>
            </div>

            <!-- Image -->
            <div class="flex h-full">
                <img src="/images/sample.jpg" alt="Image 1" class="w-full h-full object-cover" />
            </div>
        </section>
        <!-- Alumni Grid -->
        <section class="w-full bg-lightlabel py-16 px-4 font-arial">
            <div class="max-w-screen-xl mx-auto">
                <h1 class="text-3xl font-semibold text-primary uppercase mb-4 text-center">Our Alumni</h1>
                <div v-if="alumnis.data.length == 0" class="bg-danger p-2 text-lightlabel font-arial rounded-md text-center text-lg font-semibold w-1/3 mx-auto uppercase">
                    No Information
                </div>

                <p v-if="alumnis.data.length" class="text-darklabel text-md text-center mb-6">
                    “At Victoria Unity College, our alumni are a testament to the impact of quality education. They go on to lead, inspire, and make meaningful contributions across industries and communities - both locally and globally.”
                </p>

                <!-- Filters -->
                <div v-if="alumnis.data.length" class="flex flex-col sm:flex-row gap-2 w-full md:w-auto mb-6">
                    <SelectInput
                        class="w-full sm:w-64"
                        :value="majors"
                        v-model="selectedMajor"
                        nameProp="name"
                        :default_option="'All Majors'"
                    />
                    <TextInput
                        type="text"
                        v-model="search_student_name"
                        placeholder="Search Student Name..."
                        class="mt-1 block w-full sm:w-64"
                    />
                    <TextInput
                        type="number"
                        v-model="search_year"
                        placeholder="Search Year..."
                        class="mt-1 block w-full sm:w-64"
                    />
                </div>

                <!-- Alumni Cards Grid -->
                <div v-if="alumnis.data.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
                    <div
                        v-for="(alumni, index) in alumnis.data"
                        :key="index"
                        class="bg-white rounded-lg p-4 flex flex-col items-center text-center shadow-lg shadow-danger"
                    >
                        <div class="w-24 h-24 rounded-full overflow-hidden shadow-md shadow-primary mb-4">
                            <img :src="alumni.photo ? route('file', alumni.photo) : '/images/profile.png'" alt="Alumni Photo" class="w-full h-full object-cover">
                        </div>
                        <h3 class="text-primary font-semibold text-sm mb-1">{{ alumni.student_name + ` (${alumni.major.name} - ${alumni.year}) ` }}</h3>
                        <h4 class="text-danger font-semibold text-sm mb-1">{{ alumni.position }}</h4>
                        <p class="text-xs text-darklabel">{{ alumni.description }}</p>
                    </div>
                </div>

                <!-- Pagination Component -->
                <Pagination v-if="alumnis.data.length" :items="alumnis" class="mt-6" />
            </div>
        </section>
    </GuestLayout>
</template>
