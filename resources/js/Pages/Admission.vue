<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head } from '@inertiajs/vue3'
import PrimaryButton from '@/Components/PrimaryButton.vue';
</script>

<template>
    <GuestLayout>
        <Head title="Admission" />
        <!-- Slider -->
        <section id="admission" class="relative group w-full h-[50vh] overflow-hidden bg-background">
            <!-- Dark overlay -->
            <div class="absolute inset-0 bg-black/50 z-10"></div>

            <!-- Static text overlay -->
            <div class="absolute inset-0 flex items-center z-20 mx-16">
                <div class="max-w-2xl font-arial">
                    <h1 class="text-3xl font-semibold mb-2 uppercase">
                        <span class="text-warning animate-glow">Check out our admission process</span>
                    </h1>
                    <p class="text-lightlabel text-md leading-relaxed bg-black/50 p-3 rounded-md font-semibold">
                        At Victoria University College, we are committed to providing a clear and supportive admission experience. Whether you're a new student or a transfer applicant, our process is designed to guide you every step of the way toward joining our academic community.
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
                <h1 class="text-3xl font-semibold text-warning uppercase mb-8 text-center animate-glow">
                    Admission Process & Procedure
                </h1>

                <!-- Steps -->
                <div class="space-y-8">
                    <!-- Step 1 -->
                    <div class="bg-white rounded-lg shadow-md shadow-danger hover:shadow-lg hover:shadow-danger transition p-6 relative">
                        <div class="absolute -top-4 -left-4 bg-warning text-primary font-bold rounded-full w-10 h-10 flex items-center justify-center">
                            1
                        </div>
                        <h2 class="text-lg font-semibold text-primary mb-2">Step 1: Process Title</h2>
                        <p class="text-darklabel text-sm">
                            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Reiciendis quibusdam quod voluptate blanditiis quae optio impedit a vel cumque accusamus ea unde praesentium, tenetur, exercitationem veritatis tempora sint numquam placeat?
                        </p>
                    </div>

                    <!-- Step 2 -->
                    <div class="bg-white rounded-lg shadow-md shadow-danger hover:shadow-lg hover:shadow-danger transition p-6 relative">
                        <div class="absolute -top-4 -left-4 bg-warning text-primary font-bold rounded-full w-10 h-10 flex items-center justify-center">
                            2
                        </div>
                        <h2 class="text-lg font-semibold text-primary mb-2">Step 2: Process Title</h2>
                        <p class="text-darklabel text-sm">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Assumenda recusandae debitis eligendi magnam dolores, velit sit delectus deserunt eveniet voluptatibus nobis earum molestiae a. Repellendus ipsum sunt ducimus tempora magnam.
                        </p>
                    </div>

                    <!-- Step 3 -->
                    <div class="bg-white rounded-lg shadow-md shadow-danger hover:shadow-lg hover:shadow-danger transition p-6 relative">
                        <div class="absolute -top-4 -left-4 bg-warning text-primary font-bold rounded-full w-10 h-10 flex items-center justify-center">
                            3
                        </div>
                        <h2 class="text-lg font-semibold text-primary mb-2">Step 3: Download Admission Form</h2>
                        <p class="text-darklabel text-sm mb-3">
                            Review the admission form carefully and submit the completed form to our admissions office.
                        </p>
                        <a href="#" download class="inline-block bg-warning text-primary font-semibold px-4 py-2 rounded hover:bg-primary hover:text-warning transition">
                            Download Admission Form Here!
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
