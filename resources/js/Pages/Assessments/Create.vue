<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const form = useForm({
    title: '',
    description: '',
    type: 'test',
    time_limit: '',
});

const submit = () => {
    form.post(route('assessments.store'));
};
</script>

<template>
    <Head title="Create Assessment" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create New Assessment</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submit">
                            <!-- Title -->
                            <div class="mb-4">
                                <InputLabel for="title" value="Title" />
                                <TextInput
                                    id="title"
                                    type="text"
                                    class="mt-1 block w-full"
                                    v-model="form.title"
                                    required
                                    autofocus
                                />
                                <InputError class="mt-2" :message="form.errors.title" />
                            </div>

                            <!-- Description -->
                            <div class="mb-4">
                                <InputLabel for="description" value="Description" />
                                <textarea
                                    id="description"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    v-model="form.description"
                                    required
                                    rows="4"
                                ></textarea>
                                <InputError class="mt-2" :message="form.errors.description" />
                            </div>

                            <!-- Type -->
                            <div class="mb-4">
                                <InputLabel for="type" value="Type" />
                                <select
                                    id="type"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    v-model="form.type"
                                    required
                                >
                                    <option value="test">Test</option>
                                    <option value="exam">Exam</option>
                                    <option value="survey">Survey</option>
                                </select>
                                <InputError class="mt-2" :message="form.errors.type" />
                            </div>

                            <!-- Time Limit -->
                            <div class="mb-4">
                                <InputLabel for="time_limit" value="Time Limit (minutes, optional)" />
                                <TextInput
                                    id="time_limit"
                                    type="number"
                                    class="mt-1 block w-full"
                                    v-model="form.time_limit"
                                    min="1"
                                />
                                <InputError class="mt-2" :message="form.errors.time_limit" />
                            </div>

                            <div class="flex items-center justify-end mt-4">
                                <Link :href="route('assessments.index')">
                                    <SecondaryButton class="mr-3">
                                        Cancel
                                    </SecondaryButton>
                                </Link>

                                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    Create Assessment
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
