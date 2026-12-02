<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Pharmacist;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed a minimal tenant so the application has a usable login.
     */
    public function run(): void
    {
        $tenant = Tenant::firstOrCreate(['code' => 'DEMO'], [
            'name' => 'Apotek Demo',
            'npwp' => '00.000.000.0-000.000',
            'is_pkp' => true,
            'vat_rate_pct' => 11,
            'status' => 'active',
            'timezone' => 'Asia/Jakarta',
            'settings' => [],
        ]);

        $pharmacist = Pharmacist::where('tenant_id', $tenant->id)
            ->where('sipa_number', 'SIPA-DEMO-001')
            ->first();

        if (! $pharmacist) {
            $pharmacist = Pharmacist::forceCreate([
                'tenant_id' => $tenant->id,
                'name' => 'Apoteker Penanggung Jawab',
                'sipa_number' => 'SIPA-DEMO-001',
                'str_number' => 'STR-DEMO-001',
            ]);
        }

        $branch = Branch::where('tenant_id', $tenant->id)
            ->where('code', 'PUSAT')
            ->first();

        if (! $branch) {
            $branch = Branch::forceCreate([
                'tenant_id' => $tenant->id,
                'code' => 'PUSAT',
                'name' => 'Apotek Demo Pusat',
                'address' => 'Jl. Contoh No. 1',
                'license_number' => 'IZIN-DEMO-001',
                'pharmacist_in_charge_id' => $pharmacist->id,
                'is_main' => true,
            ]);
        }

        $pharmacist->forceFill(['branch_id' => $branch->id])->save();

        $user = User::where('tenant_id', $tenant->id)
            ->where('email', 'admin@example.com')
            ->first();

        if (! $user) {
            User::forceCreate([
                'tenant_id' => $tenant->id,
                'branch_id' => $branch->id,
                'pharmacist_id' => $pharmacist->id,
                'name' => 'Admin Apotek',
                'email' => 'admin@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'is_active' => true,
            ]);
        }
    }
}
