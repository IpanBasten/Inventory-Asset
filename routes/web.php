<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\SoController;



    /*
    |--------------------------------------------------------------------------
    | Public
    |--------------------------------------------------------------------------
    */
    Route::get('/', function () {
    return redirect()->route('login');
    });

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [SoController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Authenticated Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Asset CRUD
    |--------------------------------------------------------------------------
    */
    Route::resource('assets', AssetController::class);

    Route::get('/assets/{asset}/print', [AssetController::class, 'print'])
        ->name('assets.print');

    /*
    |--------------------------------------------------------------------------
    | SO Asset (Scan)
    |--------------------------------------------------------------------------
    */
    Route::get('/so-asset', [SoController::class, 'index'])
        ->name('so-asset.index');

    Route::post('/so-asset/process', [SoController::class, 'process'])
        ->name('so-asset.process');

    Route::post('/so-asset/store', [SoController::class, 'store'])
        ->name('so-asset.store');

    Route::post('/so-asset/preview', [SoController::class, 'preview'])
        ->name('so-asset.preview');
    // Pastikan namanya persis 'so-asset.toggle'
    Route::post('/so-asset/toggle', [SoController::class, 'toggleStatus'])->name('so-asset.toggle');

    /*
    |--------------------------------------------------------------------------
    | Report SO
    |--------------------------------------------------------------------------
    */
    Route::get('/reports', [SoController::class, 'report'])
        ->name('reports.index');

    Route::post('/reports/validate', [SoController::class, 'validateSO'])
        ->name('reports.validate');

    Route::get('/reports/export', [SoController::class, 'export'])
        ->name('reports.export');

    Route::get('/reports/pdf', [SoController::class, 'exportPdf'])
        ->name('reports.pdf');
    
    // Tambahkan ini di bawah route report lainnya
    Route::post('/reports/finalize', [SoController::class, 'finalize'])->name('reports.finalize');

    // Tambahkan di dalam group middleware auth
    Route::get('/reports/history', [SoController::class, 'historyIndex'])->name('reports.history');
    //Reprint Di History
    Route::get('/history/pdf/{period_name}', [SoController::class, 'reprintPdf'])->name('history.pdf');
    Route::get('/history/csv/{period_name}', [SoController::class, 'reprintCsv'])->name('history.csv');
    //Delete Log
    Route::delete('/reports/history/{id}', [SoController::class, 'destroyHistory'])->name('reports.history.destroy');

    /*
    |--------------------------------------------------------------------------
    | Users Management (Inside SoController)
    |--------------------------------------------------------------------------
    */
    Route::get('/users', [SoController::class, 'userIndex'])->name('users.index');
    Route::get('/users/create', [SoController::class, 'userCreate'])->name('users.create');
    Route::post('/users/store', [SoController::class, 'userStore'])->name('users.store');
    Route::get('/users/{id}/edit', [SoController::class, 'userEdit'])->name('users.edit');
    Route::patch('/users/{id}', [SoController::class, 'userUpdate'])->name('users.update');
    Route::delete('/reports/history/{id}', [SoController::class, 'destroyHistory'])->name('reports.history.destroy');

    //Import Excel
    Route::post('/assets/import', [AssetController::class, 'import'])->name('assets.import');
});


require __DIR__.'/auth.php';
