<?php

use App\Support\SiaSchema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('member_levels', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code');
            $table->string('name');
            $table->decimal('min_spend_amount', 18, 2);
            $table->decimal('discount_pct', 7, 4);
            $table->decimal('point_per_amount', 18, 2);
            SiaSchema::unique($table, 'code');
        });

        Schema::create('members', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('customer_id')->comment('unik');
            $table->unsignedBigInteger('member_level_id');
            $table->string('member_number');
            $table->date('joined_date');
            $table->date('expiry_date');
            $table->integer('points_balance');
            $table->string('status');
            SiaSchema::unique($table, 'member_number');
        });

        Schema::create('point_transactions', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('member_id');
            $table->unsignedBigInteger('sale_id');
            $table->string('transaction_type');
            $table->integer('points');
            $table->integer('balance_after');
            $table->timestampTz('transacted_at');
        });

        Schema::create('payment_transactions', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('sale_id');
            $table->unsignedBigInteger('online_order_id');
            $table->unsignedBigInteger('payment_method_id');
            $table->string('provider');
            $table->string('external_id');
            $table->decimal('amount', 18, 2);
            $table->decimal('fee_amount', 18, 2);
            $table->string('status');
            $table->text('qr_payload');
            $table->timestampTz('expires_at');
            $table->timestampTz('paid_at');
            $table->jsonb('raw_response');
        });

        Schema::create('payment_settlements', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('provider');
            $table->date('settlement_date');
            $table->decimal('gross_amount', 18, 2);
            $table->decimal('fee_amount', 18, 2);
            $table->decimal('net_amount', 18, 2);
            $table->unsignedBigInteger('bank_account_id');
            $table->string('status');
            $table->unsignedBigInteger('journal_id');
        });

        Schema::create('payment_settlement_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('payment_settlement_id');
            $table->unsignedBigInteger('payment_transaction_id');
        });

        Schema::create('online_orders', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('number');
            $table->timestampTz('ordered_at');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('sales_channel_id');
            $table->string('status');
            $table->string('recipient_name');
            $table->string('recipient_phone');
            $table->text('shipping_address');
            $table->decimal('shipping_fee_amount', 18, 2);
            $table->decimal('total_amount', 18, 2);
            $table->string('payment_status');
            $table->unsignedBigInteger('sale_id');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('online_order_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('online_order_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('unit_id');
            $table->decimal('qty', 18, 4);
            $table->decimal('unit_price', 18, 2);
            $table->decimal('line_total_amount', 18, 2);
        });

        Schema::create('shipments', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('online_order_id');
            $table->string('courier_name');
            $table->string('tracking_number');
            $table->string('status');
            $table->timestampTz('shipped_at');
            $table->timestampTz('delivered_at');
        });

        Schema::create('notification_templates', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code')->comment('refill_reminder|birthday|promo|order_status');
            $table->string('name');
            $table->text('body');
            $table->boolean('is_active');
            SiaSchema::unique($table, 'code');
        });

        Schema::create('notification_logs', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('notification_template_id');
            $table->unsignedBigInteger('customer_id');
            $table->string('recipient_phone');
            $table->text('message_body');
            $table->string('status');
            $table->string('provider_message_id');
            $table->timestampTz('sent_at');
        });

        Schema::create('partner_doctors', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->unsignedBigInteger('doctor_id')->comment('unik');
            $table->date('partner_since');
            $table->string('incentive_type');
            $table->decimal('incentive_value', 18, 2);
            $table->string('status');
        });

        Schema::create('doctor_incentives', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('partner_doctor_id');
            $table->unsignedBigInteger('sale_id');
            $table->decimal('base_amount', 18, 2);
            $table->decimal('incentive_amount', 18, 2);
            $table->string('status');
            $table->unsignedBigInteger('doctor_incentive_payment_id');
        });

        Schema::create('doctor_incentive_payments', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('number');
            $table->date('payment_date');
            $table->unsignedBigInteger('partner_doctor_id');
            $table->decimal('total_amount', 18, 2);
            $table->unsignedBigInteger('payment_method_id');
            $table->unsignedBigInteger('journal_id');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('branch_requests', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('number');
            $table->date('request_date');
            $table->unsignedBigInteger('requesting_branch_id');
            $table->unsignedBigInteger('supplying_branch_id');
            $table->string('status');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('branch_request_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('branch_request_id');
            $table->unsignedBigInteger('product_id');
            $table->decimal('qty_requested_base', 18, 4);
            $table->decimal('qty_sent_base', 18, 4);
        });

        Schema::create('branch_distributions', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('number');
            $table->date('distribution_date');
            $table->unsignedBigInteger('branch_request_id');
            $table->unsignedBigInteger('stock_transfer_id');
            $table->unsignedBigInteger('from_branch_id');
            $table->unsignedBigInteger('to_branch_id');
            $table->decimal('cost_amount', 18, 2);
            $table->decimal('transfer_amount', 18, 2);
            $table->unsignedBigInteger('receivable_id');
            $table->string('status');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('employees', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->unsignedBigInteger('user_id');
            $table->string('employee_number');
            $table->string('name');
            $table->string('position');
            $table->date('hire_date');
            $table->string('status');
            SiaSchema::unique($table, 'employee_number');
        });

        Schema::create('attendance_schedules', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('employee_id');
            $table->date('work_date');
        });

        Schema::create('attendances', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('employee_id');
            $table->date('work_date');
            $table->timestampTz('check_in_at');
            $table->timestampTz('check_out_at');
            $table->string('attendance_status');
            $table->string('verification_status');
            $table->unsignedBigInteger('verified_by');
        });

        Schema::create('salary_components', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code');
            $table->string('name');
            $table->string('component_type');
            $table->unsignedBigInteger('account_id');
            SiaSchema::unique($table, 'code');
        });

        Schema::create('salary_masters', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('salary_component_id');
            $table->decimal('amount', 18, 2);
            $table->date('effective_from');
        });

        Schema::create('payroll_runs', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->smallInteger('period_year');
            $table->smallInteger('period_month');
            $table->string('status');
            $table->decimal('total_amount', 18, 2);
            $table->unsignedBigInteger('journal_id');
        });

        Schema::create('payslips', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('payroll_run_id');
            $table->unsignedBigInteger('employee_id');
            $table->decimal('gross_amount', 18, 2);
            $table->decimal('deduction_amount', 18, 2);
            $table->decimal('net_amount', 18, 2);
        });

        Schema::create('payslip_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('payslip_id');
            $table->unsignedBigInteger('salary_component_id');
            $table->decimal('amount', 18, 2);
        });

        Schema::create('kpi_divisions', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('name');
        });

        Schema::create('kpi_units', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code');
            $table->string('name');
            SiaSchema::unique($table, 'code');
        });

        Schema::create('kpi_indicators', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->unsignedBigInteger('kpi_division_id');
            $table->unsignedBigInteger('kpi_unit_id');
            $table->string('name');
            $table->decimal('target_value', 18, 2);
            $table->decimal('weight_pct', 7, 4);
            $table->string('period_type');
        });

        Schema::create('kpi_assessments', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('kpi_indicator_id');
            $table->smallInteger('period_year');
            $table->smallInteger('period_month');
            $table->decimal('actual_value', 18, 2);
            $table->decimal('score', 18, 4);
            $table->string('status');
            $table->unsignedBigInteger('verified_by');
        });

        Schema::create('kpi_feedbacks', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('user_id')->comment('boleh kosong (anonim)');
            $table->string('category');
            $table->text('message');
            $table->string('status');
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('kpi_feedbacks');
        Schema::dropIfExists('kpi_assessments');
        Schema::dropIfExists('kpi_indicators');
        Schema::dropIfExists('kpi_units');
        Schema::dropIfExists('kpi_divisions');
        Schema::dropIfExists('payslip_items');
        Schema::dropIfExists('payslips');
        Schema::dropIfExists('payroll_runs');
        Schema::dropIfExists('salary_masters');
        Schema::dropIfExists('salary_components');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('attendance_schedules');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('branch_distributions');
        Schema::dropIfExists('branch_request_items');
        Schema::dropIfExists('branch_requests');
        Schema::dropIfExists('doctor_incentive_payments');
        Schema::dropIfExists('doctor_incentives');
        Schema::dropIfExists('partner_doctors');
        Schema::dropIfExists('notification_logs');
        Schema::dropIfExists('notification_templates');
        Schema::dropIfExists('shipments');
        Schema::dropIfExists('online_order_items');
        Schema::dropIfExists('online_orders');
        Schema::dropIfExists('payment_settlement_items');
        Schema::dropIfExists('payment_settlements');
        Schema::dropIfExists('payment_transactions');
        Schema::dropIfExists('point_transactions');
        Schema::dropIfExists('members');
        Schema::dropIfExists('member_levels');
        Schema::enableForeignKeyConstraints();
    }
};
