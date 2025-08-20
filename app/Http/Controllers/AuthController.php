<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{   

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required','string','max:100'],
            'email'    => ['required','email','max:150','unique:users,email'],
            'password' => ['required', Password::min(8)->mixedCase()->numbers()],
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return ResponseHelper::success(
            ['user' => $user->only(['id','name','email'])],
            'Registered',
            201
        );
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required','string'],
            'device'   => ['sometimes','string','max:60'],
        ]);

        $user = User::where('email', $validated['email'])->first();
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return ResponseHelper::error('Invalid credentials', 401);
        }

        // Optional: satu sesi per user
        // $user->tokens()->delete();

        $ttlMinutes = $this->ttlMinutes();           // baca dari config/env, fallback 60
        $expiresAt  = now()->addMinutes($ttlMinutes);

        // Sanctum v3+: argumen ke-3 = expiresAt
        $plainText = $user->createToken(
            $validated['device'] ?? $this->guessDeviceName($request->userAgent()),
            ['*'],
            $expiresAt
        )->plainTextToken;

        return ResponseHelper::success([
            'access_token' => $plainText,
            'token_type'   => 'bearer',
            'expires_in'   => max(now()->diffInSeconds($expiresAt, false), 0), // detik
            'user'         => $user->only(['id','name','email']),
        ], 'Logged in');
    }

    public function refresh(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        $ttlMinutes = $this->ttlMinutes();
        $expiresAt  = now()->addMinutes($ttlMinutes);

        $plainText = $request->user()->createToken(
            $this->guessDeviceName($request->userAgent()),
            ['*'],
            $expiresAt
        )->plainTextToken;

        return ResponseHelper::success([
            'access_token' => $plainText,
            'token_type'   => 'bearer',
            'expires_in'   => max(now()->diffInSeconds($expiresAt, false), 0),
            'user'         => $request->user()->only(['id','name','email']),
        ], 'Token refreshed');
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();
        return ResponseHelper::success(null, 'Logged out');
    }

    // === Cek status token yang sedang dipakai ===
    public function tokenInfo(Request $request)
    {
        $t = $request->user()?->currentAccessToken();
        if (!$t) return ResponseHelper::error('Unauthenticated', 401);

        $seconds = $t->expires_at ? now()->diffInSeconds($t->expires_at, false) : null;

        return ResponseHelper::success([
            'token_id'     => $t->id,
            'device'       => $t->name, // nama token = "device"
            'last_used_at' => $t->last_used_at?->toIso8601String(),
            'expires_at'   => $t->expires_at?->toIso8601String(),
            'expires_in'   => is_null($seconds) ? null : max($seconds, 0),
            'is_expired'   => $t->expires_at ? $t->expires_at->isPast() : false,
        ], 'Token info');
    }

    // === Daftar semua sesi/device user (opsional) ===
    public function tokens(Request $request)
    {
        $tokens = $request->user()->tokens()
            ->orderByDesc('last_used_at')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn($t) => [
                'id'           => $t->id,
                'device'       => $t->name,
                'created_at'   => $t->created_at?->toIso8601String(),
                'last_used_at' => $t->last_used_at?->toIso8601String(),
                'expires_at'   => $t->expires_at?->toIso8601String(),
                'is_expired'   => $t->expires_at ? $t->expires_at->isPast() : false,
            ]);

        return ResponseHelper::success(['tokens' => $tokens], 'Active tokens');
    }

    // === Revoke 1 token by id (opsional) ===
    public function revoke(Request $request, int $id)
    {
        $token = $request->user()->tokens()->where('id', $id)->first();
        if (!$token) return ResponseHelper::error('Token not found', 404);

        $token->delete();
        return ResponseHelper::success(null, 'Token revoked');
    }

    // === Revoke semua kecuali yang sedang dipakai (opsional) ===
    public function revokeOthers(Request $request)
    {
        $currentId = $request->user()->currentAccessToken()?->id;
        $request->user()->tokens()
            ->when($currentId, fn($q) => $q->where('id', '!=', $currentId))
            ->delete();

        return ResponseHelper::success(null, 'Other tokens revoked');
    }

    // ---------- helpers ----------
    private function ttlMinutes(): int
    {
        $ttl = (int) config('sanctum.expiration', 60);
        return $ttl > 0 ? $ttl : 60; // fallback 60 bila null/<=0
    }

    private function guessDeviceName(?string $ua): string
    {
        $ua = strtolower((string) $ua);
        return match (true) {
            str_contains($ua, 'postman')   => 'Postman',
            str_contains($ua, 'okhttp')    => 'Android',
            str_contains($ua, 'android')   => 'Android',
            str_contains($ua, 'iphone')    => 'iPhone',
            str_contains($ua, 'ipad')      => 'iPad',
            str_contains($ua, 'windows')   => 'Windows',
            str_contains($ua, 'macintosh') => 'macOS',
            str_contains($ua, 'linux')     => 'Linux',
            default                        => 'api-token',
        };
    }
}
