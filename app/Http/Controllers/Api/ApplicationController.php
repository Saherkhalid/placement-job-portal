<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApplicationResource;
use App\Models\Application;
use App\Models\Opportunity;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class ApplicationController extends Controller
{
    public function apply(Request $request, string $id)
    {
        if ($request->user()->role !== 'candidate') {
            return response()->json([
                'success' => false,
                'message' => 'Only candidates can apply.'
            ], 403);
        }

        $validated = $request->validate([
            'cover_note' => 'nullable|string|max:2000',
        ]);

        $profile = $request->user()->candidateProfile;

        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'Candidate profile not found.'
            ], 404);
        }

        $opportunity = Opportunity::findOrFail($id);

        if ($opportunity->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'This opportunity is not accepting applications.'
            ], 409);
        }

        $alreadyApplied = Application::where('opportunity_id', $id)
            ->where('candidate_profile_id', $profile->id)
            ->exists();

        if ($alreadyApplied) {
            return response()->json([
                'success' => false,
                'message' => 'You have already applied for this opportunity.'
            ], 409);
        }

        try {
            $application = Application::create([
                'opportunity_id' => $opportunity->id,
                'candidate_profile_id' => $profile->id,
                'current_status' => 'submitted',
                'cover_note' => $validated['cover_note'] ?? null,
                'applied_at' => now(),
            ]);
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already applied for this opportunity.'
                ], 409);
            }

            throw $e;
        }

        return (new ApplicationResource($application))
            ->response()
            ->setStatusCode(201);
    }

    public function index(Request $request)
    {
        if ($request->user()->role !== 'candidate') {
            return response()->json([
                'success' => false,
                'message' => 'Only candidates can view their applications.'
            ], 403);
        }

        $profile = $request->user()->candidateProfile;

        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'Candidate profile not found.'
            ], 404);
        }

        $applications = Application::where(
            'candidate_profile_id',
            $profile->id
        )->latest()->paginate(10);

        return ApplicationResource::collection($applications);
    }
}
