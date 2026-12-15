<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('stock_opname_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('stock_opname_id');
            $table->unsignedBigInteger('stock_batch_id');
            $table->decimal('qty_system', 18, 4)->default(0);
            $table->decimal('qty_physical', 18, 4)->default(0);
            $table->timestamps();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->index(['stock_opname_id']);
            $table->index(['tenant_id', 'stock_batch_id']);
        });
    }

    public function down(): void
    {

        Schema::dropIfExists('stock_opname_items');
    }
};
