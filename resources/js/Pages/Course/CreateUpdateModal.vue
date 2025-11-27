<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import SelectInput from '@/Components/SelectInput.vue';
import TextInput from '@/Components/TextInput.vue';
import ValidateTransition from '@/Transitions/ValidateTransition.vue';
import { useForm, usePage } from '@inertiajs/vue3';

    const props = defineProps({
        state: String,
        grade: Object,
        all_grades: Object,
        subjects: Object,
        search_item: String,
    })

    const page = usePage();

    const emit = defineEmits(['modal_close']);

    const form = useForm({
        _method : props.state == 'edit' ? 'patch' : '',
        grade_id : props.grade ? props.grade.id : '',
        subjects : props.grade ? props.grade.subjects.map(s => s.id) : [],
        state: props.state,
        search_item: props.search_item,
    })

    function submit(state, id){
        state == 'create' ? form.post(route('course.store'), {
            onSuccess: () => {
                emit('modal_close');
            }
        }) : form.post(route('course.update', id), {
            onSuccess: () => {
                emit('modal_close');
            }
        });
    }
</script>
<template>
    <div id="course_modal" tabindex="-1" aria-hidden="true" class="flex bg-black bg-opacity-50 overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full inset-0 h-full">
        <div class="relative p-4 w-full max-w-2xl max-h-full">
            <div class="relative bg-white rounded-lg shadow">
                <div class="flex items-center justify-between p-4 md:p-4 border-b border-border rounded-t bg-primary">
                    <h3 class="text-lg font-semibold text-lightlabel font-arial">
                        {{state == 'create' ? 'Create New' : 'Edit'}} Course
                    </h3>
                    <button type="button" @click="$emit('modal_close')" class="text-lightlabel bg-transparent hover:bg-primary_hover hover:text-lightlabel rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-toggle="crud-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <form class="p-4 md:p-5" @submit.prevent="submit(state, grade ? grade.id : null)">
                    <div class="grid gap-4 mb-4 grid-cols-1">
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="grade" value="Grade" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.grade_id" />
                                </ValidateTransition>
                            </div>
                            <SelectInput
                                id="grade_id"
                                v-model="form.grade_id"
                                :value="all_grades"
                                nameProp="name"
                                default_option="Choose Grade"
                                @change="form.clearErrors('grade_id')"
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1 mb-2">
                                <ValidateTransition>
                                    <InputLabel for="subjects" value="Subjects" />
                                    <InputError :message="form.errors.subjects" />
                                </ValidateTransition>
                            </div>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                <label v-for="sub in subjects" :key="sub.id" class="flex items-center space-x-2 cursor-pointer text-sm text-primary">
                                    <input
                                        type="checkbox"
                                        :value="sub.id"
                                        v-model="form.subjects"
                                        @change="form.clearErrors('subjects')"
                                        class="w-5 h-5 text-primary border-gray-300 rounded focus:ring-2 focus:ring-primary_hover"
                                    >
                                    <span class="font-arial text-label select-none">{{ sub.name }}</span>
                                </label>
                            </div>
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
