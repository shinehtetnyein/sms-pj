<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import SelectInput from '@/Components/SelectInput.vue';
import TextareaInput from '@/Components/TextareaInput.vue';
import TextInput from '@/Components/TextInput.vue';
import ValidateTransition from '@/Transitions/ValidateTransition.vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

    const props = defineProps({
        state: String,
        homework: Object,
        grades: Object,
        courses: Object,
        users: Object,
        search_item: String,
    })

    const page = usePage();

    const emit = defineEmits(['modal_close']);

    const form = useForm({
        _method : props.state == 'edit' ? 'patch' : '',
        homework_id : props.homework ? props.homework.id : null,
        user_id: props.homework ? props.homework.user_id : page.props.auth.user.id,
        course_id: props.homework ? props.homework.course_id : '',
        room : props.homework ? props.homework.room : '',
        title : props.homework ? props.homework.title : '',
        description : props.homework ? props.homework.description : '',
        due_date : props.homework ? props.homework.due_date : '',
        state: props.state,
        search_item: props.search_item,
        page: route().params.page,
    })

    const grade_id = ref(props.homework ? props.homework.course.grade_id : '');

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
        state == 'create' ? form.post(route('homework.store'), {
            onSuccess: () => {
                emit('modal_close');
            }
        }) : form.post(route('homework.update', id), {
            onSuccess: () => {
                emit('modal_close');
            }
        });
    }
    watch(() => grade_id.value, () => {
        form.course_id = '';
    });
</script>
<template>
    <div id="homework_modal" tabindex="-1" aria-hidden="true" class="flex bg-black bg-opacity-50 overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full inset-0 h-full">
        <div class="relative p-4 w-full max-w-2xl max-h-full">
            <div class="relative bg-white rounded-lg shadow">
                <div class="flex items-center justify-between p-4 md:p-4 border-b border-border rounded-t bg-primary">
                    <h3 class="text-lg font-semibold text-lightlabel font-arial" v-if="state != 'view'">
                        {{state == 'create' ? 'Create New' : 'Edit'}} Homework
                    </h3>
                    <h3 class="text-lg font-semibold text-lightlabel font-arial" v-else>
                        View Homework
                    </h3>
                    <button type="button" @click="$emit('modal_close')" class="text-lightlabel bg-transparent hover:bg-primary_hover hover:text-lightlabel rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-toggle="crud-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <form class="p-4 md:p-5" @submit.prevent="submit(state, homework ? homework.id : null)">
                    <div class="grid gap-4 mb-4 grid-cols-2">
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="grade" value="Grade" />
                            </div>
                            <SelectInput
                                id="grade_id"
                                v-model="grade_id"
                                :disabled="state == 'view'"
                                :value="grades"
                                nameProp="name"
                                default_option="Choose Grade"
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="room" value="Room" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.room" />
                                </ValidateTransition>
                            </div>
                            <SelectInput
                                id="room"
                                v-model="form.room"
                                :value="[
                                    { id: 'A', name: 'A' },
                                    { id: 'B', name: 'B' }
                                ]"
                                nameProp="name"
                                :disabled="state == 'view'"
                                default_option="Choose Room"
                                @change="form.clearErrors('room')"
                                required
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1 mb-2">
                                <InputLabel for="subjects" value="Subjects" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.course_id" />
                                </ValidateTransition>
                            </div>
                            <SelectInput
                                id="course_id"
                                v-model="form.course_id"
                                :value="subjects"
                                :disabled="state == 'view'"
                                nameProp="name"
                                default_option="Choose Subject"
                                @change="form.clearErrors('course_id')"
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="title" value="Title" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.title" />
                                </ValidateTransition>
                            </div>
                            <TextInput
                                type="text"
                                id="title"
                                v-model="form.title"
                                class="mt-1 block w-full"
                                :disabled="state == 'view'"
                                placeholder="Fill up title..."
                                @input="form.clearErrors('title')"
                                required
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="due_date" value="Due Date" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.due_date" />
                                </ValidateTransition>
                            </div>
                            <TextInput
                                type="date"
                                id="due_date"
                                v-model="form.due_date"
                                :disabled="state == 'view'"
                                class="mt-1 block w-full"
                                placeholder="Fill up due date..."
                                @input="form.clearErrors('due_date')"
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
                                :disabled="state == 'view'"
                                placeholder="Fill up Description.."
                                @input="form.clearErrors('description')"
                                required
                            />
                        </div>
                    </div>
                    <button v-if="state != 'view'" :disabled="form.processing" type="submit" class="text-lightlabel inline-flex items-center bg-primary hover:bg-primary_hover focus:ring-4 focus:outline-none focus:ring-primary_hover font-arial rounded-lg text-sm px-5 py-2.5 text-center">
                        <svg class="me-1 -ms-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"></path></svg>
                        {{ state == 'create' ? 'Add' : 'Update' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</template>
