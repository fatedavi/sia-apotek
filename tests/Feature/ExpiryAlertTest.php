<?php

namespace Tests\Feature;

use App\Jobs\SendExpiryAlerts;
use App\Models\Branch;
use App\Models\Manufacturer;
use App\Models\Pharmacist;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\StockBatch;
use App\Models\StorageLocation;
use App\Models\Supplier;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use App\Models\Warehouse;
use App\Support\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExpiryAlertTest extends TestCase
{
    use RefreshDatabase;

    public function test_expiry_alerts_are_scoped_to_the_tenant_and_not_duplicated(): void
    {
        config(['sia.expiry.days' => 90]);

        [$tenantA, $userA] = $this->fixture('A', now()->addDays(10)->toDateString());
        [$tenantB, $userB] = $this->fixture('B', now()->addDays(10)->toDateString());

        SendExpiryAlerts::dispatchSync($tenantA->id);

        $this->assertDatabaseHas('notifications', [
            'tenant_id' => $tenantA->id,
            'notifiable_id' => $userA->id,
        ]);
        $this->assertDatabaseMissing('notifications', [
            'tenant_id' => $tenantB->id,
            'notifiable_id' => $userB->id,
        ]);

        $payload = json_decode(
            (string) DB::table('notifications')->where('tenant_id', $tenantA->id)->value('data'),
            true,
        );

        $this->assertSame(1, $payload['expiring_count']);
        $this->assertNull(app(TenantContext::class)->id());

        SendExpiryAlerts::dispatchSync($tenantA->id);

        $this->assertSame(
            1,
            DB::table('notifications')->where('tenant_id', $tenantA->id)->count(),
        );
    }

    public function test_batches_outside_the_threshold_do_not_create_notifications(): void
    {
        config(['sia.expiry.days' => 30]);

        [$tenant] = $this->fixture('C', now()->addDays(90)->toDateString());

        SendExpiryAlerts::dispatchSync($tenant->id);

        $this->assertSame(
            0,
            DB::table('notifications')->where('tenant_id', $tenant->id)->count(),
        );
    }

    /**
     * @return array{0: Tenant, 1: User}
     */
    private function fixture(string $suffix, string $expiryDate): array
    {
        $tenant = Tenant::forceCreate([
            'code' => 'T-'.$suffix,
            'name' => 'Tenant '.$suffix,
            'npwp' => '00.000.000.0-000.000',
            'is_pkp' => true,
            'vat_rate_pct' => 11,
            'status' => 'active',
            'timezone' => 'Asia/Jakarta',
            'settings' => [],
        ]);

        $pharmacist = Pharmacist::forceCreate([
            'tenant_id' => $tenant->id,
            'name' => 'Pharmacist '.$suffix,
            'sipa_number' => 'SIPA-'.$suffix,
            'str_number' => 'STR-'.$suffix,
        ]);

        $branch = Branch::forceCreate([
            'tenant_id' => $tenant->id,
            'code' => 'BR-'.$suffix,
            'name' => 'Branch '.$suffix,
            'address' => 'Jl. Test',
            'license_number' => 'LIC-'.$suffix,
            'pharmacist_in_charge_id' => $pharmacist->id,
            'is_main' => true,
        ]);

        $user = User::forceCreate([
            'tenant_id' => $tenant->id,
            'branch_id' => $branch->id,
            'pharmacist_id' => $pharmacist->id,
            'name' => 'User '.$suffix,
            'email' => 'user-'.strtolower($suffix).'@example.com',
            'email_verified_at' => now(),
            'password' => 'password',
            'is_active' => true,
        ]);

        $categoryId = $tenant->id * 1000;

        DB::table('product_categories')->insert([
            'id' => $categoryId,
            'tenant_id' => $tenant->id,
            'parent_id' => $categoryId,
            'code' => 'CAT-'.$suffix,
            'name' => 'Category '.$suffix,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $group = ProductGroup::forceCreate([
            'tenant_id' => $tenant->id,
            'code' => 'GRP-'.$suffix,
            'name' => 'Group '.$suffix,
            'regulation_class' => 'free',
            'requires_prescription' => false,
            'requires_special_order' => false,
            'requires_special_report' => false,
        ]);

        $manufacturer = Manufacturer::forceCreate([
            'tenant_id' => $tenant->id,
            'code' => 'MFR-'.$suffix,
            'name' => 'Manufacturer '.$suffix,
            'phone' => '021000000',
        ]);

        $unit = Unit::forceCreate([
            'tenant_id' => $tenant->id,
            'code' => 'UNIT-'.$suffix,
            'name' => 'Unit '.$suffix,
        ]);

        $product = Product::forceCreate([
            'tenant_id' => $tenant->id,
            'branch_id' => $branch->id,
            'code' => 'PRD-'.$suffix,
            'barcode' => 'BAR-'.$suffix,
            'name' => 'Product '.$suffix,
            'generic_name' => 'Generic '.$suffix,
            'product_category_id' => $categoryId,
            'product_group_id' => $group->id,
            'manufacturer_id' => $manufacturer->id,
            'base_unit_id' => $unit->id,
            'product_type' => 'drug',
            'min_stock_base' => 1,
            'is_taxable' => true,
            'is_active' => true,
        ]);

        $warehouse = Warehouse::forceCreate([
            'tenant_id' => $tenant->id,
            'branch_id' => $branch->id,
            'code' => 'WH-'.$suffix,
            'name' => 'Warehouse '.$suffix,
            'warehouse_type' => 'sales',
            'is_default_sales' => true,
        ]);

        $location = StorageLocation::forceCreate([
            'tenant_id' => $tenant->id,
            'branch_id' => $branch->id,
            'warehouse_id' => $warehouse->id,
            'code' => 'LOC-'.$suffix,
            'name' => 'Location '.$suffix,
        ]);

        $supplier = Supplier::forceCreate([
            'tenant_id' => $tenant->id,
            'branch_id' => $branch->id,
            'code' => 'SUP-'.$suffix,
            'name' => 'Supplier '.$suffix,
            'supplier_type' => 'pbf',
            'license_number' => 'SL-'.$suffix,
            'npwp' => '00.000.000.0-000.000',
            'payment_term_days' => 30,
            'is_active' => true,
        ]);

        StockBatch::forceCreate([
            'tenant_id' => $tenant->id,
            'branch_id' => $branch->id,
            'warehouse_id' => $warehouse->id,
            'storage_location_id' => $location->id,
            'product_id' => $product->id,
            'batch_number' => 'BATCH-'.$suffix,
            'expiry_date' => $expiryDate,
            'qty_on_hand' => 10,
            'cost_per_base' => 1000,
            'supplier_id' => $supplier->id,
            'source_type' => 'opening',
            'source_id' => 1,
            'is_consignment' => false,
            'status' => 'available',
        ]);

        return [$tenant, $user];
    }
}
