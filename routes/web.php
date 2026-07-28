<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $latest_posts = \App\Models\Post::where('status', 'published')
                     ->orderBy('published_at', 'desc')
                     ->take(3)
                     ->get();
    return view('welcome', compact('latest_posts'));
});

// Fase 2 & 3: Public Routes
Route::get('/profil/sejarah', [\App\Http\Controllers\PageController::class, 'sejarah'])->name('sejarah');
Route::get('/infografis', [\App\Http\Controllers\PageController::class, 'infografis'])->name('infografis');
Route::get('/kabar-desa', [\App\Http\Controllers\PageController::class, 'kabarDesa'])->name('kabar_desa');
Route::get('/transparansi', [\App\Http\Controllers\PageController::class, 'transparansi'])->name('transparansi');
Route::get('/kontak', [\App\Http\Controllers\PageController::class, 'kontak'])->name('kontak');

// Fase 3: Admin Routes
Route::get('/admin/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login');
Route::post('/admin/login', [\App\Http\Controllers\AuthController::class, 'authenticate']);
Route::post('/admin/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('posts', \App\Http\Controllers\Admin\PostController::class);
    Route::resource('statistics', \App\Http\Controllers\Admin\StatisticController::class)->only(['index', 'store']);
    Route::resource('gallery', \App\Http\Controllers\Admin\GalleryController::class);
});
