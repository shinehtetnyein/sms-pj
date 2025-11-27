<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import CreateUpdateModal from './CreateUpdateModal.vue';
import ModalTransition from '@/Transitions/ModalTransition.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import AlertTransition from '@/Transitions/AlertTransition.vue';
import Pagination from '@/Components/Pagination.vue';
import FadeTransition from '@/Transitions/FadeTransition.vue';
import InitialCard from '@/Components/InitialCard.vue';
import { debounce } from '@/Composables/debounce';
import { calcIndex } from '@/Composables/calcIndex';

const props = defineProps({
    homeworkSubmissionsByTitle: Object,
    homeworks: Object,
    users: Object,
    search_item: String,
    exists: Boolean,
})

const modal_open = ref(false);
const confirm_modal_open = ref(false);
const state = ref('');
const homework_submission = ref(null);
const page = usePage();
const search = ref(props.search_item);
const checked = ref([]);
const check_del = ref(false);
const all_check_val = ref(false);

//edit and create
function modal_close(){
    modal_open.value = false;
    state.value = '';

    setTimeout(() => {
        page.props.flash.message = null;
    }, 3000);
}

function _modal_open(value, data){
    modal_open.value = true;
    state.value = value;
    homework_submission.value = data;
}

//delete
function confirm_modal_close(){
    confirm_modal_open.value = false;
}

function _confirm_modal_open(data){
    confirm_modal_open.value = true;
    homework_submission.value = data;
}

function homework_submission_del(id){
    if (id == 'all') {
        var request_data = {
            onSuccess: () => {
                checked.value = [];
                all_check_val.value = false;
                confirm_modal_close();
                setTimeout(() => {
                    page.props.flash.message = null;
                }, 3000);
            }
        };
        var url_param = id;
    } else {
        var request_data = Array.isArray(id)
            ? {
                data: { selected_ids: id, search_item: search.value, page: route().params.page },
                onSuccess: () => {
                    checked.value = [];
                    all_check_val.value = false;
                    confirm_modal_close();
                    setTimeout(() => {
                        page.props.flash.message = null;
                    }, 3000);
                }
            }
            : {
                data: { search_item: search.value, page: route().params.page },
                onSuccess: () => {
                    checked.value = [];
                    all_check_val.value = false;
                    confirm_modal_close();
                    setTimeout(() => {
                        page.props.flash.message = null;
                    }, 3000);
                }
            };
        var url_param = Array.isArray(id) ? 'param' : id;
    }
    router.delete(route('homework_submission.destroy', url_param), request_data);
    check_del.value = false;
}

//search
watch(search, debounce(function(new_v){
    router.get(route('homework_submission.index'), {
        search_item : new_v,
    }, {
        preserveState: true,
    });
}));

//checkbox
function check_input(checked_id, event){
    const isChecked = event.target.checked;
    if (isChecked) {
        if (!checked.value.includes(checked_id)) {
            checked.value.push(checked_id);
        }
    } else {
        checked.value = checked.value.filter(function(value){
            return value != checked_id;
        });
    }
    check_del.value = checked.value.length > 0;
}

function all_check_fn(){
    if(all_check_val.value){
        checked.value = 'all';
        check_del.value = true;
    } else {
        checked.value = [];
        check_del.value = false;
    }
}

