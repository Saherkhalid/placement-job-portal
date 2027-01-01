
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Profile
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            @if(auth()->user()->role === 'candidate')
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">

                        <h3 class="text-lg font-semibold mb-4">
                            Candidate Details
                        </h3>

                        @if(session('candidate-profile-updated'))
                            <p class="text-green-600 mb-4">
                                {{ session('candidate-profile-updated') }}
                            </p>
                        @endif

                        <form method="POST"
                              action="{{ route('candidate-profile.update') }}"
                              enctype="multipart/form-data"
                              class="space-y-4">

                            @csrf
                            @method('PUT')

                            <div>
                                <label class="block font-medium text-sm">Professional Headline</label>
                                <input type="text" name="headline"
                                    value="{{ old('headline', $candidateProfile->headline) }}"
                                    placeholder="Laravel Developer Intern"
                                    class="mt-1 block w-full rounded-md border-gray-300">
                                @error('headline')
                                    <p class="text-red-600 text-sm">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-medium text-sm">Bio</label>
                                <textarea name="bio" rows="4"
                                    placeholder="Tell us about yourself"
                                    class="mt-1 block w-full rounded-md border-gray-300">{{ old('bio', $candidateProfile->bio) }}</textarea>
                                @error('bio')
                                    <p class="text-red-600 text-sm">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-medium text-sm">Education</label>
                                <input type="text" name="education"
                                    value="{{ old('education', $candidateProfile->education) }}"
                                    placeholder="BS Computer Science"
                                    class="mt-1 block w-full rounded-md border-gray-300">
                                @error('education')
                                    <p class="text-red-600 text-sm">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-medium text-sm">Experience (Years)</label>
                                <input type="number" name="experience_years"
                                    min="0" max="50"
                                    value="{{ old('experience_years', $candidateProfile->experience_years ?? 0) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300">
                                @error('experience_years')
                                    <p class="text-red-600 text-sm">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-medium text-sm">City</label>
                                <input type="text" name="city"
                                    value="{{ old('city', $candidateProfile->city) }}"
                                    placeholder="Gujranwala"
                                    class="mt-1 block w-full rounded-md border-gray-300">
                                @error('city')
                                    <p class="text-red-600 text-sm">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-medium text-sm">Resume (PDF, optional, max 5MB)</label>
                                <input type="file" name="resume"
                                    accept=".pdf,application/pdf"
                                    class="mt-1 block w-full">
                                @error('resume')
                                    <p class="text-red-600 text-sm">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="is_searchable" value="1"
                                        {{ old('is_searchable', $candidateProfile->is_searchable ?? true) ? 'checked' : '' }}>
                                    <span class="text-sm">Allow employers to find my profile</span>
                                </label>
                            </div>

                            <button type="submit"
                                class="px-5 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                Save Candidate Profile
                            </button>

                        </form>
                    </div>
                </div>
            @endif

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

