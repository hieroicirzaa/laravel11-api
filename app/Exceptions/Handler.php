<?php

namespace App\Exceptions;

use Throwable;
use App\Helpers\ResponseHelper;
use Illuminate\Database\QueryException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Foundation\Exceptions\Handler as BaseHandler;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

class Handler extends BaseHandler
{
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            // tempat logging kalau perlu
        });
    }

    public static function registerTo(Exceptions $exceptions): void
    {
        // Semua request /api/* dirender JSON walau tanpa header Accept
        $exceptions->shouldRenderJsonWhen(
            fn ($request) => $request->is('api/*') || $request->expectsJson()
        );

        // === Mapping standar → format ResponseHelper ===
        $exceptions->render(
            fn (ValidationException $e)
                => ResponseHelper::error('Validation error', 422, $e->errors())
        );

        $exceptions->render(
            fn (AuthenticationException $e)
                => ResponseHelper::error('Unauthenticated', 401)
        );

        $exceptions->render(
            fn (AuthorizationException $e)
                => ResponseHelper::error('Forbidden', 403)
        );

        $exceptions->render(
            fn (ModelNotFoundException $e)
                => ResponseHelper::error('Resource not found', 404)
        );

        $exceptions->render(
            fn (NotFoundHttpException $e)
                => ResponseHelper::error('Endpoint not found', 404)
        );

        $exceptions->render(
            fn (MethodNotAllowedHttpException $e)
                => ResponseHelper::error('Method not allowed', 405)
        );

        $exceptions->render(
            fn (ThrottleRequestsException $e)
                => ResponseHelper::error('Too many requests', 429)
        );

        $exceptions->render(function (QueryException $e) {
            $msg = config('app.debug') ? $e->getMessage() : 'Database error';
            return ResponseHelper::error($msg, 500);
        });

        // Fallback 500 untuk error lain di API
        $exceptions->render(function (Throwable $e, $request) {
            if ($request->is('api/*')) {
                $debug = config('app.debug') ? [
                    'exception' => class_basename($e),
                    'message'   => $e->getMessage(),
                    'file'      => $e->getFile() . ':' . $e->getLine(),
                ] : [];
                return ResponseHelper::error('Server error', 500, $debug);
            }
        });
    }

    // Jaga-jaga jalur bawaan Laravel yang memanggil ini:
    protected function invalidJson($request, ValidationException $exception)
    {
        return ResponseHelper::error('Validation error', 422, $exception->errors());
    }

    protected function unauthenticated($request, AuthenticationException $exception)
    {
        return ResponseHelper::error('Unauthenticated', 401);
    }
}
