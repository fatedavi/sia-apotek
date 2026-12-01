<?php

use App\Support\SiaSchema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            SiaSchema::columns($table, scoped: false, master: true);
            $table->string('code');
            $table->string('name');
            $table->string('npwp');
            $table->boolean('is_pkp');
            $table->decimal('vat_rate_pct', 7, 4);
            $table->string('status');
            $table->string('timezone');
            $table->jsonb('settings');
            $table->unique('code');
        });

        Schema::create('plans', function (Blueprint $table) {
            SiaSchema::columns($table, scoped: false, master: true);
            $table->string('code')->comment('global');
            $table->string('name');
            $table->integer('max_users');
            $table->integer('max_branches');
            $table->decimal('price_amount', 18, 2);
            $table->string('billing_cycle');
            $table->jsonb('features');
            $table->unique('code');
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('plan_id');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status');
            $table->boolean('auto_renew');
        });

        Schema::create('subscription_invoices', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('subscription_id');
            $table->string('number');
            $table->date('issue_date');
            $table->date('due_date');
            $table->decimal('amount', 18, 2);
            $table->string('status');
            SiaSchema::unique($table, 'number');
        });

        Schema::create('platform_admins', function (Blueprint $table) {
            SiaSchema::columns($table, scoped: false, master: true);
            $table->string('name');
            $table->string('email')->comment('global');
            $table->string('password');
            $table->unique('email');
        });

        Schema::create('branches', function (Blueprint $table) {
            SiaSchema::columns($table, branch: false, master: true);
            $table->string('code');
            $table->string('name');
            $table->text('address');
            $table->string('license_number');
            $table->unsignedBigInteger('pharmacist_in_charge_id');
            $table->boolean('is_main');
        });

        Schema::create('user_branches', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('user_id');
        });

        Schema::create('roles', function (Blueprint $table) {
            SiaSchema::columns($table, master: true);
            $table->string('name');
            $table->boolean('is_system');
        });

        Schema::create('permissions', function (Blueprint $table) {
            SiaSchema::columns($table, scoped: false, master: true);
            $table->string('name')->comment('global, format modul.aksi');
            $table->string('module');
            $table->unique('name');
        });

        Schema::create('role_has_permissions', function (Blueprint $table) {
            SiaSchema::columns($table, pivot: true);
            $table->unsignedBigInteger('role_id');
            $table->unsignedBigInteger('permission_id');
            $table->primary(['role_id', 'permission_id']);
        });

        Schema::create('model_has_roles', function (Blueprint $table) {
            SiaSchema::columns($table, pivot: true);
            $table->unsignedBigInteger('role_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->primary(['role_id', 'model_type', 'model_id']);
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('user_id');
            $table->string('event');
            $table->string('subject_type');
            $table->unsignedBigInteger('subject_id');
            $table->jsonb('old_values');
            $table->jsonb('new_values');
            $table->string('ip_address');
            $table->timestampTz('logged_at');
        });

        Schema::create('settings', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('key');
            $table->jsonb('value');
        });

        Schema::create('document_sequences', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('doc_type');
            $table->string('period');
            $table->string('prefix');
            $table->integer('last_number');
        });

        Schema::create('import_batches', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->unsignedBigInteger('user_id');
            $table->string('import_type');
            $table->string('file_name');
            $table->string('status');
            $table->integer('total_rows');
            $table->integer('success_rows');
            $table->integer('failed_rows');
            $table->jsonb('error_report');
        });

        Schema::create('file_attachments', function (Blueprint $table) {
            SiaSchema::columns($table);
            $table->string('owner_type');
            $table->unsignedBigInteger('owner_id');
            $table->string('disk');
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type');
            $table->unsignedBigInteger('size_bytes');
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('file_attachments');
        Schema::dropIfExists('import_batches');
        Schema::dropIfExists('document_sequences');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('model_has_roles');
        Schema::dropIfExists('role_has_permissions');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('user_branches');
        Schema::dropIfExists('branches');
        Schema::dropIfExists('platform_admins');
        Schema::dropIfExists('subscription_invoices');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('plans');
        Schema::dropIfExists('tenants');
        Schema::enableForeignKeyConstraints();
    }
};
