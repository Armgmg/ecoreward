<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\Admin;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // ✅ Middleware untuk API (Sanctum)
        $middleware->api(prepend: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);

        // ✅ Middleware alias (Laravel 11 way)
        $middleware->alias([
            'verified' => \App\Http\Middleware\EnsureEmailIsVerified::class,
            'admin' => Admin::class,
            'api.token' => \App\Http\Middleware\ValidateApiToken::class,
        ]);

        // ✅ Trust Proxies (Required for Railway/Heroku HTTPS)
        $middleware->trustProxies(at: '*');


    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
