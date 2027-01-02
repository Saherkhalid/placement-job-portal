<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Web\AdminModerationController;
use App\Http\Controllers\Web\ApplicationController;
use App\Http\Controllers\Web\CandidateOpportunityController;
use App\Http\Controllers\Web\CandidateSearchController;
use App\Http\Controllers\Web\OpportunityController;
use App\Http\Controllers\Web\ResumeController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::post('/profile/candidate', [ProfileController::class, 'updateCandidateProfile'])
        ->name('profile.candidate.update');

    // Candidate Opportunities
    Route::get('/opportunities', [CandidateOpportunityController::class, 'index'])
        ->name('opportunities.index');

    Route::get('/opportunities/{opportunity:slug}', [CandidateOpportunityController::class, 'show'])
        ->name('opportunities.show');

    Route::post('/opportunities/{opportunity}/apply', [CandidateOpportunityController::class, 'apply'])
        ->name('opportunities.apply');

    // Employer Opportunities
    Route::get('/employer/opportunities/create', [OpportunityController::class, 'create'])
        ->name('employer.opportunities.create');

    Route::post('/employer/opportunities', [OpportunityController::class, 'store'])
        ->name('employer.opportunities.store');

    Route::patch('/employer/opportunities/{opportunity}/publish', [OpportunityController::class, 'publish'])
        ->name('employer.opportunities.publish');

    Route::patch('/employer/opportunities/{opportunity}/close', [OpportunityController::class, 'close'])
        ->name('employer.opportunities.close');

    // Candidate Search
    Route::get('/employer/candidates', [CandidateSearchController::class, 'index'])
        ->name('employer.candidates.index');

    // Application Status
    Route::patch('/employer/applications/{application}/status', [ApplicationController::class, 'updateStatus'])
        ->name('employer.applications.status');

    // Admin Moderation
    Route::patch('/admin/opportunities/{opportunity}/moderate', [AdminModerationController::class, 'moderateOpportunity'])
        ->name('admin.opportunities.moderate');

    Route::post('/admin/users/{targetUser}/moderate', [AdminModerationController::class, 'moderateUser'])
        ->name('admin.users.moderate');

    // Resume
    Route::post('/candidate/resume', [ResumeController::class, 'upload'])
        ->name('candidate.resume.upload');

    Route::get('/resumes/{candidateProfile}/download', [ResumeController::class, 'download'])
        ->name('resumes.download');
});

require __DIR__.'/auth.php';
