<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('manufacturer_id')->nullable()->after('product_group_id')->constrained('manufacturers')->nullOnDelete();
            $table->text('indication')->nullable()->after('rack_location');
            $table->text('ingredient')->nullable()->after('indication');
            $table->string('dosage')->nullable()->after('ingredient');
            $table->text('description')->nullable()->after('dosage');
            $table->string('dosage_form')->nullable()->after('description');
            $table->text('side_effect')->nullable()->after('dosage_form');
            $table->string('precursor_active_ingredient')->nullable()->after('side_effect');
            $table->boolean('is_consignment')->default(false)->after('is_taxable');
            $table->unsignedSmallInteger('etiket_label')->nullable()->after('is_consignment');
            $table->jsonb('etiket_times')->nullable()->after('etiket_label');
            $table->string('etiket_instruction')->nullable()->after('etiket_times');

            $table->index(['tenant_id', 'manufacturer_id']);
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'manufacturer_id']);
            $table->dropConstrainedForeignId('manufacturer_id');
            $table->dropColumn([
                'indication',
                'ingredient',
                'dosage',
                'description',
                'dosage_form',
                'side_effect',
                'precursor_active_ingredient',
                'is_consignment',
                'etiket_label',
                'etiket_times',
                'etiket_instruction',
            ]);
        });
    }
};
