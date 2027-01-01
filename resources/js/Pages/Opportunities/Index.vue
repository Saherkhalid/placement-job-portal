
<script setup>
import { router, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    opportunities: Object,
    filters: Object,
});

const form = useForm({
    search: props.filters?.search || '',
    city: props.filters?.city || '',
    job_type: props.filters?.job_type || '',
});

function searchOpportunities() {
    router.get('/opportunities', form.data(), {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

function clearFilters() {
    form.search = '';
    form.city = '';
    form.job_type = '';
    searchOpportunities();
}

function changePage(url) {
    if (url) {
        router.visit(url, {
            preserveScroll: true,
            preserveState: true,
        });
    }
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-slate-900">
                Explore Opportunities
            </h1>
            <p class="mt-1 text-slate-500">
                Find jobs and opportunities that match your career goals.
            </p>
        </div>

        <div class="mb-8 rounded-xl bg-white p-5 shadow-sm">
            <form @submit.prevent="searchOpportunities"
                  class="grid grid-cols-1 gap-4 md:grid-cols-4">

                <input
                    v-model="form.search"
                    type="text"
                    placeholder="Search jobs..."
                    class="rounded-lg border border-slate-300 px-4 py-3"
                />

                <input
                    v-model="form.city"
                    type="text"
                    placeholder="City"
                    class="rounded-lg border border-slate-300 px-4 py-3"
                />

                <select
                    v-model="form.job_type"
                    class="rounded-lg border border-slate-300 px-4 py-3"
                >
                    <option value="">All job types</option>
                    <option value="full_time">Full Time</option>
                    <option value="part_time">Part Time</option>
                    <option value="internship">Internship</option>
                    <option value="remote">Remote</option>
                    <option value="contract">Contract</option>
                </select>

                <div class="flex gap-2">
                    <button type="submit"
                        class="flex-1 rounded-lg bg-indigo-600 px-4 py-3 font-semibold text-white">
                        Search
                    </button>
                    <button type="button" @click="clearFilters"
                        class="rounded-lg border border-slate-300 px-4 py-3 text-slate-600">
                        Clear
                    </button>
                </div>
            </form>
        </div>

        <div class="mb-5 flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-900">
                Available Opportunities
            </h2>
            <span class="text-sm text-slate-500">
                {{ opportunities.total }} results
            </span>
        </div>

        <div v-if="opportunities.data.length"
             class="grid grid-cols-1 gap-5 lg:grid-cols-2">

            <div v-for="job in opportunities.data" :key="job.id"
                 class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">
                            {{ job.title }}
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ job.company?.name || 'Company' }}
                        </p>
                    </div>

                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                        {{ job.job_type?.replace('_', ' ') }}
                    </span>
                </div>

                <div class="mt-5 space-y-2 text-sm text-slate-600">
                    <p>
                        <strong>Location:</strong> {{ job.location_city }}
                    </p>

                    <p v-if="job.salary_min || job.salary_max">
                        <strong>Salary:</strong>
                        {{ job.salary_min || 0 }} - {{ job.salary_max || 'Negotiable' }}
                    </p>

                    <p v-if="job.deadline_at">
                        <strong>Deadline:</strong>
                        {{ new Date(job.deadline_at).toLocaleDateString() }}
                    </p>
                </div>

                <p class="mt-4 line-clamp-3 text-sm leading-6 text-slate-500">
                    {{ job.description }}
                </p>

                <div class="mt-6 border-t border-slate-100 pt-4">
                    <a :href="`/opportunities/${job.slug}`"
                       class="inline-block rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white">
                        View Details
                    </a>
                </div>
            </div>
        </div>

        <div v-else class="rounded-xl bg-white p-12 text-center shadow-sm">
            <h3 class="text-lg font-bold text-slate-800">
                No opportunities found
            </h3>
            <p class="mt-2 text-sm text-slate-500">
                Try changing your search or filters.
            </p>
            <button @click="clearFilters"
                class="mt-5 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white">
                Clear Filters
            </button>
        </div>

        <div v-if="opportunities.links?.length > 3"
             class="mt-8 flex flex-wrap justify-center gap-2">

            <button v-for="(link, index) in opportunities.links"
                    :key="index"
                    @click="changePage(link.url)"
                    :disabled="!link.url"
                    v-html="link.label"
                    class="rounded-lg border px-4 py-2 text-sm"
                    :class="{
                        'border-indigo-600 bg-indigo-600 text-white': link.active,
                        'border-slate-200 bg-white text-slate-600': !link.active,
                        'cursor-not-allowed opacity-40': !link.url
                    }" />
        </div>
    </AuthenticatedLayout>
</template>
