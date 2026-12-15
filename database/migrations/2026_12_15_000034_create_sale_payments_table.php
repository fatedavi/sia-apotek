<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('sale_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('sale_id');
            $table->unsignedBigInteger('payment_method_id')->nullable();
            $table->decimal('amount', 18, 2);
            $table->string('reference_number')->nullable();
            $table->string('status')->default('paid');
            $table->timestampTz('paid_at')->nullable();
            $table->timestamps();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->index(['sale_id']);
            $table->index(['tenant_id', 'status']);
        });
    }

    public function down(): void
    {

        Schema::dropIfExists('sale_payments');
    }
};
