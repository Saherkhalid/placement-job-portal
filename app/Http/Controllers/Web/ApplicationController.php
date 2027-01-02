<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApplicationController extends Controller
{
    public function updateStatus(Request $request, Application $application)
    {
        $user = $request->user();

        // Only employers can change application statuses.
        abort_unless($user->role === 'employer', 403);

        // Employers can only manage applications for their own company.
        abort_unless(
            $application->opportunity->company->user_id === $user->id,
            403
        );

        $validated = $request->validate([
            'status' => 'required|string|in:reviewed,shortlisted,interview,hired,rejected',
            'note' => 'nullable|string|max:1000',
        ]);

        $currentStatus = $application->current_status;
        $newStatus = $validated['status'];

        $transitions = [
            'submitted' => ['reviewed', 'rejected'],
            'reviewed' => ['shortlisted', 'rejected'],
            'shortlisted' => ['interview', 'rejected'],
            'interview' => ['hired', 'rejected'],
            'hired' => [],
            'rejected' => [],
        ];

        if (!in_array($newStatus, $transitions[$currentStatus] ?? [], true)) {
            return response()->json([
                'message' => 'Invalid application status transition.',
            ], 422);
        }

        DB::transaction(function () use ($application, $user, $currentStatus, $newStatus, $validated) {
            $application->update([
                'current_status' => $newStatus,
            ]);

            DB::table('application_status_histories')->insert([
                'application_id' => $application->id,
                'changed_by' => $user->id,
                'from_status' => $currentStatus,
                'to_status' => $newStatus,
                'note' => $validated['note'] ?? null,
                'created_at' => now(),
            ]);
        });

        return back()->with('success', 'Application status updated successfully.');
    }
}