use App\Http\Controllers\Web\AdminModerationController;
use App\Http\Controllers\Web\ApplicationController;
use App\Http\Controllers\Web\CandidateSearchController;
use App\Http\Controllers\Web\OpportunityController;
use App\Http\Controllers\Web\ResumeController;

Route::middleware('auth')->group(function () {
    // Candidate Search
    Route::get('/employer/candidates', [CandidateSearchController::class, 'index'])
        ->name('employer.candidates.index');

    // Application Status Transition
    Route::patch('/employer/applications/{application}/status', [ApplicationController::class, 'updateStatus'])
        ->name('employer.applications.status');

    // Opportunity Publish / Close
    Route::patch('/employer/opportunities/{opportunity}/publish', [OpportunityController::class, 'publish'])
        ->name('employer.opportunities.publish');
    Route::patch('/employer/opportunities/{opportunity}/close', [OpportunityController::class, 'close'])
        ->name('employer.opportunities.close');

    // Admin Moderation
    Route::patch('/admin/opportunities/{opportunity}/moderate', [AdminModerationController::class, 'moderateOpportunity'])
        ->name('admin.opportunities.moderate');
    Route::post('/admin/users/{targetUser}/moderate', [AdminModerationController::class, 'moderateUser'])
        ->name('admin.users.moderate');

    // Secure Resume Upload & Authorized Download
    Route::post('/candidate/resume', [ResumeController::class, 'upload'])
        ->name('candidate.resume.upload');
    Route::get('/resumes/{candidateProfile}/download', [ResumeController::class, 'download'])
        ->name('resumes.download');
});

// Week 4: Search, Queued Notifications, Audit Logs & Secure Resumes
Route::middleware('auth')->group(function () {
    Route::get('/employer/candidates', [\App\Http\Controllers\Web\CandidateSearchController::class, 'index'])
        ->name('employer.candidates.index');

    Route::patch('/employer/applications/{application}/status', [\App\Http\Controllers\Web\ApplicationController::class, 'updateStatus'])
        ->name('employer.applications.status');

    Route::patch('/employer/opportunities/{opportunity}/publish', [\App\Http\Controllers\Web\OpportunityController::class, 'publish'])
        ->name('employer.opportunities.publish');
    Route::patch('/employer/opportunities/{opportunity}/close', [\App\Http\Controllers\Web\OpportunityController::class, 'close'])
        ->name('employer.opportunities.close');

    Route::patch('/admin/opportunities/{opportunity}/moderate', [\App\Http\Controllers\Web\AdminModerationController::class, 'moderateOpportunity'])
        ->name('admin.opportunities.moderate');
    Route::post('/admin/users/{targetUser}/moderate', [\App\Http\Controllers\Web\AdminModerationController::class, 'moderateUser'])
        ->name('admin.users.moderate');

    Route::post('/candidate/resume', [\App\Http\Controllers\Web\ResumeController::class, 'upload'])
        ->name('candidate.resume.upload');
    Route::get('/resumes/{candidateProfile}/download', [\App\Http\Controllers\Web\ResumeController::class, 'download'])
        ->name('resumes.download');
});
