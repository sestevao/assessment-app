<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    assessment: Object,
});

const form = useForm({});

const startAssessment = () => {
    form.post(route('assessments.start', props.assessment.id));
};
</script>

<template>
    <Head :title="assessment.title" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ assessment.title }}</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-8 text-gray-900">
                        <div class="max-w-3xl mx-auto">
                            <h3 class="text-3xl font-bold mb-6 text-gray-900">{{ assessment.title }}</h3>
                            <div class="prose max-w-none mb-8 text-gray-600">
                                <p class="text-lg leading-relaxed">{{ assessment.description }}</p>
                            </div>
                            
                            <div class="bg-gray-50 rounded-xl p-6 mb-8 border border-gray-100 grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <span class="block text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">Type</span>
                                    <span class="text-lg font-semibold text-gray-900 capitalize">{{ assessment.type }}</span>
                                </div>
                                <div v-if="assessment.time_limit">
                                    <span class="block text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">Time Limit</span>
                                    <span class="text-lg font-semibold text-gray-900">{{ assessment.time_limit }} minutes</span>
                                </div>
                                <div>
                                    <span class="block text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">Questions</span>
                                    <span class="text-lg font-semibold text-gray-900">{{ assessment.groups?.reduce((acc, g) => acc + g.questions.length, 0) || 'N/A' }}</span>
                                </div>
                            </div>

                            <div class="flex justify-center">
                                <PrimaryButton 
                                    @click="startAssessment" 
                                    class="!px-10 !py-4 !text-lg w-full md:w-auto shadow-lg hover:shadow-xl transform transition hover:-translate-y-0.5"
                                >
                                    Start Assessment
                                </PrimaryButton>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
