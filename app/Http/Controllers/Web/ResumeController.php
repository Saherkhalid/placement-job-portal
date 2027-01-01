<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\CandidateProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ResumeController extends Controller
{
    public function upload(Request $request)
    {
        $user = $request->user();
        abort_unless($user && $user->role === 'candidate' && $user->candidateProfile, 403);

        $request->validate([
            'resume' => [
                'required', 'file', 'mimes:pdf,docx',
                'mimetypes:application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'max:5120',
            ],
        ]);

        $profile = $user->candidateProfile;
        if ($profile->resume_path && Storage::disk('local')->exists($profile->resume_path)) {
            Storage::disk('local')->delete($profile->resume_path);
        }

        $file = $request->file('resume');
        $path = $file->storeAs('resumes', Str::uuid() . '.' . $file->getClientOriginalExtension(), 'local');
        $profile->update(['resume_path' => $path]);

        return back()->with('success', 'Resume uploaded securely.');
    }

    public function download(Request $request, CandidateProfile $candidateProfile)
    {
        $user = $request->user();
        abort_unless($user, 403);

        $isOwner = $user->id === $candidateProfile->user_id;
        $isAdmin = $user->role === 'admin';
        $isAuthorizedEmployer = $user->role === 'employer' && (
            $candidateProfile->is_searchable ||
            Application::where('candidate_profile_id', $candidateProfile->id)
                ->whereHas('opportunity', fn ($q) => $q->where('company_id', $user->company?->id))
                ->exists()
        );

        abort_unless($isOwner || $isAdmin || $isAuthorizedEmployer, 403);
        abort_unless($candidateProfile->resume_path && Storage::disk('local')->exists($candidateProfile->resume_path), 404);

        return Storage::disk('local')->download($candidateProfile->resume_path);
    }
}
