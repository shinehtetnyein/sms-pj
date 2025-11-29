<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import {
    Chart as ChartJS,
    Title,
    Tooltip,
    Legend,
    BarElement,
    LineElement,
    CategoryScale,
    LinearScale,
    PointElement
} from 'chart.js'

ChartJS.register(
    Title,
    Tooltip,
    Legend,
    BarElement,
    LineElement,
    CategoryScale,
    LinearScale,
    PointElement
)

import { Bar, Line } from 'vue-chartjs';

const props = defineProps({
    teacherCount: Number,
    studentCount: Number,
    barChartData: Object,
    homeworkChartData: Object,
})

</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>

        <section class="p-3 sm:p-5 w-full font-arial">
            <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
                <!-- Cards Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Teachers Card -->
                    <div class="bg-white shadow-lg rounded-xl p-6 flex items-center gap-4 border-l-4 border-blue-500">
                        <div class="bg-blue-100 p-3 rounded-full">
                            <!-- Heroicon Users icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M16 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500">Teachers</p>
                            <p class="text-3xl font-bold text-gray-900">{{ teacherCount }}</p>
                        </div>
                    </div>
                    <!-- Students Card -->
                    <div class="bg-white shadow-lg rounded-xl p-6 flex items-center gap-4 border-l-4 border-green-500">
                        <div class="bg-green-100 p-3 rounded-full">
                            <!-- Heroicon Users icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M16 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500">Students</p>
                            <p class="text-3xl font-bold text-gray-900">{{ studentCount }}</p>
                        </div>
                    </div>
                </div>
                <!-- Chart Row -->
                <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">

                    <div class="bg-white shadow-lg rounded-xl p-6">
                        <h3 class="text-gray-700 font-semibold text-lg mb-4">Students per Grade</h3>
                        <Bar :data="barChartData" :options="{ responsive: true }" />
                    </div>

                    <div class="bg-white shadow-lg rounded-xl p-6">
                        <h3 class="text-gray-700 font-semibold text-lg mb-4">Homeworks per Grade</h3>
                        <Bar :data="homeworkChartData" :options="{ responsive: true }" />
                    </div>
                </div>
            </div>
        </section>

    </AuthenticatedLayout>
</template>

