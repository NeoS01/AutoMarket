<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AutoController;
use App\Http\Controllers\Admin\ReporteController;

// Rutas públicas
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::post('/auto/{id}/interaccion', [PublicController::class, 'registrarInteraccion'])->name('auto.interaccion');

// Rutas de autenticación
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Rutas del panel administrativo (protegidas)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('autos', AutoController::class);
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes');
});
