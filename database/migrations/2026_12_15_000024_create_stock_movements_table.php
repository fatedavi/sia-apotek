<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('warehouse_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('stock_batch_id');
            $table->string('movement_type');
            $table->decimal('qty_change', 18, 4);
            $table->decimal('unit_cost', 18, 2)->default(0);
            $table->string('ref_type')->nullable();
            $table->unsignedBigInteger('ref_id')->nullable();
            $table->timestampTz('movement_at');
            $table->timestampTz('created_at')->useCurrent();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->index(['tenant_id', 'product_id', 'warehouse_id', 'movement_at', 'id'], 'stock_movements_kartu_stok_idx');
            $table->index(['ref_type', 'ref_id']);
            $table->index(['tenant_id', 'stock_batch_id']);
        });
    }

    public function down(): void
    {

        Schema::dropIfExists('stock_movements');
    }
};
