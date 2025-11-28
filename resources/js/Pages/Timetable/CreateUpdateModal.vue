<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import SelectInput from '@/Components/SelectInput.vue';
import TextInput from '@/Components/TextInput.vue';
import ValidateTransition from '@/Transitions/ValidateTransition.vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

    const props = defineProps({
        state: String,
        grades: Object,
        teachers: Object,
        courses: Object,
        timetable: Object,
        search_item: String,
    })

    const page = usePage();

    const emit = defineEmits(['modal_close']);

    const form = useForm({
        _method : props.state == 'edit' ? 'patch' : '',
        timetable_id : props.timetable ? props.timetable.id : null,
        grade_id : props.timetable ? props.timetable.grade_id : '',
        room : props.timetable ? props.timetable.room : '',
        slots: props.timetable
            ? props.timetable.slots
            : [
                {
                    weekday: "",
                    start_time: "",
                    end_time: "",
                    course_id: "",
                    user_id: "",
                },
            ],
        state: props.state,
        search_item: props.search_item,
        page: route().params.page,
    })

    function addSlot() {
        form.slots.push({
            weekday: '',
            start_time: '',
            end_time: '',
            course_id: '',
            user_id: '',
        });
    }

    function removeSlot(index) {
        form.slots.splice(index, 1);
    }

    const filteredCourses = computed(() => {
        if (!form.grade_id) return [];
        return props.courses.filter(c => c.grade_id == form.grade_id).map(c => ({
            id: c.id,
            name: c.subject.name,
        }));
    });

    watch(() => form.grade_id, (newGrade) => {
        form.slots.forEach(slot => {
            slot.course_id = '';
        });
    });

    function submit(state, id){
        state == 'create' ? form.post(route('timetable.store'), {
            onSuccess: () => {
                emit('modal_close');
            }
        }) : form.post(route('timetable.update', id), {
            onSuccess: () => {
                emit('modal_close');
            }
        });
    }
</script>
<template>
    <div id="timetable_modal" tabindex="-1" aria-hidden="true" class="flex bg-black bg-opacity-50 overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full inset-0 h-full">
        <div class="relative p-4 w-full max-w-6xl max-h-full">
            <div class="relative bg-white rounded-lg shadow">
                <div class="flex items-center justify-between p-4 md:p-4 border-b border-border rounded-t bg-primary">
                    <h3 class="text-lg font-semibold text-lightlabel font-arial" v-if="state != 'view'">
                        {{state == 'create' ? 'Create New' : 'Edit'}} Timetable
                    </h3>
                    <h3 class="text-lg font-semibold text-lightlabel font-arial" v-else>
                        View Timetable
                    </h3>
                    <button type="button" @click="$emit('modal_close')" class="text-lightlabel bg-transparent hover:bg-primary_hover hover:text-lightlabel rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-toggle="crud-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <form class="p-4 md:p-5 font-arial" @submit.prevent="submit(state, timetable ? timetable.id : null)">
                    <!-- Grade & Room -->
                    <div class="grid grid-cols-5 gap-4 mb-4">
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="grade_id" value="Grade" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.grade_id" />
                                </ValidateTransition>
                            </div>
                            <SelectInput
                                v-model="form.grade_id"
                                :value="grades"
                                nameProp="name"
                                :disabled="state == 'view'"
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
                                v-model="form.room"
                                :value="[{id:'A', name:'A'}, {id:'B', name:'B'}]"
                                nameProp="name"
                                :disabled="state == 'view'"
                                default_option="Choose Room"
                                @change="form.clearErrors('room')"
                            />
                        </div>
                    </div>

                    <!-- Slots -->
                    <div v-for="(slot, index) in form.slots" :key="index" class="grid grid-cols-5 gap-2 mb-2 items-end">
                        <div>
                            <InputLabel value="Weekday" />
                            <SelectInput
                                v-model="slot.weekday"
                                :value="['Monday','Tuesday','Wednesday','Thursday','Friday'].map(d=>({id:d, name:d}))"
                                nameProp="name"
                                :disabled="state == 'view'"
                                default_option="Select Day"
                                required
                            />
                        </div>
                        <div>
                            <InputLabel value="Start Time" />
                            <TextInput
                                type="time"
                                v-model="slot.start_time"
                                :disabled="state == 'view'"
                                class="mt-1 block w-full"
                                placeholder="Enter Start time"
                                required
                            />
                        </div>
                        <div>
                            <InputLabel value="End Time" />
                            <TextInput
                                type="time"
                                v-model="slot.end_time"
                                :disabled="state == 'view'"
                                class="mt-1 block w-full"
                                placeholder="Enter End time"
                                required
                            />
                        </div>
                        <div>
                            <InputLabel value="Course" />
                            <SelectInput
                                v-model="slot.course_id"
                                :value="filteredCourses"
                                nameProp="name"
                                :disabled="state == 'view'"
                                default_option="Select Course"
                                required
                            />
                        </div>
                        <div>
                            <InputLabel value="Teacher" />
                            <SelectInput
                                v-model="slot.user_id"
                                :value="teachers"
                                nameProp="name"
                                :disabled="state == 'view'"
                                default_option="Select Teacher"
                                required
                            />
                        </div>

                        <button type="button" @click="removeSlot(index)" v-if="form.slots.length > 1 && state != 'view'" class="text-lightlabel items-center bg-danger hover:bg-danger_hover focus:ring-4 focus:outline-none focus:ring-danger_hover font-arial rounded-lg text-sm px-5 py-2.5 text-center">
                            Remove Slot
                        </button>
                    </div>

                    <div class="flex flex-col gap-2 w-full items-start" v-if="state != 'view'">
                        <button type="button" @click="addSlot" class="text-lightlabel inline-flex items-center bg-success hover:bg-success_hover focus:ring-4 focus:outline-none focus:ring-success_hover font-arial rounded-lg text-sm px-5 py-2.5 text-center">
                            <svg class="me-1 -ms-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"></path></svg>
                            Add Slot
                        </button>
                        <button :disabled="form.processing" type="submit" class="text-lightlabel inline-flex items-center bg-primary hover:bg-primary_hover focus:ring-4 focus:outline-none focus:ring-primary_hover font-arial rounded-lg text-sm px-5 py-2.5 text-center">
                            <svg class="me-1 -ms-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"></path></svg>
                            {{ state == 'create' ? 'Save' : 'Update' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
