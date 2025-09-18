<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head } from '@inertiajs/vue3'
import PrimaryButton from '@/Components/PrimaryButton.vue';
import FadeTransition from '@/Transitions/FadeTransition.vue';
import DrawerTransition from '@/Transitions/DrawerTransition.vue';

const props = defineProps({
    majors: Object,
})

const expandedClassTypes = ref([]);

function toggleDrawer(index) {
    const pos = expandedClassTypes.value.indexOf(index);
    if (pos > -1) {
        expandedClassTypes.value.splice(pos, 1); //array.splice(start_array_index_position, deleteCount, insert_item1, insert_item2, ...)
    } else {
        expandedClassTypes.value.push(index);
    }
}

function isExpanded(index) {
    return expandedClassTypes.value.includes(index);
}

function hasPrograms(major) {
    return major.class_types.some(ct => ct.programs && ct.programs.length > 0); //.some() is an Array method in JavaScript that checks if at least one item in the array matches a condition.
}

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
                        At Victoria Unity College, we offer internationally recognized programs designed to prepare students for real-world success. Our courses include BTEC Higher National Diplomas (HNDs) in various fields, and top-up honours degrees in partnership with the University of Wolverhampton. Each program emphasizes practical skills, academic excellence, and global relevance.
                    </p>
                </div>
            </div>

            <!-- Image -->
            <div class="flex h-full">
                <img src="/images/academic.jpg" alt="Image 1" class="w-full h-full object-cover" />
            </div>
        </section>
        <section class="w-full bg-primary font-arial py-16 px-4">
            <div class="max-w-screen-xl mx-auto">
                <h1 class="text-3xl font-semibold text-warning uppercase mb-5 text-center animate-glow">Academic Programs</h1>
                <p class="text-lg text-lightlabel text-center mx-auto mb-8 italic">
                    "We deliver high-quality academic programs through innovative teaching and strong international partnerships, ensuring our graduates are future-ready."
                </p>

                <div v-for="(major, m_index) in majors" :key="m_index" class="mb-6">
                    <template v-if="hasPrograms(major)">
                        <!-- Section Header with Drawer Toggle -->
                        <div
                            class="flex items-center justify-between bg-white rounded shadow px-4 py-3 cursor-pointer"
                            @click="toggleDrawer(m_index)"
                        >
                            <h2 class="text-xl font-semibold text-primary">
                                {{ major.name }}
                            </h2>
                            <!-- Arrow Icon -->
                            <svg
                                :class="[
                                    'w-6 h-6 transition-transform duration-300 text-primary',
                                    { 'rotate-180': isExpanded(m_index) }
                                ]"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 9l-7 7-7-7"
                                />
                            </svg>
                        </div>

                        <!-- Drawer Content -->
                        <DrawerTransition>
                            <div
                                v-if="isExpanded(m_index)"
                                class="overflow-hidden bg-primary/5 rounded-b"
                            >
                                <div
                                    v-for="(class_type, c_index) in major.class_types"
                                    :key=c_index
                                    class="px-4 pt-4"
                                >
                                    <template v-if="class_type.programs.length">
                                        <div class="text-lg font-semibold text-lightlabel mb-2 uppercase">
                                            {{ class_type.name }}
                                        </div>
                                        <div
                                            class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-2 gap-6 border-l-4 border-warning rounded-b p-4"
                                        >
                                            <div
                                                v-for="(program, p_index) in class_type.programs"
                                                :key=p_index
                                                class="rounded-lg shadow-md shadow-danger hover:shadow-lg hover:shadow-danger transition p-4 relative bg-white"
                                            >
                                                <!-- Partner badge + logo -->
                                                <div class="absolute top-2 right-2 flex items-center gap-1">
                                                    <img
                                                        :src="route('file', program.unit_owner.logo_path)"
                                                        alt="Logo"
                                                        class="w-auto h-6 object-contain"
                                                    />
                                                    <span
                                                        class="bg-warning text-primary text-xs font-semibold px-2 py-0.5 rounded"
                                                    >
                                                        {{ program.unit_owner.name }}
                                                    </span>
                                                </div>
                                                <h3 class="text-lg font-semibold text-danger">
                                                    Unit - {{ program.unit_no }}
                                                </h3>
                                                <h3 class="text-lg font-semibold text-primary mb-2">
                                                    {{ program.unit_title }}
                                                </h3>
                                                <!-- Meta details in badges -->
                                                <div class="flex flex-wrap gap-2 mb-3">
                                                    <span class="bg-primary text-white text-xs font-semibold px-2 py-1 rounded">
                                                        Code: {{ program.unit_code }}
                                                    </span>
                                                    <span class="bg-danger text-white text-xs font-semibold px-2 py-1 rounded">
                                                        Credit: {{ program.credit }}
                                                    </span>
                                                    <span class="bg-success text-white text-xs font-semibold px-2 py-1 rounded">
                                                        Level: {{ program.level }}
                                                    </span>
                                                </div>
                                                <p class="text-sm text-darklabel">
                                                    {{ program.description }}
                                                </p>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </DrawerTransition>
                    </template>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
