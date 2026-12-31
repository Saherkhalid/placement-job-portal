<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CandidateProfileResource;
use Illuminate\Http\Request;

class CandidateProfileController extends Controller
{
    public function show(Request $request)
    {
        $profile = $request->user()->candidateProfile;

        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'Candidate profile not found.'
            ], 404);
        }

        return new CandidateProfileResource($profile);
    }

    public function update(Request $request)
    {
        if ($request->user()->role !== 'candidate') {
            return response()->json([
                'success' => false,
                'message' => 'Only candidates can update this profile.'
            ], 403);
        }

        $validated = $request->validate([
            'headline' => 'sometimes|nullable|string|max:255',
            'bio' => 'sometimes|nullable|string',
            'education' => 'sometimes|nullable|string|max:255',
            'experience_years' => 'sometimes|integer|min:0|max:255',
            'city' => 'sometimes|nullable|string|max:255',
            'resume_path' => 'sometimes|nullable|string|max:255',
            'is_searchable' => 'sometimes|boolean',
        ]);

        $profile = $request->user()->candidateProfile;

        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'Candidate profile not found.'
            ], 404);
        }

        $profile->update($validated);

        return new CandidateProfileResource($profile);
    }
}
