<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Patch kompatibel untuk staging lama: buat tabel master yang belum ada.
     * Tidak menambah FK global (000100) agar tidak merusak data staging existing.
     */
    public function up(): void
    {
        if (! Schema::hasTable('product_categories')) {
            Schema::create('product_categories', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id');
                $table->string('code')->nullable();
                $table->string('name');
                $table->timestamps();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->softDeletes();
                $table->unique(['tenant_id', 'code']);
                $table->index('tenant_id');
            });
        }

        if (! Schema::hasTable('product_groups')) {
            Schema::create('product_groups', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id');
                $table->string('code')->nullable();
                $table->string('name');
                $table->string('regulation_class')->nullable();
                $table->boolean('requires_prescription')->default(false);
                $table->timestamps();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->softDeletes();
                $table->index('tenant_id');
            });
        }

        if (! Schema::hasTable('units')) {
            Schema::create('units', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id');
                $table->string('code')->nullable();
                $table->string('name');
                $table->timestamps();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->softDeletes();
                $table->unique(['tenant_id', 'code']);
                $table->index('tenant_id');
            });
        }

        if (! Schema::hasTable('price_levels')) {
            Schema::create('price_levels', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id');
                $table->string('code');
                $table->string('name');
                $table->boolean('is_default')->default(false);
                $table->timestamps();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->softDeletes();
                $table->unique(['tenant_id', 'code']);
                $table->index('tenant_id');
            });
        }

        if (! Schema::hasTable('suppliers')) {
            Schema::create('suppliers', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id');
                $table->string('code');
                $table->string('name');
                $table->string('supplier_type')->nullable();
                $table->string('license_number')->nullable();
                $table->string('npwp')->nullable();
                $table->integer('payment_term_days')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->softDeletes();
                $table->unique(['tenant_id', 'code']);
                $table->index('tenant_id');
            });
        }

        if (! Schema::hasTable('customers')) {
            Schema::create('customers', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id');
                $table->string('code')->nullable();
                $table->string('name');
                $table->unsignedBigInteger('price_level_id')->nullable();
                $table->string('phone')->nullable();
                $table->date('birth_date')->nullable();
                $table->text('allergy_notes')->nullable();
                $table->timestamps();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->softDeletes();
                $table->unique(['tenant_id', 'code']);
                $table->index('tenant_id');
            });
        }

        if (! Schema::hasTable('doctors')) {
            Schema::create('doctors', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id');
                $table->string('code')->nullable();
                $table->string('name');
                $table->string('license_number')->nullable();
                $table->string('specialty')->nullable();
                $table->timestamps();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->softDeletes();
                $table->unique(['tenant_id', 'code']);
                $table->index('tenant_id');
            });
        }

        if (! Schema::hasTable('pharmacists')) {
            Schema::create('pharmacists', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id');
                $table->string('name');
                $table->string('sipa_number')->nullable();
                $table->string('str_number')->nullable();
                $table->timestamps();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->softDeletes();
                $table->index('tenant_id');
            });
        }

        if (! Schema::hasTable('warehouses')) {
            Schema::create('warehouses', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id');
                $table->unsignedBigInteger('branch_id');
                $table->string('code');
                $table->string('name');
                $table->string('warehouse_type')->default('sales');
                $table->boolean('is_default_sales')->default(false);
                $table->timestamps();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->softDeletes();
                $table->unique(['tenant_id', 'branch_id', 'code']);
                $table->index(['tenant_id', 'branch_id']);
            });
        }

        if (! Schema::hasTable('payment_methods')) {
            Schema::create('payment_methods', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id');
                $table->string('code');
                $table->string('name');
                $table->string('method_type')->nullable();
                $table->decimal('fee_pct', 7, 4)->default(0);
                $table->timestamps();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->softDeletes();
                $table->unique(['tenant_id', 'code']);
                $table->index('tenant_id');
            });
        }

        if (! Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id');
                $table->string('code');
                $table->string('name');
                $table->string('generic_name')->nullable();
                $table->unsignedBigInteger('product_category_id')->nullable();
                $table->unsignedBigInteger('product_group_id')->nullable();
                $table->unsignedBigInteger('base_unit_id');
                $table->string('product_type')->default('drug');
                $table->string('rack_location')->nullable();
                $table->decimal('min_stock_base', 18, 4)->default(0);
                $table->boolean('is_taxable')->default(false);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->softDeletes();
                $table->unique(['tenant_id', 'code']);
                $table->index(['tenant_id', 'name']);
                $table->index(['tenant_id', 'product_category_id']);
                $table->index(['tenant_id', 'product_group_id']);
            });
        }

        if (! Schema::hasTable('product_units')) {
            Schema::create('product_units', function (Blueprint $table): void {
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

        if (! Schema::hasTable('product_prices')) {
            Schema::create('product_prices', function (Blueprint $table): void {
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

        if (! Schema::hasTable('stock_batches')) {
            Schema::create('stock_batches', function (Blueprint $table): void {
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

        if (! Schema::hasTable('product_costs')) {
            Schema::create('product_costs', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id');
                $table->unsignedBigInteger('branch_id');
                $table->unsignedBigInteger('product_id');
                $table->decimal('avg_cost_per_base', 18, 2)->default(0);
                $table->decimal('last_cost_per_base', 18, 2)->default(0);
                $table->timestamps();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->unique(['tenant_id', 'branch_id', 'product_id']);
            });
        }

        if (! Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id');
                $table->unsignedBigInteger('branch_id')->nullable();
                $table->string('key');
                $table->jsonb('value')->nullable();
                $table->timestamps();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->unique(['tenant_id', 'branch_id', 'key']);
                $table->index('tenant_id');
            });
        }

        if (! Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('event');
                $table->string('subject_type')->nullable();
                $table->unsignedBigInteger('subject_id')->nullable();
                $table->jsonb('old_values')->nullable();
                $table->jsonb('new_values')->nullable();
                $table->timestampTz('logged_at')->useCurrent();
                $table->timestampTz('created_at')->useCurrent();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->index(['tenant_id', 'subject_type', 'subject_id', 'logged_at']);
                $table->index(['tenant_id', 'user_id']);
            });
        }
    }

    public function down(): void
    {
        // Patch kompatibel ke depan; tidak dibatalkan otomatis.
    }
};
