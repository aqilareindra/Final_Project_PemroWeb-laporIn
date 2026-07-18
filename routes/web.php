<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Admin\AdminDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

Route::middleware('auth')->group(function () {

    Route::get('/lapor', [ReportController::class, 'create'])
        ->name('reports.create');

    Route::post('/lapor', [ReportController::class, 'store'])
        ->name('reports.store');

    Route::get('/laporan-saya', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/laporan-saya/{report}', [ReportController::class, 'show'])
        ->name('reports.show');

    Route::get('/laporan-saya/{report}/edit', [ReportController::class, 'edit'])
        ->name('reports.edit');

    Route::put('/laporan-saya/{report}', [ReportController::class, 'update'])
        ->name('reports.update');

    Route::delete('/laporan-saya/{report}', [ReportController::class, 'destroy'])
        ->name('reports.destroy');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');

        Route::get('/reports', [AdminDashboardController::class, 'reports'])
            ->name('admin.reports.index');

        Route::get('/reports/{report}', [AdminDashboardController::class, 'show'])
            ->name('admin.reports.show');
            
        Route::put('/reports/{report}', [AdminDashboardController::class, 'update'])
            ->name('admin.reports.update');
    });
