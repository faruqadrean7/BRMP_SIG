<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\VarietasController;
use App\Http\Controllers\DeteksiController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Geographic API routes
Route::prefix('geo')->group(function () {
    Route::get('/provinsi', [ApiController::class, 'getProvinsi']);
    Route::get('/kabupaten/{provinsiId}', [ApiController::class, 'getKabupaten']);
    Route::get('/kecamatan/{kabupatenId}', [ApiController::class, 'getKecamatan']);
    Route::get('/kecamatan', [ApiController::class, 'getAllKecamatan']);
});

// Map API routes
Route::prefix('map')->group(function () {
    Route::get('/search', [MapController::class, 'searchLocation']);
    Route::get('/kecamatan/{id}', [MapController::class, 'getKecamatanDetail']);
});

// Varietas API routes
Route::prefix('varietas')->group(function () {
    Route::get('/search', [VarietasController::class, 'search']);
    Route::get('/{komoditas}/{id}', [VarietasController::class, 'detail']);
});

// Deteksi API routes
Route::prefix('deteksi')->group(function () {
    Route::get('/gejala', [DeteksiController::class, 'getGejala']);
    Route::post('/diagnosa', [DeteksiController::class, 'diagnosa']);
    Route::get('/tanaman', [DeteksiController::class, 'getTanaman']);
    
    // Protected routes (require authentication)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/laporan', [DeteksiController::class, 'submitLaporan']);
    });
});