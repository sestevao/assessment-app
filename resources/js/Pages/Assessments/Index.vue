<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';

defineProps({
    assessments: Array,
});

const form = useForm({});

const deleteAssessment = (id) => {
    if (confirm('Are you sure you want to delete this assessment?')) {
        form.delete(route('assessments.destroy', id));
    }
};
</script>

<template>
    <Head title="Assessments" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Assessments</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div v-if="assessments.length === 0">
                            No assessments available.
                        </div>
                        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div v-for="assessment in assessments" :key="assessment.id" class="border border-gray-200 p-6 rounded-xl hover:shadow-lg transition-shadow duration-300 flex flex-col h-full">
                                <div class="flex-grow">
                                    <div class="flex justify-between items-start mb-3">
                                        <h3 class="text-xl font-bold text-gray-900">{{ assessment.title }}</h3>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 capitalize">
                                            {{ assessment.type }}
                                        </span>
                                    </div>
                                    <p class="text-gray-600 mb-4 line-clamp-3">{{ assessment.description }}</p>
                                </div>
                                
                                <div class="mt-4 pt-4 border-t border-gray-100 flex justify-end space-x-2 gap-4">
                                    <template v-if="$page.props.auth.user.is_admin">
                                        <Link :href="route('assessments.edit', assessment.id)">
                                            <SecondaryButton>
                                                Edit
                                            </SecondaryButton>
                                        </Link>
                                        <DangerButton @click="deleteAssessment(assessment.id)">
                                            Delete
                                        </DangerButton>
                                    </template>
                                    <Link :href="route('assessments.show', assessment.id)">
                                        <PrimaryButton>
                                            View Details
                                        </PrimaryButton>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
