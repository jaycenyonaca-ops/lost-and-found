<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicReportController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;

Route::get('/', [PublicReportController::class, 'index'])->name('home');
Route::get('/lapor', [PublicReportController::class, 'create'])->name('reports.create');
Route::post('/lapor', [PublicReportController::class, 'store'])->middleware('throttle:5,1')->name('reports.store');
Route::get('/laporan', [PublicReportController::class, 'listing'])->name('reports.index');
Route::get('/laporan/{report}', [PublicReportController::class, 'show'])->name('reports.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest.admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    });

    Route::middleware('admin.auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/laporan', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/{report}', [AdminReportController::class, 'show'])->name('reports.show');
        Route::patch('/laporan/{report}/status', [AdminReportController::class, 'updateStatus'])->name('reports.status');
        Route::delete('/laporan/{report}', [AdminReportController::class, 'destroy'])->name('reports.destroy');
    });
});
