<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\AuthSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

final class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['owner@apotek.test', 'manager@apotek.test', 'apoteker@apotek.test', 'kasir@apotek.test'] as $email) {
            RateLimiter::clear('auth.login:'.sha1('127.0.0.1|'.$email));
        }
    }

    public function test_login_returns_bearer_token_with_twenty_four_hour_expiry(): void
    {
        $this->seed(AuthSeeder::class);

        $response = $this->postJson('/api/auth/login', [
            'tenant_code' => 'demo',
            'email' => 'owner@apotek.test',
            'password' => 'password',
            'device_name' => 'phpunit-device',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonStructure(['data' => ['token', 'token_type', 'expires_at']]);

        $expiresAt = Carbon::parse($response->json('data.expires_at'));
        $this->assertEqualsWithDelta(now()->addDay()->timestamp, $expiresAt->timestamp, 60);

        $this->assertDatabaseHas('personal_access_tokens', ['name' => 'phpunit-device']);
    }

    public function test_login_rejects_unknown_tenant(): void
    {
        $this->seed(AuthSeeder::class);

        $this->postJson('/api/auth/login', [
            'tenant_code' => 'tidak-ada',
            'email' => 'owner@apotek.test',
            'password' => 'password',
            'device_name' => 'phpunit-device',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('code', 'validation_failed')
            ->assertJsonValidationErrors('tenant_code');
    }

    public function test_login_rejects_wrong_password(): void
    {
        $this->seed(AuthSeeder::class);

        $this->postJson('/api/auth/login', [
            'tenant_code' => 'demo',
            'email' => 'owner@apotek.test',
            'password' => 'salah',
            'device_name' => 'phpunit-device',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('code', 'validation_failed')
            ->assertJsonValidationErrors('email');
    }

    public function test_login_rejects_inactive_user(): void
    {
        $this->seed(AuthSeeder::class);

        /** @var User $user */
        $user = User::query()->where('email', 'kasir@apotek.test')->firstOrFail();
        $user->is_active = false;
        $user->save();

        $this->postJson('/api/auth/login', [
            'tenant_code' => 'demo',
            'email' => 'kasir@apotek.test',
            'password' => 'password',
            'device_name' => 'phpunit-device',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('code', 'validation_failed')
            ->assertJsonValidationErrors('email');
    }

    public function test_login_is_rate_limited_per_ip_and_email(): void
    {
        $this->seed(AuthSeeder::class);

        $payload = [
            'tenant_code' => 'demo',
            'email' => 'brute@apotek.test',
            'password' => 'salah',
            'device_name' => 'phpunit-device',
        ];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/api/auth/login', $payload)->assertUnprocessable();
        }

        $this->postJson('/api/auth/login', $payload)
            ->assertStatus(429)
            ->assertJsonPath('code', 'too_many_requests')
            ->assertJsonStructure(['code', 'message', 'retry_after'])
            ->assertHeader('Retry-After');
    }

    public function test_logout_revokes_only_the_current_token(): void
    {
        $this->seed(AuthSeeder::class);

        $tokenA = $this->loginToken('owner@apotek.test', 'device-a');
        $tokenB = $this->loginToken('owner@apotek.test', 'device-b');

        $this->assertDatabaseCount('personal_access_tokens', 2);
        $this->withToken($tokenA)->postJson('/api/auth/logout')->assertNoContent();
        $this->assertDatabaseCount('personal_access_tokens', 1);

        // Guard Sanctum meng-cache user antar-request dalam satu aplikasi test.
        Auth::forgetGuards();
        $this->withToken($tokenA)->getJson('/api/auth/me')
            ->assertUnauthorized()
            ->assertJsonPath('code', 'unauthenticated');

        Auth::forgetGuards();
        $this->withToken($tokenB)->getJson('/api/auth/me')->assertOk();
    }

    public function test_expired_token_is_unauthenticated(): void
    {
        $this->seed(AuthSeeder::class);

        /** @var User $user */
        $user = User::query()->where('email', 'owner@apotek.test')->firstOrFail();
        $token = $user->createToken('expired', ['*'], now()->subMinute())->plainTextToken;

        $this->withToken($token)->getJson('/api/auth/me')
            ->assertUnauthorized()
            ->assertJsonPath('code', 'unauthenticated');
    }

    public function test_me_returns_contract_shape_with_main_branch_for_owner(): void
    {
        $this->seed(AuthSeeder::class);

        $response = $this->withToken($this->loginToken('owner@apotek.test'))
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('data.user.email', 'owner@apotek.test')
            ->assertJsonPath('data.branch.code', 'PUSAT')
            ->assertJsonPath('data.tenant.code', 'demo')
            ->assertJsonPath('data.role.name', 'owner');

        $permissions = $response->json('data.permissions');
        $this->assertContains('tenant.view', $permissions);
        $this->assertSame($permissions, collect($permissions)->sort()->values()->all());
    }

    public function test_me_returns_own_branch_and_scoped_permissions_for_manager(): void
    {
        $this->seed(AuthSeeder::class);

        $response = $this->withToken($this->loginToken('manager@apotek.test'))
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('data.branch.code', 'PUSAT')
            ->assertJsonPath('data.role.name', 'manager');

        $permissions = $response->json('data.permissions');
        $this->assertContains('users.create', $permissions);
        $this->assertNotContains('tenant.update', $permissions);
        $this->assertNotContains('roles.create', $permissions);
    }

    private function loginToken(string $email, string $deviceName = 'phpunit-device'): string
    {
        $response = $this->postJson('/api/auth/login', [
            'tenant_code' => 'demo',
            'email' => $email,
            'password' => 'password',
            'device_name' => $deviceName,
        ])->assertOk();

        return (string) $response->json('data.token');
    }
}
