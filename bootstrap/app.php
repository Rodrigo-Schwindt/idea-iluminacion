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
        //
        $middleware->alias([

            'superadmin' => \App\Http\Middleware\superadmin::class,
            'checkcliente' => \App\Http\Middleware\CheckCliente::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, $request) {
            return back()->withErrors([
                'upload' => 'El archivo supera el tamaño máximo permitido (50 MB).',
            ])->with('error', 'El archivo supera el tamaño máximo permitido (50 MB).');
        });
    })->create();
