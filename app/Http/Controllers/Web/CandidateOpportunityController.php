<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Opportunity;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CandidateOpportunityController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->role === 'candidate', 403);

        $opportunities = Opportunity::with('company')
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('deadline_at')
                    ->orWhere('deadline_at', '>=', now());
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('location_city', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('city'), function ($query) use ($request) {
                $query->where('location_city', $request->city);
            })
            ->when($request->filled('job_type'), function ($query) use ($request) {
                $query->where('job_type', $request->job_type);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return Inertia::render('Opportunities/Index', [
            'opportunities' => $opportunities,
            'filters' => $request->only('search', 'city', 'job_type'),
        ]);
    }

    public function show(Request $request, Opportunity $opportunity)
    {
        abort_unless($request->user()->role === 'candidate', 403);

        $opportunity->load('company');

        $profile = $request->user()->candidateProfile;

        $alreadyApplied = $profile
            ? Application::where('opportunity_id', $opportunity->id)
                ->where('candidate_profile_id', $profile->id)
                ->exists()
            : false;

        $closed = $opportunity->status !== 'active'
            || ($opportunity->deadline_at && $opportunity->deadline_at->isPast());

        return Inertia::render('Opportunities/Show', [
            'opportunity' => $opportunity,
            'alreadyApplied' => $alreadyApplied,
            'closed' => $closed,
        ]);
    }

    public function apply(Request $request, Opportunity $opportunity)
    {
        abort_unless($request->user()->role === 'candidate', 403);

        $profile = $request->user()->candidateProfile;

        if (!$profile) {
            return back()->withErrors([
                'application' => 'Please complete your candidate profile first.',
            ]);
        }

        if (
            $opportunity->status !== 'active'
            || ($opportunity->deadline_at && $opportunity->deadline_at->isPast())
        ) {
            return back()->withErrors([
                'application' => 'This opportunity is closed.',
            ]);
        }

        if (Application::where('opportunity_id', $opportunity->id)
            ->where('candidate_profile_id', $profile->id)
            ->exists()) {
            return back()->withErrors([
                'application' => 'You have already applied.',
            ]);
        }

        $validated = $request->validate([
            'cover_note' => 'nullable|string|max:5000',
            'resume' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $resumePath = $request->file('resume')?->store('resumes');

        Application::create([
            'opportunity_id' => $opportunity->id,
            'candidate_profile_id' => $profile->id,
            'cover_note' => $validated['cover_note'] ?? null,
            'resume_path' => $resumePath,
            'current_status' => 'submitted',
            'applied_at' => now(),
        ]);

        return redirect()
            ->route('opportunities.show', $opportunity->slug)
            ->with('success', 'Your application was submitted successfully!');
    }
}
