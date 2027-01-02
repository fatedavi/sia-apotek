<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Doctor;
use App\Models\PaymentMethod;
use App\Models\Pharmacist;
use App\Models\PriceLevel;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductGroup;
use App\Models\ProductPrice;
use App\Models\ProductUnit;
use App\Models\StockBatch;
use App\Models\Supplier;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::query()->where('code', 'demo')->first();
        if ($tenant === null) {
            return;
        }

        $tenantId = $tenant->id;
        $mainBranch = Branch::query()->where('tenant_id', $tenantId)->where('is_main', true)->first()
            ?? Branch::query()->where('tenant_id', $tenantId)->orderBy('id')->first();

        $categories = [];
        foreach (['ANALGESIK' => 'Analgesik', 'ANTIBIOTIK' => 'Antibiotik', 'SSP' => 'Sistem Saraf Pusat', 'VITAMIN' => 'Vitamin & Suplemen'] as $code => $name) {
            $categories[$code] = ProductCategory::query()->firstOrCreate(
                ['tenant_id' => $tenantId, 'code' => $code],
                ['name' => $name],
            );
        }

        $groups = [];
        foreach ([
            'BEBAS' => ['Obat Bebas', 'free', false],
            'BEBAS_TERBATAS' => ['Obat Bebas Terbatas', 'limited_free', false],
            'KERAS' => ['Obat Keras', 'hard', true],
            'NARKOTIKA' => ['Narkotika', 'narcotic', true],
            'PSIKOTROPIKA' => ['Psikotropika', 'psychotropic', true],
        ] as $code => [$name, $regulation, $prescription]) {
            $groups[$code] = ProductGroup::query()->firstOrCreate(
                ['tenant_id' => $tenantId, 'code' => $code],
                ['name' => $name, 'regulation_class' => $regulation, 'requires_prescription' => $prescription],
            );
        }

        $units = [];
        foreach (['TABLET' => 'Tablet', 'STRIP' => 'Strip', 'BOX' => 'Box', 'DUS' => 'Dus', 'KAPSUL' => 'Kapsul', 'BOTOL' => 'Botol'] as $code => $name) {
            $units[$code] = Unit::query()->firstOrCreate(
                ['tenant_id' => $tenantId, 'code' => $code],
                ['name' => $name],
            );
        }

        $priceLevels = [];
        foreach ([
            'UMUM' => ['Umum', true],
            'MEMBER' => ['Member', false],
            'RESEP' => ['Resep', false],
            'INSTANSI' => ['Instansi', false],
        ] as $code => [$name, $isDefault]) {
            $priceLevels[$code] = PriceLevel::query()->firstOrCreate(
                ['tenant_id' => $tenantId, 'code' => $code],
                ['name' => $name, 'is_default' => $isDefault],
            );
        }

        foreach ([
            ['CASH', 'Tunai', 'cash'],
            ['BANK', 'Transfer Bank', 'bank'],
            ['QRIS', 'QRIS', 'digital'],
        ] as [$code, $name, $type]) {
            PaymentMethod::query()->firstOrCreate(
                ['tenant_id' => $tenantId, 'code' => $code],
                ['name' => $name, 'method_type' => $type, 'fee_pct' => 0],
            );
        }

        Supplier::query()->firstOrCreate(
            ['tenant_id' => $tenantId, 'code' => 'PBF-DEMO'],
            ['name' => 'PT Satu Farma Distribusi', 'supplier_type' => 'pbf', 'payment_term_days' => 30, 'is_active' => true],
        );

        $memberLevel = $priceLevels['MEMBER'];
        Customer::query()->firstOrCreate(
            ['tenant_id' => $tenantId, 'code' => 'CUST-001'],
            [
                'name' => 'Ny. Sri Wahyuni',
                'price_level_id' => $memberLevel->id,
                'phone' => '081234567890',
                'birth_date' => '1982-05-14',
                'allergy_notes' => 'Alergi terhadap penisilin.',
            ],
        );
        Customer::query()->firstOrCreate(
            ['tenant_id' => $tenantId, 'code' => 'CUST-002'],
            ['name' => 'Tn. Budi Santoso', 'phone' => '081298765432'],
        );

        Doctor::query()->firstOrCreate(
            ['tenant_id' => $tenantId, 'code' => 'DR-001'],
            ['name' => 'dr. Andi Pratama', 'license_number' => 'SIP-12345', 'specialty' => 'Umum'],
        );

        Pharmacist::query()->firstOrCreate(
            ['tenant_id' => $tenantId, 'name' => 'apt. Ratna Kusuma'],
            ['sipa_number' => 'SIPA-DEMO-002', 'str_number' => 'STR-DEMO-002'],
        );

        $warehouse = null;
        if ($mainBranch !== null) {
            $warehouse = Warehouse::query()->firstOrCreate(
                ['tenant_id' => $tenantId, 'branch_id' => $mainBranch->id, 'code' => 'GUDANG-UTAMA'],
                ['name' => 'Gudang Penjualan Utama', 'warehouse_type' => 'sales', 'is_default_sales' => true],
            );
        }

        $this->seedProducts($tenantId, $categories, $groups, $units, $priceLevels);

        if ($warehouse !== null) {
            $this->seedStock($tenantId, $warehouse);
        }
    }

    /** @param array<string, ProductCategory> $categories @param array<string, ProductGroup> $groups @param array<string, Unit> $units @param array<string, PriceLevel> $priceLevels */
    private function seedProducts(int $tenantId, array $categories, array $groups, array $units, array $priceLevels): void
    {
        $products = [
            [
                'code' => 'OBT-0001',
                'name' => 'Paracetamol 500mg Tablet',
                'generic_name' => 'Paracetamol',
                'category' => 'ANALGESIK',
                'group' => 'BEBAS',
                'base_unit' => 'TABLET',
                'rack' => 'A-01',
                'units' => [
                    ['unit' => 'TABLET', 'conversion' => 1, 'barcode' => '8991000000001', 'prices' => ['UMUM' => 1500, 'MEMBER' => 1400, 'RESEP' => 1500, 'INSTANSI' => 1300]],
                    ['unit' => 'STRIP', 'conversion' => 10, 'barcode' => '8991000000018', 'prices' => ['UMUM' => 14000, 'MEMBER' => 13000, 'RESEP' => 14000, 'INSTANSI' => 12500]],
                    ['unit' => 'BOX', 'conversion' => 100, 'barcode' => '8991000000025', 'prices' => ['UMUM' => 135000, 'MEMBER' => 128000, 'RESEP' => 135000, 'INSTANSI' => 120000]],
                ],
            ],
            [
                'code' => 'OBT-0002',
                'name' => 'Amoxicillin 500mg Kapsul',
                'generic_name' => 'Amoxicillin',
                'category' => 'ANTIBIOTIK',
                'group' => 'KERAS',
                'base_unit' => 'KAPSUL',
                'rack' => 'B-03',
                'units' => [
                    ['unit' => 'KAPSUL', 'conversion' => 1, 'barcode' => '8992000000008', 'prices' => ['UMUM' => 3200, 'MEMBER' => 3000, 'RESEP' => 3200, 'INSTANSI' => 2900]],
                    ['unit' => 'BOX', 'conversion' => 20, 'barcode' => '8992000000015', 'prices' => ['UMUM' => 60000, 'MEMBER' => 57000, 'RESEP' => 60000, 'INSTANSI' => 55000]],
                ],
            ],
            [
                'code' => 'OBT-0003',
                'name' => 'Bronex Tablet',
                'generic_name' => 'Bronchodilator',
                'category' => 'SSP',
                'group' => 'KERAS',
                'base_unit' => 'TABLET',
                'rack' => 'C-02',
                'units' => [
                    ['unit' => 'TABLET', 'conversion' => 1, 'barcode' => '8993000000007', 'prices' => ['UMUM' => 2000, 'MEMBER' => 1900, 'RESEP' => 2000, 'INSTANSI' => 1800]],
                    ['unit' => 'BOX', 'conversion' => 15, 'barcode' => '8993000000014', 'prices' => ['UMUM' => 30000, 'MEMBER' => 28500, 'RESEP' => 30000, 'INSTANSI' => 27000]],
                    ['unit' => 'DUS', 'conversion' => 135, 'barcode' => '8993000000021', 'prices' => ['UMUM' => 270000, 'MEMBER' => 256000, 'RESEP' => 270000, 'INSTANSI' => 245000]],
                ],
            ],
            [
                'code' => 'OBT-0004',
                'name' => 'Alprazolam 0,5mg Tablet',
                'generic_name' => 'Alprazolam',
                'category' => 'SSP',
                'group' => 'PSIKOTROPIKA',
                'base_unit' => 'TABLET',
                'rack' => 'L-01',
                'units' => [
                    ['unit' => 'TABLET', 'conversion' => 1, 'barcode' => '8994000000006', 'prices' => ['UMUM' => 6800, 'MEMBER' => 6500, 'RESEP' => 6800, 'INSTANSI' => 6200]],
                    ['unit' => 'STRIP', 'conversion' => 10, 'barcode' => '8994000000013', 'prices' => ['UMUM' => 65000, 'MEMBER' => 62000, 'RESEP' => 65000, 'INSTANSI' => 60000]],
                ],
            ],
            [
                'code' => 'OBT-0005',
                'name' => 'Codeine 10mg Tablet',
                'generic_name' => 'Codeine',
                'category' => 'ANALGESIK',
                'group' => 'NARKOTIKA',
                'base_unit' => 'TABLET',
                'rack' => 'L-02',
                'units' => [
                    ['unit' => 'TABLET', 'conversion' => 1, 'barcode' => '8995000000005', 'prices' => ['UMUM' => 9500, 'MEMBER' => 9200, 'RESEP' => 9500, 'INSTANSI' => 9000]],
                ],
            ],
            [
                'code' => 'OBT-0006',
                'name' => 'Vitamin C 1000mg Tablet',
                'generic_name' => 'Ascorbic Acid',
                'category' => 'VITAMIN',
                'group' => 'BEBAS_TERBATAS',
                'base_unit' => 'TABLET',
                'rack' => 'D-01',
                'units' => [
                    ['unit' => 'TABLET', 'conversion' => 1, 'barcode' => '8996000000004', 'prices' => ['UMUM' => 2500, 'MEMBER' => 2300, 'RESEP' => 2500, 'INSTANSI' => 2200]],
                    ['unit' => 'BOTOL', 'conversion' => 30, 'barcode' => '8996000000011', 'prices' => ['UMUM' => 72000, 'MEMBER' => 68000, 'RESEP' => 72000, 'INSTANSI' => 65000]],
                ],
            ],
        ];

        foreach ($products as $item) {
            $product = Product::query()->firstOrCreate(
                ['tenant_id' => $tenantId, 'code' => $item['code']],
                [
                    'name' => $item['name'],
                    'generic_name' => $item['generic_name'],
                    'product_category_id' => $categories[$item['category']]->id,
                    'product_group_id' => $groups[$item['group']]->id,
                    'base_unit_id' => $units[$item['base_unit']]->id,
                    'product_type' => 'drug',
                    'rack_location' => $item['rack'],
                    'min_stock_base' => 30,
                    'is_taxable' => false,
                    'is_active' => true,
                ],
            );

            $isFirst = true;
            foreach ($item['units'] as $row) {
                $productUnit = ProductUnit::query()->firstOrCreate(
                    ['tenant_id' => $tenantId, 'product_id' => $product->id, 'unit_id' => $units[$row['unit']]->id],
                    [
                        'conversion_to_base' => $row['conversion'],
                        'barcode' => $row['barcode'],
                        'is_default_sale' => $isFirst,
                        'is_default_purchase' => ! $isFirst,
                    ],
                );
                $isFirst = false;

                foreach ($row['prices'] as $levelCode => $price) {
                    ProductPrice::query()->firstOrCreate(
                        ['tenant_id' => $tenantId, 'product_unit_id' => $productUnit->id, 'price_level_id' => $priceLevels[$levelCode]->id],
                        ['price' => $price],
                    );
                }
            }
        }
    }

    private function seedStock(int $tenantId, Warehouse $warehouse): void
    {
        $batches = [
            ['OBT-0001', 'BATCH-PAR-01', '2027-12-31', 240],
            ['OBT-0002', 'BATCH-AMX-01', '2027-08-31', 12],
            ['OBT-0003', 'BATCH-BRX-01', '2027-06-30', 180],
            ['OBT-0004', 'BATCH-ALP-01', '2027-10-31', 18],
            ['OBT-0005', 'BATCH-COD-01', '2027-05-31', 45],
            ['OBT-0006', 'BATCH-VTC-01', '2027-11-30', 90],
        ];

        foreach ($batches as [$code, $batchNumber, $expiryDate, $qty]) {
            $product = Product::query()->where('tenant_id', $tenantId)->where('code', $code)->first();
            if ($product === null) {
                continue;
            }

            StockBatch::query()->firstOrCreate(
                ['tenant_id' => $tenantId, 'warehouse_id' => $warehouse->id, 'product_id' => $product->id, 'batch_number' => $batchNumber],
                ['branch_id' => $warehouse->branch_id, 'expiry_date' => $expiryDate, 'qty_on_hand' => $qty, 'cost_per_base' => 1000, 'status' => 'available'],
            );
        }
    }
}
