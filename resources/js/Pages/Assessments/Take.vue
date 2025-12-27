<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted, computed } from 'vue';
import QuestionGroup from '@/Components/QuestionGroup.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
    response: Object,
    assessment: Object,
    existingAnswers: Array,
});

// Initialize answers state
const answers = ref({});

// Populate existing answers
props.existingAnswers.forEach(answer => {
    answers.value[answer.question_id] = {
        option_id: answer.option_id,
        text_value: answer.text_value
    };
});

// Timer Logic
const timeRemaining = ref(null);
let timerInterval = null;

const formatTime = (seconds) => {
    const m = Math.floor(seconds / 60);
    const s = seconds % 60;
    return `${m}:${s < 10 ? '0' : ''}${s}`;
};

onMounted(() => {
    if (props.assessment.time_limit) {
        // Calculate remaining time
        const startTime = new Date(props.response.started_at).getTime();
        const limitMs = props.assessment.time_limit * 60 * 1000;
        const now = new Date().getTime();
        const elapsed = now - startTime;
        const remaining = Math.max(0, Math.ceil((limitMs - elapsed) / 1000));
        
        timeRemaining.value = remaining;

        timerInterval = setInterval(() => {
            if (timeRemaining.value > 0) {
                timeRemaining.value--;
            } else {
                submitAssessment(true); // Force submit
            }
        }, 1000);
    }
});

onUnmounted(() => {
    if (timerInterval) clearInterval(timerInterval);
    if (saveTimeout) clearTimeout(saveTimeout);
});

// Progress Logic
const totalQuestions = computed(() => {
    return props.assessment.groups.reduce((sum, group) => sum + group.questions.length, 0);
});

const answeredCount = computed(() => {
    return Object.keys(answers.value).length;
});

const progressPercentage = computed(() => {
    if (totalQuestions.value === 0) return 0;
    return Math.round((answeredCount.value / totalQuestions.value) * 100);
});

// Auto-save logic
const isSaving = ref(false);
let saveTimeout = null;

const saveProgress = () => {
    isSaving.value = true;
    
    // Convert answers map to array for backend
    const answersArray = Object.keys(answers.value).map(questionId => ({
        question_id: parseInt(questionId),
        ...answers.value[questionId]
    }));

    router.post(route('responses.save', props.response.id), {
        answers: answersArray
    }, {
        preserveScroll: true,
        preserveState: true,
        onFinish: () => {
            isSaving.value = false;
        }
    });
};

const debouncedSave = () => {
    if (saveTimeout) clearTimeout(saveTimeout);
    saveTimeout = setTimeout(saveProgress, 3000); // Save every 3 seconds after last change
};

const handleAnswerUpdate = ({ questionId, value }) => {
    answers.value[questionId] = value;
    debouncedSave();
};

const submitAssessment = (force = false) => {
    if (force || confirm('Are you sure you want to submit?')) {
        if (timerInterval) clearInterval(timerInterval);
        router.post(route('responses.submit', props.response.id));
    }
};
</script>

<template>
    <Head :title="assessment.title" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ assessment.title }}</h2>
                
                <div class="flex items-center gap-6 text-sm font-medium">
                    <!-- Timer -->
                    <div v-if="timeRemaining !== null" :class="{'text-red-600': timeRemaining < 60}">
                        Time Remaining: {{ formatTime(timeRemaining) }}
                    </div>

                    <!-- Progress -->
                    <div class="flex items-center gap-2">
                        <span>{{ answeredCount }} / {{ totalQuestions }} Answered</span>
                        <div class="w-24 h-2 bg-gray-200 rounded-full overflow-hidden">
                            <div 
                                class="h-full bg-blue-500 transition-all duration-300" 
                                :style="{ width: progressPercentage + '%' }"
                            ></div>
                        </div>
                    </div>

                    <!-- Save Status -->
                    <div>
                        <span v-if="isSaving" class="text-yellow-600">Saving...</span>
                        <span v-else class="text-green-600">Saved</span>
                    </div>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div v-for="group in assessment.groups" :key="group.id">
                            <QuestionGroup 
                                :group="group" 
                                :answers="answers" 
                                @updateAnswer="handleAnswerUpdate"
                            />
                        </div>

                        <div class="mt-8 flex justify-end gap-4">
                            <SecondaryButton @click="debouncedSave">
                                Save Progress
                            </SecondaryButton>
                            
                            <PrimaryButton 
                                @click="submitAssessment" 
                                class="!px-8 !py-3 !text-base"
                            >
                                Submit Assessment
                            </PrimaryButton>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
