<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Fase 2 Routes
Route::view('/profil/sejarah', 'pages.sejarah');
Route::view('/infografis', 'pages.infografis');
Route::view('/kabar-desa', 'pages.kabar_desa');
Route::view('/transparansi', 'pages.transparansi');
Route::view('/kontak', 'pages.kontak');

// Fase 3: Admin Routes
Route::get('/admin/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login');
Route::post('/admin/login', [\App\Http\Controllers\AuthController::class, 'authenticate']);
Route::post('/admin/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
});
