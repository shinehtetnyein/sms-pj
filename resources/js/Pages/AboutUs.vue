<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head } from '@inertiajs/vue3'
import PrimaryButton from '@/Components/PrimaryButton.vue';
</script>

<template>
    <GuestLayout>
        <Head title="About Us" />
        <!-- Slider -->
        <section id="about" class="relative group w-full h-[50vh] overflow-hidden bg-background">
            <!-- Dark overlay -->
            <div class="absolute inset-0 bg-black/50 z-10"></div>

            <!-- Static text overlay -->
            <div class="absolute inset-0 flex items-center z-20 mx-16">
                <div class="max-w-2xl font-arial">
                    <h1 class="text-3xl font-semibold mb-2 uppercase">
                        <span class="text-warning animate-glow">Who We are</span>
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

        <section class="w-full bg-primary font-arial py-16 px-4 relative overflow-hidden">
            <img src="/images/wolverhampton.png" alt="logo1" class="absolute -top-16 -left-16 w-96 h-96 bg-white opacity-15 rounded-full" />
            <img src="/images/wolverhampton.png" alt="logo2" class="absolute bottom-0 right-0 w-96 h-96 bg-white opacity-15 rounded-full" />

            <div class="max-w-screen-xl mx-auto relative">
                <div class="relative">
                    <!-- Mission -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg shadow-black transform rotate-2 hover:rotate-0 hover:scale-105 transition-all duration-500 w-full md:w-2/3 mb-10 ml-auto">
                        <h1 class="uppercase text-darklabel font-bold text-3xl tracking-wide mb-2">Our Mission</h1>
                        <p class="text-primary text-md italic font-semibold">
                            “Lorem ipsum dolor sit, amet consectetur adipisicing elit. Aliquam soluta nemo, ipsa ut quae reprehenderit iusto laboriosam voluptates non minima voluptatem ipsam aspernatur voluptatum molestiae modi dolore tempore eos. Modi.”
                        </p>
                    </div>
                    <!-- Vision -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg shadow-black transform -rotate-2 hover:rotate-0 hover:scale-105 transition-all duration-500 w-full md:w-2/3 mt-10 mr-auto">
                        <h1 class="uppercase text-primary font-bold text-3xl tracking-wide mb-2">Our Vision</h1>
                        <p class="text-darklabel text-md italic font-semibold">
                            “Lorem ipsum dolor sit, amet consectetur adipisicing elit. Aliquam soluta nemo, ipsa ut quae reprehenderit iusto laboriosam voluptates non minima voluptatem ipsam aspernatur voluptatum molestiae modi dolore tempore eos. Modi.”
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <section class="w-full bg-white font-arial py-16 px-4 relative">
            <div class="max-w-screen-xl mx-auto text-center relative z-10">
                <h1 class="uppercase text-primary font-semibold tracking-wide text-3xl mb-3">
                    Our Value
                </h1>
                <p class="text-darklabel text-md max-w-4xl mx-auto font-medium leading-relaxed">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Numquam dolorum sit sed quisquam explicabo amet nisi eveniet fugit ut iusto sint sapiente, nulla delectus debitis consequatur voluptates eaque ad esse?
                </p>

                <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Value Point 1 -->
                    <div class="bg-white p-6 rounded-xl shadow shadow-primary hover:shadow-lg hover:shadow-primary hover:scale-105 transition-all duration-300">
                        <h2 class="text-primary font-semibold text-xl mb-2">Integrity</h2>
                        <p class="text-darklabel text-sm leading-relaxed">
                            We believe in honesty, transparency, and ethical conduct in all our endeavors.
                        </p>
                    </div>

                    <!-- Value Point 2 -->
                    <div class="bg-white p-6 rounded-xl shadow shadow-primary hover:shadow-lg hover:shadow-primary hover:scale-105 transition-all duration-300">
                        <h2 class="text-primary font-semibold text-xl mb-2">Excellence</h2>
                        <p class="text-darklabel text-sm leading-relaxed">
                            We strive for the highest standards in education, research, and service.
                        </p>
                    </div>

                    <!-- Value Point 3 -->
                    <div class="bg-white p-6 rounded-xl shadow shadow-primary hover:shadow-lg hover:shadow-primary hover:scale-105 transition-all duration-300">
                        <h2 class="text-primary font-semibold text-xl mb-2">Innovation</h2>
                        <p class="text-darklabel text-sm leading-relaxed">
                            We foster creativity and embrace new ideas to drive positive change.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="w-full bg-primary font-arial py-16 px-4">
            <div class="max-w-screen-xl mx-auto text-center mb-10">
                <h1 class="uppercase text-warning font-bold text-3xl tracking-wide animate-glow">
                    Accreditation
                </h1>
                <p class="text-lightlabel text-md mt-2 max-w-2xl mx-auto">
                    We are proud to be accredited by national and international organizations that validate the quality and standards of our education.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 max-w-screen-xl mx-auto">
                <!-- Accreditation Card -->
                <div class="bg-white rounded-2xl shadow-md shadow-danger p-6 relative hover:scale-105 transition-transform duration-300 group">
                    <div class="flex justify-center mb-4">
                        <img src="/images/wolverhampton.png" alt="Wolverhampton University" class="w-24 h-24 object-contain">
                    </div>
                    <h2 class="text-primary font-bold text-lg mb-2 group-hover:text-danger">Wolverhampton University</h2>
                    <p class="text-darklabel text-sm leading-relaxed">
                        Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos.
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-md shadow-danger p-6 relative hover:scale-105 transition-transform duration-300 group">
                    <div class="flex justify-center mb-4">
                        <img src="/images/wolverhampton.png" alt="Wolverhampton University" class="w-24 h-24 object-contain">
                    </div>
                    <h2 class="text-primary font-bold text-lg mb-2 group-hover:text-danger">Wolverhampton University</h2>
                    <p class="text-darklabel text-sm leading-relaxed">
                        Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos.
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-md shadow-danger p-6 relative hover:scale-105 transition-transform duration-300 group">
                    <div class="flex justify-center mb-4">
                        <img src="/images/wolverhampton.png" alt="Wolverhampton University" class="w-24 h-24 object-contain">
                    </div>
                    <h2 class="text-primary font-bold text-lg mb-2 group-hover:text-danger">Wolverhampton University</h2>
                    <p class="text-darklabel text-sm leading-relaxed">
                        Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos.
                    </p>
                </div>
            </div>
        </section>
        <section class="w-full bg-white font-arial py-16 px-4 relative overflow-hidden">
            <img src="/images/wolverhampton.png" alt="Wolverhampton University"
                class="absolute top-0 right-0 w-72 opacity-15 rotate-12 pointer-events-none" />
            <img src="/images/wolverhampton.png" alt="Wolverhampton University"
                class="absolute bottom-0 left-0 w-72 opacity-15 -rotate-12 pointer-events-none" />

            <div class="max-w-screen-lg mx-auto relative">
                <div class="bg-primary rounded-lg shadow-md shadow-black p-10 md:p-14 relative z-10 hover:shadow-danger transition-shadow duration-500">
                    <h1 class="uppercase text-warning font-semibold text-3xl mb-4 tracking-wide animate-glow italic">
                        Principal's Message
                    </h1>
                    <div class="w-24 h-1 bg-warning mb-6"></div>

                    <p class="text-lightlabel text-lg font-semibold italic">
                        “Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est.”
                    </p>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
