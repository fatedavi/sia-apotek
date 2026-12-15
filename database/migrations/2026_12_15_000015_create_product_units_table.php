<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('product_units', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('unit_id');
            $table->decimal('conversion_to_base', 18, 4);
            $table->string('barcode')->nullable();
            $table->boolean('is_default_sale')->default(false);
            $table->boolean('is_default_purchase')->default(false);
            $table->timestamps();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unique(['tenant_id', 'product_id', 'unit_id']);
            $table->index(['tenant_id', 'barcode']);
            $table->index(['tenant_id', 'product_id']);
        });
    }

    public function down(): void
    {

        Schema::dropIfExists('product_units');
    }
};
