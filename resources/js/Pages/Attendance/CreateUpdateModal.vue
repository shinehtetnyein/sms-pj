<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import SelectInput from '@/Components/SelectInput.vue';
import ValidateTransition from '@/Transitions/ValidateTransition.vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

    const props = defineProps({
        state: String,
        grades: Object,
        students: Object,
        attendance: Object,
        search_item: String,
        search_grade: Number,
        search_room: String,
    })

    const page = usePage();

    const emit = defineEmits(['modal_close']);

    const form = useForm({
        _method : props.state == 'edit' ? 'patch' : '',
        attendance_id : props.attendance ? props.attendance.id : null,
        grade_id : props.attendance ? props.attendance.grade_id : '',
        room : props.attendance ? props.attendance.room : '',
        attendedStudentIds: [],
        state: props.state,
        search_item: props.search_item,
        search_grade: props.search_grade,
        search_room: props.search_room,
        page: route().params.page,
    })

    const filteredStudents = computed(() => {
                                if (!form.grade_id || !form.room) return [];
                                return props.students.filter(s =>
                                    s.grade_id == form.grade_id && s.room == form.room
                                );
                            });

    watch([() => form.grade_id, () => form.room], () => {
        form.attendedStudentIds = [];
    });

    function submit(state, id){
        state == 'create' ? form.post(route('attendance.store'), {
            onSuccess: () => {
                emit('modal_close');
            }
        }) : form.post(route('attendance.update', id), {
            onSuccess: () => {
                emit('modal_close');
            }
        });
    }
</script>
<template>
    <div id="attendance_modal" tabindex="-1" aria-hidden="true" class="flex bg-black bg-opacity-50 overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full inset-0 h-full">
        <div class="relative p-4 w-full max-w-2xl max-h-full">
            <div class="relative bg-white rounded-lg shadow">
                <div class="flex items-center justify-between p-4 md:p-4 border-b border-border rounded-t bg-primary">
                    <h3 class="text-lg font-semibold text-lightlabel font-arial">
                        {{state == 'create' ? 'Create New' : 'Edit'}} Attendance
                    </h3>

                    <button type="button" @click="$emit('modal_close')" class="text-lightlabel bg-transparent hover:bg-primary_hover hover:text-lightlabel rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-toggle="crud-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <form class="p-4 md:p-5" @submit.prevent="submit(state, attendance ? attendance.id : null)">
                    <div class="grid gap-4 mb-4 grid-cols-2">
                        <div class="col-span-1">
                            <div class="flex items-center gap-1 mb-2">
                                <InputLabel for="grades" value="Grades" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.grade_id" />
                                </ValidateTransition>
                            </div>
                            <SelectInput
                                id="grade_id"
                                v-model="form.grade_id"
                                :value="grades"
                                nameProp="name"
                                default_option="Choose Grade"
                                @change="form.clearErrors('grade_id')"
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
                                default_option="Choose Room"
                                @change="form.clearErrors('room')"
                                required
                            />
                        </div>
                        <div class="col-span-2" v-if="filteredStudents.length">
                            <div class="flex items-center gap-1 mb-2">
                                <InputLabel for="students" value="Students" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.attendedStudentIds" />
                                </ValidateTransition>
                            </div>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                <label v-for="student in filteredStudents" :key="student.id" class="flex items-center space-x-2 cursor-pointer text-sm text-primary">
                                    <input
                                        type="checkbox"
                                        v-model="form.attendedStudentIds"
                                        :value="student.id"
                                        @change="form.clearErrors('attendedStudentIds')"
                                        class="w-5 h-5 text-primary border-gray-300 rounded focus:ring-2 focus:ring-primary_hover"
                                    >
                                    <span class="font-arial text-label select-none">{{ student.name }}</span>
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
