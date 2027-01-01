<script setup>
import AuthenticatedLayout from '../Layouts/AuthenticatedLayout.vue';

defineProps({
    publishedJobs: Number,
    pendingJobs: Number,
    totalApplicants: Number,
    shortlisted: Number,
    hired: Number,
});
</script>

<template>
    <AuthenticatedLayout>
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Employer Dashboard</h1>
                <p class="mt-1 text-slate-500">Manage your opportunities and applicants.</p>
            </div>

            <a href="/opportunities/create"
               class="rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700">
                + Post Opportunity
            </a>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Published jobs</p>
                <h2 class="mt-2 text-3xl font-bold">{{ publishedJobs }}</h2>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Pending jobs</p>
                <h2 class="mt-2 text-3xl font-bold">{{ pendingJobs }}</h2>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Total applicants</p>
                <h2 class="mt-2 text-3xl font-bold">{{ totalApplicants }}</h2>
            </div>
        </div>

        <section class="mt-8 rounded-xl bg-white p-6 shadow-sm">
            <h2 class="mb-6 text-lg font-bold">Applicant funnel</h2>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="rounded-lg bg-indigo-50 p-5">
                    <p class="text-sm text-indigo-700">Shortlisted candidates</p>
                    <p class="mt-2 text-3xl font-bold">{{ shortlisted }}</p>
                </div>

                <div class="rounded-lg bg-green-50 p-5">
                    <p class="text-sm text-green-700">Hired candidates</p>
                    <p class="mt-2 text-3xl font-bold">{{ hired }}</p>
                </div>
            </div>

            <p v-if="totalApplicants === 0" class="mt-6 text-center text-slate-500">
                No applicants yet. Publish an opportunity to start receiving applications.
            </p>
        </section>
    </AuthenticatedLayout>
</template>