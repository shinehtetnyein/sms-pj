<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head } from '@inertiajs/vue3'
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    class_types: Object,
})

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

                <div v-for="(class_type, c_index) in class_types" :key="c_index" class="mb-12">
                    <!-- Section Title -->
                    <template v-if="class_type.programs.length">
                        <h2 class="text-2xl font-semibold text-warning mb-4 border-l-4 border-warning pl-3">
                            {{ class_type.name }}
                        </h2>
                        <!-- Subject Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 gap-6">
                            <div
                                v-for="(program, p_index) in class_type.programs"
                                :key="p_index"
                                class="bg-white rounded-lg shadow-md shadow-danger hover:shadow-lg hover:shadow-danger transition p-4 relative"
                            >
                                <!-- Partner badge + logo -->
                                <div class="absolute top-2 right-2 flex items-center gap-1">
                                    <img :src="route('file', program.unit_owner.logo_path)" alt="Logo" class="w-auto h-6 object-contain" />
                                    <span class="bg-warning text-primary text-xs font-semibold px-2 py-0.5 rounded">{{ program.unit_owner.name }}</span>
                                </div>
                                <h3 class="text-lg font-semibold text-danger">
                                    {{ program.unit_no }}
                                </h3>
                                <h3 class="text-lg font-semibold text-primary mb-2">
                                    {{ program.unit_title }}
                                </h3>
                                <p class="text-sm text-darklabel">
                                    {{ program.description }}
                                </p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
