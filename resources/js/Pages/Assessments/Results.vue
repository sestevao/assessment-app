<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    response: Object,
    assessment: Object,
    answers: Object, // Keyed by question_id
});

const isCorrect = (question) => {
    const answer = props.answers[question.id];
    if (!answer) return false;
    
    // Check if the selected option is correct
    if (answer.option && answer.option.is_correct) return true;
    
    return false;
};

const getAnswerLabel = (question) => {
    const answer = props.answers[question.id];
    if (!answer) return 'No answer provided';
    
    if (answer.option) return answer.option.label;
    return answer.text_value;
};
</script>

<template>
    <Head :title="'Results: ' + assessment.title" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Results: {{ assessment.title }}</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 text-center">
                        <h3 class="text-2xl font-bold mb-2">Assessment Completed</h3>
                        <p class="text-gray-600 mb-4">You scored</p>
                        <div class="text-5xl font-bold text-blue-600 mb-6">
                            {{ response.score }} <span class="text-2xl text-gray-400">points</span>
                        </div>
                        <Link :href="route('dashboard')" class="bg-gray-800 text-white px-6 py-2 rounded hover:bg-gray-700">
                            Return to Dashboard
                        </Link>
                    </div>
                </div>

                <div v-for="group in assessment.groups" :key="group.id" class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h3 class="text-lg font-bold mb-4 border-b pb-2">{{ group.title }}</h3>
                        
                        <div v-for="question in group.questions" :key="question.id" class="mb-6 last:mb-0">
                            <div class="flex items-start justify-between mb-2">
                                <h4 class="font-medium text-lg">{{ question.content }}</h4>
                                <span class="text-sm text-gray-500">{{ question.points }} pts</span>
                            </div>

                            <div class="bg-gray-50 p-4 rounded">
                                <p class="text-sm text-gray-600 mb-1">Your Answer:</p>
                                <div class="font-medium" :class="{
                                    'text-green-600': isCorrect(question),
                                    'text-red-600': !isCorrect(question) && assessment.type !== 'survey',
                                    'text-gray-800': assessment.type === 'survey'
                                }">
                                    {{ getAnswerLabel(question) }}
                                    <span v-if="assessment.type !== 'survey'">
                                        <span v-if="isCorrect(question)">✓</span>
                                        <span v-else>✗</span>
                                    </span>
                                </div>
                            </div>

                            <div v-if="assessment.type !== 'survey' && !isCorrect(question)" class="mt-2 text-sm text-green-700">
                                <strong>Correct Answer:</strong> 
                                {{ question.options.find(o => o.is_correct)?.label || 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
