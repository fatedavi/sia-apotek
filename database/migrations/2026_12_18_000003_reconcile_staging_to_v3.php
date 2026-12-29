<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Selaraskan tabel master/produk/staging lama (v1/v2) ke bentuk v3 tanpa
     * menghapus data. No-op pada database yang sudah memakai skema v3.
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql' || ! $this->isLegacySchema()) {
            return;
        }

        $tables = [
            'product_categories', 'product_groups', 'units', 'price_levels',
            'payment_methods', 'suppliers', 'customers', 'doctors', 'pharmacists',
            'warehouses', 'products', 'product_units', 'product_prices',
            'stock_batches', 'product_costs', 'settings', 'activity_logs',
        ];

        // CHECK v1 memakai enum lama (mis. price_levels.code IN ('general',...))
        // yang menolak kode master v3 seperti UMUM / BANK / QRIS.
        $this->dropCheckConstraints($tables);

        $this->dropForeignKeysOnColumns('product_categories', ['parent_id']);
        $this->dropForeignKeysOnColumns('products', ['manufacturer_id']);
        $this->dropForeignKeysOnColumns('payment_methods', ['account_id']);
        $this->dropForeignKeysOnColumns('stock_batches', ['storage_location_id', 'supplier_id']);

        $this->dropColumns('product_categories', ['parent_id']);
        $this->dropColumns('product_groups', ['requires_special_order', 'requires_special_report']);
        $this->dropColumns('payment_methods', ['account_id']);
        $this->dropColumns('customers', ['customer_type', 'credit_limit_amount']);
        $this->dropColumns('products', ['barcode', 'manufacturer_id']);
        $this->dropColumns('product_units', ['is_base']);
        $this->dropColumns('stock_batches', ['storage_location_id', 'supplier_id', 'source_type', 'source_id', 'is_consignment']);
        $this->dropColumns('product_costs', ['qty_total_base']);
        $this->dropColumns('activity_logs', ['branch_id', 'ip_address']);

        $this->makeNullable('product_categories', ['code']);
        $this->makeNullable('product_groups', ['regulation_class']);
        $this->makeNullable('units', ['code']);
        $this->makeNullable('payment_methods', ['method_type']);
        $this->makeNullable('suppliers', ['supplier_type', 'license_number', 'npwp', 'payment_term_days']);
        $this->makeNullable('customers', ['code', 'phone', 'birth_date', 'allergy_notes']);
        $this->makeNullable('doctors', ['code', 'license_number', 'specialty']);
        $this->makeNullable('pharmacists', ['sipa_number', 'str_number']);
        $this->makeNullable('products', ['generic_name', 'product_category_id', 'product_group_id']);
        $this->makeNullable('product_units', ['barcode']);
        $this->makeNullable('stock_batches', ['expiry_date']);
        $this->makeNullable('settings', ['value']);
        $this->makeNullable('activity_logs', ['subject_type', 'subject_id', 'old_values', 'new_values']);

        $this->setDefault('product_groups', 'requires_prescription', 'false');
        $this->setDefault('price_levels', 'is_default', 'false');
        $this->setDefault('payment_methods', 'fee_pct', '0');
        $this->setDefault('suppliers', 'is_active', 'true');
        $this->setDefault('warehouses', 'warehouse_type', "'sales'");
        $this->setDefault('warehouses', 'is_default_sales', 'false');
        $this->setDefault('products', 'product_type', "'drug'");
        $this->setDefault('products', 'min_stock_base', '0');
        $this->setDefault('products', 'is_taxable', 'false');
        $this->setDefault('products', 'is_active', 'true');
        $this->setDefault('product_units', 'is_default_sale', 'false');
        $this->setDefault('product_units', 'is_default_purchase', 'false');
        $this->setDefault('stock_batches', 'qty_on_hand', '0');
        $this->setDefault('stock_batches', 'cost_per_base', '0');
        $this->setDefault('stock_batches', 'status', "'available'");
        $this->setDefault('product_costs', 'avg_cost_per_base', '0');
        $this->setDefault('product_costs', 'last_cost_per_base', '0');
        $this->setDefault('activity_logs', 'logged_at', 'CURRENT_TIMESTAMP');
        $this->setDefault('activity_logs', 'created_at', 'CURRENT_TIMESTAMP');

        $this->changeDecimalScale('stock_batches', 'cost_per_base', 18, 2);
        $this->changeDecimalScale('product_costs', 'avg_cost_per_base', 18, 2);

        if (Schema::hasTable('customers') && ! Schema::hasColumn('customers', 'price_level_id')) {
            Schema::table('customers', function (Blueprint $table): void {
                $table->unsignedBigInteger('price_level_id')->nullable()->after('name');
            });
        }

        if (Schema::hasTable('products') && ! Schema::hasColumn('products', 'rack_location')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->string('rack_location')->nullable();
            });
        }

        if (Schema::hasTable('product_costs') && ! Schema::hasColumn('product_costs', 'last_cost_per_base')) {
            Schema::table('product_costs', function (Blueprint $table): void {
                $table->decimal('last_cost_per_base', 18, 2)->default(0);
            });
        }

        if (Schema::hasTable('warehouses') && ! Schema::hasColumn('warehouses', 'branch_id')) {
            Schema::table('warehouses', function (Blueprint $table): void {
                $table->unsignedBigInteger('branch_id')->nullable()->after('tenant_id');
                $table->index(['tenant_id', 'branch_id']);
            });
        }

        // Backfill cabang sebelum menerapkan NOT NULL.
        if (Schema::hasTable('branches') && Schema::hasTable('warehouses') && Schema::hasColumn('warehouses', 'branch_id')) {
            DB::statement('
                UPDATE warehouses w
                SET branch_id = b.id
                FROM (
                    SELECT DISTINCT ON (tenant_id) tenant_id, id
                    FROM branches
                    ORDER BY tenant_id, is_main DESC, id
                ) b
                WHERE w.tenant_id = b.tenant_id AND w.branch_id IS NULL
            ');
            $this->setNotNullIfNoNulls('warehouses', 'branch_id');
        }

        if (Schema::hasTable('branches') && Schema::hasTable('stock_batches') && Schema::hasColumn('stock_batches', 'branch_id')) {
            DB::statement('
                UPDATE stock_batches sb
                SET branch_id = w.branch_id
                FROM warehouses w
                WHERE sb.warehouse_id = w.id AND sb.branch_id IS NULL AND w.branch_id IS NOT NULL
            ');
            DB::statement('
                UPDATE stock_batches sb
                SET branch_id = b.id
                FROM (
                    SELECT DISTINCT ON (tenant_id) tenant_id, id
                    FROM branches
                    ORDER BY tenant_id, is_main DESC, id
                ) b
                WHERE sb.tenant_id = b.tenant_id AND sb.branch_id IS NULL
            ');
            $this->setNotNullIfNoNulls('stock_batches', 'branch_id');
        }

        if (Schema::hasTable('activity_logs') && Schema::hasColumn('activity_logs', 'logged_at')) {
            DB::table('activity_logs')->whereNull('logged_at')->update([
                'logged_at' => DB::raw('COALESCE(created_at, NOW())'),
            ]);
        }

        $this->addForeignKeyIfMissing(
            'customers', 'price_level_id', 'customers_price_level_id_foreign', 'price_levels', 'nullOnDelete',
        );

        $this->addUniqueIfMissing('product_categories', ['tenant_id', 'code'], 'product_categories_tenant_code_unique', ['code']);
        $this->addUniqueIfMissing('units', ['tenant_id', 'code'], 'units_tenant_code_unique', ['code']);
        $this->addUniqueIfMissing('customers', ['tenant_id', 'code'], 'customers_tenant_code_unique', ['code']);
        $this->addUniqueIfMissing('doctors', ['tenant_id', 'code'], 'doctors_tenant_code_unique', ['code']);
        $this->addUniqueIfMissing('warehouses', ['tenant_id', 'branch_id', 'code'], 'warehouses_tenant_branch_code_unique');
        $this->addUniqueIfMissing('product_units', ['tenant_id', 'product_id', 'unit_id'], 'product_units_tenant_product_unit_unique');
        $this->addUniqueIfMissing('product_costs', ['tenant_id', 'branch_id', 'product_id'], 'product_costs_tenant_branch_product_unique');
        $this->addUniqueIfMissing('settings', ['tenant_id', 'branch_id', 'key'], 'settings_tenant_branch_key_unique');

        $this->relaxAuthColumns();
    }

    public function down(): void
    {
        // Rekonsiliasi satu arah; rollback penuh ke v1/v2 tidak didukung.
    }

    private function isLegacySchema(): bool
    {
        return Schema::hasTable('product_categories')
            && Schema::hasColumn('product_categories', 'parent_id');
    }

    /** @param list<string> $tables */
    private function dropCheckConstraints(array $tables): void
    {
        foreach ($tables as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $rows = DB::select(
                "SELECT conname FROM pg_constraint WHERE conrelid = ?::regclass AND contype = 'c'",
                [$table],
            );

            foreach ($rows as $row) {
                DB::statement(sprintf('ALTER TABLE "%s" DROP CONSTRAINT "%s"', $table, $row->conname));
            }
        }
    }

    /** @param list<string> $columns */
    private function dropForeignKeysOnColumns(string $table, array $columns): void
    {
        if (! Schema::hasTable($table) || $columns === []) {
            return;
        }

        $placeholders = implode(', ', array_fill(0, count($columns), '?'));
        $rows = array_merge(
            DB::select(
                "SELECT DISTINCT c.conrelid::regclass::text AS tbl, c.conname
                 FROM pg_constraint c
                 JOIN pg_attribute a ON a.attrelid = c.conrelid AND a.attnum = ANY(c.conkey)
                 WHERE c.contype = 'f' AND c.conrelid = ?::regclass AND a.attname IN ({$placeholders})",
                array_merge([$table], $columns),
            ),
            DB::select(
                "SELECT DISTINCT c.conrelid::regclass::text AS tbl, c.conname
                 FROM pg_constraint c
                 JOIN pg_attribute a ON a.attrelid = c.confrelid AND a.attnum = ANY(c.confkey)
                 WHERE c.contype = 'f' AND c.confrelid = ?::regclass AND a.attname IN ({$placeholders})",
                array_merge([$table], $columns),
            ),
        );

        foreach ($rows as $row) {
            DB::statement(sprintf('ALTER TABLE "%s" DROP CONSTRAINT "%s"', $row->tbl, $row->conname));
        }
    }

    /** @param list<string> $columns */
    private function dropColumns(string $table, array $columns): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        $existing = array_values(array_filter($columns, fn (string $column): bool => Schema::hasColumn($table, $column)));
        if ($existing === []) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($existing): void {
            $blueprint->dropColumn($existing);
        });
    }

    /** @param list<string> $columns */
    private function makeNullable(string $table, array $columns): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        foreach ($columns as $column) {
            if (Schema::hasColumn($table, $column)) {
                DB::statement(sprintf('ALTER TABLE "%s" ALTER COLUMN "%s" DROP NOT NULL', $table, $column));
            }
        }
    }

    private function setDefault(string $table, string $column, string $defaultSql): void
    {
        if (Schema::hasTable($table) && Schema::hasColumn($table, $column)) {
            DB::statement(sprintf('ALTER TABLE "%s" ALTER COLUMN "%s" SET DEFAULT %s', $table, $column, $defaultSql));
        }
    }

    private function setNotNullIfNoNulls(string $table, string $column): void
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
            return;
        }

        if (! DB::table($table)->whereNull($column)->exists()) {
            DB::statement(sprintf('ALTER TABLE "%s" ALTER COLUMN "%s" SET NOT NULL', $table, $column));
        }
    }

    private function changeDecimalScale(string $table, string $column, int $precision, int $scale): void
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
            return;
        }

        $info = DB::selectOne(
            'SELECT numeric_precision, numeric_scale FROM information_schema.columns
             WHERE table_schema = current_schema() AND table_name = ? AND column_name = ?',
            [$table, $column],
        );

        if ($info !== null && ((int) $info->numeric_precision !== $precision || (int) $info->numeric_scale !== $scale)) {
            DB::statement(sprintf('ALTER TABLE "%s" ALTER COLUMN "%s" TYPE decimal(%d, %d)', $table, $column, $precision, $scale));
        }
    }

    private function addForeignKeyIfMissing(string $table, string $column, string $name, string $parent, string $onDelete): void
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column) || ! Schema::hasTable($parent)) {
            return;
        }

        $existing = DB::selectOne(
            "SELECT 1 FROM pg_constraint c
             JOIN pg_attribute a ON a.attrelid = c.conrelid AND a.attnum = ANY(c.conkey)
             WHERE c.conrelid = ?::regclass AND c.contype = 'f' AND a.attname = ?",
            [$table, $column],
        );

        if ($existing !== null) {
            return;
        }

        $action = $onDelete === 'nullOnDelete' ? 'ON DELETE SET NULL' : 'ON DELETE RESTRICT';
        DB::statement(sprintf(
            'ALTER TABLE "%s" ADD CONSTRAINT "%s" FOREIGN KEY ("%s") REFERENCES "%s" ("id") %s',
            $table, $name, $column, $parent, $action,
        ));
    }

    /** @param list<string> $columns @param list<string> $nullableColumns */
    private function addUniqueIfMissing(string $table, array $columns, string $indexName, array $nullableColumns = []): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        foreach ($columns as $column) {
            if (! Schema::hasColumn($table, $column)) {
                return;
            }
        }

        $exists = DB::selectOne(
            'SELECT 1 FROM pg_class WHERE relname = ? AND relnamespace = current_schema()::regnamespace',
            [$indexName],
        );
        if ($exists !== null) {
            return;
        }

        $quoted = implode(', ', array_map(fn (string $column): string => '"'.$column.'"', $columns));
        $where = $nullableColumns === []
            ? ''
            : ' WHERE '.implode(' AND ', array_map(fn (string $column): string => '"'.$column.'" IS NOT NULL', $nullableColumns));

        // Jangan gagalkan migrasi bila data lama memiliki duplikat.
        $duplicate = DB::selectOne("SELECT 1 FROM \"{$table}\"{$where} GROUP BY {$quoted} HAVING COUNT(*) > 1 LIMIT 1");
        if ($duplicate !== null) {
            return;
        }

        DB::statement(sprintf('CREATE UNIQUE INDEX "%s" ON "%s" (%s)', $indexName, $table, $quoted));
    }

    private function relaxAuthColumns(): void
    {
        // Samakan kolom auth/platform yang dipakai AuthSeeder bila patch 000001 belum jalan.
        if (Schema::hasTable('tenants')) {
            $this->makeNullable('tenants', ['npwp', 'timezone', 'settings']);
            $this->setDefault('tenants', 'timezone', "'Asia/Jakarta'");
            $this->setDefault('tenants', 'settings', "'{}'::jsonb");
        }

        if (Schema::hasTable('branches')) {
            $this->makeNullable('branches', ['address', 'license_number', 'pharmacist_in_charge_id']);
        }

        if (Schema::hasTable('permissions')) {
            $this->makeNullable('permissions', ['module']);
        }
    }
};
