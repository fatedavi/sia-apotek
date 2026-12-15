<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('product_prices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('product_unit_id');
            $table->unsignedBigInteger('price_level_id');
            $table->decimal('price', 18, 2);
            $table->timestamps();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unique(['tenant_id', 'product_unit_id', 'price_level_id']);
            $table->index(['tenant_id', 'price_level_id']);
        });
    }

    public function down(): void
    {

        Schema::dropIfExists('product_prices');
    }
};
