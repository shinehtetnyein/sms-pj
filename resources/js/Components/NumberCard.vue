<!-- ToggleNumberCard.vue -->
<script setup>
import { ref } from 'vue'

defineProps({
    label: String,
    number: [String, Number],
})

const showNumber = ref(false)

const toggle = () => {
    showNumber.value = !showNumber.value
}
</script>
<template>
    <div
        class="relative bg-white rounded-2xl shadow-md shadow-primary_hover p-6 flex flex-col items-center hover:shadow-xl hover:shadow-primary_hover transition-shadow duration-300 group"
    >
        <!-- Icon Slot -->
        <div class="bg-warning text-danger rounded-full w-12 h-12 flex items-center justify-center mb-4">
            <slot name="icon" />
        </div>

        <p class="text-darklabel text-sm font-semibold uppercase tracking-wide">{{ label }}</p>

        <!-- Toggle Section -->
        <div class="relative mt-3 h-10 flex items-center justify-center">
            <!-- Eye (initial or when hidden) -->
            <button
                v-if="!showNumber"
                @click="toggle"
                class="transition-all duration-300 ease-in-out w-10 h-10 flex items-center text-primary bg-background hover:text-lightlabel justify-center rounded-full hover:bg-primary"
                title="Show number"
            >
                <!-- Eye icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M1 12S5 5 12 5s11 7 11 7-4 7-11 7S1 12 1 12Z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
            </button>

            <!-- Number (when shown) -->
            <div v-else class="relative group/number">
                <!-- The number -->
                <p class="text-3xl font-bold text-primary transition-opacity duration-300">{{ number }}</p>

                <!-- Eye icon centered over number -->
                <button
                    @click="toggle"
                    class="absolute inset-0 flex items-center justify-center opacity-0 group-hover/number:opacity-100 transition-opacity duration-300"
                    title="Hide number"
                >
                    <!-- inner circle -->
                    <div class="w-8 h-8 rounded-full bg-white/80 hover:bg-primary text-primary hover:text-lightlabel flex items-center justify-center transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M17.94 17.94a10 10 0 0 0 1.94-1.94M1 1l22 22M9.88 9.88A3 3 0 0 0 12 15a3 3 0 0 0 2.12-.88M3.1 5.1A9.95 9.95 0 0 0 1 12c2.5 4.5 7 7 11 7a10 10 0 0 0 4.9-1.4M21 12a9.96 9.96 0 0 0-6.26-6.26" />
                        </svg>
                    </div>
                </button>
            </div>
        </div>
    </div>
</template>
