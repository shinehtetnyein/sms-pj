<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head, useForm, usePage } from '@inertiajs/vue3'
import PrimaryButton from '@/Components/PrimaryButton.vue';
import ValidateTransition from '@/Transitions/ValidateTransition.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import TextInput from '@/Components/TextInput.vue';
import TextareaInput from '@/Components/TextareaInput.vue';
import AlertTransition from '@/Transitions/AlertTransition.vue';

const page = usePage();

const form = useForm({
    email : '',
    subject : '',
    message : '',
});

function submitForm() {
    form.post(route('send_mail'), {
        onSuccess: () => {
            form.reset();
            setTimeout(() => {
                page.props.flash.message = null;
            }, 3000);
        }
    });
}

</script>

<template>
    <GuestLayout>
        <Head title="Contact Us" />
        <!-- Slider -->
        <section id="contact" class="relative group w-full h-[50vh] overflow-hidden bg-background">
            <!-- Dark overlay -->
            <div class="absolute inset-0 bg-black/50 z-10"></div>

            <!-- Static text overlay -->
            <div class="absolute inset-0 flex items-center z-20 mx-16">
                <div class="max-w-2xl font-arial">
                    <h1 class="text-3xl font-semibold mb-2 uppercase">
                        <span class="text-warning animate-glow">Get in touch with us!</span>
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
            <div class="max-w-screen-xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10">
                <!-- Contact Info + Google Map -->
                <div class="flex flex-col gap-6">
                    <h1 class="text-3xl font-semibold text-warning uppercase mb-4 animate-glow">Contact Us</h1>

                    <!-- Google Map -->
                    <div class="rounded-lg overflow-hidden shadow-lg shadow-danger">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3819.4803109576374!2d96.17021797485756!3d16.802511819391434!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1ec99e581e24d%3A0x656d3812b53c3325!2sVictoria%20University%20College!5e0!3m2!1sen!2smm!4v1750697747504!5m2!1sen!2smm"
                            width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>

                    <!-- Info -->
                    <div class="text-lightlabel text-sm space-y-2">
                        <p><strong class="text-warning">Address:</strong> 123 Example Street, Yangon, Myanmar</p>
                        <p><strong class="text-warning">Phone:</strong> +95 9 123456789</p>
                        <p><strong class="text-warning">Email:</strong> info@example.com</p>
                    </div>
                </div>

                <!-- Drop a Message Form -->
                <div class="bg-white p-6 rounded-lg shadow-lg shadow-danger">
                    <h2 class="text-2xl font-semibold text-primary mb-4 uppercase">Drop a Message</h2>
                    <form @submit.prevent="submitForm" class="space-y-4">
                        <div>
                            <div class="flex items-center gap-1">
                                <InputLabel for="email" value="Your Email" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.email" />
                                </ValidateTransition>
                            </div>
                            <TextInput
                                type="text"
                                id="email"
                                v-model="form.email"
                                class="mt-1 block w-full"
                                placeholder="you@example.com"
                                @input="form.clearErrors('email')"
                                required
                            />
                        </div>

                        <div>
                            <div class="flex items-center gap-1">
                                <InputLabel for="subject" value="Subject" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.subject" />
                                </ValidateTransition>
                            </div>
                            <TextInput
                                type="text"
                                id="subject"
                                v-model="form.subject"
                                class="mt-1 block w-full"
                                placeholder="Subject Title"
                                @input="form.clearErrors('subject')"
                                required
                            />
                        </div>

                        <div>
                            <div class="flex items-center gap-1">
                                <InputLabel for="message" value="Message" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.message" />
                                </ValidateTransition>
                            </div>
                            <TextareaInput
                                type="text"
                                v-model="form.message"
                                class="mt-1 block w-full"
                                placeholder="Write your message..."
                                @input="form.clearErrors('message')"
                                required
                            />
                        </div>
                        <div class="flex flex-row gap-2 items-center">
                            <PrimaryButton type="submit">Send Message</PrimaryButton>
                            <AlertTransition>
                                <div v-if="$page.props.flash.message" class="z-50">
                                    <div class="p-3 text-sm text-lightlabel rounded-lg bg-success shadow-md shadow-primary">
                                        <span class="font-arial font-semibold">{{ $page.props.flash.message }}</span>
                                    </div>
                                </div>
                            </AlertTransition>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
