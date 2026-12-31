<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OpportunityResource;
use App\Models\Company;
use App\Models\Opportunity;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OpportunityController extends Controller
{
    public function index()
    {
        return OpportunityResource::collection(
            Opportunity::latest()->paginate(10)
        );
    }

    public function store(Request $request)
    {
        if ($request->user()->role !== 'employer') {
            return response()->json([
                'success' => false,
                'message' => 'Only employers can create opportunities.'
            ], 403);
        }

        $company = Company::where('user_id', $request->user()->id)->first();

        if (!$company) {
            return response()->json([
                'success' => false,
                'message' => 'Company profile not found.'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'job_type' => 'required|string|max:100',
            'location_city' => 'required|string|max:255',
            'salary_min' => 'nullable|integer|min:0',
            'salary_max' => 'nullable|integer|min:0|gte:salary_min',
            'status' => 'sometimes|in:active,closed,draft',
            'deadline_at' => 'nullable|date',
        ]);

        $validated['company_id'] = $company->id;
        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);

        $opportunity = Opportunity::create($validated);

        return (new OpportunityResource($opportunity))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $id)
    {
        return new OpportunityResource(
            Opportunity::findOrFail($id)
        );
    }

    public function update(Request $request, string $id)
    {
        $opportunity = Opportunity::findOrFail($id);

        if ($request->user()->role !== 'employer' ||
            $opportunity->company->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to update this opportunity.'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'job_type' => 'sometimes|required|string|max:100',
            'location_city' => 'sometimes|required|string|max:255',
            'salary_min' => 'nullable|integer|min:0',
            'salary_max' => 'nullable|integer|min:0|gte:salary_min',
            'status' => 'sometimes|in:active,closed,draft',
            'deadline_at' => 'nullable|date',
        ]);

        if (isset($validated['title'])) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);
        }

        $opportunity->update($validated);

        return new OpportunityResource($opportunity);
    }

    public function destroy(Request $request, string $id)
    {
        $opportunity = Opportunity::findOrFail($id);

        if ($request->user()->role !== 'employer' ||
            $opportunity->company->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to delete this opportunity.'
            ], 403);
        }

        $opportunity->delete();

        return response()->json([
            'success' => true,
            'message' => 'Opportunity deleted successfully.'
        ], 200);
    }
}
