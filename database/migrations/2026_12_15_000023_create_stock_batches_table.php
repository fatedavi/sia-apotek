<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('stock_batches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('warehouse_id');
            $table->unsignedBigInteger('product_id');
            $table->string('batch_number');
            $table->date('expiry_date')->nullable();
            $table->decimal('qty_on_hand', 18, 4)->default(0);
            $table->decimal('cost_per_base', 18, 2)->default(0);
            $table->string('status')->default('available');
            $table->timestamps();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->index(['tenant_id', 'product_id']);
        });
    }

    public function down(): void
    {

        Schema::dropIfExists('stock_batches');
    }
};
