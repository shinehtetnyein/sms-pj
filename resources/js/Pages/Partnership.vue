<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head } from '@inertiajs/vue3'
import PrimaryButton from '@/Components/PrimaryButton.vue';
</script>

<template>
    <GuestLayout>
        <Head title="Partnership" />
        <!-- Slider -->
        <section id="partnership" class="relative group w-full h-[50vh] overflow-hidden bg-background">
            <!-- Dark overlay -->
            <div class="absolute inset-0 bg-black/50 z-10"></div>

            <!-- Static text overlay -->
            <div class="absolute inset-0 flex items-center z-20 mx-16">
                <div class="max-w-2xl font-arial">
                    <h1 class="text-3xl font-semibold mb-2 uppercase">
                        <span class="text-warning animate-glow">Our Partners</span>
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
                <!-- Section Title -->
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-semibold text-warning animate-glow uppercase tracking-wide">
                        International Partnerships
                    </h2>
                </div>
                <!-- Partnerships List -->
                <div class="space-y-8">
                    <!-- Partnership Card -->
                    <div class="bg-white rounded-lg shadow-md shadow-black p-6 border-l-4 border-danger hover:shadow-lg hover:shadow-primary_hover transition duration-300">
                        <div class="flex items-center gap-3 mb-2">
                            <img src="/images/wolverhampton.png" alt="University of Wolverhampton" class="w-12 h-12 object-contain">
                            <h3 class="text-lg font-semibold text-primary">University of Wolverhampton</h3>
                        </div>
                        <p class="text-darklabel mb-3">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Iusto dicta error cumque, cum praesentium hic, soluta quibusdam eos incidunt recusandae odio dolores iste? Asperiores cumque nostrum quis quas eveniet temporibus.
                        </p>
                        <div class="text-danger font-bold mb-1">How to Apply</div>
                        <p class="text-darklabel">
                            Apply directly on the <a href="#" class="text-primary underline hover:text-primary_hover">Link Website</a>.
                        </p>
                    </div>
                    <!-- Another Partnership Card -->
                    <div class="bg-white rounded-lg shadow-md shadow-black p-6 border-l-4 border-danger hover:shadow-lg hover:shadow-primary_hover transition duration-300">
                        <div class="flex items-center gap-3 mb-2">
                            <img src="/images/wolverhampton.png" alt="University of Wolverhampton" class="w-12 h-12 object-contain">
                            <h3 class="text-lg font-semibold text-primary">University of Wolverhampton</h3>
                        </div>
                        <p class="text-darklabel mb-3">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Unde, repudiandae! Dolor minima et nemo incidunt in corporis porro adipisci ipsum illum, qui repellendus autem molestias dicta enim reprehenderit impedit! Praesentium!
                        </p>
                        <div class="text-danger font-bold mb-1">How to Apply</div>
                        <p class="text-darklabel">
                            Apply directly on the <a href="#" class="text-primary underline hover:text-primary_hover">Link Website</a>.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
