<?php

/*
 * FILE: bootstrap/app.php
 *
 * Laravel 11 menggunakan file ini sebagai pengganti Kernel.php.
 * Daftarkan middleware alias di sini.
 */

use App\Http\Middleware\AdminAuthenticate;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Tambahkan SecurityHeaders ke semua request web
        $middleware->web(append: [
            SecurityHeaders::class,
        ]);

        // Daftarkan alias middleware
        $middleware->alias([
            'admin.auth' => AdminAuthenticate::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
