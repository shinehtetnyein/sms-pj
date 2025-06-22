<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head } from '@inertiajs/vue3'
import PrimaryButton from '@/Components/PrimaryButton.vue';

const programs = [
    {
        name: 'Computing',
        subjects: [
            {
                unit: 'Unit - 10',
                title: 'Software Engineering',
                partner: 'Wolverhampton',
                description: 'Study software design, development and project management.'
            },
            {
                unit: 'Unit - 9',
                title: 'Artificial Intelligence',
                partner: 'Pearson',
                description: 'Explore machine learning, AI ethics, and intelligent systems.'
            },
        ]
    },
    {
        name: 'Engineering',
        subjects: [
            {
                unit: 'Unit - 19',
                title: 'Mechanical Engineering',
                partner: 'Wolverhampton',
                description: 'Focus on design, analysis and manufacturing of mechanical systems.'
            },
            {
                unit: 'Unit - 10',
                title: 'Electrical Engineering',
                partner: 'Pearson',
                description: 'Learn about circuits, power systems, and electronics.'
            },
        ]
    },
]

</script>

<template>
    <GuestLayout>
        <Head title="Academic Programs" />
        <!-- Slider -->
        <section id="academic" class="relative group w-full h-[50vh] overflow-hidden bg-background">
            <!-- Dark overlay -->
            <div class="absolute inset-0 bg-black/50 z-10"></div>

            <!-- Static text overlay -->
            <div class="absolute inset-0 flex items-center z-20 mx-16">
                <div class="max-w-2xl font-arial">
                    <h1 class="text-3xl font-semibold mb-2 uppercase">
                        <span class="text-warning animate-glow">Our Programs</span>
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
        <section class="w-full bg-primary font-arial py-16 px-4">
            <div class="max-w-screen-xl mx-auto">
                <h1 class="text-3xl font-semibold text-warning uppercase mb-5 text-center animate-glow">Academic Programs</h1>
                <p class="text-lg text-lightlabel text-center mx-auto mb-8 italic">
                    "We deliver high-quality academic programs through innovative teaching and strong international partnerships, ensuring our graduates are future-ready."
                </p>

                <div v-for="(section, secIndex) in programs" :key="secIndex" class="mb-12">
                    <!-- Section Title -->
                    <h2 class="text-2xl font-semibold text-warning mb-4 border-l-4 border-warning pl-3">
                        {{ section.name }}
                    </h2>

                    <!-- Subject Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 gap-6">
                        <div
                            v-for="(subject, subjIndex) in section.subjects"
                            :key="subjIndex"
                            class="bg-white rounded-lg shadow-md shadow-danger hover:shadow-lg hover:shadow-danger transition p-4 relative"
                        >
                            <!-- Partner badge + logo -->
                            <div v-if="subject.partner === 'Wolverhampton'" class="absolute top-2 right-2 flex items-center gap-1">
                                <img src="/images/wolverhampton.png" alt="Wolverhampton Logo" class="w-auto h-6 object-contain" />
                                <span class="bg-warning text-primary text-xs font-semibold px-2 py-0.5 rounded">Wolverhampton</span>
                            </div>
                            <div v-else-if="subject.partner === 'Pearson'" class="absolute top-2 right-2 flex items-center gap-1">
                                <img src="/images/pearson.png" alt="Pearson Logo" class="w-auto h-6 object-contain" />
                                <span class="bg-warning text-primary text-xs font-semibold px-2 py-0.5 rounded">Pearson</span>
                            </div>

                            <h3 class="text-lg font-semibold text-danger">
                                {{ subject.unit }}
                            </h3>

                            <h3 class="text-lg font-semibold text-primary mb-2">
                                {{ subject.title }}
                            </h3>

                            <p class="text-sm text-darklabel">
                                {{ subject.description }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
