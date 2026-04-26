<?php

namespace App\Providers;

use App\Http\Middleware\AdminAuthenticate;
use App\Http\Middleware\SecurityHeaders;
use App\Models\Photo;
use App\Observers\PhotoObserver;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Daftarkan observer foto (auto-log, auto-slug)
        Photo::observe(PhotoObserver::class);

        // Daftarkan alias middleware untuk admin auth
        // Letakkan ini di bootstrap/app.php jika Laravel 11
    }
}
