<?php

use App\Support\SiaSchema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_categories', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->unsignedBigInteger('parent_id');
            $table->string('code');
            $table->string('name');
        });

        Schema::create('product_groups', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code');
            $table->string('name');
            $table->string('regulation_class');
            $table->boolean('requires_prescription');
            $table->boolean('requires_special_order');
            $table->boolean('requires_special_report');
        });

        Schema::create('manufacturers', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code');
            $table->string('name');
            $table->string('phone');
        });

        Schema::create('units', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code');
            $table->string('name');
        });

        Schema::create('products', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code');
            $table->string('barcode');
            $table->string('name');
            $table->string('generic_name');
            $table->unsignedBigInteger('product_category_id');
            $table->unsignedBigInteger('product_group_id');
            $table->unsignedBigInteger('manufacturer_id');
            $table->unsignedBigInteger('base_unit_id');
            $table->string('product_type');
            $table->decimal('min_stock_base', 18, 4);
            $table->boolean('is_taxable');
            $table->boolean('is_active');
            SiaSchema::unique($table, 'code');
        });

        Schema::create('product_units', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('unit_id');
            $table->decimal('conversion_to_base', 18, 4);
            $table->string('barcode');
            $table->boolean('is_base');
            $table->boolean('is_default_sale');
            $table->boolean('is_default_purchase');
        });

        Schema::create('price_levels', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code');
            $table->string('name');
            $table->boolean('is_default');
        });

        Schema::create('product_prices', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('product_unit_id');
            $table->unsignedBigInteger('price_level_id');
            $table->decimal('price', 18, 2);
        });

        Schema::create('price_histories', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('product_unit_id');
            $table->unsignedBigInteger('price_level_id');
            $table->decimal('old_price', 18, 2);
            $table->decimal('new_price', 18, 2);
            $table->string('reason');
            $table->unsignedBigInteger('changed_by');
            $table->timestampTz('changed_at');
        });

        Schema::create('suppliers', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code');
            $table->string('name');
            $table->string('supplier_type');
            $table->string('license_number');
            $table->string('npwp');
            $table->integer('payment_term_days');
            $table->boolean('is_active');
            SiaSchema::unique($table, 'code');
        });

        Schema::create('supplier_products', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('supplier_id');
            $table->unsignedBigInteger('product_id');
            $table->decimal('last_purchase_price', 18, 2);
            $table->decimal('default_discount_pct', 7, 4);
        });

        Schema::create('customers', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code');
            $table->string('name');
            $table->string('customer_type');
            $table->string('phone');
            $table->date('birth_date');
            $table->text('allergy_notes');
            $table->decimal('credit_limit_amount', 18, 2);
            SiaSchema::unique($table, 'code');
        });

        Schema::create('doctors', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code');
            $table->string('name');
            $table->string('license_number');
            $table->string('specialty');
            SiaSchema::unique($table, 'code');
        });

        Schema::create('pharmacists', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('name');
            $table->string('sipa_number');
            $table->string('str_number');
        });

        Schema::create('warehouses', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code');
            $table->string('name');
            $table->string('warehouse_type');
            $table->boolean('is_default_sales');
        });

        Schema::create('storage_locations', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->unsignedBigInteger('warehouse_id');
            $table->string('code');
            $table->string('name');
        });

        Schema::create('services', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code');
            $table->string('name');
            $table->string('service_type');
            $table->decimal('price', 18, 2);
            $table->boolean('is_taxable');
            $table->unsignedBigInteger('income_account_id');
            SiaSchema::unique($table, 'code');
        });

        Schema::create('compound_formulas', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code');
            $table->string('name');
            $table->string('dosage_form');
            $table->unsignedBigInteger('service_id');
            SiaSchema::unique($table, 'code');
        });

        Schema::create('compound_formula_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('compound_formula_id');
            $table->unsignedBigInteger('product_id');
            $table->decimal('qty_base', 18, 4);
        });

        Schema::create('label_templates', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('name');
            $table->text('usage_instruction');
            $table->text('warning_text');
            $table->string('paper_size');
            $table->jsonb('layout');
        });

        Schema::create('diseases', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code');
            $table->string('name');
            SiaSchema::unique($table, 'code');
        });

        Schema::create('sales_channels', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code');
            $table->string('name');
            $table->string('channel_type');
            SiaSchema::unique($table, 'code');
        });

        Schema::create('payment_methods', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code')->comment('cash|debit|qris|transfer|credit');
            $table->string('name');
            $table->string('method_type');
            $table->unsignedBigInteger('account_id');
            $table->decimal('fee_pct', 7, 4);
            SiaSchema::unique($table, 'code');
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('payment_methods');
        Schema::dropIfExists('sales_channels');
        Schema::dropIfExists('diseases');
        Schema::dropIfExists('label_templates');
        Schema::dropIfExists('compound_formula_items');
        Schema::dropIfExists('compound_formulas');
        Schema::dropIfExists('services');
        Schema::dropIfExists('storage_locations');
        Schema::dropIfExists('warehouses');
        Schema::dropIfExists('pharmacists');
        Schema::dropIfExists('doctors');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('supplier_products');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('price_histories');
        Schema::dropIfExists('product_prices');
        Schema::dropIfExists('price_levels');
        Schema::dropIfExists('product_units');
        Schema::dropIfExists('products');
        Schema::dropIfExists('units');
        Schema::dropIfExists('manufacturers');
        Schema::dropIfExists('product_groups');
        Schema::dropIfExists('product_categories');
        Schema::enableForeignKeyConstraints();
    }
};
