<?php

use App\Http\Controllers\{
    LandingController, DashboardController, AuthController,
    TenderController, NonTenderController, RupController,
    EkatalogController, RealisasiController, ExportController
};
use App\Http\Controllers\Admin\{UserController, SettingController, SyncController};
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/tender', [TenderController::class, 'index'])->name('tender');
Route::get('/non-tender', [NonTenderController::class, 'index'])->name('nontender');
Route::get('/rup', [RupController::class, 'index'])->name('rup');
Route::get('/e-purchasing', [EkatalogController::class, 'index'])->name('ekatalog');
Route::get('/realisasi', [RealisasiController::class, 'index'])->name('realisasi');

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated routes (require login for export)
Route::middleware('auth')->group(function () {
    Route::get('/export/pdf/{type}', [ExportController::class, 'exportPdf'])->name('export.pdf');
    Route::get('/export/excel/{type}', [ExportController::class, 'exportExcel'])->name('export.excel');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

    Route::get('/sync', [SyncController::class, 'index'])->name('sync');
    Route::post('/sync', [SyncController::class, 'sync'])->name('sync.run');
});
