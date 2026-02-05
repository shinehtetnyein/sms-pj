<script setup>
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { ref } from 'vue';

const showingNavigationDropdown = ref(false);
</script>

<template>
    <div>
        <div class="min-h-screen bg-white">
            <nav
                class="border-warning border-b-2 bg-white"
            >
                <!-- Primary Navigation Menu -->
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 justify-between">
                        <div class="flex">

                            <div class="flex shrink-0 items-center font-arial text-primary font-semibold">
                                <img src="../../../public/logo.png" width="80px"/>
                                <p>Future SMS</p>
                            </div>

                            <!-- Navigation Links -->
                            <div
                                class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex flex-row items-center"
                            >
                                <NavLink
                                    :href="route('dashboard')"
                                    :active="route().current('dashboard')"
                                >
                                    Dashboard
                                </NavLink>
                                <NavLink v-if="$page.props.auth.user.role_id == 1"
                                    :href="route('user.index')"
                                    :active="route().current('user.index')"
                                >
                                    User Management
                                </NavLink>
                                <NavLink v-if="$page.props.auth.user.role_id == 1"
                                    :href="route('teacher.index')"
                                    :active="route().current('teacher.index')"
                                >
                                    Teacher Assignment
                                </NavLink>
                                <NavLink v-if="$page.props.auth.user.role_id == 1"
                                    :href="route('course.index')"
                                    :active="route().current('course.index')"
                                >
                                    Course
                                </NavLink>
                                <NavLink v-if="$page.props.auth.user.role_id == 1 || $page.props.auth.user.role_id == 2 || $page.props.auth.user.role_id == 4"
                                    :href="route('exam.index')"
                                    :active="route().current('exam.index')"
                                >
                                    Exam
                                </NavLink>
                                <NavLink v-if="$page.props.auth.user.role_id == 2 || $page.props.auth.user.role_id == 4"
                                    :href="route('exam_result.index')"
                                    :active="route().current('exam_result.index')"
                                >
                                    Exam Result
                                </NavLink>
                                <NavLink v-if="$page.props.auth.user.role_id == 2"
                                    :href="route('attendance.index')"
                                    :active="route().current('attendance.index')"
                                >
                                    Attendance
                                </NavLink>
                                <NavLink v-if="$page.props.auth.user.role_id == 2 || $page.props.auth.user.role_id == 4"
                                    :href="route('timetable.index')"
                                    :active="route().current('timetable.index')"
                                >
                                    Timetable
                                </NavLink>
                                <NavLink v-if="$page.props.auth.user.role_id == 1"
                                    :href="route('grade.index')"
                                    :active="route().current('grade.index')"
                                >
                                    Grades
                                </NavLink>
                                <NavLink v-if="$page.props.auth.user.role_id == 1"
                                    :href="route('subject.index')"
                                    :active="route().current('subject.index')"
                                >
                                    Subjects
                                </NavLink>
                                <NavLink v-if="$page.props.auth.user.role_id == 2 || $page.props.auth.user.role_id == 4"
                                    :href="route('homework.index')"
                                    :active="route().current('homework.index')"
                                >
                                    Homeworks
                                </NavLink>
                                <NavLink v-if="$page.props.auth.user.role_id == 4 || $page.props.auth.user.role_id == 2"
                                    :href="route('homework_submission.index')"
                                    :active="route().current('homework_submission.index')"
                                >
                                    Homework Submissions
                                </NavLink>
                                <NavLink
                                    :href="route('library.index')"
                                    :active="route().current('library.index')"
                                >
                                    Library
                                </NavLink>
                                <NavLink v-if="$page.props.auth.user.role_id == 1"
                                    :href="route('role.index')"
                                    :active="route().current('role.index')"
                                >
                                    Role
                                </NavLink>
                            </div>
                        </div>

                        <div class="hidden sm:ms-6 sm:flex sm:items-center">
                            <!-- Settings Dropdown -->
                            <div class="relative ms-3">
                                <Dropdown align="right" width="48">
                                    <template #trigger>
                                        <span class="inline-flex rounded-md">
                                            <button
                                                type="button"
                                                class="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition duration-150 ease-in-out hover:text-gray-700 focus:outline-none"
                                            >
                                                {{ $page.props.auth.user.name }}

                                                <svg
                                                    class="-me-0.5 ms-2 h-4 w-4"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 20 20"
                                                    fill="currentColor"
                                                >
                                                    <path
                                                        fill-rule="evenodd"
                                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                        clip-rule="evenodd"
                                                    />
                                                </svg>
                                            </button>
                                        </span>
                                    </template>

                                    <template #content>
                                        <DropdownLink
                                            :href="route('profile.edit')"
                                        >
                                            Profile
                                        </DropdownLink>
                                        <DropdownLink
                                            :href="route('logout')"
                                            method="post"
                                            as="button"
                                        >
                                            Log Out
                                        </DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>
                        </div>

                        <!-- Hamburger -->
                        <div class="-me-2 flex items-center sm:hidden">
                            <button
                                @click="
                                    showingNavigationDropdown =
                                        !showingNavigationDropdown
                                "
                                class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 transition duration-150 ease-in-out hover:bg-gray-100 hover:text-gray-500 focus:bg-gray-100 focus:text-gray-500 focus:outline-none"
                            >
                                <svg
                                    class="h-6 w-6"
                                    stroke="currentColor"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        :class="{
                                            hidden: showingNavigationDropdown,
                                            'inline-flex':
                                                !showingNavigationDropdown,
                                        }"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16"
                                    />
                                    <path
                                        :class="{
                                            hidden: !showingNavigationDropdown,
                                            'inline-flex':
                                                showingNavigationDropdown,
                                        }"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Responsive Navigation Menu -->
                <div
                    :class="{
                        block: showingNavigationDropdown,
                        hidden: !showingNavigationDropdown,
                    }"
                    class="sm:hidden"
                >
                    <div class="space-y-1 pb-3 pt-2">
                        <ResponsiveNavLink
                            :href="route('dashboard')"
                            :active="route().current('dashboard')"
                        >
                            Dashboard
                        </ResponsiveNavLink>
                        <ResponsiveNavLink v-if="$page.props.auth.user.role_id == 1"
                            :href="route('user.index')"
                            :active="route().current('user.index')"
                        >
                            User Management
                        </ResponsiveNavLink>
                        <ResponsiveNavLink v-if="$page.props.auth.user.role_id == 1"
                            :href="route('teacher.index')"
                            :active="route().current('teacher.index')"
                        >
                            Teacher Assignment
                        </ResponsiveNavLink>
                        <ResponsiveNavLink v-if="$page.props.auth.user.role_id == 1"
                            :href="route('course.index')"
                            :active="route().current('course.index')"
                        >
                            Course
                        </ResponsiveNavLink>
                        <ResponsiveNavLink v-if="$page.props.auth.user.role_id == 1 || $page.props.auth.user.role_id == 2 || $page.props.auth.user.role_id == 4"
                            :href="route('exam.index')"
                            :active="route().current('exam.index')"
                        >
                            Exam
                        </ResponsiveNavLink>
                        <ResponsiveNavLink v-if="$page.props.auth.user.role_id == 2 || $page.props.auth.user.role_id == 4"
                            :href="route('exam_result.index')"
                            :active="route().current('exam_result.index')"
                        >
                            Exam Result
                        </ResponsiveNavLink>
                        <ResponsiveNavLink v-if="$page.props.auth.user.role_id == 2"
                            :href="route('attendance.index')"
                            :active="route().current('attendance.index')"
                        >
                            Attendance
                        </ResponsiveNavLink>
                        <ResponsiveNavLink v-if="$page.props.auth.user.role_id == 2 || $page.props.auth.user.role_id == 4"
                            :href="route('timetable.index')"
                            :active="route().current('timetable.index')"
                        >
                            Timetable
                        </ResponsiveNavLink>
                        <ResponsiveNavLink v-if="$page.props.auth.user.role_id == 1"
                            :href="route('grade.index')"
                            :active="route().current('grade.index')"
                        >
                            Grades
                        </ResponsiveNavLink>
                        <ResponsiveNavLink v-if="$page.props.auth.user.role_id == 1"
                            :href="route('subject.index')"
                            :active="route().current('subject.index')"
                        >
                            Subjects
                        </ResponsiveNavLink>
                        <ResponsiveNavLink v-if="$page.props.auth.user.role_id == 2 || $page.props.auth.user.role_id == 4"
                            :href="route('homework.index')"
                            :active="route().current('homework.index')"
                        >
                            Homeworks
                        </ResponsiveNavLink>
                        <ResponsiveNavLink v-if="$page.props.auth.user.role_id == 4 || $page.props.auth.user.role_id == 2"
                            :href="route('homework_submission.index')"
                            :active="route().current('homework_submission.index')"
                        >
                            Homework Submissions
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            :href="route('library.index')"
                            :active="route().current('library.index')"
                        >
                            Library
                        </ResponsiveNavLink>
                        <ResponsiveNavLink v-if="$page.props.auth.user.role_id == 1"
                            :href="route('role.index')"
                            :active="route().current('role.index')"
                        >
                            Role
                        </ResponsiveNavLink>
                    </div>

                    <!-- Responsive Settings Options -->
                    <div
                        class="border-t border-gray-200 pb-1 pt-4"
                    >
                        <div class="px-4">
                            <div
                                class="text-base font-medium text-gray-800"
                            >
                                {{ $page.props.auth.user.name }}
                            </div>
                            <div class="text-sm font-medium text-gray-500">
                                {{ $page.props.auth.user.email }}
                            </div>
                        </div>

                        <div class="mt-3 space-y-1">
                            <ResponsiveNavLink :href="route('profile.edit')">
                                Profile
                            </ResponsiveNavLink>
                            <ResponsiveNavLink
                                :href="route('logout')"
                                method="post"
                                as="button"
                            >
                                Log Out
                            </ResponsiveNavLink>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Heading -->
            <header
                class="bg-white shadow"
                v-if="$slots.header"
            >
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </header>

            <!-- Page Content -->
            <main>
                <slot />
            </main>
        </div>
    </div>
</template>
