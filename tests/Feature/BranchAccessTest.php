<?php

namespace Tests\Feature;

use App\Models\Branch;
use Database\Seeders\AuthSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

final class BranchAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['owner@apotek.test', 'manager@apotek.test'] as $email) {
            RateLimiter::clear('auth.login:'.sha1('127.0.0.1|'.$email));
        }

        Route::middleware(['auth:sanctum', 'active', 'branch:required'])
            ->get('/__testing/branch', fn (Request $request) => response()->json([
                'data' => ['branch_id' => $request->attributes->get('branch_id')],
            ]));
    }

    public function test_branch_bound_endpoint_requires_x_branch_id_header(): void
    {
        $this->seed(AuthSeeder::class);

        $this->withToken($this->loginToken('manager@apotek.test'))
            ->getJson('/__testing/branch')
            ->assertUnprocessable()
            ->assertJsonPath('code', 'validation_failed');
    }

    public function test_manager_can_use_only_own_branch_header(): void
    {
        $this->seed(AuthSeeder::class);

        $main = Branch::query()->where('code', 'PUSAT')->firstOrFail();
        $other = Branch::query()->where('code', 'CABANG-1')->firstOrFail();
        $token = $this->loginToken('manager@apotek.test');

        $this->withToken($token)
            ->withHeader('X-Branch-Id', (string) $main->id)
            ->getJson('/__testing/branch')
            ->assertOk()
            ->assertJsonPath('data.branch_id', $main->id);

        $this->withToken($token)
            ->withHeader('X-Branch-Id', (string) $other->id)
            ->getJson('/__testing/branch')
            ->assertNotFound()
            ->assertJsonPath('code', 'not_found');
    }

    public function test_owner_can_use_any_branch_of_the_tenant(): void
    {
        $this->seed(AuthSeeder::class);

        $other = Branch::query()->where('code', 'CABANG-1')->firstOrFail();

        $this->withToken($this->loginToken('owner@apotek.test'))
            ->withHeader('X-Branch-Id', (string) $other->id)
            ->getJson('/__testing/branch')
            ->assertOk()
            ->assertJsonPath('data.branch_id', $other->id);
    }

    public function test_optional_header_validation_also_rejects_other_branch_for_manager(): void
    {
        $this->seed(AuthSeeder::class);

        $other = Branch::query()->where('code', 'CABANG-1')->firstOrFail();

        $this->withToken($this->loginToken('manager@apotek.test'))
            ->withHeader('X-Branch-Id', (string) $other->id)
            ->getJson('/api/auth/me')
            ->assertNotFound()
            ->assertJsonPath('code', 'not_found');
    }

    public function test_manager_sees_only_own_branch_and_users(): void
    {
        $this->seed(AuthSeeder::class);

        $main = Branch::query()->where('code', 'PUSAT')->firstOrFail();
        $other = Branch::query()->where('code', 'CABANG-1')->firstOrFail();
        $token = $this->loginToken('manager@apotek.test');

        $this->withToken($token)->getJson('/api/branches')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $main->id);

        $this->withToken($token)->getJson('/api/branches/'.$other->id)
            ->assertNotFound()
            ->assertJsonPath('code', 'not_found');

        $this->withToken($token)->getJson('/api/users')
            ->assertOk()
            ->assertJsonPath('data.0.branch_id', $main->id);
    }

    private function loginToken(string $email): string
    {
        $response = $this->postJson('/api/auth/login', [
            'tenant_code' => 'demo',
            'email' => $email,
            'password' => 'password',
            'device_name' => 'phpunit-device',
        ])->assertOk();

        return (string) $response->json('data.token');
    }
}
