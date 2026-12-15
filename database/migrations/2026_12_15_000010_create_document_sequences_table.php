<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('document_sequences', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->string('doc_type');
            $table->string('period');
            $table->string('prefix')->nullable();
            $table->unsignedInteger('last_number')->default(0);
            $table->timestamps();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unique(['tenant_id', 'branch_id', 'doc_type', 'period']);
            $table->index('tenant_id');
        });
    }

    public function down(): void
    {

        Schema::dropIfExists('document_sequences');
    }
};
