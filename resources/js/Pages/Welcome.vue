<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head, router } from '@inertiajs/vue3'
import PrimaryButton from '@/Components/PrimaryButton.vue';
import NumberCard from '@/Components/NumberCard.vue';

const slidesCount = 3;
const currentSlide = ref(0);
let interval = null;

const slides = [
    {
        title: "Welcome To",
        highlight: "Victoria Unity College",
        sub_title: "Formerly known as",
        description: "Learning should be an enjoyable and engaging experience, fostering a lifelong love of discovery.",
        image: "/images/home1.jpg"
    },
    {
        title: "Empowering Education",
        highlight: "Your Future Starts Here",
        sub_title: null,
        description: "The beautiful thing about learning is nobody can take it away from you.",
        image: "/images/home2.jpg"
    },
    {
        title: "Discover & Grow",
        highlight: "Achieve Your Dreams",
        sub_title: null,
        description: "Success is not a secret. It is the result of preparation, hard work, and learning from failure.",
        image: "/images/home3.jpg"
    }
];

const startAutoSlide = () => {
    interval = setInterval(() => {
        currentSlide.value = (currentSlide.value + 1) % slidesCount
    }, 4000)
}

const resetAutoSlide = () => {
    clearInterval(interval)
    startAutoSlide()
}

const nextSlide = () => {
    currentSlide.value = (currentSlide.value + 1) % slidesCount;
    resetAutoSlide()
}

const prevSlide = () => {
    currentSlide.value = (currentSlide.value - 1 + slidesCount) % slidesCount;
    resetAutoSlide()
}

const goToSlide = (index) => {
    currentSlide.value = index;
    resetAutoSlide()
}

onMounted(() => {
    startAutoSlide()
})

onUnmounted(() => {
    clearInterval(interval)
})
</script>

