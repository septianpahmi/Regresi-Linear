<?php

use App\Http\Controllers\CoordinatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandController;
use App\Http\Controllers\MapsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegresiController;
use Illuminate\Support\Facades\Route;


Route::middleware('web')->group(function () {
    Route::get('/', [MapsController::class, 'index']);
    Route::get('/locations', [MapsController::class, 'getLocations']);
    Route::post('/predict-location', [MapsController::class, 'predictFromCoordinates']);
    Route::post('/location-detail', [MapsController::class, 'locationDetail']);
    Route::get('/filtered-locations', [MapsController::class, 'filteredLocations']);
    Route::post('/prediksi-harga', [MapsController::class, 'prediksiHarga']);
    Route::post('/hitung-harga', [MapsController::class, 'hitungHarga']);
});
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/data-tanah', [LandController::class, 'index'])->name('data-tanah');
    Route::get('/data-tanah/delete/{id}', [LandController::class, 'delete'])->name('datatanah.delete');
    Route::post('/data-tanah/store', [LandController::class, 'store'])->name('datatanah.store');
    Route::post('/data-tanah/update/{id}', [LandController::class, 'update'])->name('datatanah.update');

    Route::get('/data-tanah/detail/{id}', [LandController::class, 'ground'])->name('ground');
    Route::get('/data-tanah/detail/delete/{id}', [LandController::class, 'groundDelete'])->name('ground.delete');
    Route::post('/data-tanah/detail/store/{id}', [LandController::class, 'groundStore'])->name('ground.store');
    Route::post('/data-tanah/detail/import', [CoordinatController::class, 'importCsv'])->name('ground.import');

    Route::get('/prediksi', [RegresiController::class, 'index'])->name('prediksi');
    Route::post('/prediksi/calculate', [RegresiController::class, 'calculate'])->name('calculate');
});

require __DIR__ . '/auth.php';
