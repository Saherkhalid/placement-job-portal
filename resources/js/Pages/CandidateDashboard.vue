<script setup>
import AuthenticatedLayout from '../Layouts/AuthenticatedLayout.vue';

defineProps({
    profileCompletion: Number,
    applicationCounts: Object,
    recentApplications: Array,
    activeOpportunities: Number,
});

const statuses = [
    'submitted',
    'reviewing',
    'shortlisted',
    'rejected',
    'hired',
];
</script>

<template>
    <AuthenticatedLayout>
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-slate-900">Welcome back!</h1>
            <p class="mt-1 text-slate-500">Here is your application overview.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <div class="rounded-xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Profile completeness</p>
                <h2 class="mt-2 text-3xl font-bold">{{ profileCompletion }}%</h2>
                <div class="mt-4 h-2 rounded-full bg-slate-200">
                    <div class="h-2 rounded-full bg-indigo-600"
                         :style="{ width: profileCompletion + '%' }"></div>
                </div>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Total applications</p>
                <h2 class="mt-2 text-3xl font-bold">
                    {{ Object.values(applicationCounts || {}).reduce((a,b) => a+b, 0) }}
                </h2>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Active opportunities</p>
                <h2 class="mt-2 text-3xl font-bold">{{ activeOpportunities }}</h2>
                <a href="/opportunities" class="mt-3 inline-block text-indigo-600 text-sm font-semibold">
                    Explore opportunities →
                </a>
            </div>
        </div>

        <section class="mt-8 rounded-xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold mb-5">Application status</h2>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                <div v-for="status in statuses" :key="status"
                     class="rounded-lg bg-slate-50 p-4">
                    <p class="text-xs capitalize text-slate-500">{{ status }}</p>
                    <p class="mt-2 text-2xl font-bold">
                        {{ applicationCounts?.[status] || 0 }}
                    </p>
                </div>
            </div>
        </section>

        <section class="mt-8 rounded-xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold mb-5">Recent applications</h2>

            <div v-if="recentApplications?.length" class="space-y-4">
                <div v-for="application in recentApplications"
                     :key="application.id"
                     class="flex items-center justify-between gap-4 border-b pb-4">
                    <div>
                        <p class="font-semibold text-slate-800">
                            {{ application.opportunity?.title || 'Opportunity' }}
                        </p>
                        <p class="text-xs text-slate-500">
                            {{ application.applied_at }}
                        </p>
                    </div>
                    <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs capitalize text-indigo-700">
                        {{ application.current_status }}
                    </span>
                </div>
            </div>

            <p v-else class="py-8 text-center text-slate-500">
                You haven't submitted any applications yet.
            </p>
        </section>
    </AuthenticatedLayout>
</template>