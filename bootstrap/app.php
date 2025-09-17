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
    ->withMiddleware(function (Middleware $middleware): void {
         $middleware->alias([
        'role' => \App\Http\Middleware\RoleMiddleware::class,
        'sous_role' => \App\Http\Middleware\SousRoleMiddleware::class,
        'validated' => \App\Http\Middleware\CheckIfValidated::class,
    ]);
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
