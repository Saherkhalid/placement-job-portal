<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\OpportunityController;
use App\Http\Controllers\Web\CandidateOpportunityController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/candidate-profile', [ProfileController::class, 'updateCandidateProfile'])
        ->name('candidate-profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/opportunities/create', [OpportunityController::class, 'create'])
        ->name('opportunities.create');

    Route::post('/opportunities', [OpportunityController::class, 'store'])
        ->name('opportunities.store');

    Route::get('/opportunities', [CandidateOpportunityController::class, 'index'])
        ->name('opportunities.index');

    Route::get('/opportunities/{opportunity:slug}', [CandidateOpportunityController::class, 'show'])
        ->name('opportunities.show');

    Route::post('/opportunities/{opportunity:slug}/apply', [CandidateOpportunityController::class, 'apply'])
        ->name('opportunities.apply');
});

require __DIR__.'/auth.php';