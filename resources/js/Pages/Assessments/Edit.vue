<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import Checkbox from '@/Components/Checkbox.vue';
import { ref } from 'vue';

const props = defineProps({
    assessment: Object,
});

const form = useForm({
    title: props.assessment.title,
    description: props.assessment.description,
    type: props.assessment.type,
    time_limit: props.assessment.time_limit,
    groups: props.assessment.groups || [],
});

const activeTab = ref('settings'); // 'settings' or 'questions'

const submit = () => {
    form.transform((data) => ({
        ...data,
        _method: 'put',
    })).post(route('assessments.update', props.assessment.id));
};

// --- Question Management Helpers ---

const addGroup = () => {
    form.groups.push({
        title: 'New Section',
        description: '',
        questions: [],
    });
};

const removeGroup = (index) => {
    if (confirm('Are you sure you want to remove this section and all its questions?')) {
        form.groups.splice(index, 1);
    }
};

const addQuestion = (groupIndex) => {
    form.groups[groupIndex].questions.push({
        content: 'New Question',
        type: 'multiple_choice',
        points: 1,
        image: null,
        options: [
            { label: 'Option 1', is_correct: false },
            { label: 'Option 2', is_correct: false },
        ],
    });
};

const removeQuestion = (groupIndex, questionIndex) => {
    form.groups[groupIndex].questions.splice(questionIndex, 1);
};

const addOption = (groupIndex, questionIndex) => {
    form.groups[groupIndex].questions[questionIndex].options.push({
        label: 'New Option',
        is_correct: false,
    });
};

const removeOption = (groupIndex, questionIndex, optionIndex) => {
    form.groups[groupIndex].questions[questionIndex].options.splice(optionIndex, 1);
};

const questionTypes = [
    { value: 'multiple_choice', label: 'Multiple Choice' },
    { value: 'multiple_select', label: 'Multiple Select' },
    { value: 'text', label: 'Text' },
    { value: 'boolean', label: 'True/False' },
];
</script>

