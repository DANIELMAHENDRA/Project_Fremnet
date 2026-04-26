<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\PhotoController;
use Illuminate\Support\Facades\Route;

/*
 * Semua route di sini bisa diakses publik tanpa login.
 * Rate limiting: 60 request/menit per IP.
 */

Route::middleware(['throttle:60,1'])->group(function () {

    // Foto
    Route::get('/photos', [PhotoController::class, 'index']);
    Route::get('/photos/{slug}', [PhotoController::class, 'show']);
    Route::get('/photos/{slug}/download', [PhotoController::class, 'download']);

    // Kategori
    Route::get('/categories', [CategoryController::class, 'index']);
});
