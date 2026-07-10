<?php

namespace App\Providers;

use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Route::middleware(['web', 'auth', 'role:admin'])->group(function (): void {
            Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
            Route::get('/reports/attendance', [ReportController::class, 'attendance'])->name('reports.attendance');
            Route::get('/reports/daily', [ReportController::class, 'daily'])->name('reports.daily');
            Route::get('/reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');
            Route::get('/reports/employee/{employee}', [ReportController::class, 'employee'])
                ->whereNumber('employee')
                ->name('reports.employee');
            Route::get('/reports/attendance/export/pdf', [ReportController::class, 'exportPdf'])
                ->name('reports.attendance.export.pdf');
            Route::get('/reports/attendance/export/excel', [ReportController::class, 'exportExcel'])
                ->name('reports.attendance.export.excel');
        });
    }
}
