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
                        At Victoria University College, we proudly collaborate with a diverse network of industry leaders, academic institutions, and global organizations to enhance learning opportunities and real-world experience for our students.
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
                    <div class="bg-white rounded-lg shadow-md shadow-black px-6 pb-6 pt-2 border-l-4 border-danger hover:shadow-lg hover:shadow-primary_hover transition duration-300">
                        <div class="flex items-center gap-3">
                            <h3 class="text-lg font-semibold text-primary">University of Wolverhampton</h3>
                            <img src="/images/wolverhampton.png" alt="University of Wolverhampton" class="w-28 h-16 object-contain">
                        </div>
                        <div class="w-full border border-warning mb-3"></div>
                        <p class="text-darklabel mb-3">
                            The University of Wolverhampton is a public university in Wolverhampton, England, located on four campuses across the West Midlands, Shropshire and Staffordshire. Originally founded in 1827. The university is noted for its success in encouraging wider participation in higher education.
                        </p>
                        <div class="text-danger font-bold mb-1">How to Apply</div>
                        <p class="text-darklabel">
                            Apply directly on the <a target="_blank" href="https://www.wlv.ac.uk/" class="text-primary underline hover:text-primary_hover">Link Website</a>.
                        </p>
                    </div>
                    <!-- Another Partnership Card -->
                    <div class="bg-white rounded-lg shadow-md shadow-black px-6 pb-6 pt-2 border-l-4 border-danger hover:shadow-lg hover:shadow-primary_hover transition duration-300">
                        <div class="flex items-center gap-3">
                            <h3 class="text-lg font-semibold text-primary">University of Pearson</h3>
                            <img src="/images/pearson.png" alt="Pearson" class="w-16 h-16 object-contain">
                        </div>
                        <div class="w-full border border-warning mb-3"></div>
                        <p class="text-darklabel mb-3">
                            UK's largest awarding body are regulated by Ofqual (England), CCEA Accreditation (Northern Ireland) and Qualifications Wales (Wales). We offer academic and vocational qualifications that are globally recognized and benchmarked, with educational excellence rooted in names like Edexcel and BTEC.
                        </p>
                        <div class="text-danger font-bold mb-1">How to Apply</div>
                        <p class="text-darklabel">
                            Apply directly on the <a target="_blank" href="https://www.pearson.com/" class="text-primary underline hover:text-primary_hover">Link Website</a>.
                        </p>
                    </div>

                    <div class="bg-white rounded-lg shadow-md shadow-black px-6 pb-6 pt-2 border-l-4 border-danger hover:shadow-lg hover:shadow-primary_hover transition duration-300">
                        <div class="flex items-center gap-3">
                            <h3 class="text-lg font-semibold text-primary">South Essex College</h3>
                            <img src="/images/south_essex.jpg" alt="South Essex" class="w-16 h-16 object-contain">
                        </div>
                        <div class="w-full border border-warning mb-3"></div>
                        <p class="text-darklabel mb-3">
                            South Essex College (SEC) was originally founded in 1899 and is a successful large provider of further and higher education located over three main sites in Basildon, Southend-on-Sea and Grays in Essex. It serves more than 10,000 learners a year.
                        </p>
                        <div class="text-danger font-bold mb-1">How to Apply</div>
                        <p class="text-darklabel">
                            Apply directly on the <a target="_blank" href="https://www.southessex.ac.uk/" class="text-primary underline hover:text-primary_hover">Link Website</a>.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
