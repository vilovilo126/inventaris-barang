<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/barang');
});

// ROUTE LOGIN (breeze)
require __DIR__.'/auth.php';

// ROUTE SETELAH LOGIN
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

    // Barang
    Route::resource('barang', BarangController::class);

    // Kategori
    Route::resource('kategori', KategoriController::class);

});