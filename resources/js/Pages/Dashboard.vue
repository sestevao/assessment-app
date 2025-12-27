<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

defineProps({
    responses: Array,
    assessments: Array,
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <!-- Available Assessments Section -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold">Latest Assessments</h3>
                            <div>
                                <Link v-if="$page.props.auth.user.is_admin" :href="route('assessments.create')" class="mr-2">
                                    <SecondaryButton>
                                        + Create New
                                    </SecondaryButton>
                                </Link>
                                <Link :href="route('assessments.index')">
                                    <PrimaryButton>
                                        View All
                                    </PrimaryButton>
                                </Link>
                            </div>
                        </div>

                        <div v-if="assessments.length === 0" class="text-gray-500">
                            No assessments available at the moment.
                        </div>
                        
                        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div v-for="assessment in assessments" :key="assessment.id" class="border border-gray-200 p-6 rounded-xl hover:shadow-lg transition-shadow duration-300 flex flex-col h-full">
                                <div class="flex-grow">
                                    <div class="flex justify-between items-start mb-3">
                                        <h3 class="text-lg font-bold text-gray-900 line-clamp-1">{{ assessment.title }}</h3>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 capitalize">
                                            {{ assessment.type }}
                                        </span>
                                    </div>
                                    <p class="text-gray-600 mb-4 line-clamp-2 text-sm">{{ assessment.description }}</p>
                                </div>
                                <div class="mt-2 pt-4 border-t border-gray-100 flex justify-end">
                                    <Link :href="route('assessments.show', assessment.id)">
                                        <PrimaryButton class="text-xs">
                                            Take Assessment
                                        </PrimaryButton>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- History Section -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-bold mb-6">Your History</h3>
                        
                        <div v-if="responses.length === 0">
                            You haven't taken any assessments yet.
                        </div>

                        <div v-else>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assessment</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Score</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="response in responses" :key="response.id">
                                        <td class="px-6 py-4 whitespace-nowrap">{{ response.assessment.title }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ new Date(response.created_at).toLocaleDateString() }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span :class="{
                                                'px-2 inline-flex text-xs leading-5 font-semibold rounded-full': true,
                                                'bg-green-100 text-green-800': response.status === 'completed',
                                                'bg-yellow-100 text-yellow-800': response.status === 'in_progress'
                                            }">
                                                {{ response.status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ response.score !== null ? response.score : '-' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <Link v-if="response.status === 'in_progress'" :href="route('responses.show', response.id)" class="bg-green-600 hover:bg-green-900 font-bold p-2 text-white rounded-md">
                                                Continue
                                            </Link>
                                            <Link v-if="response.status === 'completed'" :href="route('responses.results', response.id)" class="bg-blue-600 hover:bg-blue-900 font-bold text-white rounded-md p-2">
                                                View Results
                                            </Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
