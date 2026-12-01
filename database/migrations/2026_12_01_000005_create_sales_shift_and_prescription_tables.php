<?php

use App\Support\SiaSchema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('cashier_id');
            $table->string('shift_number');
            $table->timestampTz('opened_at');
            $table->timestampTz('closed_at');
            $table->decimal('opening_cash_amount', 18, 2);
            $table->decimal('expected_cash_amount', 18, 2);
            $table->decimal('actual_cash_amount', 18, 2);
            $table->decimal('difference_amount', 18, 2);
            $table->string('status');
            SiaSchema::unique($table, 'shift_number');
        });

        Schema::create('shift_schedules', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('user_id');
            $table->date('shift_date');
        });

        Schema::create('cash_movements', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('shift_id');
            $table->string('movement_type');
            $table->decimal('amount', 18, 2);
            $table->unsignedBigInteger('account_id');
            $table->string('reason');
            $table->unsignedBigInteger('user_id');
            $table->timestampTz('moved_at');
        });

        Schema::create('sales', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('warehouse_id');
            $table->unsignedBigInteger('shift_id');
            $table->string('number');
            $table->timestampTz('sale_at');
            $table->string('sale_type');
            $table->unsignedBigInteger('sales_channel_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('prescription_id');
            $table->unsignedBigInteger('price_level_id');
            $table->unsignedBigInteger('cashier_id');
            $table->string('status');
            $table->decimal('subtotal_amount', 18, 2);
            $table->decimal('discount_amount', 18, 2);
            $table->decimal('service_amount', 18, 2);
            $table->decimal('tax_base_amount', 18, 2);
            $table->decimal('tax_amount', 18, 2);
            $table->decimal('rounding_amount', 18, 2);
            $table->decimal('total_amount', 18, 2);
            $table->decimal('paid_amount', 18, 2);
            $table->decimal('change_amount', 18, 2);
            $table->string('payment_status');
            $table->decimal('cogs_amount', 18, 2);
            $table->unsignedBigInteger('journal_id');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('sale_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('sale_id');
            $table->string('item_type');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('compound_sale_id');
            $table->unsignedBigInteger('service_id');
            $table->unsignedBigInteger('unit_id');
            $table->decimal('qty', 18, 4);
            $table->decimal('qty_base', 18, 4);
            $table->decimal('unit_price', 18, 2);
            $table->decimal('discount_amount', 18, 2);
            $table->unsignedBigInteger('promotion_id');
            $table->decimal('tax_amount', 18, 2);
            $table->decimal('line_total_amount', 18, 2);
            $table->decimal('cogs_amount', 18, 2);
        });

        Schema::create('sale_item_batches', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('sale_item_id');
            $table->unsignedBigInteger('stock_batch_id');
            $table->decimal('qty_base', 18, 4);
            $table->decimal('unit_cost', 18, 2);
            $table->unsignedBigInteger('stock_movement_id');
        });

        Schema::create('sale_payments', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('sale_id');
            $table->unsignedBigInteger('payment_method_id');
            $table->decimal('amount', 18, 2);
            $table->string('reference_number');
            $table->string('status');
            $table->timestampTz('paid_at');
        });

        Schema::create('prescriptions', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('number');
            $table->string('prescription_number');
            $table->date('prescription_date');
            $table->unsignedBigInteger('doctor_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('pharmacist_id');
            $table->unsignedBigInteger('disease_id');
            $table->string('source');
            $table->smallInteger('iter_total');
            $table->smallInteger('iter_used');
            $table->string('status');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('prescription_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('prescription_id');
            $table->smallInteger('line_no');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('compound_formula_id');
            $table->decimal('qty_prescribed_base', 18, 4);
            $table->decimal('qty_dispensed_base', 18, 4);
            $table->string('dosage_instruction');
        });

        Schema::create('compound_sales', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('sale_id');
            $table->unsignedBigInteger('prescription_item_id');
            $table->unsignedBigInteger('compound_formula_id');
            $table->string('name');
            $table->string('dosage_form');
            $table->decimal('qty_made', 18, 4);
            $table->decimal('compounding_fee_amount', 18, 2);
            $table->decimal('packaging_fee_amount', 18, 2);
            $table->decimal('material_cost_amount', 18, 2);
        });

        Schema::create('compound_sale_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('compound_sale_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('stock_batch_id');
            $table->decimal('qty_base', 18, 4);
            $table->decimal('unit_cost', 18, 2);
            $table->unsignedBigInteger('stock_movement_id');
        });

        Schema::create('sale_returns', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('number');
            $table->date('return_date');
            $table->unsignedBigInteger('sale_id');
            $table->unsignedBigInteger('customer_id');
            $table->string('status');
            $table->string('reason');
            $table->unsignedBigInteger('refund_method_id');
            $table->decimal('total_amount', 18, 2);
            $table->unsignedBigInteger('authorized_by');
            $table->unsignedBigInteger('journal_id');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('sale_return_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('sale_return_id');
            $table->unsignedBigInteger('sale_item_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('stock_batch_id');
            $table->decimal('qty_base', 18, 4);
            $table->decimal('line_total_amount', 18, 2);
            $table->string('restock_action');
        });

        Schema::create('promotions', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('code');
            $table->string('name');
            $table->string('promo_type');
            $table->timestampTz('start_at');
            $table->timestampTz('end_at');
            $table->smallInteger('priority');
            $table->unsignedBigInteger('price_level_id');
            $table->boolean('is_active');
            SiaSchema::unique($table, 'code');
        });

        Schema::create('promotion_rules', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('promotion_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('product_category_id');
            $table->decimal('min_qty_base', 18, 4);
            $table->string('benefit_type');
            $table->decimal('benefit_value', 18, 2);
            $table->unsignedBigInteger('free_product_id');
            $table->decimal('free_qty_base', 18, 4);
        });

        Schema::create('rejected_requests', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('product_id');
            $table->string('product_name_text');
            $table->decimal('qty_requested_base', 18, 4);
            $table->string('reason');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('user_id');
            $table->timestampTz('requested_at');
        });

        Schema::create('patient_medication_notes', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('pharmacist_id');
            $table->unsignedBigInteger('sale_id');
            $table->unsignedBigInteger('prescription_id');
            $table->text('complaint');
            $table->text('therapy');
            $table->text('advice');
            $table->date('follow_up_date');
            $table->timestampTz('noted_at');
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('patient_medication_notes');
        Schema::dropIfExists('rejected_requests');
        Schema::dropIfExists('promotion_rules');
        Schema::dropIfExists('promotions');
        Schema::dropIfExists('sale_return_items');
        Schema::dropIfExists('sale_returns');
        Schema::dropIfExists('compound_sale_items');
        Schema::dropIfExists('compound_sales');
        Schema::dropIfExists('prescription_items');
        Schema::dropIfExists('prescriptions');
        Schema::dropIfExists('sale_payments');
        Schema::dropIfExists('sale_item_batches');
        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('sales');
        Schema::dropIfExists('cash_movements');
        Schema::dropIfExists('shift_schedules');
        Schema::dropIfExists('shifts');
        Schema::enableForeignKeyConstraints();
    }
};
