
<?php

// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MapController;
use App\Http\Controllers\VarietasController;
use App\Http\Controllers\DeteksiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Auth routes
Auth::routes();

// Dashboard
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Map routes
Route::get('/map', [MapController::class, 'index'])->name('map.index');

// Varietas routes  
Route::get('/varietas', [VarietasController::class, 'index'])->name('varietas.index');

// Deteksi routes
Route::get('/deteksi', [DeteksiController::class, 'index'])->name('deteksi.index');