<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class AdminModerationController extends Controller
{
    public function moderateOpportunity(Request $request, Opportunity $opportunity)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $validated = $request->validate([
            'status' => 'required|in:active,closed',
        ]);

        $oldStatus = $opportunity->status;

        $opportunity->update([
            'status' => $validated['status'],
        ]);

        AuditLogger::log('opportunity_moderated', $opportunity, [
            'from_status' => $oldStatus,
            'to_status' => $validated['status'],
        ]);

        return back()->with('success', 'Opportunity moderation completed.');
    }

    public function moderateUser(Request $request, User $targetUser)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $validated = $request->validate([
            'action' => 'required|in:verify,unverify',
        ]);

        $company = $targetUser->company;

        abort_unless($company, 404);

        $oldStatus = $company->is_verified;

        $company->update([
            'is_verified' => $validated['action'] === 'verify',
        ]);

        AuditLogger::log('user_moderated', $targetUser, [
            'action' => $validated['action'],
            'previous_company_verification' => $oldStatus,
        ]);

        return back()->with('success', 'User moderation completed.');
    }
}