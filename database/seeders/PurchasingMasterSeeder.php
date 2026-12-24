<?php

namespace Database\Seeders;

use App\Models\Manufacturer;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductUnit;
use App\Models\Supplier;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Data master minimal untuk modul purchasing pada tenant `demo` (AuthSeeder),
 * sehingga login sebagai owner@apotek.test bisa langsung memakai /pembelian/faktur.
 *
 * Idempoten: firstOrCreate + backfill kolom yang masih kosong pada row lama.
 * Tidak membuat transaksi pembelian; transaksi dibuat lewat API oleh user.
 */
class PurchasingMasterSeeder extends Seeder
{
    private const TENANT_CODE = 'demo';

    private const OWNER_EMAIL = 'owner@apotek.test';

    public function run(): void
    {
        $tenant = Tenant::query()->where('code', self::TENANT_CODE)->first();

        if ($tenant === null) {
            throw new RuntimeException('Tenant demo belum ada. Jalankan AuthSeeder terlebih dahulu.');
        }

        $owner = User::query()
            ->where('tenant_id', $tenant->id)
            ->where('email', self::OWNER_EMAIL)
            ->first();
        $actorId = $owner?->id;

        $branch = $tenant->branches()
            ->where('is_main', true)
            ->first()
            ?? $tenant->branches()->orderBy('id')->first();

        if ($branch === null) {
            throw new RuntimeException('Cabang tenant demo belum ada. Jalankan AuthSeeder terlebih dahulu.');
        }

        // PKP 11% agar contoh perhitungan DPP/PPN pada modul purchasing dapat diuji.
        $tenant->update([
            'is_pkp' => true,
            'vat_rate_pct' => '11.0000',
            'status' => 'active',
        ]);

        $supplier = Supplier::query()->firstOrCreate(
            ['tenant_id' => $tenant->id, 'code' => 'SUP-DEMO-1'],
            [
                'name' => 'Supplier Demo',
                'supplier_type' => 'pbf',
                'payment_term_days' => 14,
                'is_active' => true,
                'created_by' => $actorId,
            ],
        );
        if ($supplier->payment_term_days === null || ! $supplier->is_active) {
            $supplier->update(['payment_term_days' => 14, 'is_active' => true]);
        }

        $warehouse = Warehouse::query()->firstOrCreate(
            ['tenant_id' => $tenant->id, 'branch_id' => $branch->id, 'code' => 'WH-PUSAT'],
            [
                'name' => 'Gudang Utama',
                'warehouse_type' => 'sales',
                'is_default_sales' => true,
                'created_by' => $actorId,
            ],
        );

        $category = ProductCategory::query()->firstOrCreate(
            ['tenant_id' => $tenant->id, 'code' => 'OBT'],
            ['name' => 'Obat', 'created_by' => $actorId],
        );

        $unit = Unit::query()->firstOrCreate(
            ['tenant_id' => $tenant->id, 'code' => 'BOX'],
            ['name' => 'Box', 'created_by' => $actorId],
        );

        $manufacturer = Manufacturer::query()->firstOrCreate(
            ['tenant_id' => $tenant->id, 'code' => 'MFR-DEMO-1'],
            ['name' => 'Pabrik Demo', 'is_active' => true, 'created_by' => $actorId],
        );

        $product = Product::query()->firstOrCreate(
            ['tenant_id' => $tenant->id, 'code' => 'P-DEMO-001'],
            [
                'name' => 'Paracetamol 500mg',
                'product_category_id' => $category->id,
                'base_unit_id' => $unit->id,
                'manufacturer_id' => $manufacturer->id,
                'product_type' => 'drug',
                'min_stock_base' => 0,
                'is_taxable' => true,
                'is_active' => true,
                'created_by' => $actorId,
            ],
        );
        if ($product->manufacturer_id === null || ! $product->is_taxable || ! $product->is_active) {
            $product->update([
                'manufacturer_id' => $manufacturer->id,
                'is_taxable' => true,
                'is_active' => true,
            ]);
        }

        $productUnit = ProductUnit::query()->firstOrCreate(
            ['tenant_id' => $tenant->id, 'product_id' => $product->id, 'unit_id' => $unit->id],
            [
                'conversion_to_base' => 10,
                'is_default_sale' => true,
                'is_default_purchase' => true,
                'created_by' => $actorId,
            ],
        );

        $this->command?->info(json_encode([
            'tenant_code' => $tenant->code,
            'email' => self::OWNER_EMAIL,
            'password' => 'password',
            'branch_id' => $branch->id,
            'supplier_id' => $supplier->id,
            'warehouse_id' => $warehouse->id,
            'product_id' => $product->id,
            'manufacturer_id' => $manufacturer->id,
            'product_unit_id' => $productUnit->id,
        ], JSON_PRETTY_PRINT));
    }
}
