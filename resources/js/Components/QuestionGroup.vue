<script setup>
import Question from './Question.vue';

defineProps({
    group: Object,
    answers: Object, // Map of questionId -> answer object
});

const emit = defineEmits(['updateAnswer']);

const handleUpdate = (questionId, value) => {
    emit('updateAnswer', { questionId, value });
};
</script>

<template>
    <div class="mb-8">
        <h3 v-if="group.title" class="text-xl font-bold mb-2">{{ group.title }}</h3>
        <p v-if="group.description" class="text-gray-600 mb-4">{{ group.description }}</p>

        <div v-for="question in group.questions" :key="question.id">
            <Question 
                :question="question" 
                :modelValue="answers[question.id] || {}"
                @update:modelValue="(val) => handleUpdate(question.id, val)"
            />
        </div>
    </div>
</template>
