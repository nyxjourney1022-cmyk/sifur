
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin'          => \App\Http\Middleware\AdminMiddleware::class,
            'email.verified' => \App\Http\Middleware\EnsureEmailIsVerified::class,
        ]);
        // Terapkan ke semua request web yang sudah login
        $middleware->appendToGroup('web', \App\Http\Middleware\EnsureEmailIsVerified::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
