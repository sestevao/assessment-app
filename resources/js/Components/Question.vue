<script setup>
import { computed } from 'vue';

const props = defineProps({
    question: Object,
    modelValue: Object, // { option_id: null, text_value: null }
});

const emit = defineEmits(['update:modelValue']);

const updateOption = (optionId) => {
    emit('update:modelValue', { ...props.modelValue, option_id: optionId });
};

const updateText = (text) => {
    emit('update:modelValue', { ...props.modelValue, text_value: text });
};
</script>

<template>
    <div class="mb-6 p-4 border rounded bg-white">
        <h4 class="font-bold mb-2">{{ question.content }}</h4>
        
        <div v-if="question.image_path" class="mb-4">
            <img :src="'/storage/' + question.image_path" alt="Question Image" class="max-w-full h-auto rounded border shadow-sm max-h-96" />
        </div>

        <div v-if="question.type === 'multiple_choice'" class="space-y-2">
            <label v-for="option in question.options" :key="option.id" class="flex items-center cursor-pointer">
                <input 
                    type="radio" 
                    :name="'question_' + question.id" 
                    :value="option.id"
                    :checked="modelValue?.option_id === option.id"
                    @change="updateOption(option.id)"
                    class="mr-2"
                >
                <span>{{ option.label }}</span>
            </label>
        </div>

        <div v-if="question.type === 'boolean'" class="flex space-x-6 mt-2">
            <label v-for="option in question.options" :key="option.id" class="flex items-center cursor-pointer">
                <input 
                    type="radio" 
                    :name="'question_' + question.id" 
                    :value="option.id"
                    :checked="modelValue?.option_id === option.id"
                    @change="updateOption(option.id)"
                    class="mr-2 cursor-pointer"
                >
                <span class="cursor-pointer">{{ option.label }}</span>
            </label>
        </div>

        <div v-if="question.type === 'text'" class="mt-2">
            <textarea 
                :value="modelValue?.text_value" 
                @input="updateText($event.target.value)"
                class="w-full border rounded p-2"
                rows="3"
            ></textarea>
        </div>
        
        <!-- Add other types as needed -->
    </div>
</template>
