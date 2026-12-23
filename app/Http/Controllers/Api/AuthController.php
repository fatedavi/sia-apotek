<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Resources\BranchResource;
use App\Http\Resources\TenantResource;
use App\Http\Resources\UserResource;
use App\Models\Tenant;
use App\Models\User;
use App\Support\ApiResponse;
use App\Support\AuthBranchContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class AuthController extends Controller
{
    private const LOGIN_ATTEMPTS = 5;

    private const LOGIN_DECAY_SECONDS = 60;

    public function login(LoginRequest $request): JsonResponse
    {
        /** @var array{tenant_code: string, email: string, password: string, device_name: string} $data */
        $data = $request->validated();

        $throttleKey = $this->throttleKey($request, $data['email']);

        if (RateLimiter::tooManyAttempts($throttleKey, self::LOGIN_ATTEMPTS)) {
            $retryAfter = RateLimiter::availableIn($throttleKey);

            return ApiResponse::error(
                'too_many_requests',
                'Terlalu banyak percobaan login. Coba lagi nanti.',
                429,
                ['retry_after' => $retryAfter],
            )->header('Retry-After', (string) $retryAfter);
        }

        RateLimiter::hit($throttleKey, self::LOGIN_DECAY_SECONDS);

        $tenant = Tenant::query()->where('code', $data['tenant_code'])->first();

        if ($tenant === null) {
            throw ValidationException::withMessages([
                'tenant_code' => ['Kode tenant tidak ditemukan.'],
            ]);
        }

        /** @var User|null $user */
        $user = User::query()
            ->where('tenant_id', $tenant->id)
            ->where('email', $data['email'])
            ->first();

        if ($user === null || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau kata sandi salah.'],
            ]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Akun ini tidak aktif.'],
            ]);
        }

        $ttlMinutes = max(1, (int) (config('sanctum.expiration') ?: 1440));
        $expiresAt = now()->addMinutes($ttlMinutes);
        $newAccessToken = $user->createToken($data['device_name'], ['*'], $expiresAt);

        RateLimiter::clear($throttleKey);

        return ApiResponse::data([
            'token' => $newAccessToken->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $newAccessToken->accessToken->expires_at?->toISOString(),
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()?->currentAccessToken()?->delete();

        return ApiResponse::noContent();
    }

    public function me(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $user->loadMissing(['branch', 'tenant', 'role.permissions']);

        $branch = AuthBranchContext::defaultBranch($user);

        return ApiResponse::data([
            'user' => (new UserResource($user))->resolve(),
            'branch' => $branch === null ? null : (new BranchResource($branch))->resolve(),
            'tenant' => $user->tenant === null ? null : (new TenantResource($user->tenant))->resolve(),
            'role' => $user->role === null ? null : [
                'id' => $user->role->id,
                'name' => $user->role->name,
            ],
            'permissions' => $user->role === null
                ? []
                : $user->role->permissions->pluck('name')->sort()->values()->all(),
        ]);
    }

    private function throttleKey(Request $request, string $email): string
    {
        return 'auth.login:'.sha1($request->ip().'|'.Str::lower($email));
    }
}
