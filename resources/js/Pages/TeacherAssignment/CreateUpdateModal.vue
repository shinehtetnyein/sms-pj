<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import SelectInput from '@/Components/SelectInput.vue';
import TextInput from '@/Components/TextInput.vue';
import ValidateTransition from '@/Transitions/ValidateTransition.vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

    const props = defineProps({
        state: String,
        user: Object,
        teachers: Object,
        courses: Object,
        grades: Object,
        search_item: String,
    })

    const page = usePage();

    const emit = defineEmits(['modal_close']);
    const grade_id = ref('');

    const form = useForm({
        _method : props.state == 'edit' ? 'patch' : '',
        user_id : props.user ? props.user.id : '',
        courses : props.user ? props.user.teacher_courses.map(s => s.id) : [],
        state: props.state,
        search_item: props.search_item,
    })

    const subjects = computed(() => {
        if (!grade_id.value) return [];

        return props.courses
            .filter(c => c.grade_id == grade_id.value)
            .map(c => ({
                id: c.id,
                name: c.subject.name,
            }));
    });

    function submit(state, id){
        state == 'create' ? form.post(route('teacher.store'), {
            onSuccess: () => {
                emit('modal_close');
            }
        }) : form.post(route('teacher.update', id), {
            onSuccess: () => {
                emit('modal_close');
            }
        });
    }
</script>
<template>
    <div id="teacher_modal" tabindex="-1" aria-hidden="true" class="flex bg-black bg-opacity-50 overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full inset-0 h-full">
        <div class="relative p-4 w-full max-w-2xl max-h-full">
            <div class="relative bg-white rounded-lg shadow">
                <div class="flex items-center justify-between p-4 md:p-4 border-b border-border rounded-t bg-primary">
                    <h3 class="text-lg font-semibold text-lightlabel font-arial">
                        {{state == 'create' ? 'Create New' : 'Edit'}} Teacher Assignment
                    </h3>
                    <button type="button" @click="$emit('modal_close')" class="text-lightlabel bg-transparent hover:bg-primary_hover hover:text-lightlabel rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-toggle="crud-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <form class="p-4 md:p-5" @submit.prevent="submit(state, user ? user.id : null)">
                    <div class="grid gap-4 mb-4 grid-cols-1">
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="user" value="Teacher" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.user_id" />
                                </ValidateTransition>
                            </div>
                            <SelectInput
                                id="user_id"
                                v-model="form.user_id"
                                :value="teachers"
                                nameProp="name"
                                default_option="Choose Teacher"
                                @change="form.clearErrors('user_id')"
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="grade" value="Grade" />
                            </div>
                            <SelectInput
                                id="grade_id"
                                v-model="grade_id"
                                :value="grades"
                                nameProp="name"
                                default_option="Choose Grade"
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1 mb-2">
                                <InputLabel for="subjects" value="Subjects" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.courses" />
                                </ValidateTransition>
                            </div>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                <template v-if="subjects.length != 0">
                                    <label v-for="co in subjects" :key="co.id" class="flex items-center space-x-2 cursor-pointer text-sm text-primary">
                                        <input
                                            type="checkbox"
                                            :value="co.id"
                                            v-model="form.courses"
                                            @change="form.clearErrors('courses')"
                                            class="w-5 h-5 text-primary border-gray-300 rounded focus:ring-2 focus:ring-primary_hover"
                                        >
                                        <span class="font-arial text-label select-none">{{ co.name }}</span>
                                    </label>
                                </template>
                                <template v-else>
                                    <label for="" class="text-danger font-semibold text-sm font-arial">No Subjects Yet...</label>
                                </template>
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