<template>
    <GuestLayout>
        <Head title="Home" />
        <!-- Slider -->
        <section id="welcome" class="relative group w-full h-[50vh] overflow-hidden bg-background">
            <!-- Dark overlay -->
            <div class="absolute inset-0 bg-black/50 z-10"></div>

            <!-- Static text overlay -->
            <div class="absolute inset-0 flex items-center z-20 mx-16">
                <div class="max-w-2xl font-arial transition-opacity duration-500" :key="currentSlide">
                    <h1 class="text-3xl font-semibold mb-2 uppercase flex flex-col gap-1">
                        <span class="text-white">{{ slides[currentSlide].title }}</span>
                        <span class="text-warning animate-glow">{{ slides[currentSlide].highlight }}</span>
                    </h1>
                    <p v-if="slides[currentSlide].sub_title" class="text-lightlabel text-md leading-relaxed italic mb-3 rounded-md font-semibold">
                        {{ slides[currentSlide].sub_title }} <span class="text-warning animate-glow">Victoria University College</span>
                    </p>
                    <p class="text-lightlabel text-md leading-relaxed bg-black/50 p-3 rounded-md font-semibold">
                        {{ slides[currentSlide].description }}
                    </p>
                </div>
            </div>

            <!-- Slider images -->
            <div
                class="flex h-full transition-transform duration-700 ease-in-out"
                :style="{ transform: `translateX(-${currentSlide * 100}%)` }"
            >
                <img
                    v-for="(slide, index) in slides"
                    :key="index"
                    :src="slide.image"
                    :alt="`Slide ${index + 1}`"
                    class="w-full h-full object-cover shrink-0"
                />
            </div>
            <!-- Navigation buttons -->
            <button
                @click="prevSlide"
                class="absolute left-2 top-1/2 -translate-y-1/2 bg-black/40 text-white rounded-full p-2 z-20 opacity-0 group-hover:opacity-100 transition-opacity"
            >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                    <path fill-rule="evenodd" d="M10.72 11.47a.75.75 0 0 0 0 1.06l7.5 7.5a.75.75 0 1 0 1.06-1.06L12.31 12l6.97-6.97a.75.75 0 0 0-1.06-1.06l-7.5 7.5Z" clip-rule="evenodd" />
                    <path fill-rule="evenodd" d="M4.72 11.47a.75.75 0 0 0 0 1.06l7.5 7.5a.75.75 0 1 0 1.06-1.06L6.31 12l6.97-6.97a.75.75 0 0 0-1.06-1.06l-7.5 7.5Z" clip-rule="evenodd" />
                </svg>

            </button>
            <button
                @click="nextSlide"
                class="absolute right-2 top-1/2 -translate-y-1/2 bg-black/40 text-white rounded-full p-2 z-20 opacity-0 group-hover:opacity-100 transition-opacity"
            >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                    <path fill-rule="evenodd" d="M13.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L11.69 12 4.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd" />
                    <path fill-rule="evenodd" d="M19.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 1 1-1.06-1.06L17.69 12l-6.97-6.97a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd" />
                </svg>
            </button>

            <!-- Indicator dots -->
            <div class="absolute bottom-2 left-1/2 -translate-x-1/2 flex gap-2 z-20">
                <button
                    v-for="(dot, index) in slidesCount"
                    :key="index"
                    @click="goToSlide(index)"
                    :class="[
                        'w-3 h-3 rounded-full',
                        currentSlide === index ? 'bg-primary' : 'bg-white/50'
                    ]"
                ></button>
            </div>
        </section>
        <section class="w-full bg-primary font-arial py-16 px-4">
            <div class="max-w-screen-xl mx-auto text-center mb-8">
                <h1 class="uppercase text-warning font-bold text-3xl animate-glow tracking-wide">Study Programmes</h1>
                <p class="text-lightlabel text-md mt-2">Explore our range of academic offerings designed for your success.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-6 max-w-screen-xl mx-auto">
                <!-- Programme Card -->
                <div @click="router.get(route('academic'))" class="bg-white rounded-2xl shadow-lg shadow-primary_hover p-6 relative overflow-hidden cursor-pointer transform transition-transform duration-300 hover:scale-105">
                    <!-- Watermark logo -->
                    <img src="/images/wolverhampton.png" alt="Watermark" class="absolute opacity-10 right-2 top-0 w-40 h-auto m-6 pointer-events-none select-none" />
                    <!-- Card content -->
                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-primary text-warning rounded-full w-10 h-10 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5">
                                    <path d="M11.25 4.533A9.707 9.707 0 0 0 6 3a9.735 9.735 0 0 0-3.25.555.75.75 0 0 0-.5.707v14.25a.75.75 0 0 0 1 .707A8.237 8.237 0 0 1 6 18.75c1.995 0 3.823.707 5.25 1.886V4.533ZM12.75 20.636A8.214 8.214 0 0 1 18 18.75c.966 0 1.89.166 2.75.47a.75.75 0 0 0 1-.708V4.262a.75.75 0 0 0-.5-.707A9.735 9.735 0 0 0 18 3a9.707 9.707 0 0 0-5.25 1.533v16.103Z" />
                                </svg>
                            </div>
                            <h2 class="text-lg font-semibold text-primary">Pre-Foundation Programmes</h2>
                        </div>
                        <p class="text-sm text-darklabel mb-4">A key aim of the Pre-Foundation course is to allow students to become increasingly responsible for their own decisions and to become independent learners. Subject teachers are the first point of support for students and they will work with them to develop study skills and support in their studies.</p>
                        <p class="text-sm text-darklabel font-semibold">Students in the course can expect:</p>
                        <ul class="text-sm text-darklabel list-disc pl-5">
                            <li>An academic programme matched to their abilities.</li>
                            <li>An enrichment programme which broadens their academic and social/cultural horizons.</li>
                            <li>Assessment procedures which enable all parties to track their development and plan for their future.</li>
                            <li>Personal support to assist with the fulfilment of their goals.</li>
                            <li>Help with progression to the next stage of their education.</li>
                        </ul>
                    </div>
                </div>

                <div @click="router.get(route('academic'))" class="bg-white rounded-2xl shadow-lg shadow-primary_hover p-6 relative overflow-hidden cursor-pointer transform transition-transform duration-300 hover:scale-105">
                    <img src="/images/wolverhampton.png" alt="Watermark" class="absolute opacity-10 right-2 top-0 w-40 h-auto m-6 pointer-events-none select-none" />
                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-primary text-warning rounded-full w-10 h-10 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5">
                                    <path d="M11.644 1.59a.75.75 0 0 1 .712 0l9.75 5.25a.75.75 0 0 1 0 1.32l-9.75 5.25a.75.75 0 0 1-.712 0l-9.75-5.25a.75.75 0 0 1 0-1.32l9.75-5.25Z" />
                                    <path d="m3.265 10.602 7.668 4.129a2.25 2.25 0 0 0 2.134 0l7.668-4.13 1.37.739a.75.75 0 0 1 0 1.32l-9.75 5.25a.75.75 0 0 1-.71 0l-9.75-5.25a.75.75 0 0 1 0-1.32l1.37-.738Z" />
                                    <path d="m10.933 19.231-7.668-4.13-1.37.739a.75.75 0 0 0 0 1.32l9.75 5.25c.221.12.489.12.71 0l9.75-5.25a.75.75 0 0 0 0-1.32l-1.37-.738-7.668 4.13a2.25 2.25 0 0 1-2.134-.001Z" />
                                </svg>
                            </div>
                            <h2 class="text-lg font-semibold text-primary">Foundation Programmes</h2>
                        </div>
                        <p class="text-sm text-darklabel">A foundation program is a one-year preparatory course designed to help students transition from secondary school to college-level studies.</p>
                        <p class="text-sm text-darklabel my-3">It provides additional academic and language support, particularly for students who may not meet the direct entry requirements for a college degree program.</p>
                        <p class="text-sm text-darklabel">These programs focus on developing essential skills like critical thinking, research, and study skills, as well as providing subject-specific knowledge relevant to the intended degree course.</p>
                    </div>
                </div>

                <div @click="router.get(route('academic'))" class="bg-white rounded-2xl shadow-lg shadow-primary_hover p-6 relative overflow-hidden cursor-pointer transform transition-transform duration-300 hover:scale-105">
                    <img src="/images/wolverhampton.png" alt="Watermark" class="absolute opacity-10 right-2 top-0 w-40 h-auto m-6 pointer-events-none select-none" />
                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-primary text-warning rounded-full w-10 h-10 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5">
                                    <path fill-rule="evenodd" d="M3 2.25a.75.75 0 0 1 .75.75v.54l1.838-.46a9.75 9.75 0 0 1 6.725.738l.108.054A8.25 8.25 0 0 0 18 4.524l3.11-.732a.75.75 0 0 1 .917.81 47.784 47.784 0 0 0 .005 10.337.75.75 0 0 1-.574.812l-3.114.733a9.75 9.75 0 0 1-6.594-.77l-.108-.054a8.25 8.25 0 0 0-5.69-.625l-2.202.55V21a.75.75 0 0 1-1.5 0V3A.75.75 0 0 1 3 2.25Z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <h2 class="text-lg font-semibold text-primary">HND Programmes</h2>
                        </div>
                        <p class="text-sm text-darklabel mb-3">
                            A Higher National Diploma (HND) is a widely recognized vocational qualification that typically takes two years to complete. It combines academic knowledge with practical skills, offering students a strong foundation in their chosen field of study. HNDs are designed to be work-focused, helping learners gain the hands-on experience and industry-relevant expertise needed to thrive in today’s competitive job market.
                        </p>
                        <p class="text-sm text-darklabel">
                            Emphasizing a “learning by doing” approach, HND programs prepare students for immediate employment or further academic progression. Many graduates choose to advance by enrolling in a one-year “top-up” degree program, which leads to a full bachelor's degree. This flexible pathway supports both career readiness and long-term educational goals.
                        </p>

                    </div>
                </div>

                <div @click="router.get(route('academic'))" class="bg-white rounded-2xl shadow-lg shadow-primary_hover p-6 relative overflow-hidden cursor-pointer transform transition-transform duration-300 hover:scale-105">
                    <img src="/images/wolverhampton.png" alt="Watermark" class="absolute opacity-10 right-2 top-0 w-40 h-auto m-6 pointer-events-none select-none" />
                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-primary text-warning rounded-full w-10 h-10 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5">
                                    <path d="M11.7 2.805a.75.75 0 0 1 .6 0A60.65 60.65 0 0 1 22.83 8.72a.75.75 0 0 1-.231 1.337 49.948 49.948 0 0 0-9.902 3.912l-.003.002c-.114.06-.227.119-.34.18a.75.75 0 0 1-.707 0A50.88 50.88 0 0 0 7.5 12.173v-.224c0-.131.067-.248.172-.311a54.615 54.615 0 0 1 4.653-2.52.75.75 0 0 0-.65-1.352 56.123 56.123 0 0 0-4.78 2.589 1.858 1.858 0 0 0-.859 1.228 49.803 49.803 0 0 0-4.634-1.527.75.75 0 0 1-.231-1.337A60.653 60.653 0 0 1 11.7 2.805Z" />
                                    <path d="M13.06 15.473a48.45 48.45 0 0 1 7.666-3.282c.134 1.414.22 2.843.255 4.284a.75.75 0 0 1-.46.711 47.87 47.87 0 0 0-8.105 4.342.75.75 0 0 1-.832 0 47.87 47.87 0 0 0-8.104-4.342.75.75 0 0 1-.461-.71c.035-1.442.121-2.87.255-4.286.921.304 1.83.634 2.726.99v1.27a1.5 1.5 0 0 0-.14 2.508c-.09.38-.222.753-.397 1.11.452.213.901.434 1.346.66a6.727 6.727 0 0 0 .551-1.607 1.5 1.5 0 0 0 .14-2.67v-.645a48.549 48.549 0 0 1 3.44 1.667 2.25 2.25 0 0 0 2.12 0Z" />
                                    <path d="M4.462 19.462c.42-.419.753-.89 1-1.395.453.214.902.435 1.347.662a6.742 6.742 0 0 1-1.286 1.794.75.75 0 0 1-1.06-1.06Z" />
                                </svg>
                            </div>
                            <h2 class="text-lg font-semibold text-primary">Top-up Degree Programmes</h2>
                        </div>
                        <p class="text-sm text-darklabel">
                            A top-up degree, is a program that allows students to convert their existing Level 5 qualification (like a Higher National Diploma) into a full Bachelor's degree (Level 6) by completing an additional one or two years of study.
                        </p>
                        <p class="text-sm text-darklabel font-semibold underline my-3">Benefits:</p>
                        <p class="text-sm text-darklabel"><span class="font-semibold italic">Career Advancement:</span> A Bachelor's degree can open up more job opportunities and career progression possibilities.</p>
                        <p class="text-sm text-darklabel my-3"><span class="font-semibold italic">Skill Enhancement:</span> Top-up programs can help students develop more advanced knowledge and skills in their chosen field.</p>
                        <p class="text-sm text-darklabel"><span class="font-semibold italic">Efficiency:</span> They offer a faster route to a Bachelor's degree compared to starting a full undergraduate program.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="w-full bg-white font-arial py-16 px-4">
            <div class="max-w-screen-xl mx-auto text-center mb-10">
                <h1 class="uppercase text-primary font-bold text-3xl tracking-wide">Accreditation</h1>
                <p class="text-darklabel text-md mt-4 max-w-6xl mx-auto">
                    Victoria Unity College partners with internationally recognized institutions and awarding bodies. Our programs are accredited through Pearson (UK), South Essex College, and the University of Wolverhampton. These partnerships ensure our qualifications meet global academic and industry standards, providing students with trusted and respected credentials.
                </p>
            </div>

            <div class="max-w-screen-md mx-auto grid grid-cols-2 sm:grid-cols-3 gap-8 items-center justify-items-center">
                <a href="https://www.wlv.ac.uk/" target="_blank" rel="noopener noreferrer">
                    <img src="images/wolverhampton.png" alt="Wolverhampton University"
                        class="h-28 object-contain p-2 bg-white rounded shadow-md shadow-primary hover:scale-105 transition-transform duration-300"/>
                </a>
                <a href="https://www.pearson.com/" target="_blank" rel="noopener noreferrer">
                    <img src="images/pearson.png" alt="Pearson"
                        class="h-28 object-contain p-2 bg-white rounded shadow-md shadow-primary hover:scale-105 transition-transform duration-300"/>
                </a>
                <!-- <a href="https://qualifications.pearson.com/en/about-us/qualification-brands/btec.html" target="_blank" rel="noopener noreferrer">
                    <img src="images/btec.png" alt="BTEC"
                        class="h-28 object-contain p-2 bg-white rounded shadow-md shadow-primary hover:scale-105 transition-transform duration-300"/>
                </a> -->
                <a href="https://www.southessex.ac.uk/" target="_blank" rel="noopener noreferrer">
                    <img src="images/south_essex.jpg" alt="South Essex College"
                        class="h-28 object-contain p-2 bg-white rounded shadow-md shadow-primary hover:scale-105 transition-transform duration-300"/>
                </a>
            </div>
        </section>

        <section class="w-full bg-primary font-arial py-16 px-4">
            <div class="max-w-screen-xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
                <!-- Card -->
                <NumberCard label="Foundation" :number="3020">
                    <template #icon>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="M8.25 6.75a3.75 3.75 0 1 1 7.5 0 3.75 3.75 0 0 1-7.5 0ZM15.75 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM2.25 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM6.31 15.117A6.745 6.745 0 0 1 12 12a6.745 6.745 0 0 1 6.709 7.498.75.75 0 0 1-.372.568A12.696 12.696 0 0 1 12 21.75c-2.305 0-4.47-.612-6.337-1.684a.75.75 0 0 1-.372-.568 6.787 6.787 0 0 1 1.019-4.38Z" clip-rule="evenodd" />
                            <path d="M5.082 14.254a8.287 8.287 0 0 0-1.308 5.135 9.687 9.687 0 0 1-1.764-.44l-.115-.04a.563.563 0 0 1-.373-.487l-.01-.121a3.75 3.75 0 0 1 3.57-4.047ZM20.226 19.389a8.287 8.287 0 0 0-1.308-5.135 3.75 3.75 0 0 1 3.57 4.047l-.01.121a.563.563 0 0 1-.373.486l-.115.04c-.567.2-1.156.349-1.764.441Z" />
                        </svg>
                    </template>
                </NumberCard>
                <NumberCard label="HND" :number="2363">
                    <template #icon>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path d="M11.25 4.533A9.707 9.707 0 0 0 6 3a9.735 9.735 0 0 0-3.25.555.75.75 0 0 0-.5.707v14.25a.75.75 0 0 0 1 .707A8.237 8.237 0 0 1 6 18.75c1.995 0 3.823.707 5.25 1.886V4.533ZM12.75 20.636A8.214 8.214 0 0 1 18 18.75c.966 0 1.89.166 2.75.47a.75.75 0 0 0 1-.708V4.262a.75.75 0 0 0-.5-.707A9.735 9.735 0 0 0 18 3a9.707 9.707 0 0 0-5.25 1.533v16.103Z" />
                        </svg>
                    </template>
                </NumberCard>
                <NumberCard label="Bachelor" :number="821">
                    <template #icon>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path d="M11.7 2.805a.75.75 0 0 1 .6 0A60.65 60.65 0 0 1 22.83 8.72a.75.75 0 0 1-.231 1.337 49.948 49.948 0 0 0-9.902 3.912l-.003.002c-.114.06-.227.119-.34.18a.75.75 0 0 1-.707 0A50.88 50.88 0 0 0 7.5 12.173v-.224c0-.131.067-.248.172-.311a54.615 54.615 0 0 1 4.653-2.52.75.75 0 0 0-.65-1.352 56.123 56.123 0 0 0-4.78 2.589 1.858 1.858 0 0 0-.859 1.228 49.803 49.803 0 0 0-4.634-1.527.75.75 0 0 1-.231-1.337A60.653 60.653 0 0 1 11.7 2.805Z" />
                            <path d="M13.06 15.473a48.45 48.45 0 0 1 7.666-3.282c.134 1.414.22 2.843.255 4.284a.75.75 0 0 1-.46.711 47.87 47.87 0 0 0-8.105 4.342.75.75 0 0 1-.832 0 47.87 47.87 0 0 0-8.104-4.342.75.75 0 0 1-.461-.71c.035-1.442.121-2.87.255-4.286.921.304 1.83.634 2.726.99v1.27a1.5 1.5 0 0 0-.14 2.508c-.09.38-.222.753-.397 1.11.452.213.901.434 1.346.66a6.727 6.727 0 0 0 .551-1.607 1.5 1.5 0 0 0 .14-2.67v-.645a48.549 48.549 0 0 1 3.44 1.667 2.25 2.25 0 0 0 2.12 0Z" />
                            <path d="M4.462 19.462c.42-.419.753-.89 1-1.395.453.214.902.435 1.347.662a6.742 6.742 0 0 1-1.286 1.794.75.75 0 0 1-1.06-1.06Z" />
                        </svg>
                    </template>
                </NumberCard>
                <NumberCard label="Classes" :number="921">
                    <template #icon>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z" clip-rule="evenodd" />
                            <path fill-rule="evenodd" d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375ZM6 12a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V12Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75ZM6 15a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V15Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75ZM6 18a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V18Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                        </svg>
                    </template>
                </NumberCard>
                <NumberCard label="Alumni" :number="6204">
                    <template #icon>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z" clip-rule="evenodd" />
                        </svg>
                    </template>
                </NumberCard>
            </div>
        </section>
    </GuestLayout>
</template>
