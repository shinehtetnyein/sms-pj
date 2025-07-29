<script setup>
import FileInput from '@/Components/FileInput.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import SelectInput from '@/Components/SelectInput.vue';
import TextareaInput from '@/Components/TextareaInput.vue';
import TextInput from '@/Components/TextInput.vue';
import ValidateTransition from '@/Transitions/ValidateTransition.vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

    const preview_url = ref('');

    const props = defineProps({
        state: String,
        alumni: Object,
        majors: Object,
    })

    const page = usePage();

    const emit = defineEmits(['modal_close']);

    const form = useForm({
        _method : props.state == 'edit' ? 'patch' : '',
        photo : props.alumni ? props.alumni.photo : '',
        alumni_id : props.alumni ? props.alumni.id : null,
        student_name : props.alumni ? props.alumni.student_name : '',
        position : props.alumni ? props.alumni.position : '',
        description : props.alumni ? props.alumni.description : '',
        year: props.alumni ? props.alumni.year : '',
        major_id : props.alumni ? props.alumni.major_id : '',
        state: props.state,
    })

    function submit(state, id){
        state == 'create' ? form.post(route('alumni.store'), {
            onSuccess: () => {
                emit('modal_close');
            }
        }) : form.post(route('alumni.update', id), {
            onSuccess: () => {
                emit('modal_close');
            }
        });
        URL.revokeObjectURL(preview_url.value);
    }

    function upload(e){
        form.clearErrors('photo');
        form.photo = e.target.files[0];
        preview_url.value = URL.createObjectURL(form.photo);
    }
</script>
<template>
    <div id="alumni_modal" tabindex="-1" aria-hidden="true" class="flex bg-black bg-opacity-50 overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full inset-0 h-full">
        <div class="relative p-4 w-full max-w-2xl max-h-full">
            <div class="relative bg-white rounded-lg shadow">
                <div class="flex items-center justify-between p-4 md:p-4 border-b border-border rounded-t bg-primary">
                    <h3 class="text-lg font-semibold text-lightlabel font-arial">
                        {{state == 'create' ? 'Create New' : 'Edit'}} Image Type
                    </h3>
                    <button type="button" @click="$emit('modal_close')" class="text-lightlabel bg-transparent hover:bg-primary_hover hover:text-lightlabel rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-toggle="crud-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <form class="p-4 md:p-5" @submit.prevent="submit(state, alumni ? alumni.id : null)">
                    <div class="grid gap-4 mb-4 grid-cols-2">
                        <img class="col-span-2 w-20 h-20 mx-auto m-1 rounded-full shadow-md shadow-primary_hover" :src="preview_url ? preview_url : (form.photo ? 'file/' + form.photo : 'images/profile.png')" alt="Photo">
                        <div class="col-span-2">
                            <div class="flex items-center gap-1">
                                <InputLabel for="photo" value="Photo" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.photo" />
                                </ValidateTransition>
                            </div>
                            <FileInput
                                accept=".jpg, .png"
                                @input="upload"
                                class="block w-full mt-1"
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="student_name" value="Student Name" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.student_name" />
                                </ValidateTransition>
                            </div>
                            <TextInput
                                type="text"
                                id="student_name"
                                v-model="form.student_name"
                                class="mt-1 block w-full"
                                placeholder="Fill up Student Name..."
                                @input="form.clearErrors('student_name')"
                                required
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="position" value="Position" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.position" />
                                </ValidateTransition>
                            </div>
                            <TextInput
                                type="text"
                                id="position"
                                v-model="form.position"
                                class="mt-1 block w-full"
                                placeholder="Fill up Position..."
                                @input="form.clearErrors('position')"
                                required
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="major" value="Major" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.major_id" />
                                </ValidateTransition>
                            </div>
                            <SelectInput
                                id="major_id"
                                v-model="form.major_id"
                                :value="majors"
                                nameProp="name"
                                default_option="Choose Major"
                                @change="form.clearErrors('major_id')"
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="year" value="Year" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.year" />
                                </ValidateTransition>
                            </div>
                            <TextInput
                                type="number"
                                v-model="form.year"
                                class="mt-1 block w-full"
                                placeholder="Which Year?..."
                                @input="form.clearErrors('year')"
                                required
                            />
                        </div>
                        <div class="col-span-2">
                            <div class="flex items-center gap-1">
                                <InputLabel for="description" value="Description" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.description" />
                                </ValidateTransition>
                            </div>
                            <TextareaInput
                                id="description"
                                v-model="form.description"
                                class="mt-1 block w-full"
                                placeholder="Fill up Description.."
                                @input="form.clearErrors('description')"
                                required
                            />
                        </div>
                    </div>
                    <button :disabled="form.processing" type="submit" class="text-lightlabel inline-flex items-center bg-primary hover:bg-primary_hover focus:ring-4 focus:outline-none focus:ring-primary_hover font-arial rounded-lg text-sm px-5 py-2.5 text-center">
                        <svg class="me-1 -ms-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"></path></svg>
                        {{ state == 'create' ? 'Add' : 'Update' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</template>