<template>
    <Head title="Edit Assessment" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Assessment</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        
                        <!-- Tabs -->
                        <div class="flex border-b border-gray-200 mb-6">
                            <button
                                @click="activeTab = 'settings'"
                                :class="{'border-indigo-500 text-indigo-600': activeTab === 'settings', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'settings'}"
                                class="w-1/2 py-4 px-1 text-center border-b-2 font-medium text-sm focus:outline-none"
                            >
                                Settings
                            </button>
                            <button
                                @click="activeTab = 'questions'"
                                :class="{'border-indigo-500 text-indigo-600': activeTab === 'questions', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'questions'}"
                                class="w-1/2 py-4 px-1 text-center border-b-2 font-medium text-sm focus:outline-none"
                            >
                                Questions & Content
                            </button>
                        </div>

                        <form @submit.prevent="submit">
                            
                            <!-- Settings Tab -->
                            <div v-show="activeTab === 'settings'">
                                <!-- Title -->
                                <div class="mb-4">
                                    <InputLabel for="title" value="Title" />
                                    <TextInput
                                        id="title"
                                        type="text"
                                        class="mt-1 block w-full"
                                        v-model="form.title"
                                        required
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
                            </div>

                            <!-- Questions Tab -->
                            <div v-show="activeTab === 'questions'" class="space-y-6">
                                <div v-if="form.groups.length === 0" class="text-center py-8 text-gray-500">
                                    No sections added yet. Start by adding a section.
                                </div>

                                <div v-for="(group, gIndex) in form.groups" :key="gIndex" class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                                    <!-- Group Header -->
                                    <div class="flex justify-between items-start mb-4">
                                        <div class="flex-grow mr-4">
                                            <InputLabel :value="'Section ' + (gIndex + 1) + ' Title'" class="mb-1" />
                                            <TextInput
                                                v-model="group.title"
                                                type="text"
                                                class="block w-full"
                                                placeholder="Section Title (e.g., General Knowledge)"
                                                required
                                            />
                                        </div>
                                        <DangerButton type="button" @click="removeGroup(gIndex)" class="mt-6">
                                            Remove Section
                                        </DangerButton>
                                    </div>

                                    <!-- Questions List -->
                                    <div class="space-y-4 ml-4 pl-4 border-l-2 border-gray-200">
                                        <div v-for="(question, qIndex) in group.questions" :key="qIndex" class="bg-white p-4 rounded shadow-sm border border-gray-100">
                                            <div class="flex justify-between items-start mb-3">
                                                <div class="w-full mr-4">
                                                    <InputLabel value="Question" class="mb-1" />
                                                    <TextInput
                                                        v-model="question.content"
                                                        type="text"
                                                        class="block w-full mb-2"
                                                        placeholder="Enter question text"
                                                        required
                                                    />
                                                    
                                                    <div class="flex gap-4">
                                                        <div class="w-1/2">
                                                            <InputLabel value="Type" class="mb-1" />
                                                            <select
                                                                v-model="question.type"
                                                                class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                                            >
                                                                <option v-for="type in questionTypes" :key="type.value" :value="type.value">
                                                                    {{ type.label }}
                                                                </option>
                                                            </select>
                                                        </div>
                                                        <div class="w-1/2">
                                                            <InputLabel value="Points" class="mb-1" />
                                                            <TextInput
                                                                v-model="question.points"
                                                                type="number"
                                                                class="block w-full"
                                                                min="0"
                                                            />
                                                        </div>
                                                    </div>

                                                    <!-- Image Upload -->
                                                    <div class="mt-4">
                                                        <InputLabel value="Question Image (optional)" class="mb-1" />
                                                        <input 
                                                            type="file" 
                                                            @change="(e) => question.image = e.target.files[0]"
                                                            class="block w-full text-sm text-gray-500
                                                            file:mr-4 file:py-2 file:px-4
                                                            file:rounded-full file:border-0
                                                            file:text-sm file:font-semibold
                                                            file:bg-indigo-50 file:text-indigo-700
                                                            hover:file:bg-indigo-100"
                                                            accept="image/*"
                                                        />
                                                        <div v-if="question.image_path" class="mt-2">
                                                            <p class="text-xs text-gray-500 mb-1">Current Image:</p>
                                                            <img :src="'/storage/' + question.image_path" class="h-24 w-auto rounded border border-gray-200 object-cover" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <button type="button" @click="removeQuestion(gIndex, qIndex)" class="text-red-500 hover:text-red-700 font-medium text-sm mt-8">
                                                    Remove
                                                </button>
                                            </div>

                                            <!-- Options (if applicable) -->
                                            <div v-if="['multiple_choice', 'multiple_select', 'boolean'].includes(question.type)" class="mt-3 bg-gray-50 p-3 rounded">
                                                <div class="text-sm font-medium text-gray-700 mb-2">Options</div>
                                                <div v-for="(option, oIndex) in question.options" :key="oIndex" class="flex items-center gap-2 mb-2">
                                                    <Checkbox v-model:checked="option.is_correct" />
                                                    <TextInput
                                                        v-model="option.label"
                                                        type="text"
                                                        class="block w-full text-sm"
                                                        placeholder="Option text"
                                                        required
                                                    />
                                                    <button type="button" @click="removeOption(gIndex, qIndex, oIndex)" class="text-gray-400 hover:text-red-500">
                                                        &times;
                                                    </button>
                                                </div>
                                                <SecondaryButton type="button" size="sm" @click="addOption(gIndex, qIndex)" class="text-xs">
                                                    + Add Option
                                                </SecondaryButton>
                                            </div>
                                        </div>

                                        <div class="pt-2">
                                            <SecondaryButton type="button" @click="addQuestion(gIndex)">
                                                + Add Question
                                            </SecondaryButton>
                                        </div>
                                    </div>
                                </div>

                                <div class="pt-4">
                                    <PrimaryButton type="button" @click="addGroup" class="bg-gray-800">
                                        + Add New Section
                                    </PrimaryButton>
                                </div>
                            </div>

                            <!-- Footer Actions -->
                            <div class="flex items-center justify-end mt-8 pt-4 border-t border-gray-100">
                                <Link :href="route('assessments.index')">
                                    <SecondaryButton class="mr-3">
                                        Cancel
                                    </SecondaryButton>
                                </Link>

                                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    Save Changes
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
