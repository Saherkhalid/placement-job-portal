<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CandidateSearchController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->role === 'employer', 403);

        $candidates = CandidateProfile::with(['user', 'skills'])
            ->where('is_searchable', true)
            ->when($request->filled('city'), fn($q) =>
                $q->where('city', 'like', '%' . $request->city . '%'))
            ->when($request->filled('experience'), fn($q) =>
                $q->where('experience_years', '>=', $request->experience))
            ->when($request->filled('keyword'), fn($q) =>
                $q->where(function ($sub) use ($request) {
                    $sub->where('headline', 'like', '%' . $request->keyword . '%')
                        ->orWhere('bio', 'like', '%' . $request->keyword . '%')
                        ->orWhereHas('skills', fn($s) =>
                            $s->where('name', 'like', '%' . $request->keyword . '%'));
                }))
            ->when($request->filled('skill'), fn($q) =>
                $q->whereHas('skills', fn($s) =>
                    $s->where('name', $request->skill)))
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Employer/Candidates/Index', [
            'candidates' => $candidates,
            'filters' => $request->only('city', 'experience', 'keyword', 'skill'),
        ]);
    }
}
