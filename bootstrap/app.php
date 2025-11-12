<?php
// bootstrap/app.php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckRole;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Register custom middleware aliases
        $middleware->alias([
            'role' => CheckRole::class,
        ]);

        // Optional: Register middleware for specific groups
        // $middleware->web(append: [
        //     \App\Http\Middleware\CheckRole::class,
        // ]);

        // Optional: Set priority for middleware execution
        // $middleware->priority([
        //     \Illuminate\Session\Middleware\StartSession::class,
        //     \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        //     \App\Http\Middleware\Authenticate::class,
        //     \App\Http\Middleware\CheckRole::class,
        // ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Custom exception handling (optional)
        // $exceptions->render(function (NotFoundHttpException $e, Request $request) {
        //     if ($request->is('api/*')) {
        //         return response()->json([
        //             'message' => 'Record not found.'
        //         ], 404);
        //     }
        // });
    })->create();
