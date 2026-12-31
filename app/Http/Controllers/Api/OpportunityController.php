<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OpportunityResource;
use App\Models\Opportunity;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OpportunityController extends Controller
{
    public function index()
    {
        $opportunities = Opportunity::latest()->paginate(10);

        return OpportunityResource::collection($opportunities);
    }

    public function store(Request $request)
    {
        if ($request->user()->role !== 'employer') {
            return response()->json([
                'success' => false,
                'message' => 'Only employers can create opportunities.'
            ], 403);
        }

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'job_type' => 'required|string|max:100',
            'location_city' => 'required|string|max:255',
            'salary_min' => 'nullable|integer|min:0',
            'salary_max' => 'nullable|integer|min:0|gte:salary_min',
            'status' => 'sometimes|in:active,closed,draft',
            'deadline_at' => 'nullable|date',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);

        $opportunity = Opportunity::create($validated);

        return (new OpportunityResource($opportunity))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $id)
    {
        $opportunity = Opportunity::findOrFail($id);

        return new OpportunityResource($opportunity);
    }

    public function update(Request $request, string $id)
    {
        $opportunity = Opportunity::findOrFail($id);

        if ($request->user()->role !== 'employer') {
            return response()->json([
                'success' => false,
                'message' => 'Only employers can update opportunities.'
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

        if ($request->user()->role !== 'employer') {
            return response()->json([
                'success' => false,
                'message' => 'Only employers can delete opportunities.'
            ], 403);
        }

        $opportunity->delete();

        return response()->json([
            'success' => true,
            'message' => 'Opportunity deleted successfully.'
        ], 200);
    }
}
