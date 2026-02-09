<?php

use Illuminate\Http\Request;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => \App\Http\Middleware\ValidateAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
    // Tangkap error jika URL tidak ditemukan
    $exceptions->render(function (NotFoundHttpException $e, Request $request) {
        if ($request->is('api/*')) { // Jika request diawali dengan api/
            return response()->json([
                'status'  => 'error',
                'message' => 'Halaman tidak ditemukan',
            ], 404);
        }
    });
    })->create();
