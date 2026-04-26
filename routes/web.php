<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PhotoController;
use Illuminate\Support\Facades\Route;

// ─── Admin Auth (tidak butuh login) ──────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    // ─── Admin Protected (wajib login) ───────────────────────────────
    Route::middleware('admin.auth')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Foto
        Route::resource('photos', PhotoController::class);
        Route::patch('photos/{photo}/toggle-publish', [PhotoController::class, 'togglePublish'])
            ->name('photos.toggle-publish');

        // Kategori
        Route::resource('categories', CategoryController::class);
    });
});

// Redirect root ke admin dashboard
Route::redirect('/', '/admin/dashboard');
