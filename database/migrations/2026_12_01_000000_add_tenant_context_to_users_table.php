<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // The scaffold's global email unique index conflicts with tenant-scoped users.
            $table->dropUnique(['email']);

            $table->foreignId('tenant_id');
            $table->foreignId('branch_id')->nullable();
            $table->foreignId('pharmacist_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->softDeletes();

            $table->unique(['tenant_id', 'email']);
            $table->index(['tenant_id', 'branch_id']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'email']);
            $table->dropIndex(['tenant_id', 'branch_id']);
            $table->dropSoftDeletes();
            $table->dropColumn([
                'tenant_id',
                'branch_id',
                'pharmacist_id',
                'is_active',
                'created_by',
                'updated_by',
            ]);
            $table->unique('email');
        });
    }
};