</script>
<template>
    <Head title="Homework Submission" />
    <AuthenticatedLayout>
        <section class="p-3 sm:p-5 w-full">
            <AlertTransition>
                <div v-if="$page.props.flash.message" class="fixed top-12 right-4 z-50">
                    <div class="p-3 text-sm text-primary rounded-lg bg-white shadow-md shadow-primary">
                        <span class="font-arial font-semibold">{{ $page.props.flash.message }}</span>
                    </div>
                </div>
            </AlertTransition>
            <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
                <InitialCard v-if="exists == false"
                    @create_modal_open="_modal_open('create', null)"
                    title="Homework Submission"
                    desc="Fill up your Information."
                    :add_btn="$page.props.auth.user.role_id == 4"
                    :upload_btn="false"
                />
                <div v-else>
                    <div class="bg-white shadow-md sm:rounded-lg overflow-hidden">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between p-4 gap-4">
                            <div class="w-full md:w-1/3">
                                <form class="relative">
                                    <label for="homework_search" class="sr-only">Search Homeworks</label>
                                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-muted" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                    </svg>
                                    <input
                                        id="homework_submission_search"
                                        v-model="search"
                                        type="text"
                                        placeholder="Search Homeworks"
                                        class="w-full pl-10 p-2 border border-border rounded-lg text-sm font-arial focus:ring-primary focus:border-primary_hover"
                                    />
                                </form>
                            </div>

                            <div class="flex flex-col md:flex-row items-stretch md:items-center gap-2 md:gap-3">
                                <FadeTransition>
                                    <button
                                        v-if="check_del"
                                        @click="homework_submission_del(checked)"
                                        class="flex items-center justify-center gap-1 px-4 py-2 text-sm font-arial text-lightlabel bg-danger rounded-lg hover:bg-danger_hover focus:ring-4 focus:ring-danger_hover"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-1">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m6 4.125 2.25 2.25m0 0 2.25 2.25M12 13.875l2.25-2.25M12 13.875l-2.25 2.25M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                        </svg>
                                        Delete Selected
                                    </button>
                                </FadeTransition>
                                <input v-if="$page.props.auth.user.role_id == 4" type="checkbox" v-model="all_check_val" @change="all_check_fn($event)" class="w-4 h-4 rounded border-border text-primary" />
                                <button
                                    v-if="$page.props.auth.user.role_id == 4"
                                    @click="_modal_open('create', null)"
                                    class="flex items-center justify-center gap-1 px-4 py-2 text-sm font-arial text-lightlabel bg-primary rounded-lg hover:bg-primary_hover focus:ring-4 focus:ring-primary_hover"
                                >
                                    <svg class="h-5 w-5 mr-1" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path clip-rule="evenodd" fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
                                    </svg>
                                    Add Homework
                                </button>
                            </div>
                        </div>
                        <div v-for="(homeworks, homework) in homeworkSubmissionsByTitle" :key="homework" class="px-4 py-2">
                            <h3 class="text-primary font-semibold font-arial mb-2">{{ homework }}</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-sm text-label font-arial">
                                    <thead class="bg-primary text-lightlabel text-xs uppercase">
                                        <tr class="text-center">
                                            <th class="p-3" v-if="$page.props.auth.user.role_id == 4">
                                            </th>
                                            <th class="px-4 py-2">ID</th>
                                            <th class="px-4 py-2">Student</th>
                                            <th class="px-4 py-2">Grade</th>
                                            <th class="px-4 py-2">Room</th>
                                            <th class="px-4 py-2">Subject</th>
                                            <th class="px-4 py-2">Attachment</th>
                                            <th class="px-4 py-2">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-border text-center">
                                        <tr v-for="(homework_submission, index) in homeworks" :key="homework_submission.id">
                                            <td class="p-3" v-if="$page.props.auth.user.role_id == 4">
                                                <input
                                                    v-if="!all_check_val"
                                                    type="checkbox"
                                                    @change="check_input(homework_submission.id, $event)"
                                                    class="w-4 h-4 text-primary border-border rounded"
                                                />
                                            </td>
                                            <td class="px-4 py-2">{{ index + 1 }}</td>
                                            <td class="px-4 py-2">{{ homework_submission.user.name }}</td>
                                            <td class="px-4 py-2">{{ homework_submission.homework.course.grade.name }}</td>
                                            <td class="px-4 py-2">{{ homework_submission.homework.room }}</td>
                                            <td class="px-4 py-2">{{ homework_submission.homework.course.subject.name }}</td>
                                            <td class="px-4 py-2">
                                                <a :href="route('file', homework_submission.attachment)" target="_blank" class="text-primary hover:underline">
                                                    View
                                                </a>
                                            </td>
                                            <td class="px-4 py-2" v-if="$page.props.auth.user.role_id == 4">
                                                <div class="flex items-center justify-center gap-2">
                                                    <button @click="_modal_open('edit', homework_submission)" class="text-warning hover:text-warning_hover rounded-lg focus:outline-none" type="button">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                                                            <path d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-8.4 8.4a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32l8.4-8.4Z" />
                                                            <path d="M5.25 5.25a3 3 0 0 0-3 3v10.5a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3V13.5a.75.75 0 0 0-1.5 0v5.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V8.25a1.5 1.5 0 0 1 1.5-1.5h5.25a.75.75 0 0 0 0-1.5H5.25Z" />
                                                        </svg>
                                                    </button>

                                                    <button v-if="all_check_val == false && check_del == false" @click="_confirm_modal_open(homework_submission)" class="text-danger hover:text-danger rounded-lg focus:outline-none" type="button">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                                                            <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </td>
                                            <td class="px-4 py-2" v-else>
                                                <div class="flex items-center justify-center gap-2">
                                                    <button @click="_modal_open('view', homework_submission)" class="text-success hover:text-success_hover rounded-lg focus:outline-none" type="button">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                                            <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                                            <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z" clip-rule="evenodd" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <ModalTransition>
            <CreateUpdateModal v-if="modal_open" @modal_close="modal_close" :state="state" :homework_submission="homework_submission" :search_item="search" :homeworks="homeworks" :users="users"/>
            <ConfirmModal v-if="confirm_modal_open" @modal_close="confirm_modal_close" @delete="homework_submission_del(homework_submission.id)" />
        </ModalTransition>
    </AuthenticatedLayout>
</template>
