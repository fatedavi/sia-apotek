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
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

final class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        /** @var array{tenant_code: string, email: string, password: string, device_name: string} $data */
        $data = $request->validated();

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

        $expiresAt = now()->addDay();
        $newAccessToken = $user->createToken($data['device_name'], ['*'], $expiresAt);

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

        return ApiResponse::data([
            'user' => (new UserResource($user))->resolve(),
            'branch' => $user->branch === null ? null : (new BranchResource($user->branch))->resolve(),
            'tenant' => $user->tenant === null ? null : (new TenantResource($user->tenant))->resolve(),
            'role' => $user->role === null ? null : [
                'id' => $user->role->id,
                'name' => $user->role->name,
            ],
            'permissions' => $user->role?->permissions->pluck('name')->values()->all() ?? [],
        ]);
    }
}
