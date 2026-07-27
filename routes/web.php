<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\WorkerController;
use App\Http\Controllers\Admin\WorkCategoryController;
use App\Http\Controllers\Admin\WorkItemController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\KasbonController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\Admin\MaterialPurchaseController;
use App\Http\Controllers\Admin\UserController;

Route::get('/', [LandingController::class, 'index'])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', fn() => redirect()->route('admin.dashboard'))->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('attendances', [AttendanceController::class, 'globalIndex'])->name('attendances.index');
        Route::resource('projects', ProjectController::class);
        Route::resource('workers', WorkerController::class)->only(['index', 'store', 'update', 'destroy']);

        // User management (admin only — checked in controller)
        Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::prefix('projects/{project}')->name('projects.')->group(function () {
            // Kategori
            Route::post('categories',                   [WorkCategoryController::class, 'store'])->name('categories.store');
            Route::put('categories/{workCategory}',     [WorkCategoryController::class, 'update'])->name('categories.update');
            Route::delete('categories/{workCategory}',  [WorkCategoryController::class, 'destroy'])->name('categories.destroy');

            // Tracking Jasa (Work Items)
            Route::post('work-items',               [WorkItemController::class, 'store'])->name('work-items.store');
            Route::put('work-items/{workItem}',     [WorkItemController::class, 'update'])->name('work-items.update');
            Route::delete('work-items/{workItem}',  [WorkItemController::class, 'destroy'])->name('work-items.destroy');

            // Detail Bahan (Materials)
            Route::post('materials',                [MaterialController::class, 'store'])->name('materials.store');
            Route::put('materials/{material}',      [MaterialController::class, 'update'])->name('materials.update');
            Route::delete('materials/{material}',   [MaterialController::class, 'destroy'])->name('materials.destroy');

            // Catatan Pembelian Bahan
            Route::post('purchases',                [MaterialPurchaseController::class, 'store'])->name('purchases.store');
            Route::put('purchases/{purchase}',      [MaterialPurchaseController::class, 'update'])->name('purchases.update');
            Route::delete('purchases/{purchase}',   [MaterialPurchaseController::class, 'destroy'])->name('purchases.destroy');

            // Absensi
            Route::get('absensi',          [AttendanceController::class, 'index'])->name('absensi.index');
            Route::post('absensi',         [AttendanceController::class, 'store'])->name('absensi.store');
            Route::post('weekly-absensi',  [AttendanceController::class, 'storeWeekly'])->name('absensi.store-weekly');

            // Kasbon
            Route::post('kasbon',               [KasbonController::class, 'store'])->name('kasbon.store');
            Route::put('kasbon/{kasbon}',        [KasbonController::class, 'update'])->name('kasbon.update');
            Route::delete('kasbon/{kasbon}',     [KasbonController::class, 'destroy'])->name('kasbon.destroy');

            // Payroll
            Route::get('payroll',                                    [PayrollController::class, 'index'])->name('payroll.index');
            Route::post('payroll/generate',                          [PayrollController::class, 'generate'])->name('payroll.generate');
            Route::put('payroll/{payroll}/status',                   [PayrollController::class, 'updateStatus'])->name('payroll.status');
            Route::put('payroll/{payroll}/details/{detail}/status',  [PayrollController::class, 'updateDetailStatus'])->name('payroll.detail-status');
            Route::post('payroll/{payroll}/pay-all',                 [PayrollController::class, 'payAll'])->name('payroll.pay-all');
            Route::delete('payroll/{payroll}',                       [PayrollController::class, 'destroy'])->name('payroll.destroy');

            // Worker management in project
            Route::post('assign-worker',                [PayrollController::class, 'addWorker'])->name('workers.add');
            Route::delete('remove-worker/{workerId}',   [PayrollController::class, 'removeWorker'])->name('workers.remove');

            // Import & Export Excel RAB
            Route::post('import-excel',                 [\App\Http\Controllers\Admin\ProjectImportController::class, 'import'])->name('import-excel');
            Route::get('export-excel',                  [\App\Http\Controllers\Admin\ProjectExportController::class, 'exportExcel'])->name('export-excel');

            // Slip Gaji Print
            Route::get('payroll/{payroll}/slip/{detail}', [\App\Http\Controllers\Admin\ProjectExportController::class, 'slipGaji'])->name('payroll.slip');
        });
    });
});

require __DIR__ . '/settings.php';
