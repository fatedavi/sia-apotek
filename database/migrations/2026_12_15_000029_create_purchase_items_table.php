<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('purchase_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('product_unit_id');
            $table->decimal('qty', 18, 4);
            $table->decimal('qty_base', 18, 4);
            $table->string('batch_number')->nullable();
            $table->date('expiry_date')->nullable();
            $table->decimal('unit_price', 18, 2)->default(0);
            $table->decimal('discount_pct', 7, 4)->default(0);
            $table->decimal('tax_amount', 18, 2)->default(0);
            $table->decimal('line_total_amount', 18, 2)->default(0);
            $table->unsignedBigInteger('stock_batch_id')->nullable();
            $table->timestamps();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->index(['purchase_id']);
            $table->index(['tenant_id', 'product_id']);
        });
    }

    public function down(): void
    {

        Schema::dropIfExists('purchase_items');
    }
};
