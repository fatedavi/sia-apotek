<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Permission;
use App\Models\PriceLevel;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductCost;
use App\Models\ProductGroup;
use App\Models\ProductUnit;
use App\Models\Role;
use App\Models\StockBatch;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\Warehouse;
use Database\Seeders\AuthSeeder;
use Database\Seeders\MasterDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

final class MasterDataApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['owner@apotek.test', 'manager@apotek.test', 'kasir@apotek.test'] as $email) {
            RateLimiter::clear('auth.login:'.sha1('127.0.0.1|'.$email));
        }
    }

    public function test_owner_can_crud_every_master_entity(): void
    {
        $this->seed(AuthSeeder::class);
        $token = $this->loginToken('owner@apotek.test');
        $branchId = Branch::query()->where('code', 'PUSAT')->value('id');

        $payloads = [
            'product-categories' => ['code' => 'T-CAT', 'name' => 'Kategori Uji'],
            'product-groups' => ['code' => 'T-GRP', 'name' => 'Golongan Uji', 'regulation_class' => 'free', 'requires_prescription' => false],
            'units' => ['code' => 'T-UNIT', 'name' => 'Satuan Uji'],
            'price-levels' => ['code' => 'T-LVL', 'name' => 'Tingkat Uji', 'is_default' => false],
            'payment-methods' => ['code' => 'T-PAY', 'name' => 'Pembayaran Uji', 'method_type' => 'cash'],
            'suppliers' => ['code' => 'T-SUP', 'name' => 'Supplier Uji'],
            'customers' => ['code' => 'T-CUST', 'name' => 'Pelanggan Uji', 'phone' => '081200000000'],
            'doctors' => ['code' => 'T-DR', 'name' => 'dr. Uji'],
            'pharmacists' => ['name' => 'apt. Uji', 'sipa_number' => 'SIPA-T'],
            'warehouses' => ['branch_id' => $branchId, 'code' => 'T-WH', 'name' => 'Gudang Uji', 'warehouse_type' => 'sales'],
        ];

        foreach ($payloads as $slug => $payload) {
            $created = $this->withToken($token)->postJson('/api/'.$slug, $payload)
                ->assertCreated()->json('data');
            $id = $created['id'];

            $this->withToken($token)->getJson('/api/'.$slug)
                ->assertOk()->assertJsonFragment(['id' => $id]);
            $this->withToken($token)->getJson('/api/'.$slug.'/'.$id)
                ->assertOk()->assertJsonPath('data.id', $id);

            $updated = $payload;
            $updated['name'] = ($payload['name'] ?? 'Uji').' Diubah';
            $this->withToken($token)->putJson('/api/'.$slug.'/'.$id, $updated)
                ->assertOk()->assertJsonPath('data.name', $updated['name']);

            $this->withToken($token)->deleteJson('/api/'.$slug.'/'.$id)
                ->assertNoContent();
        }
    }

    public function test_master_validation_and_in_use_conflict(): void
    {
        $this->seed(AuthSeeder::class);
        $this->seed(MasterDataSeeder::class);
        $token = $this->loginToken('owner@apotek.test');

        $this->withToken($token)->postJson('/api/units', ['code' => 'TABLET', 'name' => 'Duplikat'])
            ->assertUnprocessable()->assertJsonPath('code', 'validation_failed');

        $group = ProductGroup::query()->where('code', 'BEBAS')->firstOrFail();

        $this->withToken($token)->deleteJson('/api/product-groups/'.$group->id)
            ->assertConflict()->assertJsonPath('code', 'in_use');
    }

    public function test_tenant_isolation_and_manager_branch_scope_on_master_data(): void
    {
        $this->seed(AuthSeeder::class);
        $this->seed(MasterDataSeeder::class);

        $otherTenant = Tenant::query()->create(['code' => 'LAIN', 'name' => 'Apotek Lain']);
        $foreignCategory = ProductCategory::query()->create([
            'tenant_id' => $otherTenant->id,
            'code' => 'ASING',
            'name' => 'Kategori Asing',
        ]);

        $ownerToken = $this->loginToken('owner@apotek.test');
        $this->withToken($ownerToken)->getJson('/api/product-categories/'.$foreignCategory->id)
            ->assertNotFound()->assertJsonPath('code', 'not_found');

        $otherBranch = Branch::query()->where('code', 'CABANG-1')->firstOrFail();
        $managerToken = $this->loginToken('manager@apotek.test');
        $this->withToken($managerToken)->getJson('/api/warehouses?branch_id='.$otherBranch->id)
            ->assertOk()->assertJsonCount(0, 'data');
        $this->withToken($managerToken)->postJson('/api/warehouses', [
            'branch_id' => $otherBranch->id,
            'code' => 'WH-ASING',
            'name' => 'Gudang Cabang Lain',
            'warehouse_type' => 'sales',
        ])->assertForbidden()->assertJsonPath('code', 'forbidden');
    }

    public function test_product_requires_single_base_unit_and_manages_prices(): void
    {
        $this->seed(AuthSeeder::class);
        $this->seed(MasterDataSeeder::class);
        $token = $this->loginToken('owner@apotek.test');

        $baseUnit = Unit::query()->where('code', 'TABLET')->firstOrFail();
        $stripUnit = Unit::query()->where('code', 'STRIP')->firstOrFail();
        $group = ProductGroup::query()->where('code', 'BEBAS')->firstOrFail();
        $level = PriceLevel::query()->where('code', 'UMUM')->firstOrFail();
        $branchId = Branch::query()->where('code', 'PUSAT')->value('id');

        $basePayload = [
            'code' => 'OBT-UJI',
            'name' => 'Obat Uji',
            'generic_name' => 'Uji',
            'product_group_id' => $group->id,
            'base_unit_id' => $baseUnit->id,
            'product_type' => 'drug',
            'min_stock_base' => 10,
            'is_taxable' => false,
            'is_active' => true,
            'units' => [
                [
                    'unit_id' => $stripUnit->id,
                    'conversion_to_base' => 10,
                    'prices' => [['price_level_id' => $level->id, 'price' => 12000]],
                ],
            ],
        ];

        $this->withToken($token)->postJson('/api/products', $basePayload)
            ->assertUnprocessable()->assertJsonPath('code', 'validation_failed');

        $basePayload['units'][] = [
            'unit_id' => $baseUnit->id,
            'conversion_to_base' => 1,
            'barcode' => '8999999000001',
            'is_default_sale' => true,
            'prices' => [['price_level_id' => $level->id, 'price' => 1500]],
        ];

        $product = $this->withToken($token)->postJson('/api/products', $basePayload)
            ->assertCreated()->json('data');

        $this->assertSame('OBT-UJI', $product['code']);
        $this->assertCount(2, $product['units']);

        $unitId = collect($product['units'])->firstWhere('unit_id', $baseUnit->id)['id'];
        ProductCost::query()->create([
            'tenant_id' => $group->tenant_id,
            'branch_id' => $branchId,
            'product_id' => $product['id'],
            'avg_cost_per_base' => 2000,
            'last_cost_per_base' => 2000,
        ]);

        $response = $this->withToken($token)
            ->withHeader('X-Branch-Id', (string) $branchId)
            ->putJson('/api/product-units/'.$unitId.'/prices', [
                'prices' => [['price_level_id' => $level->id, 'price' => 1000]],
            ])
            ->assertOk();

        $response->assertJsonPath('data.warnings.0.code', 'below_cost');
        $response->assertJsonPath('data.warnings.0.cost_per_unit', '2000.00');

        $this->assertDatabaseHas('activity_logs', [
            'tenant_id' => $group->tenant_id,
            'event' => 'price_changed',
            'subject_id' => $unitId,
        ]);

        // Manager memiliki product_prices.update; cabut products.view_cost untuk
        // memastikan cost_per_unit tidak bocor ke user tanpa izin tersebut.
        $managerRole = Role::query()->where('name', 'manager')->firstOrFail();
        $viewCost = Permission::query()->where('name', 'products.view_cost')->firstOrFail();
        $managerRole->permissions()->detach($viewCost->id);

        $managerToken = $this->loginToken('manager@apotek.test');
        $managerResponse = $this->withToken($managerToken)
            ->withHeader('X-Branch-Id', (string) $branchId)
            ->putJson('/api/product-units/'.$unitId.'/prices', [
                'prices' => [['price_level_id' => $level->id, 'price' => 900]],
            ])
            ->assertOk();
        $managerResponse->assertJsonPath('data.warnings.0.cost_per_unit', null);
    }

    public function test_product_lookup_and_below_min_require_branch_context(): void
    {
        $this->seed(AuthSeeder::class);
        $this->seed(MasterDataSeeder::class);
        $token = $this->loginToken('kasir@apotek.test');
        $branchId = Branch::query()->where('code', 'PUSAT')->value('id');

        $this->withToken($token)->getJson('/api/products/lookup?q=Paracetamol')
            ->assertUnprocessable()->assertJsonPath('code', 'validation_failed');

        $this->withToken($token)->withHeader('X-Branch-Id', (string) $branchId)
            ->getJson('/api/products/lookup?barcode=8991000000001')
            ->assertOk()
            ->assertJsonPath('data.0.code', 'OBT-0001')
            ->assertJsonPath('data.0.matched_product_unit_id', ProductUnit::query()->where('barcode', '8991000000001')->value('id'));

        $this->withoutHeader('X-Branch-Id');
        $this->withToken($this->loginToken('owner@apotek.test'))
            ->getJson('/api/products?below_min=1')
            ->assertUnprocessable()->assertJsonPath('code', 'validation_failed');

        $warehouse = Warehouse::query()->where('code', 'GUDANG-UTAMA')->firstOrFail();
        $product = Product::query()->where('code', 'OBT-0001')->firstOrFail();
        StockBatch::query()->where('product_id', $product->id)->update(['qty_on_hand' => 1]);

        $this->withToken($this->loginToken('owner@apotek.test'))
            ->withHeader('X-Branch-Id', (string) $warehouse->branch_id)
            ->getJson('/api/products?below_min=1')
            ->assertOk()
            ->assertJsonFragment(['code' => 'OBT-0001', 'stock_total_base' => '1.0000']);
    }

    private function loginToken(string $email): string
    {
        $response = $this->postJson('/api/auth/login', [
            'tenant_code' => 'demo',
            'email' => $email,
            'password' => 'password',
            'device_name' => 'phpunit-device',
        ])->assertOk();

        // Guard Sanctum di-cache di satu instance aplikasi; bersihkan agar
        // pergantian token dalam satu test tidak memakai user dari token lama.
        $this->app['auth']->forgetGuards();

        return (string) $response->json('data.token');
    }
}
