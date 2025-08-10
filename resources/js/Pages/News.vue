<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head } from '@inertiajs/vue3'
import PrimaryButton from '@/Components/PrimaryButton.vue';
import Pagination from '@/Components/Pagination.vue';

const props = defineProps({
    ongoing: Object,
    upcoming: Object,
    past: Object
});

function formatDate(dateStr){
    const date = new Date(dateStr);
    return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
}

</script>

<template>
    <GuestLayout>
        <Head title="News" />
        <!-- Slider -->
        <section id="news" class="relative group w-full h-[50vh] overflow-hidden bg-background">
            <!-- Dark overlay -->
            <div class="absolute inset-0 bg-black/50 z-10"></div>

            <!-- Static text overlay -->
            <div class="absolute inset-0 flex items-center z-20 mx-16">
                <div class="max-w-2xl font-arial">
                    <h1 class="text-3xl font-semibold mb-2 uppercase">
                        <span class="text-warning animate-glow">News & Events</span>
                    </h1>
                    <p class="text-lightlabel text-md leading-relaxed bg-black/50 p-3 rounded-md font-semibold">
                        Stay up to date with the latest happenings at Victoria Unity College - from academic announcements and campus news to exciting events and student achievements.
                    </p>
                </div>
            </div>

            <!-- Image -->
            <div class="flex h-full">
                <img src="/images/sample.jpg" alt="Image 1" class="w-full h-full object-cover" />
            </div>
        </section>
        <section class="w-full bg-white font-arial py-16 px-4">
            <div class="max-w-screen-xl mx-auto">
                <h1 class="text-3xl font-semibold text-primary uppercase mb-6 text-center">Our Events</h1>
                <div v-if="ongoing.data.length == 0 && upcoming.data.length == 0 && past.data.length == 0" class="bg-danger p-2 text-lightlabel font-arial rounded-md text-center text-lg font-semibold w-1/3 mx-auto uppercase">
                    No Information
                </div>
                <!-- Ongoing Events -->
                <div v-if="ongoing.data.length">
                    <div>
                        <h2 class="text-2xl font-semibold text-darklabel border-b-2 border-danger pb-2 mb-6">Ongoing Events</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                            <div v-for="event in ongoing.data" :key="event.id" class="bg-white rounded-lg shadow-md shadow-danger hover:shadow-lg hover:shadow-danger transition overflow-hidden">
                                <img :src="event.image ? route('file', event.image) : 'images/camera.png'" alt="Event Image" class="w-full h-48 object-cover">
                                <div class="p-4">
                                    <h3 class="text-lg font-semibold text-primary mb-1">{{ event.title }}</h3>
                                    <p class="text-sm text-danger italic mb-1">
                                        {{ formatDate(event.from_date) }} - {{ formatDate(event.to_date) }} | {{ event.time }}
                                    </p>
                                    <p class="text-sm text-darklabel mb-1"><strong>Location:</strong> {{ event.location }}</p>
                                    <p class="text-sm text-darklabel">{{ event.description }}</p>
                                </div>
                            </div>
                        </div>
                        <Pagination :items="ongoing" class="mt-6" />
                    </div>
                </div>

                <!-- Upcoming Events -->
                <div v-if="upcoming.data.length" class="mt-12">
                    <div class="mt-12">
                        <h2 class="text-2xl font-semibold text-darklabel border-b-2 border-danger pb-2 mb-6">Upcoming Events</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                            <div v-for="event in upcoming.data" :key="event.id" class="bg-white rounded-lg shadow-md shadow-danger hover:shadow-lg hover:shadow-danger transition overflow-hidden">
                                <img :src="event.image ? route('file', event.image) : 'images/camera.png'" alt="Event Image" class="w-full h-48 object-cover">
                                <div class="p-4">
                                    <h3 class="text-lg font-semibold text-primary mb-1">{{ event.title }}</h3>
                                    <p class="text-sm text-danger italic mb-1">
                                        {{ formatDate(event.from_date) }} - {{ formatDate(event.to_date) }} | {{ event.time }}
                                    </p>
                                    <p class="text-sm text-darklabel mb-1"><strong>Location:</strong> {{ event.location }}</p>
                                    <p class="text-sm text-darklabel">{{ event.description }}</p>
                                </div>
                            </div>
                        </div>
                        <Pagination :items="upcoming" class="mt-6" />
                    </div>
                </div>

                <!-- Past Events -->
                <div v-if="past.data.length" class="mt-12">
                    <div class="mt-12">
                        <h2 class="text-2xl font-semibold text-darklabel border-b-2 border-danger pb-2 mb-6">Past Events</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                            <div v-for="event in past.data" :key="event.id" class="bg-white rounded-lg shadow-md shadow-danger hover:shadow-lg hover:shadow-danger transition overflow-hidden">
                                <img :src="event.image ? route('file', event.image) : 'images/camera.png'" alt="Event Image" class="w-full h-48 object-cover">
                                <div class="p-4">
                                    <h3 class="text-lg font-semibold text-primary mb-1">{{ event.title }}</h3>
                                    <p class="text-sm text-danger italic mb-1">
                                        {{ formatDate(event.from_date) }} - {{ formatDate(event.to_date) }} | {{ event.time }}
                                    </p>
                                    <p class="text-sm text-darklabel mb-1"><strong>Location:</strong> {{ event.location }}</p>
                                    <p class="text-sm text-darklabel">{{ event.description }}</p>
                                </div>
                            </div>
                        </div>
                        <Pagination :items="past" class="mt-6" />
                    </div>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
