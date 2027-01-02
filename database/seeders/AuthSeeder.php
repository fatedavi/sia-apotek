<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Permission;
use App\Models\Pharmacist;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;

class AuthSeeder extends Seeder
{
    private const TENANT_CODE = 'demo';

    private const PASSWORD = 'password';

    /** Semua permission dengan x-permission di api_contract_v1.md. */
    private const PERMISSIONS = [
        'activity_logs.view',
        'branches.create',
        'branches.delete',
        'branches.update',
        'branches.view',
        'customers.create',
        'customers.delete',
        'customers.update',
        'customers.view',
        'doctors.create',
        'doctors.delete',
        'doctors.update',
        'doctors.view',
        'payment_methods.create',
        'payment_methods.delete',
        'payment_methods.update',
        'payment_methods.view',
        'pharmacists.create',
        'pharmacists.delete',
        'pharmacists.update',
        'pharmacists.view',
        'prescriptions.create',
        'prescriptions.update',
        'prescriptions.view',
        'price_levels.create',
        'price_levels.delete',
        'price_levels.update',
        'price_levels.view',
        'product_categories.create',
        'product_categories.delete',
        'product_categories.update',
        'product_categories.view',
        'product_groups.create',
        'product_groups.delete',
        'product_groups.update',
        'product_groups.view',
        'product_prices.update',
        'products.create',
        'products.view_cost',
        'products.delete',
        'products.update',
        'products.view',
        'products.view_cost',
        'purchases.create',
        'purchases.post',
        'purchases.update',
        'purchases.view',
        'purchases.void',
        'reports.view',
        'reports.view_cost',
        'roles.create',
        'roles.delete',
        'roles.update',
        'roles.view',
        'sales.create',
        'sales.post',
        'sales.update',
        'sales.view',
        'sales.void',
        'settings.update',
        'settings.view',
        'stock_opnames.approve',
        'stock_opnames.create',
        'stock_opnames.update',
        'stock_opnames.view',
        'stock.update',
        'stock.view',
        'supplier_payments.create',
        'supplier_payments.view',
        'supplier_payments.void',
        'suppliers.create',
        'suppliers.delete',
        'suppliers.update',
        'suppliers.view',
        'tenant.update',
        'tenant.view',
        'units.create',
        'units.delete',
        'units.update',
        'units.view',
        'users.create',
        'users.delete',
        'users.update',
        'users.view',
        'warehouses.create',
        'warehouses.delete',
        'warehouses.update',
        'warehouses.view',
    ];

    private const APOTEKER_PERMISSIONS = [
        'branches.view',
        'customers.view',
        'doctors.view',
        'pharmacists.view',
        'prescriptions.create',
        'prescriptions.update',
        'prescriptions.view',
        'products.view',
        'reports.view',
        'sales.create',
        'sales.post',
        'sales.view',
        'settings.view',
        'stock.view',
        'stock_opnames.create',
        'stock_opnames.update',
        'stock_opnames.view',
        'users.view',
        'warehouses.view',
    ];

    private const KASIR_PERMISSIONS = [
        'branches.view',
        'customers.view',
        'payment_methods.view',
        'price_levels.view',
        'prescriptions.view',
        'products.view',
        'sales.create',
        'sales.post',
        'sales.view',
        'settings.view',
        'stock.view',
    ];

    public function run(): void
    {
        $tenant = Tenant::query()->firstOrCreate(
            ['code' => self::TENANT_CODE],
            [
                'name' => 'Apotek Demo',
                'npwp' => null,
                'is_pkp' => false,
                'vat_rate_pct' => '0.0000',
                'status' => 'trial',
            ],
        );

        $permissions = collect(self::PERMISSIONS)
            ->mapWithKeys(fn (string $name) => [$name => Permission::query()->firstOrCreate(['name' => $name])])
            ->keyBy('name');

        $pharmacist = Pharmacist::query()->firstOrCreate(
            ['tenant_id' => $tenant->id, 'name' => 'Apoteker Utama'],
            ['sipa_number' => 'SIPA-DEMO-001', 'str_number' => 'STR-DEMO-001'],
        );

        $mainBranch = Branch::query()->firstOrCreate(
            ['tenant_id' => $tenant->id, 'code' => 'PUSAT'],
            [
                'name' => 'Cabang Pusat',
                'address' => 'Jl. Utama No. 1',
                'license_number' => 'APK-DEMO-001',
                'pharmacist_in_charge_id' => $pharmacist->id,
                'is_main' => true,
            ],
        );

        Branch::query()->firstOrCreate(
            ['tenant_id' => $tenant->id, 'code' => 'CABANG-1'],
            [
                'name' => 'Cabang Satu',
                'address' => 'Jl. Cabang No. 2',
                'license_number' => 'APK-DEMO-002',
                'pharmacist_in_charge_id' => null,
                'is_main' => false,
            ],
        );

        $managerPermissions = collect(self::PERMISSIONS)
            ->reject(fn (string $name): bool => str_starts_with($name, 'tenant.')
                || str_starts_with($name, 'roles.')
                || $name === 'settings.update'
                || in_array($name, [
                    'branches.create',
                    'branches.update',
                    'branches.delete',
                    'users.delete',
                    'reports.view_cost',
                    'products.view_cost',
                ], true))
            ->values()
            ->all();

        $roles = [
            'owner' => self::PERMISSIONS,
            'manager' => $managerPermissions,
            'apoteker' => self::APOTEKER_PERMISSIONS,
            'kasir' => self::KASIR_PERMISSIONS,
        ];

        foreach ($roles as $name => $permissionNames) {
            $role = Role::query()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'name' => $name],
                ['is_system' => true],
            );

            $role->is_system = true;
            $role->save();

            $role->permissions()->sync(
                collect($permissionNames)
                    ->map(fn (string $permission) => $permissions->get($permission)?->id)
                    ->filter()
                    ->values()
                    ->all()
            );
        }

        $roleIds = Role::query()
            ->where('tenant_id', $tenant->id)
            ->pluck('id', 'name');

        $users = [
            ['owner@apotek.test', 'Owner Apotek', null, 'owner', null],
            ['manager@apotek.test', 'Manager Cabang Pusat', $mainBranch->id, 'manager', null],
            ['apoteker@apotek.test', 'Apoteker Utama', $mainBranch->id, 'apoteker', $pharmacist->id],
            ['kasir@apotek.test', 'Kasir Cabang Pusat', $mainBranch->id, 'kasir', null],
        ];

        foreach ($users as [$email, $name, $branchId, $roleName, $pharmacistId]) {
            User::query()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'email' => $email],
                [
                    'branch_id' => $branchId,
                    'role_id' => $roleIds->get($roleName),
                    'pharmacist_id' => $pharmacistId,
                    'name' => $name,
                    'password' => self::PASSWORD,
                    'is_active' => true,
                ],
            );
        }
    }
}
