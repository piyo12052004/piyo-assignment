<?php

use App\Http\Controllers\LayersController;
use App\Http\Controllers\LayupsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

// default code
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

// assignment candidat

Route::middleware(['auth', 'verified'])->group(function () {
    // modul suppliers
    Route::prefix('suppliers')->name('suppliers.')->group(function () {
        Route::get('/', [SupplierController::class, 'index'])->name('index');
        Route::post('/store', [SupplierController::class, 'store'])->name('store');
        Route::put('/{id}', [SupplierController::class, 'update'])->name('update');
        Route::delete('/{id}', [SupplierController::class, 'delete'])->name('delete');
        // export
        Route::get('/all/export', [SupplierController::class, 'export_all'])->name('export_all');
        Route::get('/{supplier}/export', [SupplierController::class, 'export'])->name('export');
    });

    // modul layups
    Route::prefix('layups')->name('layups.')->group(function () {
        Route::get('/', [LayupsController::class, 'index'])->name('index');
        Route::get('/{id}', [LayupsController::class, 'show'])->name('show');
        Route::get('/excel/{id}', [LayupsController::class, 'excel'])->name('excel');
        Route::post('/store', [LayupsController::class, 'store'])->name('store');
        Route::put('/{id}', [LayupsController::class, 'update'])->name('update');
        Route::delete('/{id}', [LayupsController::class, 'delete'])->name('delete');

        Route::post('/import', [LayupsController::class, 'import'])->name('import');
        Route::post('/import/analyze', [LayupsController::class, 'analyze'])->name('analyze');

        Route::post('/overwrite', [LayupsController::class, 'overwrite'])->name('overwrite');
    });

    // modul layers
    Route::prefix('layers')->name('layers.')->group(function () {
        Route::get('/', [LayersController::class, 'index'])->name('index');
        Route::get('/{id}', [LayersController::class, 'show'])->name('show');
        Route::post('/store', [LayersController::class, 'store'])->name('store');
        Route::put('/{id}', [LayersController::class, 'update'])->name('update');
        Route::delete('/{id}', [LayersController::class, 'delete'])->name('delete');
    });

});

require __DIR__ . '/auth.php';
