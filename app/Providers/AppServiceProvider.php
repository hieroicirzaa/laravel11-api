<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Rate limit default untuk semua route API yang memakai 'throttle:api'
        RateLimiter::for('api', function ($request) {
            // 60 request / menit per user atau per IP
            $key = $request->user()?->id ?? $request->ip();
            return [ Limit::perMinute(60)->by($key) ];
        });

        // Rate limit khusus login (kalau route-mu pakai throttle:login)
        RateLimiter::for('login', function ($request) {
            $email = (string) $request->input('email');
            return [ Limit::perMinute(5)->by($email.'|'.$request->ip()) ];
        });
    }
}
