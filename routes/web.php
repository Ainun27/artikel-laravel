<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\KategoriController;
use App\Models\Artikel;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (USER UMUM)
|--------------------------------------------------------------------------
*/
Route::get('/', [ArtikelController::class, 'home'])->name('home');

Route::get('/artikel/{id}', [ArtikelController::class, 'detail'])
    ->name('artikel.detail');

/*
|--------------------------------------------------------------------------
| AUTH (ADMIN ONLY)
|--------------------------------------------------------------------------
*/
Route::get('/auth/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/auth/login', [AuthController::class, 'login']);

Route::post('/auth/logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (TERPROTEKSI)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('artikels', ArtikelController::class);

    Route::resource('kategoris', KategoriController::class);

});
