<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import SelectInput from '@/Components/SelectInput.vue';
import TextareaInput from '@/Components/TextareaInput.vue';
import TextInput from '@/Components/TextInput.vue';
import ValidateTransition from '@/Transitions/ValidateTransition.vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

    const props = defineProps({
        state: String,
        grades: Object,
        students: Object,
        courses: Object,
        exam_result: Object,
        search_item: String,
    })

    const page = usePage();

    const emit = defineEmits(['modal_close']);

    const form = useForm({
        _method : props.state == 'edit' ? 'patch' : '',
        exam_result_id : props.exam_result ? props.exam_result.id : null,
        grade_id : props.exam_result ? props.exam_result.grade_id : '',
        user_id : props.exam_result ? props.exam_result.user_id : '',
        exam_month: props.exam_result ? props.exam_result.exam_month : '',
        exam_year: props.exam_result ? props.exam_result.exam_year : '',
        subject_marks: props.exam_result
            ? props.exam_result.subjects.map(s => ({
                course_id: s.course_id,
                subject_name: s.course.subject.name,
                mark: s.mark
            }))
            : [],
        total_marks: props.exam_result ? props.exam_result.total_marks : '',
        remark: props.exam_result ? props.exam_result.remark : '',
        state: props.state,
        search_item: props.search_item,
        page: route().params.page,
    })

    watch(() => form.user_id, (newVal) => {
        if (!newVal) {
            form.grade_id = '';
            form.subject_marks = [];
            return;
        }

        const student = props.students.find(u => u.id == newVal);
        form.grade_id = student ? student.grade_id : '';
    });

    const gradeSubjects = computed(() => {
                                if (!form.grade_id) return [];
                                return props.courses.filter(c => c.grade_id == form.grade_id);
                            });

    watch(gradeSubjects, (subjects) => {
        if (props.state === 'edit') return;

        form.subject_marks = subjects.map(s => ({
            course_id: s.id,
            subject_name: s.subject.name,
            mark: '',
        }));
    });

    function submit(state, id){
        state == 'create' ? form.post(route('exam_result.store'), {
            onSuccess: () => {
                emit('modal_close');
            }
        }) : form.post(route('exam_result.update', id), {
            onSuccess: () => {
                emit('modal_close');
            }
        });
    }
</script>
<template>
    <div id="exam_result_modal" tabindex="-1" aria-hidden="true" class="flex bg-black bg-opacity-50 overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full inset-0 h-full">
        <div class="relative p-4 w-full max-w-2xl max-h-full">
            <div class="relative bg-white rounded-lg shadow">
                <div class="flex items-center justify-between p-4 md:p-4 border-b border-border rounded-t bg-primary">
                    <h3 class="text-lg font-semibold text-lightlabel font-arial" v-if="state != 'view'">
                        {{state == 'create' ? 'Create New' : 'Edit'}} Exam Result
                    </h3>
                    <h3 class="text-lg font-semibold text-lightlabel font-arial" v-else>
                        View Exam Result
                    </h3>
                    <button type="button" @click="$emit('modal_close')" class="text-lightlabel bg-transparent hover:bg-primary_hover hover:text-lightlabel rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-toggle="crud-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <form class="p-4 md:p-5" @submit.prevent="submit(state, exam_result ? exam_result.id : null)">
                    <div class="grid gap-4 mb-4 grid-cols-2">
                        <div class="col-span-1">
                            <div class="flex items-center gap-1 mb-2">
                                <InputLabel for="users" value="Students" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.user_id" />
                                </ValidateTransition>
                            </div>
                            <SelectInput
                                id="user_id"
                                v-model="form.user_id"
                                :value="students"
                                :disabled="state == 'view' || state == 'edit'"
                                nameProp="name"
                                default_option="Choose Student"
                                @change="form.clearErrors('user_id')"
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="total_marks" value="Total Marks" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.total_marks" />
                                </ValidateTransition>
                            </div>
                            <TextInput
                                type="number"
                                id="total_marks"
                                v-model="form.total_marks"
                                :disabled="state == 'view'"
                                class="mt-1 block w-full"
                                placeholder="Fill up total marks..."
                                @input="form.clearErrors('total_marks')"
                                required
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="exam_month" value="Month" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.exam_month" />
                                </ValidateTransition>
                            </div>
                            <TextInput
                                type="number"
                                id="exam_month"
                                min="1"
                                max="12"
                                v-model="form.exam_month"
                                :disabled="state == 'view'"
                                class="mt-1 block w-full"
                                placeholder="Fill up month..."
                                @input="form.clearErrors('exam_month')"
                                required
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="exam_year" value="Year" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.exam_year" />
                                </ValidateTransition>
                            </div>
                            <TextInput
                                type="number"
                                min="1"
                                id="exam_year"
                                v-model="form.exam_year"
                                :disabled="state == 'view'"
                                class="mt-1 block w-full"
                                placeholder="Fill up year..."
                                @input="form.clearErrors('exam_year')"
                                required
                            />
                        </div>
                        <div class="col-span-2">
                            <div class="flex items-center gap-1">
                                <InputLabel for="remark" value="Remark" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.remark" />
                                </ValidateTransition>
                            </div>
                            <TextareaInput
                                id="remark"
                                v-model="form.remark"
                                class="mt-1 block w-full"
                                :disabled="state == 'view'"
                                placeholder="Fill up remark.."
                                @input="form.clearErrors('remark')"
                                required
                            />
                        </div>
                        <div class="col-span-2" v-if="form.subject_marks.length">
                            <h3 class="font-semibold mb-2 font-arial text-primary">Subject Marks</h3>

                            <div class="grid grid-cols-2 gap-4">
                                <div v-for="(item, index) in form.subject_marks" :key="index">
                                    <InputLabel :value="item.subject_name" />
                                    <TextInput
                                        type="number"
                                        min="0"
                                        v-model="item.mark"
                                        :disabled="state == 'view'"
                                        class="mt-1 block w-full"
                                        placeholder="Enter mark"
                                    />
                                </div>
                            </div>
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
