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
use App\Http\Controllers\Admin\PurchaseCategoryController;
use App\Http\Controllers\Admin\LandingAdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CashflowController;

Route::get('/', [LandingController::class, 'index'])->name('home');

// Public Project Monitoring (No Auth Required)
Route::get('/pantau',       [\App\Http\Controllers\PublicMonitoringController::class, 'index'])->name('public.monitoring.index');
Route::post('/pantau/check', [\App\Http\Controllers\PublicMonitoringController::class, 'check'])->name('public.monitoring.check');
Route::get('/pantau/{code}', [\App\Http\Controllers\PublicMonitoringController::class, 'show'])->name('public.monitoring.show');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', fn() => redirect()->route('admin.dashboard'))->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('cashflow', [CashflowController::class, 'index'])->name('cashflow.index');
        Route::get('attendances', [AttendanceController::class, 'globalIndex'])->name('attendances.index');
        Route::resource('projects', ProjectController::class);
        Route::resource('workers', WorkerController::class)->only(['index', 'store', 'update', 'destroy']);

        // User management (admin only — checked in controller)
        Route::post('users/self', [UserController::class, 'updateSelf'])->name('users.update-self');
        Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);

        // Landing Page Management (admin only)
        Route::get('landing',                            [LandingAdminController::class, 'index'])->name('landing.index');
        Route::post('landing/settings',                  [LandingAdminController::class, 'updateSettings'])->name('landing.settings.update');
        Route::post('landing/services',                  [LandingAdminController::class, 'storeService'])->name('landing.services.store');
        Route::put('landing/services/{service}',         [LandingAdminController::class, 'updateService'])->name('landing.services.update');
        Route::delete('landing/services/{service}',      [LandingAdminController::class, 'destroyService'])->name('landing.services.destroy');

        Route::post('landing/features',                  [LandingAdminController::class, 'storeFeature'])->name('landing.features.store');
        Route::put('landing/features/{feature}',         [LandingAdminController::class, 'updateFeature'])->name('landing.features.update');
        Route::delete('landing/features/{feature}',      [LandingAdminController::class, 'destroyFeature'])->name('landing.features.destroy');

        Route::post('landing/portfolios',                [LandingAdminController::class, 'storePortfolio'])->name('landing.portfolios.store');
        Route::put('landing/portfolios/{portfolio}',     [LandingAdminController::class, 'updatePortfolio'])->name('landing.portfolios.update');
        Route::delete('landing/portfolios/{portfolio}',  [LandingAdminController::class, 'destroyPortfolio'])->name('landing.portfolios.destroy');

        Route::post('landing/testimonials',              [LandingAdminController::class, 'storeTestimonial'])->name('landing.testimonials.store');
        Route::put('landing/testimonials/{testimonial}',  [LandingAdminController::class, 'updateTestimonial'])->name('landing.testimonials.update');
        Route::delete('landing/testimonials/{testimonial}',[LandingAdminController::class, 'destroyTestimonial'])->name('landing.testimonials.destroy');

        Route::post('landing/faqs',                      [LandingAdminController::class, 'storeFaq'])->name('landing.faqs.store');
        Route::put('landing/faqs/{faq}',                 [LandingAdminController::class, 'updateFaq'])->name('landing.faqs.update');
        Route::delete('landing/faqs/{faq}',              [LandingAdminController::class, 'destroyFaq'])->name('landing.faqs.destroy');


        Route::prefix('projects/{project}')->name('projects.')->group(function () {
            // Kategori
            Route::post('categories',                   [WorkCategoryController::class, 'store'])->name('categories.store');
            Route::put('categories/{workCategory}',     [WorkCategoryController::class, 'update'])->name('categories.update');
            Route::delete('categories/{workCategory}',  [WorkCategoryController::class, 'destroy'])->name('categories.destroy');

            // Tracking Jasa (Work Items)
            Route::post('work-items',                          [WorkItemController::class, 'store'])->name('work-items.store');
            Route::put('work-items/{workItem}',                [WorkItemController::class, 'update'])->name('work-items.update');
            Route::put('work-items/{workItem}/update-progress', [WorkItemController::class, 'updateProgress'])->name('work-items.update-progress');
            Route::delete('work-items/{workItem}',             [WorkItemController::class, 'destroy'])->name('work-items.destroy');

            // Detail Bahan (Materials)
            Route::post('materials',                [MaterialController::class, 'store'])->name('materials.store');
            Route::put('materials/{material}',      [MaterialController::class, 'update'])->name('materials.update');
            Route::delete('materials/{material}',   [MaterialController::class, 'destroy'])->name('materials.destroy');

            // Catatan Pembelian Bahan
            Route::post('purchases',                [MaterialPurchaseController::class, 'store'])->name('purchases.store');
            Route::put('purchases/{purchase}',      [MaterialPurchaseController::class, 'update'])->name('purchases.update');
            Route::delete('purchases/{purchase}',   [MaterialPurchaseController::class, 'destroy'])->name('purchases.destroy');

            // Kategori Pembelian Bahan
            Route::post('purchase-categories',                      [PurchaseCategoryController::class, 'store'])->name('purchase-categories.store');
            Route::put('purchase-categories/{purchaseCategory}',     [PurchaseCategoryController::class, 'update'])->name('purchase-categories.update');
            Route::delete('purchase-categories/{purchaseCategory}',  [PurchaseCategoryController::class, 'destroy'])->name('purchase-categories.destroy');
            Route::post('purchase-categories/seed-defaults',         [PurchaseCategoryController::class, 'seedDefaults'])->name('purchase-categories.seed-defaults');

            // Absensi
            Route::get('absensi',          [AttendanceController::class, 'index'])->name('absensi.index');
            Route::post('absensi',         [AttendanceController::class, 'store'])->name('absensi.store');
            Route::post('weekly-absensi',  [AttendanceController::class, 'storeWeekly'])->name('absensi.store-weekly');

            // Kasbon
            Route::post('kasbon',                                 [KasbonController::class, 'store'])->name('kasbon.store');
            Route::put('kasbon/{kasbon}',                          [KasbonController::class, 'update'])->name('kasbon.update');
            Route::delete('kasbon/{kasbon}',                       [KasbonController::class, 'destroy'])->name('kasbon.destroy');
            Route::post('kasbon/{kasbon}/payments',                [KasbonController::class, 'storePayment'])->name('kasbon.payments.store');
            Route::delete('kasbon/{kasbon}/payments/{payment}',   [KasbonController::class, 'destroyPayment'])->name('kasbon.payments.destroy');

            // Payroll
            Route::get('payroll',                                    [PayrollController::class, 'index'])->name('payroll.index');
            Route::post('payroll/generate',                          [PayrollController::class, 'generate'])->name('payroll.generate');
            Route::put('payroll/{payroll}/status',                   [PayrollController::class, 'updateStatus'])->name('payroll.status');
            Route::put('payroll/{payroll}/details/{detail}/status',  [PayrollController::class, 'updateDetailStatus'])->name('payroll.detail-status');
            Route::put('payroll/{payroll}/details/{detail}',         [PayrollController::class, 'updateDetail'])->name('payroll.detail-update');
            Route::post('payroll/{payroll}/add-detail',              [PayrollController::class, 'addExtraDetail'])->name('payroll.add-detail');
            Route::post('payroll/{payroll}/pay-all',                 [PayrollController::class, 'payAll'])->name('payroll.pay-all');
            Route::delete('payroll/{payroll}',                       [PayrollController::class, 'destroy'])->name('payroll.destroy');

            // Worker management in project
            Route::post('assign-worker',                [PayrollController::class, 'addWorker'])->name('workers.add');
            Route::delete('remove-worker/{workerId}',   [PayrollController::class, 'removeWorker'])->name('workers.remove');

            // Import & Export Excel RAB
            Route::post('import-excel',                 [\App\Http\Controllers\Admin\ProjectImportController::class, 'import'])->name('import-excel');
            Route::get('export-excel',                  [\App\Http\Controllers\Admin\ProjectExportController::class, 'exportExcel'])->name('export-excel');

            // Pencairan Dana / Termin
            Route::post('disbursements',                            [\App\Http\Controllers\Admin\ProjectDisbursementController::class, 'store'])->name('disbursements.store');
            Route::put('disbursements/{disbursement}',             [\App\Http\Controllers\Admin\ProjectDisbursementController::class, 'update'])->name('disbursements.update');
            Route::delete('disbursements/{disbursement}',          [\App\Http\Controllers\Admin\ProjectDisbursementController::class, 'destroy'])->name('disbursements.destroy');

            // Penarikan Profit / Prive Mandor
            Route::post('prive',                                    [\App\Http\Controllers\Admin\MandorWithdrawalController::class, 'store'])->name('prive.store');
            Route::delete('prive/{withdrawal}',                     [\App\Http\Controllers\Admin\MandorWithdrawalController::class, 'destroy'])->name('prive.destroy');

            // Slip Gaji & Rekap Print
            Route::get('payroll/rekap-semua',             [\App\Http\Controllers\Admin\ProjectExportController::class, 'rekapSemuaPeriode'])->name('payroll.rekap-semua');
            Route::get('payroll/{payroll}/slip/{detail}', [\App\Http\Controllers\Admin\ProjectExportController::class, 'slipGaji'])->name('payroll.slip');
            Route::get('payroll/{payroll}/rekap-slip',    [\App\Http\Controllers\Admin\ProjectExportController::class, 'rekapSlip'])->name('payroll.rekap-slip');

            // Laporan PDF Terpisah per-Tab Proyek
            Route::get('report/overview',  [\App\Http\Controllers\Admin\ProjectReportController::class, 'pdfOverview'])->name('reports.overview');
            Route::get('report/jasa',      [\App\Http\Controllers\Admin\ProjectReportController::class, 'pdfJasa'])->name('reports.jasa');
            Route::get('report/bahan',     [\App\Http\Controllers\Admin\ProjectReportController::class, 'pdfBahan'])->name('reports.bahan');
            Route::get('report/belanja',       [\App\Http\Controllers\Admin\ProjectReportController::class, 'pdfBelanja'])->name('reports.belanja');
            Route::get('report/profit-margin', [\App\Http\Controllers\Admin\ProjectReportController::class, 'pdfProfitMargin'])->name('reports.profit-margin');
            Route::get('report/pencairan',     [\App\Http\Controllers\Admin\ProjectReportController::class, 'pdfPencairan'])->name('reports.pencairan');
            Route::get('report/absensi',       [\App\Http\Controllers\Admin\ProjectReportController::class, 'pdfAbsensi'])->name('reports.absensi');
            Route::get('report/evaluasi',      [\App\Http\Controllers\Admin\ProjectReportController::class, 'pdfEvaluasi'])->name('reports.evaluasi');
        });
    });
});

require __DIR__ . '/settings.php';
