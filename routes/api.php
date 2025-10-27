<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeneficiaryImportController;
use App\Http\Controllers\BeneficiaryController;
use App\Http\Controllers\ScholarshipController;

Route::get('/ping', fn() => response()->json(['pong' => true]));

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/beneficiaries/template', [BeneficiaryImportController::class, 'template']);
    Route::get('/beneficiaries', [BeneficiaryController::class, 'index']);
    Route::post('/beneficiaries', [BeneficiaryController::class, 'store']);
    Route::post('/beneficiaries/bulk-upload', [BeneficiaryImportController::class, 'bulkUpload']);

    Route::prefix('scholarship')->group(function () {
        Route::post('/setup', [ScholarshipController::class, 'addScholarshpSetUp']);
        Route::get('/get-awardtype', [ScholarshipController::class, 'getAwardTypes']);
        Route::get('/settings', [ScholarshipController::class, 'getScholarSettingSetupList']);
        Route::put('/settings/{id}', [ScholarshipController::class, 'updateScholarshipSetting']);
        Route::delete('/settings/{id}', [ScholarshipController::class, 'deleteScholarshipSetting']);
        Route::get('/active-categories', [ScholarshipController::class, 'getActiveCategories']);
        Route::get('/analytics', [ScholarshipController::class, 'getScholarshipAnalytics']);
    });
});
