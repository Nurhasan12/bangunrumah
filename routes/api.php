<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProjectApiController;
use App\Http\Controllers\Api\WorkerApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| BangunRumah SiMandor Mobile API Routes
|--------------------------------------------------------------------------
*/

// Public Authentication & Public Monitoring
Route::post('/login', [AuthController::class, 'login']);
Route::get('/public/projects/{code}', [ProjectApiController::class, 'showPublic']);

// Reading Data Endpoints (Open for Mobile App Sync)
Route::get('/projects', [ProjectApiController::class, 'index']);
Route::get('/projects/{id}', [ProjectApiController::class, 'show']);
Route::get('/projects/{projectId}/categories', [ProjectApiController::class, 'getCategories']);
Route::get('/projects/{projectId}/work-items', [ProjectApiController::class, 'getWorkItems']);
Route::get('/projects/{projectId}/materials', [ProjectApiController::class, 'getMaterials']);
Route::get('/projects/{projectId}/purchase-categories', [ProjectApiController::class, 'getPurchaseCategories']);
Route::post('/projects/{projectId}/purchase-categories', [ProjectApiController::class, 'storePurchaseCategory']);
Route::get('/projects/{projectId}/purchases', [ProjectApiController::class, 'getPurchases']);
Route::get('/projects/{projectId}/disbursements', [ProjectApiController::class, 'getDisbursements']);

Route::get('/workers', [WorkerApiController::class, 'index']);
Route::get('/projects/{projectId}/attendances', [WorkerApiController::class, 'getAttendances']);
Route::get('/kasbons', [WorkerApiController::class, 'getKasbons']);
Route::get('/projects/{projectId}/payrolls', [WorkerApiController::class, 'getPayrolls']);
Route::get('/payrolls/{id}/details', [WorkerApiController::class, 'getPayrollDetails']);

// Write & Mutation Endpoints (CRUD)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Proyek CRUD
    Route::post('/projects', [ProjectApiController::class, 'store']);
    Route::put('/projects/{id}', [ProjectApiController::class, 'update']);
    Route::delete('/projects/{id}', [ProjectApiController::class, 'destroy']);

    // Work Categories & Items (Jasa) CRUD
    Route::post('/projects/{projectId}/categories', [ProjectApiController::class, 'storeCategory']);
    Route::post('/work-items', [ProjectApiController::class, 'storeWorkItem']);
    Route::put('/work-items/{id}', [ProjectApiController::class, 'updateWorkItem']);
    Route::delete('/work-items/{id}', [ProjectApiController::class, 'destroyWorkItem']);

    // Materials (Bahan) CRUD
    Route::post('/materials', [ProjectApiController::class, 'storeMaterial']);
    Route::post('/purchases', [ProjectApiController::class, 'storePurchase']);
    Route::post('/disbursements', [ProjectApiController::class, 'storeDisbursement']);

    // Workers, Attendance, Kasbon CRUD
    Route::post('/workers', [WorkerApiController::class, 'store']);
    Route::put('/workers/{id}', [WorkerApiController::class, 'update']);
    Route::delete('/workers/{id}', [WorkerApiController::class, 'destroy']);

    Route::post('/attendances/batch', [WorkerApiController::class, 'saveAttendanceBatch']);
    Route::post('/kasbons', [WorkerApiController::class, 'storeKasbon']);
});

// Also allow write operations for mobile app sync (or with optional token)
Route::post('/work-items-sync', [ProjectApiController::class, 'storeWorkItem']);
Route::put('/work-items-sync/{id}', [ProjectApiController::class, 'updateWorkItem']);
Route::post('/materials-sync', [ProjectApiController::class, 'storeMaterial']);
Route::put('/materials-sync/{id}', [ProjectApiController::class, 'updateMaterial']);
Route::delete('/materials-sync/{id}', [ProjectApiController::class, 'destroyMaterial']);
Route::post('/purchases-sync', [ProjectApiController::class, 'storePurchase']);
Route::post('/disbursements-sync', [ProjectApiController::class, 'storeDisbursement']);
Route::post('/workers-sync', [WorkerApiController::class, 'store']);
Route::post('/attendances-sync', [WorkerApiController::class, 'saveAttendanceBatch']);
Route::post('/kasbons-sync', [WorkerApiController::class, 'storeKasbon']);
Route::post('/payrolls-sync/{projectId}/generate', [WorkerApiController::class, 'generatePayroll']);
Route::post('/projects/{projectId}/payrolls/generate', [WorkerApiController::class, 'generatePayroll']);
