
<script setup>
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    opportunity: Object,
    alreadyApplied: Boolean,
    closed: Boolean,
});

const showForm = ref(false);

const form = useForm({
    cover_note: '',
    resume: null,
});

const deadlineText = computed(() => {
    if (!props.opportunity.deadline_at) return 'No deadline';
    return new Date(props.opportunity.deadline_at).toLocaleDateString();
});

function submitApplication() {
    form.post(`/opportunities/${props.opportunity.slug}/apply`, {
        forceFormData: true,
        onSuccess: () => {
            showForm.value = false;
        },
    });
}
</script>

<template>
    <AuthenticatedLayout>
        <a href="/opportunities"
           class="text-sm font-semibold text-indigo-600">
            ← Back to opportunities
        </a>

        <div class="mt-6 rounded-xl bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-bold text-slate-900">
                {{ opportunity.title }}
            </h1>

            <p class="mt-2 text-slate-500">
                {{ opportunity.company?.name || 'Company' }}
                · {{ opportunity.location_city }}
            </p>

            <div class="mt-5 flex flex-wrap gap-3 text-sm">
                <span class="rounded-full bg-indigo-50 px-3 py-1 text-indigo-700">
                    {{ opportunity.job_type?.replace('_', ' ') }}
                </span>

                <span class="rounded-full bg-slate-100 px-3 py-1 text-slate-600">
                    Deadline: {{ deadlineText }}
                </span>
            </div>

            <div class="mt-8">
                <h2 class="text-lg font-bold">Job Description</h2>
                <p class="mt-3 whitespace-pre-line leading-7 text-slate-600">
                    {{ opportunity.description }}
                </p>
            </div>

            <div class="mt-8 border-t border-slate-100 pt-6">
                <h2 class="text-lg font-bold">Company Information</h2>

                <p class="mt-3 text-slate-600">
                    {{ opportunity.company?.name || 'Company' }}
                </p>

                <p class="text-sm text-slate-500">
                    {{ opportunity.company?.industry || '' }}
                    {{ opportunity.company?.city || opportunity.location_city }}
                </p>
            </div>

            <div class="mt-8 border-t border-slate-100 pt-6">

                <p v-if="$page.props.flash?.success"
                   class="mb-4 rounded-lg bg-green-50 p-3 text-green-700">
                    {{ $page.props.flash.success }}
                </p>

                <p v-if="form.errors.application"
                   class="mb-4 rounded-lg bg-red-50 p-3 text-red-700">
                    {{ form.errors.application }}
                </p>

                <div v-if="alreadyApplied"
                     class="rounded-lg bg-green-50 p-4 font-semibold text-green-700">
                    You have already applied for this opportunity.
                </div>

                <div v-else-if="closed"
                     class="rounded-lg bg-slate-100 p-4 font-semibold text-slate-600">
                    This opportunity is closed or expired.
                </div>

                <button v-else
                        @click="showForm = !showForm"
                        class="rounded-lg bg-indigo-600 px-6 py-3 font-semibold text-white hover:bg-indigo-700">
                    {{ showForm ? 'Cancel Application' : 'Apply Now' }}
                </button>

                <form v-if="showForm"
                      @submit.prevent="submitApplication"
                      class="mt-6 space-y-5 rounded-xl border border-slate-200 p-5">

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Cover Letter
                        </label>

                        <textarea
                            v-model="form.cover_note"
                            rows="5"
                            maxlength="5000"
                            placeholder="Tell the employer why you're suitable for this role..."
                            class="w-full rounded-lg border border-slate-300 p-3"
                        ></textarea>

                        <p v-if="form.errors.cover_note"
                           class="mt-1 text-sm text-red-600">
                            {{ form.errors.cover_note }}
                        </p>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Resume (PDF, optional, max 5MB)
                        </label>

                        <input
                            type="file"
                            accept=".pdf,application/pdf"
                            @change="form.resume = $event.target.files[0] || null"
                            class="w-full rounded-lg border border-slate-300 p-3"
                        />

                        <p v-if="form.errors.resume"
                           class="mt-1 text-sm text-red-600">
                            {{ form.errors.resume }}
                        </p>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-lg bg-indigo-600 px-6 py-3 font-semibold text-white disabled:opacity-50"
                    >
                        {{ form.processing ? 'Submitting...' : 'Submit Application' }}
                    </button>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
