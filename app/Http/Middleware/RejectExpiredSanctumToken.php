<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use App\Helpers\ResponseHelper;

class RejectExpiredSanctumToken
{
    public function handle(Request $request, Closure $next)
    {
        // Cek bearer token mentah dari header
        $plain = $request->bearerToken();
        if ($plain) {
            // Sanctum menyimpan hash SHA-256 dari token
            $hashed = hash('sha256', $plain);
            $pat = PersonalAccessToken::where('token', $hashed)->first();

            // Jika token ada dan punya expires_at serta sudah lewat → balas 401 "Token expired"
            if ($pat && $pat->expires_at && $pat->expires_at->isPast()) {
                return ResponseHelper::error('Token expired', 401);
            }
        }

        // Selain kasus di atas, biarkan lanjut ke auth:sanctum (yang akan handle invalid/missing token)
        return $next($request);
    }
}
