
<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';

const form = useForm({
    title: '',
    description: '',
    job_type: 'full-time',
    location_city: '',
    salary_min: '',
    salary_max: '',
    deadline_at: '',
});

function submit() {
    form.post('/opportunities');
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="max-w-3xl mx-auto">
            <Link href="/dashboard" class="text-indigo-600 hover:underline">
                ← Back to Dashboard
            </Link>

            <h1 class="text-2xl font-bold text-slate-900 mt-4">
                Post a New Opportunity
            </h1>
            <p class="text-slate-500 mt-1 mb-6">
                Add the details of your job opportunity below.
            </p>

            <form @submit.prevent="submit"
                  class="bg-white p-6 rounded-xl shadow space-y-5">

                <div>
                    <label class="block font-medium mb-1">Job Title</label>
                    <input v-model="form.title" type="text"
                           class="w-full rounded-lg border-slate-300"
                           placeholder="e.g. Laravel Developer">
                    <p v-if="form.errors.title" class="text-red-600 text-sm">
                        {{ form.errors.title }}
                    </p>
                </div>

                <div>
                    <label class="block font-medium mb-1">Description</label>
                    <textarea v-model="form.description" rows="5"
                              class="w-full rounded-lg border-slate-300"
                              placeholder="Describe the opportunity"></textarea>
                    <p v-if="form.errors.description" class="text-red-600 text-sm">
                        {{ form.errors.description }}
                    </p>
                </div>

                <div>
                    <label class="block font-medium mb-1">Job Type</label>
                    <select v-model="form.job_type"
                            class="w-full rounded-lg border-slate-300">
                        <option value="full-time">Full-time</option>
                        <option value="part-time">Part-time</option>
                        <option value="internship">Internship</option>
                        <option value="contract">Contract</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium mb-1">City</label>
                    <input v-model="form.location_city" type="text"
                           class="w-full rounded-lg border-slate-300"
                           placeholder="e.g. Lahore">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium mb-1">Minimum Salary</label>
                        <input v-model="form.salary_min" type="number"
                               class="w-full rounded-lg border-slate-300">
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Maximum Salary</label>
                        <input v-model="form.salary_max" type="number"
                               class="w-full rounded-lg border-slate-300">
                    </div>
                </div>

                <div>
                    <label class="block font-medium mb-1">Application Deadline</label>
                    <input v-model="form.deadline_at" type="date"
                           class="w-full rounded-lg border-slate-300">
                </div>

                <button type="submit" :disabled="form.processing"
                        class="rounded-lg bg-indigo-600 px-5 py-3 font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">
                    {{ form.processing ? 'Publishing...' : 'Publish Opportunity' }}
                </button>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
