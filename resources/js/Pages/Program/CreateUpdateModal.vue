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

    const props = defineProps({
        state: String,
        class_types: Object,
        unit_owners: Object,
        program: Object,
    })

    const page = usePage();

    const emit = defineEmits(['modal_close']);

    const form = useForm({
        _method : props.state == 'edit' ? 'patch' : '',
        program_id : props.program ? props.program.id : null,
        unit_no : props.program ? props.program.unit_no : '',
        unit_title : props.program ? props.program.unit_title : '',
        unit_code : props.program ? props.program.unit_code : '',
        credit : props.program ? props.program.credit : '',
        level : props.program ? props.program.level : '',
        description: props.program ? props.program.description : '',
        class_type_id : props.program ? props.program.class_type_id : '',
        unit_owner_id : props.program ? props.program.unit_owner_id : '',
        state: props.state,
    })

    function submit(state, id){
        state == 'create' ? form.post(route('program.store'), {
            onSuccess: () => {
                emit('modal_close');
            }
        }) : form.post(route('program.update', id), {
            onSuccess: () => {
                emit('modal_close');
            }
        });
    }
</script>
<template>
    <div id="class_type_modal" tabindex="-1" aria-hidden="true" class="flex bg-black bg-opacity-50 overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full inset-0 h-full">
        <div class="relative p-4 w-full max-w-2xl max-h-full">
            <div class="relative bg-white rounded-lg shadow">
                <div class="flex items-center justify-between p-4 md:p-4 border-b border-border rounded-t bg-primary">
                    <h3 class="text-lg font-semibold text-lightlabel font-arial">
                        {{state == 'create' ? 'Create New' : 'Edit'}} Program
                    </h3>
                    <button type="button" @click="$emit('modal_close')" class="text-lightlabel bg-transparent hover:bg-primary_hover hover:text-lightlabel rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-toggle="crud-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <form class="p-4 md:p-5" @submit.prevent="submit(state, program ? program.id : null)">
                    <div class="grid gap-4 mb-4 grid-cols-2">
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="unit_no" value="Unit No" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.unit_no" />
                                </ValidateTransition>
                            </div>
                            <TextInput
                                type="text"
                                id="unit_no"
                                v-model="form.unit_no"
                                class="mt-1 block w-full"
                                placeholder="Fill up Unit No..."
                                @input="form.clearErrors('unit_no')"
                                required
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="unit_title" value="Unit Title" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.unit_title" />
                                </ValidateTransition>
                            </div>
                            <TextInput
                                type="text"
                                id="unit_title"
                                v-model="form.unit_title"
                                class="mt-1 block w-full"
                                placeholder="Fill up Unit Title..."
                                @input="form.clearErrors('unit_title')"
                                required
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="unit_code" value="Unit Code" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.unit_code" />
                                </ValidateTransition>
                            </div>
                            <TextInput
                                type="text"
                                id="unit_code"
                                v-model="form.unit_code"
                                class="mt-1 block w-full"
                                placeholder="Fill up Unit Code..."
                                @input="form.clearErrors('unit_code')"
                                required
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="credit" value="Credit" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.credit" />
                                </ValidateTransition>
                            </div>
                            <TextInput
                                type="text"
                                id="credit"
                                v-model="form.credit"
                                class="mt-1 block w-full"
                                placeholder="Fill up Credit..."
                                @input="form.clearErrors('credit')"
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
                                placeholder="Fill up Description..."
                                @input="form.clearErrors('description')"
                                required
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="class_type_id" value="Class Type" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.class_type_id" />
                                </ValidateTransition>
                            </div>
                            <select
                                class="font-arial border-border bg-panel mt-1 block w-full text-label focus:border-primary focus:ring-primary rounded-md shadow-sm font-medium text-medium"
                                v-model="form.class_type_id"
                                @change="form.clearErrors('class_type_id')"
                            >
                                <option value="" class="text-label font-arial text-sm">Select Class Type with Major...</option>
                                <option v-for="v in class_types" class="text-label font-arial text-sm" :value="v.id" :key="v.id">{{ v.name + ' - ' + v.major.name }}</option>
                            </select>
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="unit_owner_id" value="Unit Owner" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.unit_owner_id" />
                                </ValidateTransition>
                            </div>
                            <SelectInput
                                :value="unit_owners"
                                v-model="form.unit_owner_id"
                                nameProp="name"
                                default_option="Choose Unit Owner"
                                @change="form.clearErrors('unit_owner_id')"
                            />
                        </div>
                        <div class="col-span-1">
                            <div class="flex items-center gap-1">
                                <InputLabel for="level" value="Level" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.level" />
                                </ValidateTransition>
                            </div>
                            <TextInput
                                type="text"
                                id="level"
                                v-model="form.level"
                                class="mt-1 block w-full"
                                placeholder="Fill up level..."
                                @input="form.clearErrors('level')"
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
