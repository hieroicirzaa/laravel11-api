<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BlockSwaggerIfDisabled
{
    public function handle(Request $request, Closure $next)
    {
        // Toggle dari .env; default: aktif di non-production
        $enabled = filter_var(env('SWAGGER_ENABLED', app()->environment() !== 'production'), FILTER_VALIDATE_BOOL);

        if (!$enabled) {
            // Tutup akses kalau dimatikan
            abort(404);
        }

        return $next($request);
    }
}
