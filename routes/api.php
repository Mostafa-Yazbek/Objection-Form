<?php
use App\Http\Controllers\Api\AttachmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ComplaintFormController;
use App\Http\Controllers\Api\FingerprintController;
use App\Http\Controllers\Api\PrintController;
use App\Http\Controllers\Api\ComplaintFormSyncController;
use App\Http\Controllers\Api\StatisticsController;
use App\Http\Controllers\Api\UserManagementController;
use Illuminate\Support\Facades\Route;
Route::prefix('v1')->group(function () {
    Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('complaint-forms', [ComplaintFormController::class, 'index']);
        Route::get('complaint-forms/{complaintForm}', [ComplaintFormController::class, 'show']);
        Route::get('complaint-forms/{complaintForm}/attachments/{attachment}', [AttachmentController::class, 'download']);
        Route::get('complaint-forms/{complaintForm}/print-preview', [PrintController::class, 'preview']);
        Route::post('complaint-forms/{complaintForm}/print-jobs', [PrintController::class, 'store']);
        Route::middleware('role:data_entry,super_admin')->group(function () {
            Route::post('complaint-forms', [ComplaintFormController::class, 'store']);
            Route::put('complaint-forms/{complaintForm}', [ComplaintFormController::class, 'update']);
            Route::post('complaint-forms/sync', [ComplaintFormSyncController::class, 'store']);
            Route::post('complaint-forms/{complaintForm}/sync', [ComplaintFormSyncController::class, 'update']);
            Route::post('complaint-forms/{complaintForm}/submit', [ComplaintFormController::class, 'submit']);
            Route::post('complaint-forms/{complaintForm}/attachments', [AttachmentController::class, 'store']);
            Route::delete('complaint-forms/{complaintForm}/attachments/{attachment}', [AttachmentController::class, 'destroy']);
            Route::post('complaint-forms/{complaintForm}/fingerprints', [FingerprintController::class, 'store']);
        });
        Route::middleware('role:super_admin')->prefix('admin')->group(function () {
            Route::get('users/roles', [UserManagementController::class, 'roles']);
            Route::get('users', [UserManagementController::class, 'index']);
            Route::post('users', [UserManagementController::class, 'store']);
            Route::put('users/{user}', [UserManagementController::class, 'update']);
            Route::delete('users/{user}', [UserManagementController::class, 'destroy']);
            Route::get('statistics', [StatisticsController::class, 'index']);
        });
    });
});
