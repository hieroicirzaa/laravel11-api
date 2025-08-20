<?php

use App\Exceptions\Handler;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// ==== MIDDLEWARE KAMU ====
use App\Http\Middleware\ForceJsonResponse;
use App\Http\Middleware\BlockSwaggerIfDisabled;       // <-- buat: php artisan make:middleware BlockSwaggerIfDisabled
use App\Http\Middleware\RejectExpiredSanctumToken;    // <-- OPSIONAL: kalau mau pesan "Token expired"

// ==== (OPSIONAL) kalau pakai Sanctum cookie-based SPA ====
// use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // 1) GLOBAL middleware (selalu jalan di semua request)
        $middleware->append(ForceJsonResponse::class);

        // 2) ALIAS middleware (dipanggil di routes / config lain dengan nama pendek)
        $middleware->alias([
            'block.swagger'  => BlockSwaggerIfDisabled::class,    // untuk proteksi UI Swagger via config/l5-swagger.php
            'reject.expired' => RejectExpiredSanctumToken::class, // OPSIONAL: cek token Sanctum expired lebih dulu
        ]);

        // 3) TAMBAH ke GROUP "api" (urutannya setelah bawaan group)
        // throttling standar "api" biar semua endpoint API kena rate limit dasar
        $middleware->appendToGroup('api', [
            'throttle:api',
        ]);

        // OPSIONAL: kalau pakai Sanctum cookie-based SPA (bukan bearer token),
        // tambahkan middleware stateful ke grup api:
        // $middleware->prependToGroup('api', [
        //     EnsureFrontendRequestsAreStateful::class,
        // ]);

        // Kamu juga bisa menambahkan ke grup "web" jika perlu:
        // $middleware->appendToGroup('web', [
        //     \Illuminate\Session\Middleware\StartSession::class,
        // ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        Handler::registerTo($exceptions);
    })
    ->create();
