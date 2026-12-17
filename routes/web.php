<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\AtletController;
use App\Http\Controllers\Admin\PelatihController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ItemController;

// Coach Controllers
use App\Http\Controllers\Coach\AthleteController as CoachAthleteController;
use App\Http\Controllers\Coach\ReportController as CoachReportController;

// Athlete Controllers
use App\Http\Controllers\Athlete\ScoringController as AthleteScoringController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (auth()->check()) {
        $role = auth()->user()->role ?? '';
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        if (in_array($role, ['coach', 'pelatih'])) {
            return redirect()->route('coach.dashboard');
        }
        return redirect()->route('athlete.dashboard');
    }

    return redirect()->route('login');
})->name('landing');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Routes (Authenticated Users)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Fokus 2A: Input Scoring Atlet
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:atlet,athlete'])->prefix('athlete')->name('athlete.')->group(function () {
        Route::get('/dashboard', [AthleteScoringController::class, 'index'])->name('dashboard');
        Route::get('/scoring', function () {
            return redirect()->route('athlete.dashboard');
        })->name('scoring.index');
        Route::get('/scoring/create', [AthleteScoringController::class, 'create'])->name('scoring.create');
        Route::post('/scoring', [AthleteScoringController::class, 'store'])->name('scoring.store');
    });

    /*
    |--------------------------------------------------------------------------
    | Fokus 2B: Pemantauan Perkembangan per Atlet oleh Coach
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:coach,pelatih'])->prefix('coach')->name('coach.')->group(function () {
        Route::get('/dashboard', [CoachAthleteController::class, 'index'])->name('dashboard');
        Route::get('/athletes', [CoachAthleteController::class, 'index'])->name('athletes.index');
        Route::get('/athletes/{id}', [CoachAthleteController::class, 'show'])->name('athletes.show');
        Route::put('/athletes/{id}/update-technical', [CoachAthleteController::class, 'updateTechnical'])->name('athletes.updateTechnical');

        // Laporan Scoring Atlet & Ekspor Excel Per Divisi
        Route::get('/reports', [CoachReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [CoachReportController::class, 'exportExcel'])->name('reports.export');
    });

    /*
    |--------------------------------------------------------------------------
    | Fokus 1 & 3 + Fokus 2C (Dashboard Ringkas): Admin
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Fokus 1: Administrasi Data Atlet, Pelatih & Akun
        Route::resource('atlet', AtletController::class);
        Route::get('/atlet/{id}/download-berkas', [AtletController::class, 'downloadBerkas'])->name('atlet.download-berkas');
        Route::get('/atlet/export/excel', [AtletController::class, 'exportExcel'])->name('atlet.export-excel');

        Route::resource('pelatih', PelatihController::class);
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

        // Fokus 3: Inventaris Aset Panahan
        Route::get('/peralatan', [ItemController::class, 'index'])->name('peralatan.index');
        Route::get('/peralatan/generate-code', [ItemController::class, 'generateCode'])->name('peralatan.generate-code');
        Route::post('/peralatan/store', [ItemController::class, 'store'])->name('peralatan.store');
        Route::put('/peralatan/{id}', [ItemController::class, 'update'])->name('peralatan.update');
        Route::delete('/peralatan/{id}', [ItemController::class, 'destroy'])->name('peralatan.destroy');

        // Cetak Stiker Kode Inventaris
        Route::get('/peralatan/stiker/cetak', [ItemController::class, 'printStickers'])->name('peralatan.stiker.cetak');
        Route::get('/peralatan/{id}/stiker', [ItemController::class, 'printStickerItem'])->name('peralatan.stiker.item');
    });
});