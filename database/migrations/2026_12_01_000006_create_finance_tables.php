<?php

use App\Support\SiaSchema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accounts', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('code');
            $table->string('name');
            $table->string('account_type');
            $table->string('normal_balance');
            $table->unsignedBigInteger('parent_id');
            $table->boolean('is_postable');
            $table->boolean('is_cash_bank');
            $table->boolean('is_system');
            SiaSchema::unique($table, 'code');
        });

        Schema::create('fiscal_periods', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->smallInteger('year');
            $table->smallInteger('month');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status');
            $table->unsignedBigInteger('closed_by');
            $table->timestampTz('closed_at');
        });

        Schema::create('journals', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('number');
            $table->date('journal_date');
            $table->unsignedBigInteger('fiscal_period_id');
            $table->string('source_type');
            $table->string('ref_type');
            $table->unsignedBigInteger('ref_id');
            $table->string('description');
            $table->string('status');
            $table->decimal('total_debit_amount', 18, 2);
            $table->decimal('total_credit_amount', 18, 2);
            $table->unsignedBigInteger('reversed_journal_id');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('journal_lines', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('journal_id');
            $table->smallInteger('line_no');
            $table->unsignedBigInteger('account_id');
            $table->decimal('debit_amount', 18, 2);
            $table->decimal('credit_amount', 18, 2);
            $table->string('description');
        });

        Schema::create('accounting_mappings', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('event_code');
            $table->string('role_code');
            $table->unsignedBigInteger('account_id');
        });

        Schema::create('receivables', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('customer_id');
            $table->string('source_type');
            $table->unsignedBigInteger('source_id');
            $table->string('invoice_number');
            $table->date('invoice_date');
            $table->date('due_date');
            $table->decimal('amount', 18, 2);
            $table->decimal('paid_amount', 18, 2);
            $table->string('status');
            SiaSchema::unique($table, 'invoice_number');
        });

        Schema::create('receivable_payments', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('number');
            $table->date('payment_date');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('payment_method_id');
            $table->decimal('amount', 18, 2);
            $table->string('status');
            $table->unsignedBigInteger('journal_id');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('receivable_payment_items', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('receivable_payment_id');
            $table->unsignedBigInteger('receivable_id');
            $table->decimal('allocated_amount', 18, 2);
        });

        Schema::create('expenses', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('number');
            $table->date('expense_date');
            $table->unsignedBigInteger('expense_account_id');
            $table->unsignedBigInteger('payment_method_id');
            $table->decimal('amount', 18, 2);
            $table->string('description');
            $table->unsignedBigInteger('journal_id');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('capital_entries', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('entry_type');
            $table->date('entry_date');
            $table->decimal('amount', 18, 2);
            $table->unsignedBigInteger('payment_method_id');
            $table->unsignedBigInteger('journal_id');
        });

        Schema::create('tax_records', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('tax_type');
            $table->string('ref_type');
            $table->unsignedBigInteger('ref_id');
            $table->string('document_number');
            $table->date('document_date');
            $table->string('counterparty_name');
            $table->string('counterparty_npwp');
            $table->decimal('tax_base_amount', 18, 2);
            $table->decimal('tax_amount', 18, 2);
            $table->unsignedBigInteger('fiscal_period_id');
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('tax_records');
        Schema::dropIfExists('capital_entries');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('receivable_payment_items');
        Schema::dropIfExists('receivable_payments');
        Schema::dropIfExists('receivables');
        Schema::dropIfExists('accounting_mappings');
        Schema::dropIfExists('journal_lines');
        Schema::dropIfExists('journals');
        Schema::dropIfExists('fiscal_periods');
        Schema::dropIfExists('accounts');
        Schema::enableForeignKeyConstraints();
    }
};
