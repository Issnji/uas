<?php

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
        // Percayai proxy hosting (Vercel/Hostinger) agar URL terbaca https
        $middleware->trustProxies(at: '*');

        // BAB 7 & 9: daftarkan alias middleware role
        $middleware->alias([
            'isAdmin' => \App\Http\Middleware\IsAdmin::class,
            'isBuyer' => \App\Http\Middleware\IsBuyer::class,
        ]);

        // Tamu yang membuka halaman wajib-login diarahkan ke /login,
        // user yang sudah login dan membuka /login diarahkan ke beranda
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
