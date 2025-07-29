<script setup>
import { onMounted, onUnmounted, ref } from 'vue';
import NavLink from '@/Components/NavLink.vue';
import SlideTransition from '@/Transitions/SlideTransition.vue';
import { Link } from '@inertiajs/vue3';

const isOpen = ref(false);
const _scroll = ref(null);
const _scroll_lvl = ref('');

function scrollToTop(){
    _scroll.value.scrollTo({ top: 0, behavior: 'smooth' });
};

function handleScroll(e) {
    _scroll_lvl.value = e.target.scrollTop;
};

onMounted(() => {
    _scroll.value = document.getElementById('scroll_body');
    _scroll.value.addEventListener('scroll', handleScroll);
});

onUnmounted(() => {
    _scroll.value.removeEventListener('scroll', handleScroll);
});

</script>

<template>
    <div id="scroll_body" class="bg-background w-full overflow-y-auto h-screen">
        <nav class="bg-white border-b-2 border-warning">
            <div class="max-w-screen-xl flex flex-wrap items-center justify-between p-1 mx-auto">
                <!-- Logo -->
                <a href="#" class="flex items-center space-x-3">
                    <img
                        src="/images/vuc.jpg"
                        alt="Victoria University College Logo"
                        class="w-20 h-auto object-cover"
                    />
                </a>

                <!-- Mobile hamburger + menu -->
                <button
                    @click="isOpen = !isOpen"
                    class="lg:hidden inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-primary rounded-lg hover:bg-background focus:outline-none"
                >
                    <svg v-if="!isOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg v-else class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <SlideTransition>
                    <div v-if="isOpen" class="space-y-3 flex flex-col w-full lg:hidden">
                        <NavLink :href="route('home')" :active="route().current('home')" class="mt-4">Home</NavLink>
                        <NavLink :href="route('about')" :active="route().current('about')">About Us</NavLink>
                        <NavLink :href="route('academic')" :active="route().current('academic')">Academic Programs</NavLink>
                        <NavLink :href="route('admission')" :active="route().current('admission')">Admissions</NavLink>
                        <NavLink :href="route('partnership')" :active="route().current('partnership')">Partnerships</NavLink>
                        <NavLink :href="route('user_gallery')" :active="route().current('user_gallery')">Gallery</NavLink>
                        <NavLink :href="route('user_event')" :active="route().current('user_event')">News & Events</NavLink>
                        <NavLink :href="route('user_alumni')" :active="route().current('user_alumni')">Alumni</NavLink>
                        <NavLink :href="route('contact')" :active="route().current('contact')">Contact Us</NavLink>
                    </div>
                </SlideTransition>

                <!-- Desktop menu -->
                <div class="hidden lg:flex lg:items-center lg:space-x-7">
                    <NavLink :href="route('home')" :active="route().current('home')">Home</NavLink>
                    <NavLink :href="route('about')" :active="route().current('about')">About Us</NavLink>
                    <NavLink :href="route('academic')" :active="route().current('academic')">Academic Programs</NavLink>
                    <NavLink :href="route('admission')" :active="route().current('admission')">Admissions</NavLink>
                    <NavLink :href="route('partnership')" :active="route().current('partnership')">Partnerships</NavLink>
                    <NavLink :href="route('user_gallery')" :active="route().current('user_gallery')">Gallery</NavLink>
                    <NavLink :href="route('user_event')" :active="route().current('user_event')">News & Events</NavLink>
                    <NavLink :href="route('user_alumni')" :active="route().current('user_alumni')">Alumni</NavLink>
                    <NavLink :href="route('contact')" :active="route().current('contact')">Contact Us</NavLink>
                </div>
            </div>
        </nav>
        <slot />
        <button v-if="_scroll_lvl > 100" @click="scrollToTop()" class="fixed bottom-6 right-6 bg-white animate-glow hover:bg-warning text-primary p-3 rounded-full shadow-md shadow-primary z-50">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 18.75 7.5-7.5 7.5 7.5" />
                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 7.5-7.5 7.5 7.5" />
            </svg>
        </button>
        <footer class="bg-white border-t-2 border-warning">
            <div class="mx-auto w-full max-w-screen-xl p-4 py-6 lg:py-8">
                <div class="grid grid-cols-1 gap-8 sm:gap-6 sm:grid-cols-4 font-arial">
                    <div class="col-span-1">
                        <img
                            src="/images/vuc.jpg"
                            alt="Victoria University College Logo"
                            class="w-20 h-auto object-cover"
                        />
                        <p class="mt-2 font-semibold text-sm text-darklabel font-arial">
                            "Enjoy Learning / Enjoy Success"
                        </p>
                    </div>
                    <div class="col-span-1">
                        <img
                            src="/images/wolverhampton.png"
                            alt="Wolverhampton"
                            class="w-36 h-auto object-cover p-2"
                        />
                        <p class="mt-2 font-semibold text-sm text-darklabel font-arial">
                            "Innovation and opportunity"
                        </p>
                    </div>
                    <div class="col-span-1">
                        <h2 class="mb-6 text-sm font-semibold text-primary uppercase">Quick Links</h2>
                        <ul class="text-darklabel font-medium text-sm">
                            <li class="mb-4">
                                <Link :href="route('about')" class="hover:underline">About Us</Link>
                            </li>
                            <li class="mb-4">
                                <Link :href="route('user_event')" class="hover:underline">News & Events</Link>
                            </li>
                            <li>
                                <Link :href="route('contact')" class="hover:underline">Contact Us</Link>
                            </li>
                        </ul>
                    </div>
                    <div class="col-span-1">
                        <h2 class="mb-6 text-sm font-semibold text-primary uppercase">Contact Information</h2>
                        <ul class="text-darklabel font-medium text-sm">
                            <li class="mb-4 flex flex-row gap-1">
                                <span class="font-semibold">Email:</span><span>info@vucedu.com</span>
                            </li>
                            <li class="mb-4 flex flex-row gap-2">
                                <span class="font-semibold">Phone:</span><span>+959 954383133, +959 5104748</span>
                            </li>
                            <li class="flex flex-row gap-2">
                                <span class="font-semibold">Address:</span><span>No. (19/B), U Tun Myat Street, Tarmwe Township, Yangon, Myanmar</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <hr class="my-6 border-background shadow-sm shadow-primary sm:mx-auto lg:my-8" />
                <div class="sm:flex sm:items-center sm:justify-between">
                    <span class="text-sm text-darklabel sm:text-center font-arial">© 2025 VUC. All Rights Reserved.
                    </span>
                    <div class="flex mt-4 sm:justify-center sm:mt-0">
                        <a href="https://www.facebook.com/share/1AdntwXhKF/" class="text-primary hover:text-primary_hover" target="_blank">
                            <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 8 19">
                                <path fill-rule="evenodd" d="M6.135 3H8V0H6.135a4.147 4.147 0 0 0-4.142 4.142V6H0v3h2v9.938h3V9h2.021l.592-3H5V3.591A.6.6 0 0 1 5.592 3h.543Z" clip-rule="evenodd"/>
                            </svg>
                            <span class="sr-only">Facebook page</span>
                        </a>
                        <!-- <a href="#" class="text-primary hover:text-primary_hover ms-5">
                            <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 17">
                                <path fill-rule="evenodd" d="M20 1.892a8.178 8.178 0 0 1-2.355.635 4.074 4.074 0 0 0 1.8-2.235 8.344 8.344 0 0 1-2.605.98A4.13 4.13 0 0 0 13.85 0a4.068 4.068 0 0 0-4.1 4.038 4 4 0 0 0 .105.919A11.705 11.705 0 0 1 1.4.734a4.006 4.006 0 0 0 1.268 5.392 4.165 4.165 0 0 1-1.859-.5v.05A4.057 4.057 0 0 0 4.1 9.635a4.19 4.19 0 0 1-1.856.07 4.108 4.108 0 0 0 3.831 2.807A8.36 8.36 0 0 1 0 14.184 11.732 11.732 0 0 0 6.291 16 11.502 11.502 0 0 0 17.964 4.5c0-.177 0-.35-.012-.523A8.143 8.143 0 0 0 20 1.892Z" clip-rule="evenodd"/>
                            </svg>
                            <span class="sr-only">Twitter page</span>
                        </a>
                        <a href="#" class="text-primary hover:text-primary_hover ms-5">
                            <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 0a10 10 0 1 0 10 10A10.009 10.009 0 0 0 10 0Zm6.613 4.614a8.523 8.523 0 0 1 1.93 5.32 20.094 20.094 0 0 0-5.949-.274c-.059-.149-.122-.292-.184-.441a23.879 23.879 0 0 0-.566-1.239 11.41 11.41 0 0 0 4.769-3.366ZM8 1.707a8.821 8.821 0 0 1 2-.238 8.5 8.5 0 0 1 5.664 2.152 9.608 9.608 0 0 1-4.476 3.087A45.758 45.758 0 0 0 8 1.707ZM1.642 8.262a8.57 8.57 0 0 1 4.73-5.981A53.998 53.998 0 0 1 9.54 7.222a32.078 32.078 0 0 1-7.9 1.04h.002Zm2.01 7.46a8.51 8.51 0 0 1-2.2-5.707v-.262a31.64 31.64 0 0 0 8.777-1.219c.243.477.477.964.692 1.449-.114.032-.227.067-.336.1a13.569 13.569 0 0 0-6.942 5.636l.009.003ZM10 18.556a8.508 8.508 0 0 1-5.243-1.8 11.717 11.717 0 0 1 6.7-5.332.509.509 0 0 1 .055-.02 35.65 35.65 0 0 1 1.819 6.476 8.476 8.476 0 0 1-3.331.676Zm4.772-1.462A37.232 37.232 0 0 0 13.113 11a12.513 12.513 0 0 1 5.321.364 8.56 8.56 0 0 1-3.66 5.73h-.002Z" clip-rule="evenodd"/>
                            </svg>
                            <span class="sr-only">Dribbble account</span>
                        </a> -->
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>
