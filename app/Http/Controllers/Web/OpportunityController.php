<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Opportunity;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class OpportunityController extends Controller
{
    public function create()
    {
        return Inertia::render('Opportunities/Create');
    }

    public function store(Request $request)
    {
        if ($request->user()->role !== 'employer') {
            abort(403);
        }

        $company = Company::where('user_id', $request->user()->id)->first();

        if (!$company) {
            return back()->withErrors([
                'company' => 'Please create your company profile first.'
            ]);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'job_type' => 'required|string|max:100',
            'location_city' => 'required|string|max:255',
            'salary_min' => 'nullable|integer|min:0',
            'salary_max' => 'nullable|integer|min:0|gte:salary_min',
            'deadline_at' => 'nullable|date',
        ]);

        $validated['company_id'] = $company->id;
        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);
        $validated['status'] = 'active';

        Opportunity::create($validated);

        return redirect('/dashboard')
            ->with('success', 'Opportunity published successfully!');
    }

    public function publish(Request $request, Opportunity $opportunity)
    {
        $this->authorizeEmployerOwnership($request, $opportunity);

        $opportunity->update([
            'status' => 'active',
        ]);

        return back()->with('success', 'Opportunity published successfully.');
    }

    public function close(Request $request, Opportunity $opportunity)
    {
        $this->authorizeEmployerOwnership($request, $opportunity);

        $opportunity->update([
            'status' => 'closed',
        ]);

        return back()->with('success', 'Opportunity closed successfully.');
    }

    private function authorizeEmployerOwnership(Request $request, Opportunity $opportunity): void
    {
        abort_unless($request->user()->role === 'employer', 403);

        abort_unless(
            $opportunity->company->user_id === $request->user()->id,
            403
        );
    }
}
