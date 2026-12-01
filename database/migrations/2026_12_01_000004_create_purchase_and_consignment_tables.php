<?php

use App\Support\SiaSchema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('defectas', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('product_id');
            $table->decimal('suggested_qty_base', 18, 4);
            $table->unsignedBigInteger('supplier_id');
            $table->string('source');
            $table->string('status');
            $table->unsignedBigInteger('purchase_order_id');
        });

        Schema::create('purchase_orders', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('number');
            $table->date('order_date');
            $table->unsignedBigInteger('supplier_id');
            $table->string('order_type');
            $table->string('status');
            $table->unsignedBigInteger('pharmacist_id');
            $table->decimal('subtotal_amount', 18, 2);
            $table->decimal('tax_amount', 18, 2);
            $table->decimal('total_amount', 18, 2);
            SiaSchema::unique($table, 'number');
        });

        Schema::create('purchase_order_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('purchase_order_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('unit_id');
            $table->decimal('qty_ordered', 18, 4);
            $table->decimal('qty_received', 18, 4);
            $table->decimal('unit_price', 18, 2);
            $table->decimal('discount_pct', 7, 4);
            $table->decimal('line_total_amount', 18, 2);
        });

        Schema::create('purchases', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('warehouse_id');
            $table->string('number');
            $table->string('supplier_invoice_number');
            $table->unsignedBigInteger('supplier_id');
            $table->unsignedBigInteger('purchase_order_id');
            $table->date('invoice_date');
            $table->date('received_date');
            $table->date('due_date');
            $table->string('status');
            $table->string('payment_status');
            $table->decimal('subtotal_amount', 18, 2);
            $table->decimal('discount_amount', 18, 2);
            $table->decimal('tax_base_amount', 18, 2);
            $table->decimal('tax_amount', 18, 2);
            $table->decimal('total_amount', 18, 2);
            $table->decimal('paid_amount', 18, 2);
            $table->unsignedBigInteger('journal_id');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('purchase_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('purchase_id');
            $table->unsignedBigInteger('purchase_order_item_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('unit_id');
            $table->decimal('qty', 18, 4);
            $table->decimal('qty_base', 18, 4);
            $table->string('batch_number');
            $table->date('expiry_date');
            $table->decimal('unit_price', 18, 2);
            $table->decimal('discount_pct', 7, 4);
            $table->decimal('tax_amount', 18, 2);
            $table->decimal('line_total_amount', 18, 2);
            $table->decimal('cost_per_base', 18, 4);
            $table->unsignedBigInteger('stock_batch_id');
        });

        Schema::create('purchase_returns', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('number');
            $table->date('return_date');
            $table->unsignedBigInteger('supplier_id');
            $table->unsignedBigInteger('purchase_id');
            $table->string('status');
            $table->string('settlement_type');
            $table->decimal('total_amount', 18, 2);
            $table->unsignedBigInteger('journal_id');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('purchase_return_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('purchase_return_id');
            $table->unsignedBigInteger('purchase_item_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('stock_batch_id');
            $table->decimal('qty_base', 18, 4);
            $table->decimal('unit_price_per_base', 18, 4);
            $table->decimal('line_total_amount', 18, 2);
        });

        Schema::create('supplier_payments', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('number');
            $table->date('payment_date');
            $table->unsignedBigInteger('supplier_id');
            $table->unsignedBigInteger('payment_method_id');
            $table->decimal('amount', 18, 2);
            $table->string('status');
            $table->unsignedBigInteger('journal_id');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('supplier_payment_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('supplier_payment_id');
            $table->unsignedBigInteger('purchase_id');
            $table->decimal('allocated_amount', 18, 2);
        });

        Schema::create('consignment_receipts', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('warehouse_id');
            $table->string('number');
            $table->date('receipt_date');
            $table->unsignedBigInteger('supplier_id');
            $table->string('status');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('consignment_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('consignment_receipt_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('stock_batch_id');
            $table->decimal('qty_received_base', 18, 4);
            $table->decimal('qty_sold_base', 18, 4);
            $table->decimal('qty_settled_base', 18, 4);
            $table->decimal('qty_returned_base', 18, 4);
            $table->decimal('cost_per_base', 18, 4);
        });

        Schema::create('consignment_payments', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('number');
            $table->date('payment_date');
            $table->unsignedBigInteger('supplier_id');
            $table->unsignedBigInteger('payment_method_id');
            $table->decimal('amount', 18, 2);
            $table->unsignedBigInteger('journal_id');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('consignment_payment_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('consignment_payment_id');
            $table->unsignedBigInteger('consignment_item_id');
            $table->decimal('qty_settled_base', 18, 4);
            $table->decimal('amount', 18, 2);
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('consignment_payment_items');
        Schema::dropIfExists('consignment_payments');
        Schema::dropIfExists('consignment_items');
        Schema::dropIfExists('consignment_receipts');
        Schema::dropIfExists('supplier_payment_items');
        Schema::dropIfExists('supplier_payments');
        Schema::dropIfExists('purchase_return_items');
        Schema::dropIfExists('purchase_returns');
        Schema::dropIfExists('purchase_items');
        Schema::dropIfExists('purchases');
        Schema::dropIfExists('purchase_order_items');
        Schema::dropIfExists('purchase_orders');
        Schema::dropIfExists('defectas');
        Schema::enableForeignKeyConstraints();
    }
};
