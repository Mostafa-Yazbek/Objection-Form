<?php
use App\Http\Controllers\Api\AttachmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ComplaintFormController;
use App\Http\Controllers\Api\FingerprintController;
use App\Http\Controllers\Api\PrintController;
use App\Http\Controllers\Api\ComplaintFormSyncController;
use Illuminate\Support\Facades\Route;
Route::prefix('v1')->group(function () {
    Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::apiResource('complaint-forms', ComplaintFormController::class)->only(['index', 'store', 'show', 'update']);
        Route::post('complaint-forms/sync', [ComplaintFormSyncController::class, 'store']);
        Route::post('complaint-forms/{complaintForm}/sync', [ComplaintFormSyncController::class, 'update']);
        Route::post('complaint-forms/{complaintForm}/submit', [ComplaintFormController::class, 'submit']);
        Route::post('complaint-forms/{complaintForm}/attachments', [AttachmentController::class, 'store']);
        Route::get('complaint-forms/{complaintForm}/attachments/{attachment}', [AttachmentController::class, 'download']);
        Route::delete('complaint-forms/{complaintForm}/attachments/{attachment}', [AttachmentController::class, 'destroy']);
        Route::post('complaint-forms/{complaintForm}/fingerprints', [FingerprintController::class, 'store']);
        Route::get('complaint-forms/{complaintForm}/print-preview', [PrintController::class, 'preview']);
        Route::post('complaint-forms/{complaintForm}/print-jobs', [PrintController::class, 'store']);
    });
});
