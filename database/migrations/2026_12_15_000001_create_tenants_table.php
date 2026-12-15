<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('npwp')->nullable();
            $table->boolean('is_pkp')->default(false);
            $table->decimal('vat_rate_pct', 7, 4)->default(0);
            $table->string('status')->default('trial');
            $table->timestamps();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->softDeletes();
        });
    }

    public function down(): void
    {

        Schema::dropIfExists('tenants');
    }
};
