<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head } from '@inertiajs/vue3'
import PrimaryButton from '@/Components/PrimaryButton.vue';

const alumni = [
    { photo: '/images/sample1.jpg', student_name: 'Aung Aung', position: 'Engineer', description: 'Works at XYZ' },
    { photo: '/images/sample.jpg', student_name: 'Mya Mya', position: 'Scientist', description: 'Researcher at ABC' },
    { photo: '/images/sample3.jpg', student_name: 'Ko Ko', position: 'Developer', description: 'Building apps' },
    { photo: '/images/sample.jpg', student_name: 'Su Su', position: 'Designer', description: 'UX specialist' },
    { photo: '/images/sample.jpg', student_name: 'Su Su', position: 'Designer', description: 'UX specialist' },
    { photo: '/images/sample.jpg', student_name: 'Su Su', position: 'Designer', description: 'UX specialist' },
    { photo: '/images/sample.jpg', student_name: 'Su Su', position: 'Designer', description: 'UX specialist' },
    { photo: '/images/sample.jpg', student_name: 'Su Su', position: 'Designer', description: 'UX specialist' },
    { photo: '/images/sample.jpg', student_name: 'Su Su', position: 'Designer', description: 'UX specialist' },
  // add more alumni...
]

const scrollContainer = ref(null);
let scrollInterval;

const startScroll = () => {
    scrollInterval = setInterval(() => {
        if (scrollContainer.value) {
            scrollContainer.value.scrollLeft += 1
            // reset to start if scrolled to end
            if (
                scrollContainer.value.scrollLeft >=
                scrollContainer.value.scrollWidth - scrollContainer.value.clientWidth
            ) {
                scrollContainer.value.scrollLeft = 0
            }
        }
    }, 5) // adjust speed
}

const pauseScroll = () => {
    clearInterval(scrollInterval)
}

const resumeScroll = () => {
    startScroll()
}

onMounted(() => {
    startScroll()
})

onUnmounted(() => {
    clearInterval(scrollInterval)
})

</script>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
    display: none;
}

.no-scrollbar {
    -ms-overflow-style: none; /* IE and Edge */
    scrollbar-width: none; /* Firefox */
}
</style>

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
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequuntur necessitatibus maxime quisquam perferendis? Sequi harum laudantium magni veritatis. Quasi, saepe vitae! Iste sequi quasi possimus neque, rem eius error ratione!
                    </p>
                </div>
            </div>

            <!-- Image -->
            <div class="flex h-full">
                <img src="/images/sample.jpg" alt="Image 1" class="w-full h-full object-cover" />
            </div>
        </section>
        <section class="w-full bg-primary py-16 px-4 font-arial">
            <div class="max-w-screen-xl mx-auto">
                <h1 class="text-3xl font-semibold text-warning uppercase mb-4 text-center animate-glow">Our Alumni</h1>
                <p class="text-lightlabel text-md italic font-semibold text-center mb-4">
                    “Lorem ipsum dolor sit, amet consectetur adipisicing elit. Aliquam soluta nemo, ipsa ut quae reprehenderit iusto laboriosam voluptates non minima voluptatem ipsam aspernatur voluptatum molestiae modi dolore tempore eos. Modi.”
                </p>

                <div class="relative">
                    <div
                        ref="scrollContainer"
                        class="flex flex-nowrap gap-4 overflow-x-auto no-scrollbar py-4"
                        @mouseenter="pauseScroll"
                        @mouseleave="resumeScroll"
                    >
                        <div
                            v-for="(alum, index) in alumni"
                            :key="index"
                            class="min-w-[250px] bg-white rounded-lg p-4 flex flex-col items-center text-center shadow-lg shadow-danger"
                        >
                            <div class="w-24 h-24 rounded-full overflow-hidden shadow-md shadow-primary mb-2">
                                <img :src="alum.photo" alt="Alumni Photo" class="w-full h-full object-cover">
                            </div>
                            <h3 class="text-primary font-semibold text-sm">
                                {{ alum.student_name }} <span class="text-danger">({{ alum.position }})</span>
                            </h3>
                            <p class="text-xs text-darklabel mt-1">
                                {{ alum.description }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
