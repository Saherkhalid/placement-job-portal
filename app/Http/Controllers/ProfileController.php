<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\CandidateProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $candidateProfile = CandidateProfile::firstOrNew([
            'user_id' => $request->user()->id,
        ]);

        return view('profile.edit', [
            'user' => $request->user(),
            'candidateProfile' => $candidateProfile,
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated');
    }

    public function updateCandidateProfile(Request $request): RedirectResponse
    {
        abort_unless($request->user()->role === 'candidate', 403);

        $validated = $request->validate([
            'headline' => 'required|string|max:255',
            'bio' => 'required|string|max:5000',
            'education' => 'required|string|max:255',
            'experience_years' => 'required|integer|min:0|max:50',
            'city' => 'required|string|max:255',
            'resume' => 'nullable|file|mimes:pdf|max:5120',
            'is_searchable' => 'nullable|boolean',
        ]);

        $profile = CandidateProfile::firstOrNew([
            'user_id' => $request->user()->id,
        ]);

        if ($request->hasFile('resume')) {
            $validated['resume_path'] = $request->file('resume')
                ->store('resumes', 'public');
        }

        unset($validated['resume']);

        $validated['is_searchable'] = $request->boolean('is_searchable');

        $profile->fill($validated);
        $profile->user_id = $request->user()->id;
        $profile->save();

        return redirect()->route('profile.edit')
            ->with('candidate-profile-updated', 'Candidate profile saved successfully!');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
