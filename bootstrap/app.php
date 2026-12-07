<?php

use App\Http\Middleware\VerificarRolCliente;
use App\Http\Middleware\VerificarRolConsultor;
use App\Http\Middleware\VerificarRolOperativo;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->redirectTo(
            guests: '/login',
            users: function (Request $request) {
                if ($request->user()?->rol === 'CLIENTE') {
                    return '/mi-cuenta';
                }
                if ($request->user()?->rol === 'COLABORADOR') {
                    return '/panel/colaborador';
                }

                return '/panel';
            }
        );
        $middleware->alias([
            'rol.consultor' => VerificarRolConsultor::class,
            'rol.operativo' => VerificarRolOperativo::class,
            'rol.cliente' => VerificarRolCliente::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            'productos/*/like',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
