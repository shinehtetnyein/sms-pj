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
                        Victoria Unity College (VUC), formerly Victoria University College, is an independent college established in 2012. It offers BTEC HND programs with Pearson and South Essex College, and top-up degrees with the University of Wolverhampton. Located in Yangon, Myanmar, VUC fosters academic excellence, critical thinking, and global awareness. VUC alumni work across sectors like construction, business, IT, and telecommunications.
                    </p>
                </div>
            </div>

            <!-- Image -->
            <div class="flex h-full">
                <img src="/images/sample.jpg" alt="Image 1" class="w-full h-full object-cover" />
            </div>
        </section>

        <section class="w-full bg-primary font-arial py-16 px-4 relative overflow-hidden">
            <img src="/images/wolverhampton_sample.png" alt="logo1" class="absolute -top-16 -left-16 w-96 h-96 bg-white opacity-15 rounded-full" />
            <img src="/images/wolverhampton_sample.png" alt="logo2" class="absolute bottom-0 right-0 w-96 h-96 bg-white opacity-15 rounded-full" />

            <div class="max-w-screen-xl mx-auto relative">
                <div class="relative">
                    <!-- Mission -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg shadow-black transform hover:scale-105 transition-all duration-500 w-full md:w-2/3 mb-10 ml-auto">
                        <h1 class="uppercase text-darklabel font-bold text-3xl tracking-wide mb-2">Our Mission</h1>
                        <p class="text-primary text-md italic font-semibold">
                            “Victoria University College aims to be the leading university for students, providing them with an excellent practice-based education. As the first private university in Myanmar, VUC needs to collaborate with universities all over the world and exchange knowledge, as we believe that our students must enjoy their learning in order to enjoy success.”
                        </p>
                    </div>
                    <!-- Vision -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg shadow-black transform hover:scale-105 transition-all duration-500 w-full md:w-2/3 mt-10 mr-auto">
                        <h1 class="uppercase text-primary font-bold text-3xl tracking-wide mb-2">Our Vision</h1>
                        <p class="text-darklabel text-md italic font-semibold">
                            "We aim to be Myanmar's leading and most professional university - dynamic, creative, and globally connected. We nurture a vibrant academic environment where students thrive through career readiness, personal growth, and lifelong learning. With innovative and dedicated staff, and strong partnerships, we drive positive change in our communities, both locally and internationally."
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
                    At Victoria Unity College, our core values guide every aspect of our academic and community life. They shape our culture, inspire our students, and drive our mission forward.
                </p>

                <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Value Point 1 -->
                    <div class="bg-white p-6 rounded-xl shadow shadow-primary hover:shadow-lg hover:shadow-primary hover:scale-105 transition-all duration-300">
                        <h2 class="text-primary font-semibold text-xl mb-2">R</h2>
                        <p class="text-darklabel text-sm leading-relaxed">
                            Righteousness, results-based and responsible governance
                        </p>
                    </div>

                    <!-- Value Point 2 -->
                    <div class="bg-white p-6 rounded-xl shadow shadow-primary hover:shadow-lg hover:shadow-primary hover:scale-105 transition-all duration-300">
                        <h2 class="text-primary font-semibold text-xl mb-2">T</h2>
                        <p class="text-darklabel text-sm leading-relaxed">
                            Transparency, trust and respect for self and others
                        </p>
                    </div>

                    <!-- Value Point 3 -->
                    <div class="bg-white p-6 rounded-xl shadow shadow-primary hover:shadow-lg hover:shadow-primary hover:scale-105 transition-all duration-300">
                        <h2 class="text-primary font-semibold text-xl mb-2">M</h2>
                        <p class="text-darklabel text-sm leading-relaxed">
                            Moral courage, integrity and honesty
                        </p>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow shadow-primary hover:shadow-lg hover:shadow-primary hover:scale-105 transition-all duration-300">
                        <h2 class="text-primary font-semibold text-xl mb-2">U</h2>
                        <p class="text-darklabel text-sm leading-relaxed">
                            Unity in diversity and being one with the community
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

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 max-w-screen-xl mx-auto">
                <!-- Wolverhampton University -->
                <a href="https://www.wlv.ac.uk/" target="_blank" rel="noopener noreferrer"
                    class="bg-white rounded-2xl shadow-md shadow-danger p-6 relative hover:scale-105 transition-transform duration-300 group block">
                    <div class="flex justify-center mb-4">
                        <img src="/images/wolverhampton.png" alt="Wolverhampton University" class="w-36 h-24 object-contain">
                    </div>
                    <h2 class="text-primary font-bold text-lg mb-2 group-hover:text-danger">Wolverhampton University</h2>
                    <p class="text-darklabel text-sm leading-relaxed">
                        The University of Wolverhampton is a public university in Wolverhampton, England, with four campuses. Founded in 1827, it is known for promoting wider participation in higher education.
                    </p>
                </a>

                <!-- Pearson -->
                <a href="https://www.pearson.com/" target="_blank" rel="noopener noreferrer"
                    class="bg-white rounded-2xl shadow-md shadow-danger p-6 relative hover:scale-105 transition-transform duration-300 group block">
                    <div class="flex justify-center mb-4">
                        <img src="/images/pearson.png" alt="Pearson" class="w-24 h-24 object-contain">
                    </div>
                    <h2 class="text-primary font-bold text-lg mb-2 group-hover:text-danger">Pearson</h2>
                    <p class="text-darklabel text-sm leading-relaxed">
                        Pearson is the UK's largest awarding body, offering globally recognized academic and vocational qualifications including Edexcel and BTEC, regulated by Ofqual and other UK authorities.
                    </p>
                </a>

                <!-- South Essex College -->
                <a href="https://www.southessex.ac.uk/" target="_blank" rel="noopener noreferrer"
                    class="bg-white rounded-2xl shadow-md shadow-danger p-6 relative hover:scale-105 transition-transform duration-300 group block">
                    <div class="flex justify-center mb-4">
                        <img src="/images/south_essex.jpg" alt="South Essex College" class="w-24 h-24 object-contain">
                    </div>
                    <h2 class="text-primary font-bold text-lg mb-2 group-hover:text-danger">South Essex College</h2>
                    <p class="text-darklabel text-sm leading-relaxed">
                        Founded in 1899, South Essex College is a major education provider in the UK, offering further and higher education to over 10,000 students across campuses in Basildon, Southend, and Grays.
                    </p>
                </a>

                <!-- BTEC -->
                <a href="https://qualifications.pearson.com/en/about-us/qualification-brands/btec.html" target="_blank" rel="noopener noreferrer"
                    class="bg-white rounded-2xl shadow-md shadow-danger p-6 relative hover:scale-105 transition-transform duration-300 group block">
                    <div class="flex justify-center mb-4">
                        <img src="/images/btec.png" alt="BTEC" class="w-24 h-24 object-contain">
                    </div>
                    <h2 class="text-primary font-bold text-lg mb-2 group-hover:text-danger">BTEC</h2>
                    <p class="text-darklabel text-sm leading-relaxed">
                        BTEC qualifications offer hands-on, practical learning blended with academic theory in fields like business, IT, engineering, and healthcare, recognized by employers and universities worldwide.
                    </p>
                </a>
            </div>
        </section>
        <section class="w-full bg-white font-arial py-16 px-4 relative overflow-hidden">
            <img src="/images/wolverhampton.png" alt="Wolverhampton University"
                class="absolute top-0 right-0 w-72 opacity-15 rotate-12 pointer-events-none" />
            <img src="/images/wolverhampton.png" alt="Wolverhampton University"
                class="absolute bottom-0 left-0 w-72 opacity-15 -rotate-12 pointer-events-none" />

            <div class="max-w-screen-lg mx-auto relative">
                <div class="bg-primary rounded-lg shadow-md shadow-black p-10 md:p-14 relative z-10 hover:shadow-danger transition-shadow duration-500 mb-3">
                    <h1 class="uppercase text-warning font-semibold text-3xl mb-4 tracking-wide animate-glow italic">
                        Welcome Message From Board Of Directors
                    </h1>
                    <div class="w-24 h-1 bg-warning mb-6"></div>

                    <p class="text-lightlabel text-lg italic mb-3">
                        Welcome to Victoria University College. The Victoria University College (VUC) is an Independent educational establishment and is the pioneer, for the very first private University College in Myanmar.
                    </p>
                    <p class="text-lightlabel text-lg italic">
                        VUC focus on quality and excellence. Staff, students and parents take pride in having contributed to the Victoria University College's reputation as a research-led university.
                    </p>
                    <p class="text-lightlabel text-lg italic my-3">
                        VUC is also known for the excellence of its teaching. We must elevate VUC's status as a Myanmar university to become a truly global university. We have developed deep ties with universities worldwide.
                    </p>
                    <p class="text-lightlabel text-lg italic">
                        We welcome you to enjoy success by studying at VUC.
                    </p>
                </div>

                <div class="bg-primary rounded-lg shadow-md shadow-black p-10 md:p-14 relative z-10 hover:shadow-danger transition-shadow duration-500">
                    <h1 class="uppercase text-warning font-semibold text-3xl mb-4 tracking-wide animate-glow italic">
                        Principal's Message
                    </h1>
                    <div class="w-24 h-1 bg-warning mb-6"></div>

                    <p class="text-lightlabel text-lg italic">
                        Welcome to Victoria University College. We strive to create a disciplined yet engaging learning environment for all Victoria University Students, where they can thrive and develop into responsible young adults.
                    </p>
                    <p class="text-lightlabel text-lg font-semibold italic my-3">
                        We will do everything possible to provide:
                    </p>
                    <ul class="text-lg text-lightlabel list-decimal pl-5 italic">
                        <li>The individual support students need to achieve and progress</li>
                        <li>High quality teaching with qualified, knowledgeable and experienced staff</li>
                        <li>Wide range of facilities</li>
                        <li>An environment where students feel safe, happy and healthy</li>
                        <li>A valuable range of out of classroom activities to suit all interests</li>
                    </ul>
                    <p class="text-lightlabel text-lg italic my-3">
                        We know that you will have your dreams and ambitions, and it is a real privilege to work with you to help you realize these.
                    </p>
                    <p class="text-lightlabel text-lg italic">
                        I look forward to welcoming you to the College and to working with you to ensure you leave as successful adults able to meet future challenges with confidence.
                    </p>
                </div>
            </div>
        </section>
        <section class="w-full bg-primary font-arial py-16 px-4">
            <div class="max-w-screen-xl mx-auto text-center">
                <h1 class="uppercase text-warning font-bold text-3xl tracking-wide animate-glow mb-4">
                    Quality Policy
                </h1>
                <p class="text-lightlabel text-md leading-relaxed max-w-4xl mx-auto bg-black/40 p-6 rounded-md text-left">
                    At Victoria University College (VUC), our ongoing commitment is to deliver high-quality, professional, and efficient services that meet the expectations of our learners and stakeholders. We strive for excellence through continuous improvement, aiming to enhance long-term sustainability and organizational success.
                    <br /><br />
                    The Management Team demonstrates strong leadership and accountability in establishing, implementing, and maintaining both the Quality Management System (QMS) and the Educational Organization Management System (EOMS).
                    <br /><br />
                    Our Quality Policy aligns with the principles of ISO 9001:2015 and ISO 21001:2018 standards. We are dedicated to setting measurable quality objectives that address risks and opportunities, ensuring continual improvement at every level.
                    <br /><br />
                    This Quality Policy and its accompanying Standard Operating Procedures accurately reflect the systems we uphold to maintain compliance and deliver outstanding educational experiences.
                    <br /><br />
                    Our Quality System is regularly monitored, evaluated, and refined under the guidance of Top Management, with transparent communication across all departments.
                </p>
                <div class="mt-6 text-lightlabel font-semibold">
                    - Managing Director, Victoria University College
                </div>
            </div>
        </section>

    </GuestLayout>
</template>
