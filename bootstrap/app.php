<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'auth.apikey' => \App\Modulos\Autenticacion\Presentacion\Middleware\ValidarApiKeyMiddleware::class,
            'auth.permisos' => \App\Modulos\Autenticacion\Presentacion\Middleware\ValidarPermisosMiddleware::class,
            'auditoria' => \App\Modulos\Auditoria\Presentacion\Middleware\AuditoriaMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
