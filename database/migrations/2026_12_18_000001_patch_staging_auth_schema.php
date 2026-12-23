<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Samakan schema staging lama dengan model auth saat ini.
     * Semua operasi dijaga agar tidak merusak database yang sudah baru.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'role_id')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->unsignedBigInteger('role_id')->nullable();
                $table->index('role_id');
            });
        }

        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        if (Schema::hasColumn('tenants', 'npwp')) {
            DB::statement('ALTER TABLE tenants ALTER COLUMN npwp DROP NOT NULL');
        }

        if (Schema::hasColumn('tenants', 'timezone')) {
            DB::statement("ALTER TABLE tenants ALTER COLUMN timezone SET DEFAULT 'Asia/Jakarta'");
        }

        if (Schema::hasColumn('tenants', 'settings')) {
            DB::statement("ALTER TABLE tenants ALTER COLUMN settings SET DEFAULT '{}'::jsonb");
        }

        foreach (['address', 'license_number', 'pharmacist_in_charge_id'] as $column) {
            if (Schema::hasColumn('branches', $column)) {
                DB::statement("ALTER TABLE branches ALTER COLUMN {$column} DROP NOT NULL");
            }
        }

        if (Schema::hasColumn('permissions', 'module')) {
            DB::statement('ALTER TABLE permissions ALTER COLUMN module DROP NOT NULL');
        }
    }

    public function down(): void
    {
        // Patch bersifat kompatibel ke depan; tidak dibatalkan otomatis.
    }
};
