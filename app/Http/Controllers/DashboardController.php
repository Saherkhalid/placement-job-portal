<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Opportunity;
use App\Models\CandidateProfile;
use Inertia\Inertia;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'candidate') {
            $profile = CandidateProfile::where('user_id', $user->id)->first();

            $applications = $profile
                ? Application::with('opportunity')
                    ->where('candidate_profile_id', $profile->id)
                    ->latest('applied_at')
                    ->get()
                : collect();

            $fields = $profile ? [
                $profile->headline,
                $profile->bio,
                $profile->education,
                $profile->city,
                $profile->resume_path,
            ] : [];

            $complete = collect($fields)->filter()->count();

            return Inertia::render('CandidateDashboard', [
                'profileCompletion' => count($fields)
                    ? (int) round($complete / count($fields) * 100) : 0,
                'applicationCounts' => $applications
                    ->groupBy('current_status')
                    ->map(fn ($items) => $items->count()),
                'recentApplications' => $applications->take(5)->values(),
                'activeOpportunities' => Opportunity::where('status', 'active')->count(),
            ]);
        }

       $company = \App\Models\Company::where('user_id', $user->id)->first();

        $jobs = $company
            ? Opportunity::where('company_id', $company->id) : Opportunity::whereRaw('1 = 0');

        $jobIds = (clone $jobs)->pluck('id');

        $applicants = Application::whereIn('opportunity_id', $jobIds);

        return Inertia::render('EmployerDashboard', [
            'publishedJobs' => (clone $jobs)->where('status', 'active')->count(),
            'pendingJobs' => (clone $jobs)->where('status', 'pending')->count(),
            'totalApplicants' => (clone $applicants)->count(),
            'shortlisted' => (clone $applicants)->where('current_status', 'shortlisted')->count(),
            'hired' => (clone $applicants)->where('current_status', 'hired')->count(),
        ]);
    }
}
