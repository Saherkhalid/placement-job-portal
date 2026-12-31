<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OpportunityController;
use App\Http\Controllers\Api\CandidateProfileController;
use App\Http\Controllers\Api\ApplicationController;

Route::prefix('v1')->group(function () {

    Route::post('/auth/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/auth/logout', [AuthController::class, 'logout']);

        Route::apiResource('opportunities', OpportunityController::class);

        Route::get('/candidate/profile', [CandidateProfileController::class, 'show']);
        Route::put('/candidate/profile', [CandidateProfileController::class, 'update']);

        Route::post('/opportunities/{id}/apply', [ApplicationController::class, 'apply']);
        Route::get('/applications', [ApplicationController::class, 'index']);
    });
});