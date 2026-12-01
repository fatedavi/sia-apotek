<?php

use App\Support\SiaSchema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_batches', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('warehouse_id');
            $table->unsignedBigInteger('storage_location_id');
            $table->unsignedBigInteger('product_id');
            $table->string('batch_number');
            $table->date('expiry_date');
            $table->decimal('qty_on_hand', 18, 4);
            $table->decimal('cost_per_base', 18, 4);
            $table->unsignedBigInteger('supplier_id');
            $table->string('source_type');
            $table->unsignedBigInteger('source_id');
            $table->boolean('is_consignment');
            $table->string('status');
        });

        Schema::create('stock_movements', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('warehouse_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('stock_batch_id');
            $table->string('movement_type');
            $table->decimal('qty_change', 18, 4);
            $table->decimal('unit_cost', 18, 2);
            $table->decimal('total_cost', 18, 2);
            $table->decimal('balance_after', 18, 2);
            $table->string('ref_type');
            $table->unsignedBigInteger('ref_id');
            $table->timestampTz('movement_at');
            $table->unsignedBigInteger('user_id');
        });

        Schema::create('product_costs', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('product_id');
            $table->decimal('avg_cost_per_base', 18, 4);
            $table->decimal('qty_total_base', 18, 4);
        });

        Schema::create('stock_opnames', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('warehouse_id');
            $table->string('number');
            $table->date('opname_date');
            $table->string('opname_type');
            $table->string('status');
            $table->unsignedBigInteger('approved_by');
            $table->unsignedBigInteger('journal_id');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('stock_opname_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('stock_opname_id');
            $table->unsignedBigInteger('stock_batch_id');
            $table->unsignedBigInteger('product_id');
            $table->decimal('qty_system', 18, 4);
            $table->decimal('qty_physical', 18, 4);
            $table->decimal('qty_diff', 18, 4);
            $table->decimal('unit_cost', 18, 2);
            $table->decimal('diff_amount', 18, 2);
        });

        Schema::create('stock_transfers', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('number');
            $table->date('transfer_date');
            $table->unsignedBigInteger('from_warehouse_id');
            $table->unsignedBigInteger('to_warehouse_id');
            $table->string('status');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('stock_transfer_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('stock_transfer_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('from_stock_batch_id');
            $table->unsignedBigInteger('to_stock_batch_id');
            $table->decimal('qty_base', 18, 4);
        });

        Schema::create('stock_disposals', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('number');
            $table->date('disposal_date');
            $table->string('reason');
            $table->string('status');
            $table->unsignedBigInteger('pharmacist_id');
            $table->unsignedBigInteger('journal_id');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('stock_disposal_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('stock_disposal_id');
            $table->unsignedBigInteger('stock_batch_id');
            $table->unsignedBigInteger('product_id');
            $table->decimal('qty_base', 18, 4);
            $table->decimal('unit_cost', 18, 2);
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('stock_disposal_items');
        Schema::dropIfExists('stock_disposals');
        Schema::dropIfExists('stock_transfer_items');
        Schema::dropIfExists('stock_transfers');
        Schema::dropIfExists('stock_opname_items');
        Schema::dropIfExists('stock_opnames');
        Schema::dropIfExists('product_costs');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('stock_batches');
        Schema::enableForeignKeyConstraints();
    }
};
