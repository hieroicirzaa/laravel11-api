<?php

use App\Exceptions\Handler;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// ==== MIDDLEWARE KAMU ====
use App\Http\Middleware\ForceJsonResponse;
use App\Http\Middleware\BlockSwaggerIfDisabled;       // <-- buat: php artisan make:middleware BlockSwaggerIfDisabled
use App\Http\Middleware\RejectExpiredSanctumToken;    // <-- OPSIONAL: kalau mau pesan "Token expired"



return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(ForceJsonResponse::class);

        $middleware->alias([
            'block.swagger'  => BlockSwaggerIfDisabled::class,    // untuk proteksi UI Swagger via config/l5-swagger.php
            'reject.expired' => RejectExpiredSanctumToken::class, // OPSIONAL: cek token Sanctum expired lebih dulu
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        Handler::registerTo($exceptions);
    })
    ->create();
